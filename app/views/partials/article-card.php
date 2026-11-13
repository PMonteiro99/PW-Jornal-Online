<?php
/*
 * Notícia em formato de bloco (imagem 3:2, secção, título, entrada e data),
 * dentro de uma grelha ".row".
 * Variáveis: $article (objeto Article) e $categories (array de objetos Category).
 */
$ligacao = article_url($article->getId());
$nomeCategoria = category_name($categories ?? [], $article->getCategoryId());
$data = $article->getPublishedAt();
?>
<div class="col">
    <article class="story">

        <a href="<?= $ligacao ?>" class="story__media ratio ratio-3x2" tabindex="-1" aria-hidden="true">
            <?= article_image($article) ?>
        </a>

        <a href="<?= category_url($article->getCategoryId()) ?>" class="kicker"><?= e($nomeCategoria) ?></a>

        <h3 class="story__title">
            <a href="<?= $ligacao ?>"><?= e($article->getTitle()) ?></a>
        </h3>

        <p class="story__dek"><?= e(excerpt($article->getSummary())) ?></p>

        <?php if ($data): ?>
            <time class="story__meta" datetime="<?= e(date('c', strtotime($data))) ?>">
                <?= e(format_date($data)) ?>
            </time>
        <?php endif; ?>

    </article>
</div>
