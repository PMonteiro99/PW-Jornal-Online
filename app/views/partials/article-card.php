<?php
/*
 * Cartão de uma notícia (usado nas listas da página inicial, notícias, categorias e pesquisa).
 * Variáveis: $article (objeto Article) e $categories (array de objetos Category).
 */
$ligacao = url('articles/' . $article->getId());
$nomeCategoria = category_name($categories ?? [], $article->getCategoryId());
$data = $article->getPublishedAt();
?>
<article class="news-card">

    <a href="<?= $ligacao ?>" class="news-card__media" tabindex="-1" aria-hidden="true">
        <?= article_image($article, 'news-card__img') ?>
    </a>

    <div class="news-card__body">

        <a href="<?= url('categories/' . $article->getCategoryId()) ?>" class="tag"><?= e($nomeCategoria) ?></a>

        <h3 class="news-card__title">
            <a href="<?= $ligacao ?>"><?= e($article->getTitle()) ?></a>
        </h3>

        <p class="news-card__summary"><?= e(excerpt($article->getSummary())) ?></p>

        <?php if ($data): ?>
            <time class="news-card__meta" datetime="<?= e(date('c', strtotime($data))) ?>">
                <?= e(format_date($data)) ?>
            </time>
        <?php endif; ?>

    </div>

</article>