<?php
require_once __DIR__ . '/../helpers.php';

$error = $error ?? null;
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#16181d">
    <link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">

    <title>Iniciar sessão | Jornal Online</title>

    <link rel="preload" href="<?= asset('fonts/newsreader-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= asset('css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>

<body class="auth-body">

    <main class="auth">

        <section class="auth__brand" aria-label="Jornal Online">
            <a href="<?= url('/') ?>" class="auth__logo">Jornal<span class="auth__dot" aria-hidden="true"></span><em>Online</em></a>

            <div class="auth__quote">
                <p class="auth__kicker">Redação &middot; Revisão &middot; Publicação</p>
                <h1 class="auth__headline">Informação com rigor, escrita por quem a vive.</h1>
                <p class="auth__tagline">Área de trabalho da equipa editorial: redação, revisão e publicação de notícias.</p>
            </div>

            <p class="auth__small">&copy; <?= date('Y') ?> Jornal Online</p>
        </section>

        <section class="auth__panel">
            <div class="auth__card">

                <p class="eyebrow">Área reservada</p>
                <h2 class="auth__title">Iniciar sessão</h2>
                <p class="auth__text">Inicia sessão para aceder à tua área de trabalho.</p>

                <?php if ($error): ?>
                    <div class="alert alert--error" role="alert">
                        <?= e($error) ?>
                    </div>
                <?php endif; ?>

                <form action="/login" method="POST" class="form">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                    <div class="form-group">
                        <label for="email" class="form-label">Endereço de email</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input"
                            placeholder="nome@exemplo.pt"
                            autocomplete="username"
                            value="<?= e($email ?? '') ?>"
                            required
                            autofocus
                        >
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Palavra-passe</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input"
                            placeholder="Introduz a tua palavra-passe"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn--block btn--lg">
                        Iniciar sessão
                    </button>

                </form>

                <p class="auth__footer">
                    Área de acesso exclusivo à equipa editorial.
                    <a href="<?= url('/') ?>">Voltar ao jornal</a>
                </p>

            </div>
        </section>

    </main>

</body>
</html>
