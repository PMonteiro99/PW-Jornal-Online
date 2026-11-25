<?php
/*
 * Cabeçalho comum a todas as páginas públicas (abre <html>, <body> e <main>).
 * Usa o Bootstrap 5 (grelha, menu recolhível e dropdown).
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

// Data de hoje para a linha de data do cabeçalho (ex.: "Sexta-feira, 13 de novembro de 2026")
$diasSemana = ['Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado'];
$dataHoje = $diasSemana[(int) date('w')] . ', ' . format_date(date('Y-m-d'));
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?> | Jornal Online</title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#16181d">
    <link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">

    <link rel="preload" href="<?= asset('fonts/newsreader-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= asset('fonts/public-sans-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>

    <!-- Bootstrap 5 (grelha, menu recolhível e dropdown) -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">

    <!-- Identidade do jornal: tokens partilhados + site público -->
    <link rel="stylesheet" href="<?= asset('css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/public.css') ?>">
</head>
<body class="site d-flex flex-column min-vh-100">

    <a href="#conteudo" class="skip-link visually-hidden-focusable">Saltar para o conteúdo</a>

    <header class="masthead">

        <!-- Linha de data -->
        <div class="masthead__dateline">
            <div class="container d-flex justify-content-between align-items-center gap-3">
                <p class="mb-0"><?= e($dataHoje) ?></p>
                <a href="<?= url('login') ?>" class="masthead__staff">Área reservada</a>
            </div>
        </div>

        <!-- Título do jornal -->
        <div class="container masthead__brand-row">
            <a class="masthead__brand" href="<?= url('/') ?>" aria-label="Jornal Online — página inicial">
                <span class="masthead__word">Jornal</span><span class="masthead__dot" aria-hidden="true"></span><span class="masthead__word masthead__word--italic">Online</span>
            </a>
            <p class="masthead__tagline">Informação com rigor, todos os dias</p>

            <button class="masthead__toggler d-lg-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#menu-principal"
                    aria-controls="menu-principal" aria-expanded="false" aria-label="Abrir/fechar menu">
                <span class="masthead__toggler-bars" aria-hidden="true"></span>
                <span class="masthead__toggler-label">Menu</span>
            </button>
        </div>

        <!-- Navegação principal -->
        <nav class="navbar navbar-expand-lg site-nav" aria-label="Menu principal">
            <div class="container">

                <div class="collapse navbar-collapse" id="menu-principal">

                    <ul class="navbar-nav me-auto">

                        <li class="nav-item">
                            <a class="<?= menu_class(is_current('/')) ?>" href="<?= url('/') ?>"<?= is_current('/') ? ' aria-current="page"' : '' ?>>Início</a>
                        </li>

                        <li class="nav-item">
                            <a class="<?= menu_class(is_current('noticias', true)) ?>" href="<?= url('noticias') ?>"<?= is_current('noticias') ? ' aria-current="page"' : '' ?>>Notícias</a>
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
                            <a class="<?= menu_class(is_current('sobre')) ?>" href="<?= url('sobre') ?>"<?= is_current('sobre') ? ' aria-current="page"' : '' ?>>Sobre Nós</a>
                        </li>

                    </ul>

                    <!-- Barra de pesquisa (texto livre): GET /noticias?q=... -->
                    <form class="site-search" action="<?= url('noticias') ?>" method="GET" role="search">
                        <label for="pesquisa-q" class="visually-hidden">Pesquisar notícias</label>

                        <input type="search" class="site-search__input" id="pesquisa-q" name="q"
                               value="<?= e(is_string($_GET['q'] ?? null) ? $_GET['q'] : '') ?>"
                               placeholder="Pesquisar notícias" maxlength="100" required>
                        <button class="site-search__button" type="submit">
                            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                                <circle cx="10.5" cy="10.5" r="6.5" />
                                <path d="m15.5 15.5 5 5" />
                            </svg>
                            <span class="site-search__label">Pesquisar</span>
                        </button>
                    </form>

                </div>
            </div>
        </nav>
    </header>

    <main class="flex-grow-1 site-main" id="conteudo">
        <div class="container">

            <?php if (!empty($loadError)): ?>
                <div class="notice notice--error" role="alert">
                    Não foi possível carregar os dados neste momento. Tente novamente dentro de instantes.
                </div>
            <?php endif; ?>
