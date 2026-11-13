<?php
/*
 * Lista de notícias em coluna (texto à esquerda, miniatura à direita),
 * separadas por filetes. Usada nas listagens, pesquisa e categorias.
 * Variáveis: $articles (array de objetos Article) e $categories (array de objetos Category).
 */
?>
<ol class="river">
    <?php foreach ($articles as $article): ?>
        <?php
        $ligacao = article_url($article->getId());
        $data = $article->getPublishedAt();
        ?>
        <li class="river__item">
            <article class="river__story">

                <div class="river__text">
                    <a href="<?= category_url($article->getCategoryId()) ?>" class="kicker">
                        <?= e(category_name($categories ?? [], $article->getCategoryId())) ?>
                    </a>

                    <h2 class="river__title">
                        <a href="<?= $ligacao ?>"><?= e($article->getTitle()) ?></a>
                    </h2>

                    <p class="river__dek"><?= e(excerpt($article->getSummary(), 220)) ?></p>

                    <?php if ($data): ?>
                        <time class="story__meta" datetime="<?= e(date('c', strtotime($data))) ?>">
                            <?= e(format_date($data)) ?>
                        </time>
                    <?php endif; ?>
                </div>

                <a href="<?= $ligacao ?>" class="river__media ratio ratio-3x2" tabindex="-1" aria-hidden="true">
                    <?= article_image($article) ?>
                </a>

            </article>
        </li>
    <?php endforeach; ?>
</ol>
