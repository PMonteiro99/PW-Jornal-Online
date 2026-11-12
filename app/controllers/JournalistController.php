<?php

require_once __DIR__ . '/../models/ArticleManager.php';
require_once __DIR__ . '/../models/ArticleValidator.php';
require_once __DIR__ . '/../models/CategoryManager.php';

class JournalistController extends Controller
{
    // Tamanho máximo do resumo e do resumo gerado automaticamente a partir do conteúdo.
    private const SUMMARY_MAX = 500;
    private const SUMMARY_AUTO = 200;

    /**
     * Apresenta o painel do jornalista.
     */
    public function dashboard(): void
    {
        // Apenas jornalistas podem aceder
        $this->requireRole('journalist');

        $articleCount = null;

        try {
            $articleCount = count((new ArticleManager())->filterByAuthor($this->authorId()));
        } catch (Throwable $e) {
            error_log($e->getMessage());
        }

        // Carregar o dashboard
        $this->view('journalist/dashboard', [
            'articleCount' => $articleCount
        ]);
    }

    /**
     * Lista as notícias do jornalista autenticado (GET /jornalista/noticias).
     */
    public function articles(): void
    {
        $this->requireRole('journalist');

        $articles = [];
        $categories = [];
        $loadError = false;

        try {
            // O autor vem sempre da sessão, nunca do pedido.
            $articles = (new ArticleManager())->filterByAuthor($this->authorId());
            $categories = (new CategoryManager())->getAllCategories();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $loadError = true;
        }

        $this->view('journalist/articles/index', [
            'articles' => $articles,
            'categories' => $categories,
            'loadError' => $loadError,
            'flash' => $this->takeFlash(),
            'csrfToken' => $this->csrfToken()
        ]);
    }

    /**
     * Mostra o formulário de criação (GET /jornalista/noticias/criar).
     */
    public function create(): void
    {
        $this->requireRole('journalist');

        $this->showForm(null);
    }

    /**
     * Guarda uma nova notícia (POST /jornalista/noticias/criar).
     */
    public function store(): void
    {
        $this->requireRole('journalist');

        $data = $this->readFormData();

        if (!$this->isValidCsrf()) {
            $this->showForm(null, $data, [], 'O pedido expirou ou é inválido. Tenta novamente.');
            return;
        }

        try {
            $errors = $this->validate($data);

            if (!empty($errors)) {
                $this->showForm(null, $data, $errors);
                return;
            }

            // A notícia fica publicada de imediato; o autor é sempre o utilizador autenticado.
            $article = (new ArticleManager())->createArticle(
                $data['title'],
                $this->summaryFor($data),
                $data['content'],
                null,
                (int) $data['category'],
                $this->authorId(),
                date('Y-m-d H:i:s')
            );
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->showForm(null, $data, [], 'Ocorreu um erro ao criar a notícia.');
            return;
        }

        $this->flash('success', 'A notícia «' . $article->getTitle() . '» foi criada com sucesso.');
        $this->redirect('/jornalista/noticias');
    }

    /**
     * Mostra o formulário de edição (GET /jornalista/noticias/editar?id=N).
     */
    public function edit(): void
    {
        $this->requireRole('journalist');

        $id = $this->readId($_GET['id'] ?? null);

        if ($id === null) {
            $this->flash('error', 'Identificador de notícia inválido.');
            $this->redirect('/jornalista/noticias');
        }

        try {
            // Só encontra a notícia se pertencer ao jornalista autenticado.
            $article = (new ArticleManager())->getArticleByIdForAuthor($id, $this->authorId());
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->flash('error', 'Não foi possível carregar a notícia.');
            $this->redirect('/jornalista/noticias');
        }

        if ($article === null) {
            $this->flash('error', 'A notícia não existe ou não te pertence.');
            $this->redirect('/jornalista/noticias');
        }

        $this->showForm($article->getId(), [
            'title' => $article->getTitle(),
            'summary' => $article->getSummary(),
            'content' => $article->getContent(),
            'category' => (string) $article->getCategoryId()
        ]);
    }

