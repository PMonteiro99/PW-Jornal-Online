<?php

require_once __DIR__ . '/PublicController.php';

class HomeController extends PublicController
{
    /**
     * Página inicial: notícia em destaque e últimas notícias.
     */
    public function index(): void
    {
        $articles = $this->load(fn() => (new ArticleManager())->getPublishedArticles());

        $this->render('home/index', [
            'articles' => $articles
        ]);
    }
}