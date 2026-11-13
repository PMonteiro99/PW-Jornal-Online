<?php
/*
 * Página inicial: manchete + destaques + últimas notícias + lista compacta.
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

// Distribuição das notícias pela página (só apresentação)
$destaques = array_slice($latest, 0, 4);       // coluna ao lado da manchete
$faixa = array_slice($latest, 4, 4);           // faixa de quatro com imagem
$maisNoticias = array_slice($latest, 8);       // lista compacta
?>

<?php if ($featured === null): ?>

    <section class="empty-state">
        <p class="kicker kicker--muted">Edição de hoje</p>
        <h1 class="empty-state__title">Ainda não há notícias publicadas</h1>
        <p class="empty-state__text">Volte em breve para ficar a par das últimas novidades.</p>
    </section>

<?php else: ?>

    <!-- Manchete e destaques -->
    <section class="front<?= empty($destaques) ? ' front--solo' : '' ?>" aria-labelledby="destaque-titulo">
        <div class="row g-0">

            <div class="<?= empty($destaques) ? 'col-12' : 'col-lg-8' ?> front__lead-col">
                <article class="lead-story<?= empty($destaques) ? ' lead-story--wide' : '' ?>">

                    <a href="<?= article_url($featured->getId()) ?>" class="lead-story__media ratio ratio-3x2" tabindex="-1" aria-hidden="true">
                        <?= article_image($featured) ?>
                    </a>

                    <div class="lead-story__body">
                        <a href="<?= category_url($featured->getCategoryId()) ?>" class="kicker">
                            <?= e(category_name($categories ?? [], $featured->getCategoryId())) ?>
                        </a>

                        <h1 class="lead-story__title" id="destaque-titulo">
                            <a href="<?= article_url($featured->getId()) ?>"><?= e($featured->getTitle()) ?></a>
                        </h1>

                        <p class="lead-story__dek"><?= e($featured->getSummary()) ?></p>

                        <?php if ($featured->getPublishedAt()): ?>
                            <time class="story__meta"
                                  datetime="<?= e(date('c', strtotime($featured->getPublishedAt()))) ?>">
                                <?= e(format_date($featured->getPublishedAt())) ?>
                            </time>
                        <?php endif; ?>
                    </div>

                </article>
            </div>

            <?php if (!empty($destaques)): ?>
                <div class="col-lg-4 front__side-col">
                    <h2 class="rail-title">Em destaque</h2>

                    <ul class="rail">
                        <?php foreach ($destaques as $indice => $article): ?>
                            <li class="rail__item">
                                <article class="rail__story">
                                    <?php if ($indice === 0): ?>
                                        <a href="<?= article_url($article->getId()) ?>" class="rail__media ratio ratio-3x2" tabindex="-1" aria-hidden="true">
                                            <?= article_image($article) ?>
                                        </a>
                                    <?php endif; ?>

                                    <a href="<?= category_url($article->getCategoryId()) ?>" class="kicker">
                                        <?= e(category_name($categories ?? [], $article->getCategoryId())) ?>
                                    </a>

                                    <h3 class="rail__title">
                                        <a href="<?= article_url($article->getId()) ?>"><?= e($article->getTitle()) ?></a>
                                    </h3>

                                    <?php if ($indice === 0): ?>
                                        <p class="rail__dek"><?= e(excerpt($article->getSummary(), 110)) ?></p>
                                    <?php endif; ?>
                                </article>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

        </div>
    </section>

    <!-- Últimas notícias -->
    <?php if (!empty($faixa)): ?>
        <section class="section-block" aria-labelledby="ultimas-titulo">
            <header class="section-head">
                <h2 class="section-head__title" id="ultimas-titulo">Últimas notícias</h2>
                <a href="<?= url('noticias') ?>" class="section-head__more">Ver todas <span aria-hidden="true">&rarr;</span></a>
            </header>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 story-grid story-grid--compact">
                <?php foreach ($faixa as $article): ?>
                    <?php include __DIR__ . '/../partials/article-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Mais notícias (lista compacta, sem imagens) -->
    <?php if (!empty($maisNoticias)): ?>
        <section class="section-block" aria-labelledby="mais-titulo">
            <header class="section-head">
                <h2 class="section-head__title" id="mais-titulo">Mais notícias</h2>
            </header>

            <ol class="briefs">
                <?php foreach ($maisNoticias as $article): ?>
                    <li class="briefs__item">
                        <?php if ($article->getPublishedAt()): ?>
                            <time class="briefs__date" datetime="<?= e(date('c', strtotime($article->getPublishedAt()))) ?>">
                                <?= e(format_date($article->getPublishedAt())) ?>
                            </time>
                        <?php endif; ?>
                        <div>
                            <a href="<?= category_url($article->getCategoryId()) ?>" class="kicker">
                                <?= e(category_name($categories ?? [], $article->getCategoryId())) ?>
                            </a>
                            <h3 class="briefs__title">
                                <a href="<?= article_url($article->getId()) ?>"><?= e($article->getTitle()) ?></a>
                            </h3>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>
    <?php endif; ?>

    <p class="section-cta">
        <a href="<?= url('noticias') ?>" class="btn-editorial">Ver todas as notícias</a>
    </p>

<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
