<?php
/*
 * Cabeçalho comum a todas as páginas públicas (abre <html>, <body> e <main>).
 * Usa o Bootstrap 5 (navbar, formulário e dropdown).
 *
 * Variáveis que o Controller pode enviar:
 *   $pageTitle       (string)  título da página
 *   $pageDescription (string)  descrição para motores de busca
 *   $categories      (array)   objetos Category, para o menu
 *   $loadError       (bool)    true se não foi possível carregar os dados
 */
require_once __DIR__ . '/../helpers.php';

$pageTitle = $pageTitle ?? 'Início';
$pageDescription = $pageDescription ?? 'Jornal Online — as notícias mais recentes, organizadas por categoria.';
$categories = $categories ?? [];

// Classes CSS de uma ligação do menu (o Bootstrap usa "active" para a página atual)
function menu_class(bool $ativo): string
{
    return 'nav-link' . ($ativo ? ' active' : '');
}

$emCategorias = is_current('categorias') || is_current('categorias/ver');
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?> | Jornal Online</title>
    <meta name="description" content="<?= e($pageDescription) ?>">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">

    <!-- Ajustes do site público (cores e tipos de letra do jornal) -->
    <link rel="stylesheet" href="<?= asset('css/public.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">

    <a href="#conteudo" class="visually-hidden-focusable position-absolute bg-danger text-white p-2">Saltar para o conteúdo</a>

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark site-navbar" aria-label="Menu principal">
            <div class="container">

                <a class="navbar-brand" href="<?= url('/') ?>">Jornal<span>Online</span></a>

                <button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse" data-bs-target="#menu-principal"
                        aria-controls="menu-principal" aria-expanded="false" aria-label="Abrir/fechar menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menu-principal">

                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                        <li class="nav-item">
                            <a class="<?= menu_class(is_current('/')) ?>" href="<?= url('/') ?>">Início</a>
                        </li>

                        <li class="nav-item">
                            <a class="<?= menu_class(is_current('noticias', true)) ?>" href="<?= url('noticias') ?>">Notícias</a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="<?= menu_class($emCategorias) ?> dropdown-toggle" href="#" role="button"
                               data-bs-toggle="dropdown" aria-expanded="false">Categorias</a>

                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= url('categorias') ?>">Todas as categorias</a></li>

                                <?php if (!empty($categories)): ?>
                                    <li><hr class="dropdown-divider"></li>
                                <?php endif; ?>

                                <?php foreach ($categories as $categoria): ?>
                                    <li>
                                        <a class="dropdown-item<?= is_current_category($categoria->getId()) ? ' active' : '' ?>"
                                           href="<?= category_url($categoria->getId()) ?>">
                                            <?= e($categoria->getName()) ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="<?= menu_class(is_current('sobre')) ?>" href="<?= url('sobre') ?>">Sobre Nós</a>
                        </li>

                    </ul>

                    <!-- Barra de pesquisa (texto livre): GET /noticias?q=... -->
                    <form class="d-flex" action="<?= url('noticias') ?>" method="GET" role="search">
                        <label for="pesquisa-q" class="visually-hidden">Pesquisar notícias</label>

                        <div class="input-group">
                            <input type="search" class="form-control" id="pesquisa-q" name="q"
                                   value="<?= e($_GET['q'] ?? '') ?>"
                                   placeholder="Pesquisar notícias..." maxlength="100" required>
                            <button class="btn btn-danger" type="submit">Pesquisar</button>
                        </div>
                    </form>

                </div>
            </div>
        </nav>
    </header>

    <main class="flex-grow-1 py-4 py-lg-5" id="conteudo">
        <div class="container">

            <?php if (!empty($loadError)): ?>
                <div class="alert alert-danger" role="alert">
                    Não foi possível carregar os dados neste momento. Tente novamente dentro de instantes.
                </div>
            <?php endif; ?>