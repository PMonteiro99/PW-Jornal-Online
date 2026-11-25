<?php

/*
 * Substitui as notícias de teste por 10 notícias demonstrativas (executar uma única vez, na consola).
 *
 *   php database/seeds/2026-11-25_conteudo_demo.php            -> só valida (não escreve nada)
 *   php database/seeds/2026-11-25_conteudo_demo.php --executar -> valida e executa numa transação
 *
 * Respeita o fluxo editorial: as notícias são criadas como 'pending' por uma conta de jornalista
 * própria ("Redação Jornal Online") e depois aprovadas com ArticleManager::approveArticle(),
 * o mesmo método usado pelo botão "Aprovar" do administrador.
 * Se alguma verificação falhar, nada é escrito (ou é feito ROLLBACK).
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../../app/models/ArticleManager.php';
require_once __DIR__ . '/../../app/models/CategoryManager.php';
require_once __DIR__ . '/../../app/models/UserManager.php';

// Notícias de teste a eliminar: só estas, e só se ainda estiverem exatamente como foram identificadas.
const NOTICIAS_A_ELIMINAR = [
    2  => ['title' => 'Tecnologia em 2026',  'author_id' => 1, 'category_id' => 1],
    19 => ['title' => 'Teste de submissão',  'author_id' => 6, 'category_id' => 1],
    20 => ['title' => 'Teste 02',            'author_id' => 6, 'category_id' => 1],
    23 => ['title' => 'Teste 5',             'author_id' => 6, 'category_id' => 1],
    26 => ['title' => 'dwadwddaw',           'author_id' => 6, 'category_id' => 1],
];

const CATEGORIAS = [
    'Tecnologia' => 'Notícias sobre tecnologia',
    'Política'   => 'Política local, nacional e internacional',
    'Desporto'   => 'Modalidades, competições e atletas',
    'Economia'   => 'Empresas, emprego, preços e finanças',
];

const DISTRIBUICAO = ['Tecnologia' => 3, 'Política' => 2, 'Desporto' => 3, 'Economia' => 2];

const REDACAO_NOME = 'Redação Jornal Online';
const REDACAO_EMAIL = 'redacao@jornalonline.pt';

$executar = in_array('--executar', $argv, true);
$noticias = require __DIR__ . '/conteudo-demo.data.php';
$db = Database::connect();

function falhar(string $mensagem): never
{
    fwrite(STDERR, "ERRO: $mensagem\nNada foi alterado na base de dados.\n");
    exit(1);
}

function linhas(mysqli $db, string $sql): array
{
    return $db->query($sql)->fetch_all(MYSQLI_ASSOC);
}

// Confirma que a tabela articles contém exatamente as notícias identificadas, sem alterações.
// Com $bloquear = true, as linhas ficam bloqueadas (FOR UPDATE) até ao fim da transação.
function verificarNoticiasAntigas(mysqli $db, bool $bloquear = false): void
{
    $atuais = linhas($db, 'SELECT id, title, author_id, category_id, status, image FROM articles ORDER BY id'
        . ($bloquear ? ' FOR UPDATE' : ''));

    $ids = array_map('intval', array_column($atuais, 'id'));

    if ($ids !== array_keys(NOTICIAS_A_ELIMINAR)) {
        falhar('A tabela articles mudou (IDs atuais: ' . implode(', ', $ids) . '). Pedir nova autorização.');
    }

    foreach ($atuais as $linha) {
        $esperado = NOTICIAS_A_ELIMINAR[(int) $linha['id']];

        if ($linha['title'] !== $esperado['title']
            || (int) $linha['author_id'] !== $esperado['author_id']
            || (int) $linha['category_id'] !== $esperado['category_id']
            || $linha['status'] !== 'published'
            || $linha['image'] !== null) {
            falhar("A notícia {$linha['id']} foi alterada desde a análise. Pedir nova autorização.");
        }
    }
}

// ---------------------------------------------------------------
// 1) Validação prévia (não escreve nada)
// ---------------------------------------------------------------

verificarNoticiasAntigas($db);
echo "OK  notícias a eliminar: " . implode(', ', array_keys(NOTICIAS_A_ELIMINAR)) . " (títulos e relações conferem)\n";

// Nenhuma outra tabela pode depender de articles (ex.: comentários)
$dependentes = linhas($db, "SELECT TABLE_NAME FROM information_schema.KEY_COLUMN_USAGE
                            WHERE TABLE_SCHEMA = DATABASE() AND REFERENCED_TABLE_NAME = 'articles'");
if ($dependentes) {
    falhar('Existem tabelas que dependem de articles: ' . implode(', ', array_column($dependentes, 'TABLE_NAME')));
}
echo "OK  nenhuma tabela depende de articles\n";

// Categorias: Tecnologia tem de existir com o ID 1; não pode haver outras inesperadas
$categoriasAtuais = array_column(linhas($db, 'SELECT id, name FROM categories'), 'id', 'name');
if ((int) ($categoriasAtuais['Tecnologia'] ?? 0) !== 1) {
    falhar('A categoria Tecnologia (ID 1) não foi encontrada.');
}
if ($extra = array_diff(array_keys($categoriasAtuais), array_keys(CATEGORIAS))) {
    falhar('Existem categorias inesperadas: ' . implode(', ', $extra));
}
$categoriasACriar = array_diff(array_keys(CATEGORIAS), array_keys($categoriasAtuais));
echo "OK  categorias existentes: " . implode(', ', array_keys($categoriasAtuais))
    . " | a criar: " . (implode(', ', $categoriasACriar) ?: 'nenhuma') . "\n";

// Conta da redação: não pode existir ainda
if ((new UserManager())->emailExists(REDACAO_EMAIL)) {
    falhar('Já existe um utilizador com o email ' . REDACAO_EMAIL . '.');
}
echo "OK  a conta " . REDACAO_EMAIL . " ainda não existe\n";

// Notícias: quantidade, distribuição, campos, datas e imagens
if (count($noticias) !== 10) {
    falhar('São esperadas 10 notícias, há ' . count($noticias) . '.');
}

$porCategoria = array_count_values(array_column($noticias, 'category'));
ksort($porCategoria);
$esperada = DISTRIBUICAO;
ksort($esperada);
if ($porCategoria !== $esperada) {
    falhar('Distribuição por categorias incorreta: ' . json_encode($porCategoria, JSON_UNESCAPED_UNICODE));
}

if (count(array_unique(array_column($noticias, 'title'))) !== 10) {
    falhar('Há títulos repetidos.');
}

$publico = realpath(__DIR__ . '/../../public');
$hashes = [];
$dataAnterior = '';

foreach ($noticias as $n) {
    foreach (['title', 'summary', 'content'] as $campo) {
        if (trim($n[$campo]) === '') {
            falhar("Campo '$campo' vazio em «{$n['title']}».");
        }
    }

    if (mb_strlen($n['title']) > 255) {
        falhar("Título demasiado longo: «{$n['title']}».");
    }

    // Datas por ordem crescente (os IDs ficam pela mesma ordem) e nunca no futuro
    if ($n['published_at'] <= $dataAnterior || strtotime($n['published_at']) > time()) {
        falhar("Data inválida em «{$n['title']}».");
    }
    $dataAnterior = $n['published_at'];

    $ficheiro = $publico . '/' . $n['image'];
    $info = is_file($ficheiro) ? @getimagesize($ficheiro) : false;

    if ($info === false || $info['mime'] !== 'image/jpeg' || $info[0] < 1200) {
        falhar("Imagem inválida ou em falta: {$n['image']}");
    }

    $hashes[] = md5_file($ficheiro);
}

if (count(array_unique($hashes)) !== 10) {
    falhar('Há imagens repetidas.');
}

echo "OK  10 notícias (Tecnologia 3, Política 2, Desporto 3, Economia 2), campos, datas e 10 imagens JPEG distintas\n";

if (!$executar) {
    echo "\nValidação concluída. Nada foi escrito. Para executar: acrescentar --executar\n";
    exit(0);
}

// ---------------------------------------------------------------
// 2) Execução numa única transação
// ---------------------------------------------------------------

$articles = new ArticleManager();
$categories = new CategoryManager();
$users = new UserManager();

// Palavra-passe aleatória: só é mostrada no fim, uma vez, e nunca é guardada (na BD fica apenas o hash)
$password = rtrim(strtr(base64_encode(random_bytes(18)), '+/', '-_'), '=');

$db->begin_transaction();

try {
    // Voltar a confirmar, agora com as linhas bloqueadas, que nada mudou desde a validação
    verificarNoticiasAntigas($db, true);

    foreach (array_keys(NOTICIAS_A_ELIMINAR) as $id) {
        if (!$articles->deleteArticle($id)) {
            throw new RuntimeException("Não foi possível eliminar a notícia $id.");
        }
    }

    $idsCategorias = ['Tecnologia' => 1];
    foreach (CATEGORIAS as $nome => $descricao) {
        if (!isset($categoriasAtuais[$nome])) {
            $idsCategorias[$nome] = $categories->createCategory($nome, $descricao)->getId();
        } else {
            $idsCategorias[$nome] = (int) $categoriasAtuais[$nome];
        }
    }

    $redacao = $users->createJournalist(REDACAO_NOME, REDACAO_EMAIL, $password);

    if ($redacao === null) {
        throw new RuntimeException('Não foi possível criar a conta da redação.');
    }

    $criadas = [];

    foreach ($noticias as $n) {
        // Como numa submissão de jornalista: pendente e sem data de publicação
        $artigo = $articles->createArticle(
            $n['title'],
            $n['summary'],
            $n['content'],
            $n['image'],
            $idsCategorias[$n['category']],
            $redacao->getId(),
            null,
            Article::STATUS_PENDING
        );

        // Aprovação pelo método normal do administrador
        if (!$articles->approveArticle($artigo->getId(), $n['published_at'])) {
            throw new RuntimeException("Não foi possível aprovar «{$n['title']}».");
        }

        $criadas[] = [$artigo->getId(), $n['category'], $n['title']];
    }

    // Verificação final antes de confirmar
    $total = (int) linhas($db, 'SELECT COUNT(*) n FROM articles')[0]['n'];
    $publicadas = (int) linhas($db, "SELECT COUNT(*) n FROM articles WHERE status = 'published'")[0]['n'];
    $numCategorias = (int) linhas($db, 'SELECT COUNT(*) n FROM categories')[0]['n'];

    if ($total !== 10 || $publicadas !== 10 || $numCategorias !== 4) {
        throw new RuntimeException("Verificação final falhou ($total notícias, $publicadas publicadas, $numCategorias categorias).");
    }

    $db->commit();
} catch (Throwable $e) {
    $db->rollback();
    fwrite(STDERR, 'ERRO: ' . $e->getMessage() . "\nFoi feito ROLLBACK: a base de dados ficou como estava.\n");
    exit(1);
}

echo "\nConcluído. Notícias criadas e aprovadas:\n";
foreach ($criadas as [$id, $categoria, $titulo]) {
    printf("  #%d  %-10s  %s\n", $id, $categoria, $titulo);
}

echo "\nConta criada: " . REDACAO_NOME . ' <' . REDACAO_EMAIL . ">\n";
echo "Palavra-passe (mostrada apenas esta vez, não fica guardada): $password\n";
