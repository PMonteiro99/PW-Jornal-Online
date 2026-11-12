<?php
/*
 * Página inicial: notícia em destaque + últimas notícias (Bootstrap).
 *
 * Variáveis enviadas pelo Controller:
 *   $articles   (array)  objetos Article (todas as notícias, a mais recente primeiro)
 *   $categories (array)  objetos Category
 */
$pageTitle = 'Início';

require __DIR__ . '/../layouts/header.php';

$articles = published_only($articles ?? []);   // só notícias já publicadas
$featured = array_shift($articles);            // a primeira fica em destaque
$latest = array_slice($articles, 0, 11);       // as seguintes vão para a grelha
?>

<?php if ($featured === null): ?>

    <section class="alert alert-light border text-center py-5">
        <h1 class="h3">Ainda não há notícias publicadas</h1>
        <p class="mb-0">Volte em breve para ficar a par das últimas novidades.</p>
    </section>

<?php else: ?>

    <!-- Notícia em destaque -->
    <section class="card shadow-sm overflow-hidden mb-5" aria-labelledby="destaque-titulo">
        <div class="row g-0">

            <div class="col-lg-7">
                <a href="<?= article_url($featured->getId()) ?>" class="d-block h-100" tabindex="-1" aria-hidden="true">
                    <?= article_image($featured, 'hero-img') ?>
                </a>
            </div>

            <div class="col-lg-5">
                <div class="card-body p-4 p-lg-5 h-100 d-flex flex-column justify-content-center align-items-start">

                    <a href="<?= category_url($featured->getCategoryId()) ?>"
                       class="badge text-bg-danger text-uppercase text-decoration-none mb-3">
                        <?= e(category_name($categories ?? [], $featured->getCategoryId())) ?>
                    </a>

                    <h1 class="display-6 fw-bold" id="destaque-titulo">
                        <a href="<?= article_url($featured->getId()) ?>" class="text-reset text-decoration-none">
                            <?= e($featured->getTitle()) ?>
                        </a>
                    </h1>

                    <p class="lead text-body-secondary"><?= e($featured->getSummary()) ?></p>

                    <?php if ($featured->getPublishedAt()): ?>
                        <time class="small text-body-secondary mb-3"
                              datetime="<?= e(date('c', strtotime($featured->getPublishedAt()))) ?>">
                            <?= e(format_date($featured->getPublishedAt())) ?>
                        </time>
                    <?php endif; ?>

                    <a href="<?= article_url($featured->getId()) ?>" class="btn btn-primary">Ler notícia</a>

                </div>
            </div>

        </div>
    </section>

    <!-- Últimas notícias -->
    <?php if (!empty($latest)): ?>
        <section aria-labelledby="ultimas-titulo">
            <h2 class="h3 section-title" id="ultimas-titulo">Últimas notícias</h2>

            <?php
            $articles = $latest;
            include __DIR__ . '/../partials/article-grid.php';
            ?>

            <p class="text-center mt-4">
                <a href="<?= url('noticias') ?>" class="btn btn-outline-primary">Ver todas as notícias</a>
            </p>
        </section>
    <?php endif; ?>

<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>