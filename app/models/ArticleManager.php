<?php

require_once __DIR__ . '/Article.php';

class ArticleManager
{
    private array $articles = [];

    private int $nextId = 1;

    // CREATE - Criar uma notícia
    public function createArticle(
        string $title,
        string $summary,
        string $content,
        ?string $image,
        string $category,
        string $author,
        ?string $publishedAt
    ): Article {

        $article = new Article(
            $this->nextId,
            $title,
            $summary,
            $content,
            $image,
            $category,
            $author,
            $publishedAt
        );

        $this->articles[$this->nextId] = $article;

        $this->nextId++;

        return $article;
    }

    // READ - Consultar todas as notícias
    public function getAllArticles(): array
    {
        return array_values($this->articles);
    }

    // READ - Consultar uma notícia pelo ID
    public function getArticleById(int $id): ?Article
    {
        return $this->articles[$id] ?? null;
    }

    // UPDATE - Atualizar uma notícia
    public function updateArticle(
        int $id,
        string $title,
        string $summary,
        string $content,
        ?string $image,
        string $category,
        string $author,
        ?string $publishedAt
    ): bool {

        $article = $this->getArticleById($id);

        if ($article === null) {
            return false;
        }

        $article->setTitle($title);
        $article->setSummary($summary);
        $article->setContent($content);
        $article->setImage($image);
        $article->setCategory($category);
        $article->setAuthor($author);
        $article->setPublishedAt($publishedAt);

        return true;
    }

    // DELETE - Eliminar uma notícia
    public function deleteArticle(int $id): bool
    {
        if (!isset($this->articles[$id])) {
            return false;
        }

        unset($this->articles[$id]);

        return true;
    }

    // SEARCH - Pesquisar notícias
    public function searchArticles(string $search): array
    {
        $results = [];

        foreach ($this->articles as $article) {

            if (
                stripos($article->getTitle(), $search) !== false ||
                stripos($article->getContent(), $search) !== false
            ) {
                $results[] = $article;
            }
        }

        return $results;
    }

    // FILTER - Filtrar notícias por categoria
    public function filterByCategory(string $category): array
    {
        $results = [];

        foreach ($this->articles as $article) {

            if (
                strcasecmp($article->getCategory(), $category) === 0
            ) {
                $results[] = $article;
            }
        }

        return $results;
    }

    // FILTER - Filtrar notícias por autor
    public function filterByAuthor(string $author): array
    {
        $results = [];

        foreach ($this->articles as $article) {

            if (
                strcasecmp($article->getAuthor(), $author) === 0
            ) {
                $results[] = $article;
            }
        }

        return $results;
    }
}
