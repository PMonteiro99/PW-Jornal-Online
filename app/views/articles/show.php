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
        <h1>Notícia não encontrada</h1>
        <p>A notícia que procura não existe ou já não está disponível.</p>
        <a href="<?= url('noticias') ?>" class="btn">Ver todas as notícias</a>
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
?>

<article class="article">

    <!-- Caminho de navegação -->
    <nav class="breadcrumb" aria-label="Caminho de navegação">
        <a href="<?= url('/') ?>">Início</a>
        <span aria-hidden="true">/</span>
        <a href="<?= category_url($article->getCategoryId()) ?>"><?= e($nomeCategoria) ?></a>
    </nav>

    <header class="article__header">

        <a href="<?= category_url($article->getCategoryId()) ?>" class="tag"><?= e($nomeCategoria) ?></a>

        <h1 class="article__title"><?= e($article->getTitle()) ?></h1>

        <p class="article__lead"><?= e($article->getSummary()) ?></p>

        <p class="article__meta">
            <?php if ($nomeAutor): ?>
                <span>Por <strong><?= e($nomeAutor) ?></strong></span>
            <?php endif; ?>

            <?php if ($data): ?>
                <time datetime="<?= e(date('c', strtotime($data))) ?>"><?= e(format_date($data, true)) ?></time>
            <?php endif; ?>
        </p>

    </header>

    <?php if ($article->getImage()): ?>
        <figure class="article__figure">
            <?= article_image($article, 'article__img') ?>
        </figure>
    <?php endif; ?>

    <!-- Texto: cada linha em branco separa um parágrafo (o conteúdo é escapado) -->
    <div class="article__content">
        <?php foreach (preg_split('/\R{2,}/', trim($article->getContent())) as $paragrafo): ?>
            <p><?= nl2br(e($paragrafo)) ?></p>
        <?php endforeach; ?>
    </div>

    <p class="article__back">
        <a href="<?= url('noticias') ?>">&larr; Voltar às notícias</a>
    </p>

</article>

<?php
// Notícias relacionadas (no máximo 3)
$articles = array_slice(published_only($related ?? []), 0, 3);
?>
<?php if (!empty($articles)): ?>
    <section class="home-section" aria-labelledby="relacionadas-titulo">
        <h2 class="section-title" id="relacionadas-titulo">Notícias relacionadas</h2>

        <?php include __DIR__ . '/../partials/article-grid.php'; ?>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>