    /**
     * Atualiza uma notícia própria (POST /jornalista/noticias/editar).
     */
    public function update(): void
    {
        $this->requireRole('journalist');

        $id = $this->readId($_POST['id'] ?? null);

        if ($id === null) {
            $this->flash('error', 'Identificador de notícia inválido.');
            $this->redirect('/jornalista/noticias');
        }

        $data = $this->readFormData();

        if (!$this->isValidCsrf()) {
            $this->showForm($id, $data, [], 'O pedido expirou ou é inválido. Tenta novamente.');
            return;
        }

        try {
            $articleManager = new ArticleManager();

            // Verificar a propriedade antes de validar ou mostrar o formulário de novo.
            if ($articleManager->getArticleByIdForAuthor($id, $this->authorId()) === null) {
                $this->flash('error', 'A notícia não existe ou não te pertence.');
                $this->redirect('/jornalista/noticias');
            }

            $errors = $this->validate($data);

            if (!empty($errors)) {
                $this->showForm($id, $data, $errors);
                return;
            }

            // A consulta inclui "AND author_id = ?": nunca altera notícias de outro autor.
            $updated = $articleManager->updateArticleForAuthor(
                $id,
                $this->authorId(),
                $data['title'],
                $this->summaryFor($data),
                $data['content'],
                (int) $data['category']
            );
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->showForm($id, $data, [], 'Ocorreu um erro ao guardar a notícia.');
            return;
        }

        if ($updated) {
            $this->flash('success', 'A notícia «' . $data['title'] . '» foi atualizada.');
        } else {
            $this->flash('error', 'A notícia não existe ou não te pertence.');
        }

        $this->redirect('/jornalista/noticias');
    }

    /**
     * Elimina uma notícia própria (apenas POST, com token CSRF).
     */
    public function delete(): void
    {
        $this->requireRole('journalist');

        if (!$this->isValidCsrf()) {
            $this->flash('error', 'O pedido expirou ou é inválido. Tenta novamente.');
            $this->redirect('/jornalista/noticias');
        }

        $id = $this->readId($_POST['id'] ?? null);

        if ($id === null) {
            $this->flash('error', 'Identificador de notícia inválido.');
            $this->redirect('/jornalista/noticias');
        }

        try {
            $articleManager = new ArticleManager();
            $article = $articleManager->getArticleByIdForAuthor($id, $this->authorId());

            if ($article === null) {
                $this->flash('error', 'A notícia não existe ou não te pertence.');
            } elseif ($articleManager->deleteArticleForAuthor($id, $this->authorId())) {
                $this->flash('success', 'A notícia «' . $article->getTitle() . '» foi eliminada.');
            } else {
                $this->flash('error', 'Não foi possível eliminar a notícia.');
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->flash('error', 'Ocorreu um erro ao eliminar a notícia.');
        }

        $this->redirect('/jornalista/noticias');
    }

    /**
     * ID do jornalista autenticado (lido sempre da sessão).
     */
    private function authorId(): int
    {
        return (int) $_SESSION['user_id'];
    }

    /**
     * Lê os campos do formulário (o autor nunca é lido do formulário).
     */
    private function readFormData(): array
    {
        $read = fn (string $field): string => is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';

        return [
            'title' => $read('title'),
            'summary' => $read('summary'),
            'content' => $read('content'),
            'category' => $read('category')
        ];
    }

    /**
     * Valida os dados do formulário. Devolve os erros no formato [campo => mensagem].
     */
    private function validate(array $data): array
    {
        // Reutilizar o validador de notícias. O resumo é opcional no formulário
        // (é gerado a partir do conteúdo) e o autor vem da sessão.
        $errors = (new ArticleValidator())->validate([
            'title' => $data['title'],
            'summary' => $this->summaryFor($data),
            'content' => $data['content'],
            'category' => $data['category'],
            'author' => (string) $this->authorId()
        ]);

        unset($errors['summary'], $errors['author']);

        if (mb_strlen($data['summary']) > self::SUMMARY_MAX) {
            $errors['summary'] = 'O resumo não pode ultrapassar ' . self::SUMMARY_MAX . ' caracteres.';
        }

        if (!isset($errors['category'])) {
            $categoryId = $this->readId($data['category']);

            if ($categoryId === null || (new CategoryManager())->getCategoryById($categoryId) === null) {
                $errors['category'] = 'Escolhe uma categoria válida.';
            }
        }

        return $errors;
    }

    /**
     * Resumo a guardar: o indicado no formulário ou, se estiver vazio, o início do conteúdo.
     */
    private function summaryFor(array $data): string
    {
        if ($data['summary'] !== '') {
            return $data['summary'];
        }

        $text = trim(preg_replace('/\s+/u', ' ', $data['content']) ?? '');

        if (mb_strlen($text) <= self::SUMMARY_AUTO) {
            return $text;
        }

        return rtrim(mb_substr($text, 0, self::SUMMARY_AUTO)) . '…';
    }

    /**
     * Apresenta o formulário de criação ($id = null) ou de edição.
     */
    private function showForm(?int $id, array $old = [], array $errors = [], ?string $error = null): void
    {
        $categories = [];

        try {
            $categories = (new CategoryManager())->getAllCategories();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = $error ?? 'Não foi possível carregar as categorias.';
        }

        $this->view('journalist/articles/form', [
            'articleId' => $id,
            'old' => $old,
            'errors' => $errors,
            'error' => $error,
            'categories' => $categories,
            'csrfToken' => $this->csrfToken()
        ]);
    }
}
