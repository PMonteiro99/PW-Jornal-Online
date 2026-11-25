<?php

require_once __DIR__ . '/PublicController.php';

class ArticleController extends PublicController
{
    /**
     * Lista de notícias. Com ?q=texto mostra os resultados da pesquisa.
     */
    public function index(): void
    {
        // ?q[]=... chega como array: ignorar em vez de provocar um erro
        $query = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']), 0, 100) : '';

        $articles = $this->load(function () use ($query) {
            $manager = new ArticleManager();

            return $query === ''
                ? $manager->getPublishedArticles()
                : $manager->searchPublishedArticles($query);
        });

        $this->render('articles/index', [
            'articles' => $articles,
            'query' => $query
        ]);
    }

    /**
     * Leitura de uma notícia (/noticias/ver?id=3).
     */
    public function show(): void
    {
        $id = $this->readId($_GET['id'] ?? null);

        $article = null;
        $related = [];
        $authors = [];

        if ($id !== null) {
            $article = $this->load(fn() => (new ArticleManager())->getPublishedArticleById($id), null);
        }

        if ($article !== null) {
            // Outras notícias da mesma categoria
            $related = $this->load(function () use ($article) {
                $others = (new ArticleManager())->filterPublishedByCategory($article->getCategoryId());

                return array_values(array_filter(
                    $others,
                    fn($other) => $other->getId() !== $article->getId()
                ));
            });

            $authors = $this->load(fn() => (new UserManager())->getUserNames());
        }

        $this->render('articles/show', [
            'article' => $article,
            'related' => $related,
            'authors' => $authors
        ]);
    }
}