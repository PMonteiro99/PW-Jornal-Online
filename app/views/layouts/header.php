<?php
/*
 * Cabeçalho comum a todas as páginas públicas (abre <html>, <body>, <main>).
 *
 * Variáveis que o Controller pode enviar:
 *   $pageTitle       (string)  título da página
 *   $pageDescription (string)  descrição para motores de busca
 *   $categories      (array)   objetos Category, para o menu
 */
require_once __DIR__ . '/../helpers.php';

$pageTitle = $pageTitle ?? 'Início';
$pageDescription = $pageDescription ?? 'Jornal Online — as notícias mais recentes, organizadas por categoria.';
$categories = $categories ?? [];

// Classes CSS de uma ligação do menu
function menu_class(bool $ativo): string
{
    return 'main-nav__link' . ($ativo ? ' is-active' : '');
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?> | Jornal Online</title>
    <meta name="description" content="<?= e($pageDescription) ?>">

    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">

    <!-- Indica ao CSS que o JavaScript está ativo (menu recolhível no telemóvel) -->
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>

    <a href="#conteudo" class="skip-link">Saltar para o conteúdo</a>

    <div class="site">

        <header class="site-header">

            <div class="container site-header__top">

                <a href="<?= url('/') ?>" class="brand">Jornal<span>Online</span></a>

                <!-- Barra de pesquisa (texto livre): GET /articles?q=... -->
                <form class="search-form" action="<?= url('articles') ?>" method="GET" role="search">
                    <label for="pesquisa-q" class="sr-only">Pesquisar notícias</label>

                    <input type="search"
                           id="pesquisa-q"
                           name="q"
                           value="<?= e($_GET['q'] ?? '') ?>"
                           placeholder="Pesquisar notícias..."
                           maxlength="100"
                           required>

                    <button type="submit" class="search-form__btn">Pesquisar</button>
                </form>

                <!-- Botão do menu (visível apenas em ecrãs pequenos) -->
                <button type="button" class="nav-toggle" aria-controls="menu-principal" aria-expanded="false">
                    <span class="nav-toggle__bars" aria-hidden="true"></span>
                    <span class="sr-only">Abrir/fechar menu</span>
                </button>

            </div>

            <nav class="main-nav" id="menu-principal" aria-label="Menu principal">
                <ul class="container main-nav__list">

                    <li><a href="<?= url('/') ?>" class="<?= menu_class(is_current('/')) ?>">Início</a></li>

                    <li><a href="<?= url('articles') ?>" class="<?= menu_class(is_current('articles', true)) ?>">Notícias</a></li>

                    <?php foreach ($categories as $categoria): ?>
                        <li>
                            <a href="<?= url('categories/' . $categoria->getId()) ?>"
                               class="<?= menu_class(is_current('categories/' . $categoria->getId())) ?>">
                                <?= e($categoria->getName()) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>

                    <li><a href="<?= url('about') ?>" class="<?= menu_class(is_current('about')) ?>">Sobre Nós</a></li>

                </ul>
            </nav>

        </header>

        <main class="site-main" id="conteudo">
            <div class="container">