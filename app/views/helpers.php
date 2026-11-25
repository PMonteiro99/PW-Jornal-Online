<?php

/**
 * Funções auxiliares usadas pelas Views (só apresentação).
 * São carregadas automaticamente por app/views/layouts/header.php.
 */

// Escapa texto para HTML (protege contra XSS). Usar SEMPRE ao mostrar dados.
function e(?string $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// URL de uma página da aplicação. Ex.: url('noticias')
// BASE_URL (definida em public/index.php) permite correr o site numa subpasta.
function url(string $caminho = ''): string
{
    $base = rtrim(defined('BASE_URL') ? BASE_URL : '', '/');

    return $base . '/' . ltrim($caminho, '/');
}

// URL de um ficheiro dentro de public/assets. Ex.: asset('css/style.css')
function asset(string $ficheiro): string
{
    return url('assets/' . ltrim($ficheiro, '/'));
}

// URL de uma imagem de notícia: aceita um URL completo ou um caminho relativo a public/
function image_url(string $imagem): string
{
    return preg_match('#^https?://#i', $imagem) ? $imagem : url($imagem);
}

// Caminho do pedido atual, sem BASE_URL. Ex.: "/articles/3"
function current_path(): string
{
    $caminho = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base = rtrim(defined('BASE_URL') ? BASE_URL : '', '/');

    if ($base !== '' && strpos($caminho, $base) === 0) {
        $caminho = substr($caminho, strlen($base));
    }

    return '/' . trim($caminho, '/');
}

// Indica se estamos na página $caminho (ou, com $seccao = true, numa página dentro dela)
function is_current(string $caminho, bool $seccao = false): bool
{
    $caminho = '/' . trim($caminho, '/');
    $atual = current_path();

    return $atual === $caminho || ($seccao && strpos($atual, $caminho . '/') === 0);
}

// Nome da categoria de um artigo (procura na lista de categorias enviada pelo Controller)
function category_name(array $categories, int $categoryId): string
{
    foreach ($categories as $categoria) {
        if ($categoria->getId() === $categoryId) {
            return $categoria->getName();
        }
    }

    return 'Sem categoria';
}

// Texto curto: corta nas $max letras e acrescenta "…"
function excerpt(string $texto, int $max = 130): string
{
    return mb_strlen($texto) > $max ? rtrim(mb_substr($texto, 0, $max)) . '…' : $texto;
}

// Data em português. Ex.: "7 de novembro de 2026" (devolve '' se não houver data)
function format_date(?string $data, bool $comHora = false): string
{
    $momento = $data ? strtotime($data) : false;

    if ($momento === false) {
        return '';
    }

    $meses = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho',
              'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];

    $texto = date('j', $momento) . ' de ' . $meses[(int) date('n', $momento) - 1] . ' de ' . date('Y', $momento);

    return $comHora ? $texto . ', ' . date('H:i', $momento) : $texto;
}

// Uma notícia só é visível se tiver sido aprovada (estado 'published')
// e não tiver data de publicação ou essa data já tiver passado
function is_published(Article $artigo): bool
{
    if ($artigo->getStatus() !== Article::STATUS_PUBLISHED) {
        return false;
    }

    $data = $artigo->getPublishedAt();

    return $data === null || strtotime($data) <= time();
}

// Etiqueta (HTML) com o estado editorial de uma notícia: Pendente, Rejeitada, Publicada ou Agendada
function article_status_badge(Article $artigo): string
{
    $estado = match ($artigo->getStatus()) {
        Article::STATUS_PENDING => ['warning', 'Pendente'],
        Article::STATUS_REJECTED => ['danger', 'Rejeitada'],
        default => is_published($artigo) ? ['success', 'Publicada'] : ['warning', 'Agendada'],
    };

    return '<span class="badge badge--' . $estado[0] . '">' . e($estado[1]) . '</span>';
}

// Filtra uma lista de notícias, ficando só com as já publicadas
function published_only(array $artigos): array
{
    return array_values(array_filter($artigos, 'is_published'));
}

// HTML da imagem de uma notícia (ou um bloco decorativo, se não tiver imagem).
// Deve ficar dentro de um contentor ".ratio ratio-16x9" ou de uma coluna com altura definida.
function article_image(Article $artigo, string $classe = ''): string
{
    if (article_image_exists($artigo->getImage())) {
        return '<img src="' . e(image_url($artigo->getImage())) . '"'
             . ' alt="' . e($artigo->getTitle()) . '"'
             . ' class="w-100 h-100 object-fit-cover ' . e($classe) . '" loading="lazy" data-fallback>';
    }

    return '<div class="img-placeholder d-flex align-items-center justify-content-center w-100 h-100 ' . e($classe) . '"'
         . ' role="img" aria-label="Sem imagem"><span>Jornal Online</span></div>';
}

// Indica se a imagem pode ser mostrada. A BD é partilhada (Aiven), mas os uploads ficam
// no disco de cada máquina: um caminho local cujo ficheiro não existe aqui daria uma imagem partida.
// URLs externos não se podem verificar aqui; se falharem, o script.js troca-os pelo bloco alternativo.
function article_image_exists(?string $imagem): bool
{
    if ($imagem === null || $imagem === '') {
        return false;
    }

    if (preg_match('#^https?://#i', $imagem)) {
        return true;
    }

    $publico = realpath(__DIR__ . '/../../public');
    $ficheiro = realpath($publico . '/' . ltrim($imagem, '/'));

    // Só ficheiros dentro de public/ (impede caminhos com "../")
    return $ficheiro !== false && is_file($ficheiro) && strpos($ficheiro, $publico . DIRECTORY_SEPARATOR) === 0;
}

// Divide uma lista em páginas (usa o parâmetro ?page=N do URL)
function paginate(array $itens, int $porPagina = 9): array
{
    $total = count($itens);
    $paginas = max(1, (int) ceil($total / $porPagina));
    $pagina = min(max(1, (int) ($_GET['page'] ?? 1)), $paginas);

    return [
        'itens'   => array_slice($itens, ($pagina - 1) * $porPagina, $porPagina),
        'pagina'  => $pagina,
        'paginas' => $paginas,
        'total'   => $total,
    ];
}

// URL da página atual com outro número de página (mantém a pesquisa ?q=...)
function page_url(int $pagina): string
{
    $parametros = $_GET;
    $parametros['page'] = $pagina;

    return strtok($_SERVER['REQUEST_URI'] ?? '/', '?') . '?' . http_build_query($parametros);
}

// URL da página de uma notícia. Ex.: /noticias/ver?id=3
function article_url(int $id): string
{
    return url('noticias/ver?id=' . $id);
}

// URL da página de uma categoria. Ex.: /categorias/ver?id=2
function category_url(int $id): string
{
    return url('categorias/ver?id=' . $id);
}

// Indica se estamos na página da categoria $id
function is_current_category(int $id): bool
{
    return is_current('categorias/ver') && (int) ($_GET['id'] ?? 0) === $id;
}