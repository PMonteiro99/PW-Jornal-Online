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

    <title>Iniciar sessão | Jornal Online</title>

    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>

<body class="auth-body">

    <main class="auth">

        <section class="auth__brand">
            <p class="auth__logo">Jornal<span>Online</span></p>

            <div>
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

                    <div class="form-group">
                        <label for="email" class="form-label">Endereço de email</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input"
                            placeholder="nome@exemplo.pt"
                            autocomplete="username"
                            value="<?= e($_POST['email'] ?? '') ?>"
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

                    <button type="submit" class="btn btn--block">
                        Iniciar sessão
                    </button>

                </form>

                <p class="auth__footer">
                    Área de acesso exclusivo à equipa editorial.
                </p>

            </div>
        </section>

    </main>

</body>
</html>
