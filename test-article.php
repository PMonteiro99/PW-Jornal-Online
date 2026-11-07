
<?php

require_once __DIR__ . '/app/models/ArticleManager.php';

try {
    $manager = new ArticleManager();

    // Filtrar artigos do Administrador Teste (ID 1)
    $articles = $manager->filterByAuthor(1);

    echo "<h2>Artigos do Administrador Teste</h2>";

    if (empty($articles)) {
        echo "Nenhum artigo encontrado.";
    } else {
        foreach ($articles as $article) {
            echo "<p>";
            echo "ID: " . $article->getId() . "<br>";
            echo "Título: " . htmlspecialchars($article->getTitle());
            echo "</p><hr>";
        }
    }

} catch (Throwable $e) {
    echo "Erro: " . htmlspecialchars($e->getMessage());
}
