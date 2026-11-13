<?php
/*
 * Página de leitura de uma notícia.
 *
 * Variáveis enviadas pelo Controller:
 *   $article    (Article)  a notícia a mostrar
 *   $related    (array)    objetos Article da mesma categoria (opcional)
 *   $authors    (array)    nomes dos autores, no formato [id => nome] (opcional)
 *   $categories (array)    objetos Category
 */
require_once __DIR__ . '/../helpers.php';

// Notícia inexistente ou ainda não publicada
if (!isset($article) || !is_published($article)) {
    http_response_code(empty($loadError) ? 404 : 503);
    $pageTitle = 'Notícia não encontrada';
    require __DIR__ . '/../layouts/header.php';
    ?>
    <section class="empty-state">
        <p class="kicker kicker--muted"><?= empty($loadError) ? 'Erro 404' : 'Serviço indisponível' ?></p>
        <h1 class="empty-state__title">Notícia não encontrada</h1>
        <p class="empty-state__text">A notícia que procura não existe ou já não está disponível.</p>
        <a href="<?= url('noticias') ?>" class="btn-editorial">Ver todas as notícias</a>
    </section>
    <?php
    require __DIR__ . '/../layouts/footer.php';
    return;
}

$pageTitle = $article->getTitle();
$pageDescription = excerpt($article->getSummary(), 150);

require __DIR__ . '/../layouts/header.php';

$nomeCategoria = category_name($categories ?? [], $article->getCategoryId());
$nomeAutor = ($authors ?? [])[$article->getAuthorId()] ?? null;
$data = $article->getPublishedAt();

// Tempo de leitura estimado (cerca de 200 palavras por minuto)
$palavras = count(preg_split('/\s+/u', trim($article->getContent()), -1, PREG_SPLIT_NO_EMPTY));
$minutosLeitura = max(1, (int) round($palavras / 200));
?>

<article class="article">

    <header class="article__header">

        <!-- Caminho de navegação -->
        <nav aria-label="Caminho de navegação">
            <ol class="crumbs">
                <li><a href="<?= url('/') ?>">Início</a></li>
                <li><a href="<?= category_url($article->getCategoryId()) ?>"><?= e($nomeCategoria) ?></a></li>
                <li aria-current="page"><?= e(excerpt($article->getTitle(), 40)) ?></li>
            </ol>
        </nav>

        <a href="<?= category_url($article->getCategoryId()) ?>" class="kicker"><?= e($nomeCategoria) ?></a>

        <h1 class="article__title"><?= e($article->getTitle()) ?></h1>

        <p class="article__standfirst"><?= e($article->getSummary()) ?></p>

        <div class="byline">
            <?php if ($nomeAutor): ?>
                <span class="byline__author">Por <strong><?= e($nomeAutor) ?></strong></span>
            <?php endif; ?>

            <?php if ($data): ?>
                <time class="byline__date" datetime="<?= e(date('c', strtotime($data))) ?>"><?= e(format_date($data, true)) ?></time>
            <?php endif; ?>

            <span class="byline__read"><?= $minutosLeitura ?> min de leitura</span>
        </div>

    </header>

    <?php if ($article->getImage()): ?>
        <figure class="article__figure">
            <div class="ratio ratio-16x9">
                <?= article_image($article) ?>
            </div>
        </figure>
    <?php endif; ?>

    <!-- Texto: cada linha em branco separa um parágrafo (o conteúdo é escapado) -->
    <div class="article__body article-content">
        <?php foreach (preg_split('/\R{2,}/', trim($article->getContent())) as $paragrafo): ?>
            <p><?= nl2br(e($paragrafo)) ?></p>
        <?php endforeach; ?>
    </div>

    <footer class="article__footer">
        <a href="<?= url('noticias') ?>" class="link-back">&larr; Voltar às notícias</a>
        <a href="<?= category_url($article->getCategoryId()) ?>" class="link-more">Mais em <?= e($nomeCategoria) ?> <span aria-hidden="true">&rarr;</span></a>
    </footer>

</article>

<?php
// Notícias relacionadas (no máximo 3)
$articles = array_slice(published_only($related ?? []), 0, 3);
?>
<?php if (!empty($articles)): ?>
    <section class="section-block related" aria-labelledby="relacionadas-titulo">
        <header class="section-head">
            <h2 class="section-head__title" id="relacionadas-titulo">Notícias relacionadas</h2>
        </header>

        <?php include __DIR__ . '/../partials/article-grid.php'; ?>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
