<?php

class AuthController extends Controller
{
    /**
     * Apresenta o formulário de login.
     */
    public function showLogin(): void
    {
        $this->startSession();

        if (isset($_SESSION['user_id'])) {
            $this->redirectByRole();
            return;
        }

        $this->view('auth/login');
    }

    /**
     * Processa o login.
     */
    public function login(): void
    {
        $this->startSession();

        // Só se aceitam textos: email[]=... ou password[]=... contam como campos vazios
        $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

        if (!$this->isValidCsrf()) {
            $this->view('auth/login', [
                'email' => $email,
                'error' => 'O pedido expirou ou é inválido. Tenta novamente.'
            ]);
            return;
        }

        if ($email === '' || $password === '') {
            $this->view('auth/login', [
                'email' => $email,
                'error' => 'Preenche todos os campos.'
            ]);
            return;
        }

        try {
            $connection = Database::connect();

            $sql = "SELECT id, name, email, password, role
                    FROM users
                    WHERE email = ?
                    LIMIT 1";

            $stmt = $connection->prepare($sql);
            $stmt->bind_param('s', $email);
            $stmt->execute();

            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            $stmt->close();

            if (
                !$user ||
                !password_verify($password, $user['password'])
            ) {
                $this->view('auth/login', [
                    'email' => $email,
                    'error' => 'Email ou palavra-passe incorretos.'
                ]);
                return;
            }

            // Renovar o identificador da sessão (só é possível com sessão ativa).
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_regenerate_id(true);
            }

            // Novo token CSRF para a sessão autenticada (o da página de login deixa de valer)
            unset($_SESSION['csrf_token']);

            // Guardar os dados do utilizador.
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];

            // Encaminhar conforme o perfil.
            $this->redirectByRole();

        } catch (Throwable $e) {
            error_log($e->getMessage());

            $this->view('auth/login', [
                'error' => 'Ocorreu um erro ao iniciar sessão.'
            ]);
        }
    }

    /**
     * Encaminha o utilizador conforme o seu perfil.
     */
    private function redirectByRole(): void
    {
        $role = $_SESSION['user_role'] ?? '';

        if ($role === 'admin') {
            $this->redirect('/admin');
        }

        if ($role === 'journalist') {
            $this->redirect('/jornalista');
        }

        // Perfil desconhecido: terminar a sessão.
        $this->destroySession();

        $this->redirect('/login');
    }

    /**
     * Termina a sessão.
     */
    public function logout(): void
    {
        $this->startSession();

        // Sem token válido (ex.: pedido forjado noutro site) a sessão não é terminada:
        // volta-se à área do utilizador (ou ao login, se não houver sessão)
        if (!$this->isValidCsrf()) {
            if (isset($_SESSION['user_id'])) {
                $this->redirectByRole();
            }

            $this->redirect('/login');
        }

        $this->destroySession();

        $this->redirect('/login');
    }

    /**
     * Apaga os dados da sessão, o cookie de sessão e a própria sessão.
     */
    private function destroySession(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite']
            ]);
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}
