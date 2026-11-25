<?php

require_once __DIR__ . '/../models/ArticleManager.php';
require_once __DIR__ . '/../models/ArticleValidator.php';
require_once __DIR__ . '/../models/CategoryManager.php';
require_once __DIR__ . '/../../core/ImageUploader.php';

class JournalistController extends Controller
{
    // Tamanho máximo do resumo e do resumo gerado automaticamente a partir do conteúdo.
    private const SUMMARY_MAX = 500;
    private const SUMMARY_AUTO = 200;

    // Mensagem para quando o jornalista tenta alterar uma notícia já publicada.
    private const PUBLISHED_LOCKED = 'As notícias publicadas já não podem ser alteradas. Contacta um administrador se for necessária uma correção.';

    /**
     * Apresenta o painel do jornalista.
     */
    public function dashboard(): void
    {
        // Apenas jornalistas podem aceder
        $this->requireRole('journalist');

        // Número de notícias do jornalista por estado (null se a base de dados falhar)
        $statusCounts = null;

        try {
            $statusCounts = [
                Article::STATUS_PENDING => 0,
                Article::STATUS_PUBLISHED => 0,
                Article::STATUS_REJECTED => 0
            ];

            foreach ((new ArticleManager())->filterByAuthor($this->authorId()) as $article) {
                $statusCounts[$article->getStatus()]++;
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $statusCounts = null;
        }

        // Carregar o dashboard
        $this->view('journalist/dashboard', [
            'statusCounts' => $statusCounts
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

        // Se o ficheiro for maior do que o limite do servidor, o PHP descarta o formulário todo.
        if ($this->postTooLarge()) {
            $this->showForm(null, $data, ['image' => 'A imagem é demasiado grande (máximo 2 MB).']);
            return;
        }

        if (!$this->isValidCsrf()) {
            $this->showForm(null, $data, [], 'O pedido expirou ou é inválido. Tenta novamente.');
            return;
        }

        $imagePath = null;

        try {
            $errors = $this->validate($data);

            if (!empty($errors)) {
                $this->showForm(null, $data, $errors);
                return;
            }

            // Imagem (opcional): só é guardada depois de o texto estar válido.
            // Só os jornalistas chegam aqui (requireRole acima).
            if (ImageUploader::hasFile()) {
                $imagePath = ImageUploader::save();
            }

            // A notícia fica pendente até um administrador a aprovar (só então recebe a data de publicação).
            // O autor é sempre o utilizador autenticado.
            $article = (new ArticleManager())->createArticle(
                $data['title'],
                $this->summaryFor($data),
                $data['content'],
                $imagePath,
                (int) $data['category'],
                $this->authorId(),
                null,
                Article::STATUS_PENDING
            );
        } catch (InvalidArgumentException $e) {
            // Imagem inválida: mostra o motivo no campo da imagem
            $this->showForm(null, $data, ['image' => $e->getMessage()]);
            return;
        } catch (Throwable $e) {
            error_log($e->getMessage());
            ImageUploader::delete($imagePath); // não deixar uma imagem órfã
            $this->showForm(null, $data, [], 'Ocorreu um erro ao criar a notícia.');
            return;
        }

        $this->flash('success', 'A notícia «' . $article->getTitle() . '» foi submetida e aguarda aprovação de um administrador.');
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

        if (!$article->isEditableByAuthor()) {
            $this->flash('error', self::PUBLISHED_LOCKED);
            $this->redirect('/jornalista/noticias');
        }

        $this->showForm($article->getId(), [
            'title' => $article->getTitle(),
            'summary' => $article->getSummary(),
            'content' => $article->getContent(),
            'category' => (string) $article->getCategoryId(),
            'image' => (string) $article->getImage()
        ], [], null, $article->getStatus());
    }

    /**
     * Atualiza uma notícia própria (POST /jornalista/noticias/editar).
     */
        public function update(): void
    {
        $this->requireRole('journalist');

        // Ficheiro maior do que o limite do servidor: o PHP descarta o formulário todo.
        if ($this->postTooLarge()) {
            $this->flash('error', 'A imagem é demasiado grande (máximo 2 MB). A notícia não foi alterada.');
            $this->redirect('/jornalista/noticias');
        }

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

        $imagePath = null;

        try {
            $articleManager = new ArticleManager();

            // Verificar a propriedade e o estado antes de validar ou mostrar o formulário de novo.
            $article = $articleManager->getArticleByIdForAuthor($id, $this->authorId());

            if ($article === null) {
                $this->flash('error', 'A notícia não existe ou não te pertence.');
                $this->redirect('/jornalista/noticias');
            }

            if (!$article->isEditableByAuthor()) {
                $this->flash('error', self::PUBLISHED_LOCKED);
                $this->redirect('/jornalista/noticias');
            }

            // Mostrar a imagem atual no formulário se houver erros
            $data['image'] = (string) $article->getImage();

            $errors = $this->validate($data);

            if (!empty($errors)) {
                $this->showForm($id, $data, $errors, null, $article->getStatus());
                return;
            }

            // Nova imagem (opcional): se não for enviada, a atual mantém-se.
            if (ImageUploader::hasFile()) {
                $imagePath = ImageUploader::save();
            }

            // A consulta inclui "AND author_id = ?" e só altera notícias pendentes ou rejeitadas;
            // a notícia volta a ficar pendente até nova aprovação.
            $result = $articleManager->updateArticleForAuthor(
                $id,
                $this->authorId(),
                $data['title'],
                $this->summaryFor($data),
                $data['content'],
                (int) $data['category'],
                $imagePath
            );
        } catch (InvalidArgumentException $e) {
            $this->showForm($id, $data, ['image' => $e->getMessage()], null, $article->getStatus());
            return;
        } catch (Throwable $e) {
            error_log($e->getMessage());
            ImageUploader::delete($imagePath); // não deixar uma imagem órfã
            $this->showForm($id, $data, [], 'Ocorreu um erro ao guardar a notícia.');
            return;
        }

        $saved = $result === ArticleManager::UPDATE_SAVED;

        // Imagem substituída: apagar a antiga (se já ninguém a usar); se nada foi gravado, apagar a nova.
        if ($imagePath !== null) {
            ImageUploader::deleteIfUnused($saved ? $article->getImage() : $imagePath, $articleManager);
        }

        if ($saved) {
            $this->flash('success', 'A notícia «' . $data['title'] . '» foi atualizada e aguarda aprovação de um administrador.');
        } elseif ($result === ArticleManager::UPDATE_UNCHANGED) {
            $this->flash('success', 'Não foram feitas alterações à notícia «' . $data['title'] . '».');
        } else {
            $this->flash('error', 'Não foi possível guardar: a notícia não existe, não te pertence ou já foi publicada.');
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
            } elseif (!$article->isEditableByAuthor()) {
                // Notícia publicada: não se elimina nada (nem a notícia, nem a imagem)
                $this->flash('error', 'As notícias publicadas só podem ser eliminadas por um administrador.');
            } elseif ($articleManager->deleteArticleForAuthor($id, $this->authorId())) {
                ImageUploader::deleteIfUnused($article->getImage(), $articleManager);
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
     * True se o pedido trazia dados mas o PHP os descartou por ultrapassarem
     * o limite do servidor (post_max_size): acontece com imagens muito grandes.
     */
    private function postTooLarge(): bool
    {
        return empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0;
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
        // O validador usa as chaves "categoryId" e "authorId".
        $errors = (new ArticleValidator())->validate([
            'title' => $data['title'],
            'summary' => $this->summaryFor($data),
            'content' => $data['content'],
            'categoryId' => $data['category'],
            'authorId' => (string) $this->authorId()
        ]);

        // O resumo é opcional e o autor vem da sessão: não são erros do formulário.
        unset($errors['summary'], $errors['authorId']);

        // Associar cada erro ao campo do formulário ("categoryId" corresponde ao campo "category").
        unset($errors['categoryId']);

        if (isset($errors['content'])) {
            $errors['content'] = 'O conteúdo da notícia é obrigatório.';
        }

        if (mb_strlen($data['summary']) > self::SUMMARY_MAX) {
            $errors['summary'] = 'O resumo não pode ultrapassar ' . self::SUMMARY_MAX . ' caracteres.';
        }

        // A categoria tem de ser um ID válido de uma categoria existente.
        $categoryId = $this->readId($data['category']);

        if ($categoryId === null || (new CategoryManager())->getCategoryById($categoryId) === null) {
            $errors['category'] = 'Seleciona uma categoria válida.';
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
    private function showForm(
        ?int $id,
        array $old = [],
        array $errors = [],
        ?string $error = null,
        ?string $status = null
    ): void {
        $categories = [];

        try {
            $categories = (new CategoryManager())->getAllCategories();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = $error ?? 'Não foi possível carregar as categorias.';
        }

        $this->view('journalist/articles/form', [
            'articleId' => $id,
            'status' => $status,
            'old' => $old,
            'errors' => $errors,
            'error' => $error,
            'categories' => $categories,
            'csrfToken' => $this->csrfToken()
        ]);
    }
}
