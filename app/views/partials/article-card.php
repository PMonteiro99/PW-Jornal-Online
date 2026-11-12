<?php
/*
 * Cartão de uma notícia (Bootstrap), dentro de uma grelha ".row".
 * Variáveis: $article (objeto Article) e $categories (array de objetos Category).
 */
$ligacao = article_url($article->getId());
$nomeCategoria = category_name($categories ?? [], $article->getCategoryId());
$data = $article->getPublishedAt();
?>
<div class="col">
    <article class="card h-100 shadow-sm card-hover">

        <a href="<?= $ligacao ?>" class="ratio ratio-16x9 d-block" tabindex="-1" aria-hidden="true">
            <?= article_image($article, 'card-img-top') ?>
        </a>

        <div class="card-body d-flex flex-column">

            <div>
                <a href="<?= category_url($article->getCategoryId()) ?>"
                   class="badge text-bg-danger text-uppercase text-decoration-none mb-2"><?= e($nomeCategoria) ?></a>
            </div>

            <h3 class="card-title h5">
                <a href="<?= $ligacao ?>" class="text-reset text-decoration-none"><?= e($article->getTitle()) ?></a>
            </h3>

            <p class="card-text text-body-secondary flex-grow-1"><?= e(excerpt($article->getSummary())) ?></p>

            <?php if ($data): ?>
                <time class="small text-body-secondary" datetime="<?= e(date('c', strtotime($data))) ?>">
                    <?= e(format_date($data)) ?>
                </time>
            <?php endif; ?>

        </div>

    </article>
</div>