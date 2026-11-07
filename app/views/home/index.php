<?php
/*
 * Página inicial: notícia em destaque + últimas notícias.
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

    <section class="empty-state">
        <h1>Ainda não há notícias publicadas</h1>
        <p>Volte em breve para ficar a par das últimas novidades.</p>
    </section>

<?php else: ?>

    <!-- Notícia em destaque -->
    <section class="hero" aria-labelledby="destaque-titulo">

        <a href="<?= url('articles/' . $featured->getId()) ?>" class="hero__media" tabindex="-1" aria-hidden="true">
            <?= article_image($featured, 'hero__img') ?>
        </a>

        <div class="hero__body">

            <a href="<?= url('categories/' . $featured->getCategoryId()) ?>" class="tag">
                <?= e(category_name($categories ?? [], $featured->getCategoryId())) ?>
            </a>

            <h1 class="hero__title" id="destaque-titulo">
                <a href="<?= url('articles/' . $featured->getId()) ?>"><?= e($featured->getTitle()) ?></a>
            </h1>

            <p class="hero__summary"><?= e($featured->getSummary()) ?></p>

            <?php if ($featured->getPublishedAt()): ?>
                <time class="hero__meta" datetime="<?= e(date('c', strtotime($featured->getPublishedAt()))) ?>">
                    <?= e(format_date($featured->getPublishedAt())) ?>
                </time>
            <?php endif; ?>

            <a href="<?= url('articles/' . $featured->getId()) ?>" class="btn">Ler notícia</a>

        </div>

    </section>

    <!-- Últimas notícias -->
    <?php if (!empty($latest)): ?>
        <section class="home-section" aria-labelledby="ultimas-titulo">
            <h2 class="section-title" id="ultimas-titulo">Últimas notícias</h2>

            <?php
            $articles = $latest;
            include __DIR__ . '/../partials/article-grid.php';
            ?>

            <p class="home-section__more">
                <a href="<?= url('articles') ?>" class="btn">Ver todas as notícias</a>
            </p>
        </section>
    <?php endif; ?>

<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>