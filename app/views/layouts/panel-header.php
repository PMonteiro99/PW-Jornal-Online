<?php
/*
 * Cabeçalho comum à área reservada (administração e jornalistas).
 *
 * Variáveis que a View pode definir antes de incluir este ficheiro:
 *   $pageTitle (string)  título da página
 */
require_once __DIR__ . '/../helpers.php';

$pageTitle = $pageTitle ?? 'Área reservada';

$userName = $_SESSION['user_name'] ?? '';
$userRole = $_SESSION['user_role'] ?? '';
$isAdmin = $userRole === 'admin';

// Iniciais do utilizador para o avatar (ex.: "Paulo Monteiro" → "PM")
$nameParts = preg_split('/\s+/', trim($userName), -1, PREG_SPLIT_NO_EMPTY);
$initialParts = count($nameParts) > 1 ? [reset($nameParts), end($nameParts)] : $nameParts;
$initials = '';

foreach ($initialParts as $part) {
    $initials .= mb_strtoupper(mb_substr($part, 0, 1));
}

// Ligações do menu, conforme o perfil
$panelLinks = $isAdmin
    ? ['admin' => 'Painel', 'admin/noticias' => 'Notícias', 'admin/jornalistas' => 'Jornalistas']
    : ['jornalista' => 'Painel', 'jornalista/noticias' => 'As minhas notícias'];

// Páginas iniciais: só ficam ativas na própria página (não nas subpáginas)
$panelHomes = ['admin', 'jornalista'];
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#16181d">
    <link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">

    <title><?= e($pageTitle) ?> | Jornal Online</title>

    <link rel="preload" href="<?= asset('fonts/public-sans-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= asset('css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="panel-body">

    <a href="#conteudo" class="skip-link">Saltar para o conteúdo</a>

    <header class="panel-header">
        <div class="panel-header__inner">

            <a href="<?= url($isAdmin ? 'admin' : 'jornalista') ?>" class="panel-brand">
                <span class="panel-brand__name">Jornal<span>Online</span></span>
                <span class="panel-brand__area"><?= $isAdmin ? 'Administração' : 'Redação' ?></span>
            </a>

            <nav class="panel-nav" aria-label="Menu da área reservada">
                <?php foreach ($panelLinks as $path => $label): ?>
                    <?php $active = is_current($path) || (!in_array($path, $panelHomes, true) && is_current($path, true)); ?>
                    <a href="<?= url($path) ?>"
                       class="panel-nav__link<?= $active ? ' is-active' : '' ?>"
                       <?= $active ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
                <?php endforeach; ?>
                <a href="<?= url('/') ?>" class="panel-nav__link panel-nav__link--site">Ver site <span aria-hidden="true">&nearr;</span></a>
            </nav>

            <div class="panel-user">
                <span class="panel-user__avatar" aria-hidden="true"><?= e($initials) ?></span>

                <span class="panel-user__info">
                    <strong><?= e($userName) ?></strong>
                    <small><?= $isAdmin ? 'Administrador' : 'Jornalista' ?></small>
                </span>

                <form action="<?= url('logout') ?>" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <button type="submit" class="btn btn--on-dark btn--sm">Terminar sessão</button>
                </form>
            </div>

        </div>
    </header>

    <main class="panel-main" id="conteudo">
        <div class="panel-container">
