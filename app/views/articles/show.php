<?php
/*
 * Página de leitura de uma notícia (Bootstrap).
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
    <section class="alert alert-light border text-center py-5">
        <h1 class="h3">Notícia não encontrada</h1>
        <p>A notícia que procura não existe ou já não está disponível.</p>
        <a href="<?= url('noticias') ?>" class="btn btn-primary">Ver todas as notícias</a>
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

<article class="article-wrap mx-auto">

    <!-- Caminho de navegação -->
    <nav aria-label="Caminho de navegação">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= url('/') ?>">Início</a></li>
            <li class="breadcrumb-item">
                <a href="<?= category_url($article->getCategoryId()) ?>"><?= e($nomeCategoria) ?></a>
            </li>
            <li class="breadcrumb-item active" aria-current="page"><?= e(excerpt($article->getTitle(), 40)) ?></li>
        </ol>
    </nav>

    <header class="mb-4">

        <a href="<?= category_url($article->getCategoryId()) ?>"
           class="badge text-bg-danger text-uppercase text-decoration-none mb-2"><?= e($nomeCategoria) ?></a>

        <h1 class="display-5 fw-bold"><?= e($article->getTitle()) ?></h1>

        <p class="lead article-lead text-body-secondary"><?= e($article->getSummary()) ?></p>

        <p class="d-flex flex-wrap gap-3 border-top border-bottom py-2 small text-body-secondary mb-0">
            <?php if ($nomeAutor): ?>
                <span>Por <strong><?= e($nomeAutor) ?></strong></span>
            <?php endif; ?>

            <?php if ($data): ?>
                <time datetime="<?= e(date('c', strtotime($data))) ?>"><?= e(format_date($data, true)) ?></time>
            <?php endif; ?>
        </p>

    </header>

    <?php if ($article->getImage()): ?>
        <figure class="mb-4">
            <div class="ratio ratio-16x9">
                <?= article_image($article, 'rounded') ?>
            </div>
        </figure>
    <?php endif; ?>

    <!-- Texto: cada linha em branco separa um parágrafo (o conteúdo é escapado) -->
    <div class="article-content">
        <?php foreach (preg_split('/\R{2,}/', trim($article->getContent())) as $paragrafo): ?>
            <p><?= nl2br(e($paragrafo)) ?></p>
        <?php endforeach; ?>
    </div>

    <hr class="my-4">

    <p>
        <a href="<?= url('noticias') ?>" class="btn btn-outline-primary">&larr; Voltar às notícias</a>
    </p>

</article>

<?php
// Notícias relacionadas (no máximo 3)
$articles = array_slice(published_only($related ?? []), 0, 3);
?>
<?php if (!empty($articles)): ?>
    <section class="mt-5" aria-labelledby="relacionadas-titulo">
        <h2 class="h3 section-title" id="relacionadas-titulo">Notícias relacionadas</h2>

        <?php include __DIR__ . '/../partials/article-grid.php'; ?>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>