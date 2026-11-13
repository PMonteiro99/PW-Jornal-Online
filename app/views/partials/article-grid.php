<?php
/*
 * Grelha responsiva de notícias (1, 2 ou 3 colunas).
 * Variáveis: $articles (array de objetos Article) e $categories (array de objetos Category).
 */
?>
<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 story-grid story-grid--compact">
    <?php foreach ($articles as $article): ?>
        <?php include __DIR__ . '/article-card.php'; ?>
    <?php endforeach; ?>
</div>
