<?php
/*
 * Grelha responsiva de cartões de notícias.
 * Variáveis: $articles (array de objetos Article) e $categories (array de objetos Category).
 */
?>
<div class="news-grid">
    <?php foreach ($articles as $article): ?>
        <?php include __DIR__ . '/article-card.php'; ?>
    <?php endforeach; ?>
</div>