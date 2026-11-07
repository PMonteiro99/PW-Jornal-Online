<?php

require_once __DIR__ . '/../models/ArticleManager.php';
require_once __DIR__ . '/../models/CategoryManager.php';
require_once __DIR__ . '/../models/UserManager.php';

class AdminController extends Controller
{
    public function dashboard(): void
    {
        // Apenas administradores podem aceder.
        $this->requireRole('admin');

        $stats = null;
        $latest = [];
        $categories = [];
        $authors = [];

        try {
            $articleManager = new ArticleManager();
            $categoryManager = new CategoryManager();
            $userManager = new UserManager();

            $stats = [
                'articles' => $articleManager->countArticles(),
                'journalists' => $userManager->countByRole('journalist'),
                'categories' => $categoryManager->countCategories()
            ];

            $latest = array_slice($articleManager->getAllArticles(), 0, 5);
            $categories = $categoryManager->getAllCategories();
            $authors = $userManager->getUserNames();
        } catch (Throwable $e) {
            error_log($e->getMessage());
        }

        // Carregar o dashboard administrativo.
        $this->view('admin/dashboard', [
            'stats' => $stats,
            'latest' => $latest,
            'categories' => $categories,
            'authors' => $authors
        ]);
    }

    /**
     * Lista todas as notícias.
     */
    public function articles(): void
    {
        $this->requireRole('admin');

        $articles = [];
        $categories = [];
        $authors = [];
        $loadError = false;

        try {
            $articles = (new ArticleManager())->getAllArticles();
            $categories = (new CategoryManager())->getAllCategories();
            $authors = (new UserManager())->getUserNames();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $loadError = true;
        }

        $this->view('admin/articles/index', [
            'articles' => $articles,
            'categories' => $categories,
            'authors' => $authors,
            'loadError' => $loadError,
            'flash' => $this->takeFlash(),
            'csrfToken' => $this->csrfToken()
        ]);
    }

    /**
     * Mostra uma notícia (GET /admin/noticias/ver?id=N).
     */
    public function showArticle(): void
    {
        $this->requireRole('admin');

        $id = $this->readId($_GET['id'] ?? null);

        if ($id === null) {
            $this->flash('error', 'Identificador de notícia inválido.');
            $this->redirect('/admin/noticias');
        }

        try {
            $article = (new ArticleManager())->getArticleById($id);

            if ($article === null) {
                $this->flash('error', 'A notícia pedida não existe.');
                $this->redirect('/admin/noticias');
            }

            $categories = (new CategoryManager())->getAllCategories();
            $authors = (new UserManager())->getUserNames();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->flash('error', 'Não foi possível carregar a notícia.');
            $this->redirect('/admin/noticias');
        }

        $this->view('admin/articles/show', [
            'article' => $article,
            'categories' => $categories,
            'authors' => $authors,
            'csrfToken' => $this->csrfToken()
        ]);
    }

    /**
     * Elimina uma notícia (apenas POST, com token CSRF).
     */
    public function deleteArticle(): void
    {
        $this->requireRole('admin');

        if (!$this->isValidCsrf()) {
            $this->flash('error', 'O pedido expirou ou é inválido. Tenta novamente.');
            $this->redirect('/admin/noticias');
        }

        $id = $this->readId($_POST['id'] ?? null);

        if ($id === null) {
            $this->flash('error', 'Identificador de notícia inválido.');
            $this->redirect('/admin/noticias');
        }

        try {
            $articleManager = new ArticleManager();
            $article = $articleManager->getArticleById($id);

            if ($article === null) {
                $this->flash('error', 'A notícia já não existe.');
            } elseif ($articleManager->deleteArticle($id)) {
                $this->flash('success', 'A notícia «' . $article->getTitle() . '» foi eliminada.');
            } else {
                $this->flash('error', 'Não foi possível eliminar a notícia.');
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->flash('error', 'Ocorreu um erro ao eliminar a notícia.');
        }

        $this->redirect('/admin/noticias');
    }

    /**
     * Converte o identificador recebido num inteiro positivo (ou null).
     */
    private function readId(mixed $value): ?int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1]
        ]);

        return $id === false ? null : $id;
    }
}
