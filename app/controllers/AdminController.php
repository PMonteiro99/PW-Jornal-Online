<?php

require_once __DIR__ . '/../models/ArticleManager.php';
require_once __DIR__ . '/../models/CategoryManager.php';
require_once __DIR__ . '/../models/UserManager.php';
require_once __DIR__ . '/../../core/ImageUploader.php';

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
                'pending' => $articleManager->countByStatus(Article::STATUS_PENDING),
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
        $pendingCount = 0;
        $loadError = false;

        try {
            $articleManager = new ArticleManager();
            $articles = $articleManager->getAllArticles();
            $pendingCount = $articleManager->countByStatus(Article::STATUS_PENDING);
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
            'pendingCount' => $pendingCount,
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
            'flash' => $this->takeFlash(),
            'csrfToken' => $this->csrfToken()
        ]);
    }

    /**
     * Lista as notícias que aguardam aprovação (GET /admin/noticias/pendentes).
     */
    public function pendingArticles(): void
    {
        $this->requireRole('admin');

        $articles = [];
        $categories = [];
        $authors = [];
        $loadError = false;

        try {
            $articles = (new ArticleManager())->getArticlesByStatus(Article::STATUS_PENDING);
            $categories = (new CategoryManager())->getAllCategories();
            $authors = (new UserManager())->getUserNames();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $loadError = true;
        }

        $this->view('admin/articles/pending', [
            'articles' => $articles,
            'categories' => $categories,
            'authors' => $authors,
            'loadError' => $loadError,
            'flash' => $this->takeFlash(),
            'csrfToken' => $this->csrfToken()
        ]);
    }

    /**
     * Aprova uma notícia pendente: fica publicada com a data atual (apenas POST, com token CSRF).
     */
    public function approveArticle(): void
    {
        $this->requireRole('admin');

        $id = $this->readModerationRequest();

        try {
            $articleManager = new ArticleManager();
            $article = $articleManager->getArticleById($id);

            if ($article === null) {
                $this->flash('error', 'A notícia já não existe.');
            } elseif ($articleManager->approveArticle($id, date('Y-m-d H:i:s'))) {
                $this->flash('success', 'A notícia «' . $article->getTitle() . '» foi aprovada e está publicada.');
            } else {
                $this->flash('error', 'Só é possível aprovar notícias pendentes.');
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->flash('error', 'Ocorreu um erro ao aprovar a notícia.');
        }

        $this->redirect('/admin/noticias/pendentes');
    }

    /**
     * Rejeita uma notícia pendente: não fica pública (apenas POST, com token CSRF).
     */
    public function rejectArticle(): void
    {
        $this->requireRole('admin');

        $id = $this->readModerationRequest();

        try {
            $articleManager = new ArticleManager();
            $article = $articleManager->getArticleById($id);

            if ($article === null) {
                $this->flash('error', 'A notícia já não existe.');
            } elseif ($articleManager->rejectArticle($id)) {
                $this->flash('success', 'A notícia «' . $article->getTitle() . '» foi rejeitada. O autor pode revê-la e submetê-la de novo.');
            } else {
                $this->flash('error', 'Só é possível rejeitar notícias pendentes.');
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->flash('error', 'Ocorreu um erro ao rejeitar a notícia.');
        }

        $this->redirect('/admin/noticias/pendentes');
    }

    /**
     * Valida o token CSRF e o ID de um pedido de aprovação/rejeição.
     * Em caso de erro, regista a mensagem e volta à lista de pendentes.
     */
    private function readModerationRequest(): int
    {
        if (!$this->isValidCsrf()) {
            $this->flash('error', 'O pedido expirou ou é inválido. Tenta novamente.');
            $this->redirect('/admin/noticias/pendentes');
        }

        $id = $this->readId($_POST['id'] ?? null);

        if ($id === null) {
            $this->flash('error', 'Identificador de notícia inválido.');
            $this->redirect('/admin/noticias/pendentes');
        }

        return $id;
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
                ImageUploader::deleteIfUnused($article->getImage(), $articleManager);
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
}
