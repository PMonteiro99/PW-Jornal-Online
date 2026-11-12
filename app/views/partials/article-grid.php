<?php
/*
 * Grelha responsiva de cartões de notícias (Bootstrap: 1, 2 ou 3 colunas).
 * Variáveis: $articles (array de objetos Article) e $categories (array de objetos Category).
 */
?>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    <?php foreach ($articles as $article): ?>
        <?php include __DIR__ . '/article-card.php'; ?>
    <?php endforeach; ?>
</div>