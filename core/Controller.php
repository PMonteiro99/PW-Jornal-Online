<?php

class Controller
{
    /**
     * Carrega uma view e envia-lhe os dados necessários.
     */
    protected function view(string $view, array $data = []): void
    {
        $file = __DIR__ . '/../app/views/' . $view . '.php';

        if (!file_exists($file)) {
            http_response_code(404);
            exit('Página não encontrada.');
        }

        // Todas as views recebem $csrfToken (login e "Terminar sessão" no cabeçalho do painel precisam dele)
        $data += ['csrfToken' => $this->csrfToken()];

        extract($data, EXTR_SKIP);

        require $file;
    }

    /**
     * Redireciona o utilizador para outra página.
     */
    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * Garante que existe uma sessão iniciada.
     */
    protected function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Devolve o token CSRF da sessão (cria-o na primeira utilização).
     */
    protected function csrfToken(): string
    {
        $this->startSession();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Confirma que o token CSRF enviado no formulário é válido.
     */
    protected function isValidCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? '';

        return is_string($token)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Guarda uma mensagem para mostrar no pedido seguinte.
     */
    protected function flash(string $type, string $message): void
    {
        $this->startSession();

        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    /**
     * Devolve (e apaga) a mensagem guardada com flash().
     */
    protected function takeFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;

        unset($_SESSION['flash']);

        return $flash;
    }

    /**
     * Converte um identificador recebido num inteiro positivo (ou null).
     */
    protected function readId(mixed $value): ?int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1]
        ]);

        return $id === false ? null : $id;
    }

    /**
     * Verifica se o utilizador tem sessão iniciada.
     */
    protected function requireLogin(): void
    {
        $this->startSession();

        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
    }

    /**
     * Verifica se o utilizador tem uma das permissões indicadas.
     */
    protected function requireRole(string ...$roles): void
    {
        $this->requireLogin();

        if (!in_array($_SESSION['user_role'] ?? '', $roles, true)) {
            http_response_code(403);
            exit('Não tens autorização para aceder a esta página.');
        }
    }
}