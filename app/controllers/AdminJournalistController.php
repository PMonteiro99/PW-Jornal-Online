<?php

require_once __DIR__ . '/../models/ArticleManager.php';
require_once __DIR__ . '/../models/CategoryManager.php';
require_once __DIR__ . '/../models/UserManager.php';
require_once __DIR__ . '/../models/UserValidator.php';

class AdminJournalistController extends Controller
{
    /**
     * Lista os jornalistas (GET /admin/jornalistas).
     */
    public function index(): void
    {
        $this->requireRole('admin');

        $journalists = [];
        $articleCounts = [];
        $loadError = false;

        try {
            $journalists = (new UserManager())->getJournalists();

            // Número de notícias de cada autor, no formato [author_id => total]
            $authorIds = array_map(
                fn (Article $article) => $article->getAuthorId(),
                (new ArticleManager())->getAllArticles()
            );
            $articleCounts = array_count_values($authorIds);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $loadError = true;
        }

        $this->view('admin/journalists/index', [
            'journalists' => $journalists,
            'articleCounts' => $articleCounts,
            'loadError' => $loadError,
            'flash' => $this->takeFlash(),
            'csrfToken' => $this->csrfToken()
        ]);
    }

    /**
     * Mostra o formulário de criação (GET /admin/jornalistas/criar).
     */
    public function create(): void
    {
        $this->requireRole('admin');

        $this->showForm();
    }

    /**
     * Guarda um novo jornalista (POST /admin/jornalistas/criar).
     */
    public function store(): void
    {
        $this->requireRole('admin');

        // O perfil nunca é lido do formulário: é sempre 'journalist'.
        // Só se aceitam textos: name[]=... (etc.) conta como campo vazio e é rejeitado pelo validador.
        $read = fn (string $field): string => is_string($_POST[$field] ?? null) ? $_POST[$field] : '';

        $data = [
            'name' => trim($read('name')),
            'email' => trim($read('email')),
            'password' => $read('password')
        ];

        if (!$this->isValidCsrf()) {
            $this->showForm($data, [], 'O pedido expirou ou é inválido. Tenta novamente.');
            return;
        }

        $errors = (new UserValidator())->validate($data);

        try {
            $userManager = new UserManager();

            if (!isset($errors['email']) && $userManager->emailExists($data['email'])) {
                $errors['email'] = 'Já existe uma conta com este email.';
            }

            if (!empty($errors)) {
                $this->showForm($data, $errors);
                return;
            }

            $journalist = $userManager->createJournalist(
                $data['name'],
                $data['email'],
                $data['password']
            );
        } catch (mysqli_sql_exception $e) {
            // 1062 = email duplicado (criado entretanto por outro pedido)
            if ($e->getCode() === 1062) {
                $this->showForm($data, ['email' => 'Já existe uma conta com este email.']);
                return;
            }

            error_log($e->getMessage());
            $this->showForm($data, [], 'Ocorreu um erro ao criar o jornalista.');
            return;
        }

        $this->flash('success', 'O jornalista «' . $journalist->getName() . '» foi criado com sucesso.');
        $this->redirect('/admin/jornalistas');
    }

    /**
     * Mostra um jornalista (GET /admin/jornalistas/ver?id=N).
     */
    public function show(): void
    {
        $this->requireRole('admin');

        $id = $this->readId($_GET['id'] ?? null);

        if ($id === null) {
            $this->flash('error', 'Identificador de jornalista inválido.');
            $this->redirect('/admin/jornalistas');
        }

        try {
            $journalist = (new UserManager())->getJournalistById($id);

            if ($journalist === null) {
                $this->flash('error', 'O jornalista pedido não existe.');
                $this->redirect('/admin/jornalistas');
            }

            $articles = (new ArticleManager())->filterByAuthor($id);
            $categories = (new CategoryManager())->getAllCategories();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->flash('error', 'Não foi possível carregar o jornalista.');
            $this->redirect('/admin/jornalistas');
        }

        $this->view('admin/journalists/show', [
            'journalist' => $journalist,
            'articles' => $articles,
            'categories' => $categories,
            'flash' => $this->takeFlash(),
            'csrfToken' => $this->csrfToken()
        ]);
    }

    /**
     * Elimina um jornalista (apenas POST, com token CSRF).
     */
    public function delete(): void
    {
        $this->requireRole('admin');

        if (!$this->isValidCsrf()) {
            $this->flash('error', 'O pedido expirou ou é inválido. Tenta novamente.');
            $this->redirect('/admin/jornalistas');
        }

        $id = $this->readId($_POST['id'] ?? null);

        if ($id === null) {
            $this->flash('error', 'Identificador de jornalista inválido.');
            $this->redirect('/admin/jornalistas');
        }

        if ($id === (int) $_SESSION['user_id']) {
            $this->flash('error', 'Não podes eliminar a tua própria conta.');
            $this->redirect('/admin/jornalistas');
        }

        try {
            $userManager = new UserManager();

            // Só encontra contas com perfil 'journalist': administradores ficam protegidos.
            $journalist = $userManager->getJournalistById($id);

            if ($journalist === null) {
                $this->flash('error', 'O jornalista não existe ou esta conta não pode ser eliminada.');
                $this->redirect('/admin/jornalistas');
            }

            $totalArticles = count((new ArticleManager())->filterByAuthor($id));

            if ($totalArticles > 0) {
                $this->flash('error', $this->hasArticlesMessage($journalist->getName(), $totalArticles));
                $this->redirect('/admin/jornalistas/ver?id=' . $id);
            }

            if ($userManager->deleteJournalist($id)) {
                $this->flash('success', 'A conta de «' . $journalist->getName() . '» foi eliminada.');
            } else {
                $this->flash('error', 'Não foi possível eliminar o jornalista.');
            }
        } catch (mysqli_sql_exception $e) {
            // 1451 = a chave estrangeira impede a eliminação (notícias associadas entretanto)
            if ($e->getCode() === 1451) {
                $this->flash('error', $this->hasArticlesMessage($journalist->getName(), 1));
            } else {
                error_log($e->getMessage());
                $this->flash('error', 'Ocorreu um erro ao eliminar o jornalista.');
            }
        }

        $this->redirect('/admin/jornalistas');
    }

    /**
     * Apresenta o formulário de criação com os dados e erros indicados.
     */
    private function showForm(array $old = [], array $errors = [], ?string $error = null): void
    {
        $this->view('admin/journalists/create', [
            'old' => $old,
            'errors' => $errors,
            'error' => $error,
            'csrfToken' => $this->csrfToken()
        ]);
    }

    /**
     * Mensagem para quando o jornalista tem notícias associadas.
     */
    private function hasArticlesMessage(string $name, int $total): string
    {
        return 'Não é possível eliminar «' . $name . '» porque tem ' . $total
            . ($total === 1 ? ' notícia associada' : ' notícias associadas')
            . '. Elimina primeiro essas notícias em Gestão de notícias.';
    }
}
