<?php

require_once __DIR__ . '/PublicController.php';

class CategoryController extends PublicController
{
    /**
     * Todas as categorias, cada uma com a sua descrição.
     */
    public function index(): void
    {
        $this->render('categories/index');
    }

    /**
     * Notícias de uma categoria (/categorias/ver?id=2).
     */
    public function show(): void
    {
        $id = $this->readId($_GET['id'] ?? null);

        $category = null;
        $articles = [];

        if ($id !== null) {
            $category = $this->load(fn() => (new CategoryManager())->getCategoryById($id), null);
        }

        if ($category === null) {
            // Categoria inexistente (ou erro ao carregar): mostra a lista de categorias
            http_response_code($this->loadError ? 503 : 404);
            $this->render('categories/index');

            return;
        }

        $articles = $this->load(fn() => (new ArticleManager())->filterPublishedByCategory($category->getId()));

        $this->render('categories/index', [
            'selectedCategory' => $category,
            'articles' => $articles
        ]);
    }
}