<?php

// Nunca mostrar erros do PHP a quem visita (revelam caminhos internos do servidor).
// Continuam a ser registados no log do servidor (na consola, com "php -S").
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Iniciar a sessão uma única vez por pedido, antes de qualquer output.
// Nenhum ficheiro incluído pode ter espaços, linhas em branco ou BOM antes de <?php.
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
    ]);

    session_start();
}
// Carregar a ligação à base de dados
require_once __DIR__ . '/../config/database.php';

// Carregar o núcleo MVC
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Router.php';

// Carregar controladores
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AdminJournalistController.php';
require_once __DIR__ . '/../app/controllers/JournalistController.php';
require_once __DIR__ . '/../app/controllers/PublicController.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/ArticleController.php';
require_once __DIR__ . '/../app/controllers/CategoryController.php';
require_once __DIR__ . '/../app/controllers/AboutController.php';

// Criar o Router
$router = new Router();

// Rotas públicas (leitores)
$router->get('/', [HomeController::class, 'index']);
$router->get('/noticias', [ArticleController::class, 'index']);
$router->get('/noticias/ver', [ArticleController::class, 'show']);
$router->get('/categorias', [CategoryController::class, 'index']);
$router->get('/categorias/ver', [CategoryController::class, 'show']);
$router->get('/sobre', [AboutController::class, 'index']);

// Rotas de autenticação
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

// Rotas de administração
$router->get('/admin', [AdminController::class, 'dashboard']);
$router->get('/admin/noticias', [AdminController::class, 'articles']);
$router->get('/admin/noticias/ver', [AdminController::class, 'showArticle']);
$router->post('/admin/noticias/eliminar', [AdminController::class, 'deleteArticle']);
$router->get('/admin/noticias/pendentes', [AdminController::class, 'pendingArticles']);
$router->post('/admin/noticias/aprovar', [AdminController::class, 'approveArticle']);
$router->post('/admin/noticias/rejeitar', [AdminController::class, 'rejectArticle']);
$router->get('/admin/jornalistas', [AdminJournalistController::class, 'index']);
$router->get('/admin/jornalistas/criar', [AdminJournalistController::class, 'create']);
$router->post('/admin/jornalistas/criar', [AdminJournalistController::class, 'store']);
$router->get('/admin/jornalistas/ver', [AdminJournalistController::class, 'show']);
$router->post('/admin/jornalistas/eliminar', [AdminJournalistController::class, 'delete']);

// Rotas dos jornalistas
$router->get('/jornalista', [JournalistController::class, 'dashboard']);
$router->get('/jornalista/noticias', [JournalistController::class, 'articles']);
$router->get('/jornalista/noticias/criar', [JournalistController::class, 'create']);
$router->post('/jornalista/noticias/criar', [JournalistController::class, 'store']);
$router->get('/jornalista/noticias/editar', [JournalistController::class, 'edit']);
$router->post('/jornalista/noticias/editar', [JournalistController::class, 'update']);
$router->post('/jornalista/noticias/eliminar', [JournalistController::class, 'delete']);

// Executar o Router
$router->dispatch();