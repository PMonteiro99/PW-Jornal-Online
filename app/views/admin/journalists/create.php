<?php
/*
 * Administração — formulário de criação de um jornalista.
 *
 * Variáveis enviadas pelo Controller:
 *   $old       (array)        valores introduzidos (name, email) para voltar a preencher
 *   $errors    (array)        erros por campo, no formato [campo => mensagem]
 *   $error     (string|null)  erro geral do formulário
 *   $csrfToken (string)       token CSRF
 */
$pageTitle = 'Novo jornalista';

require __DIR__ . '/../../layouts/panel-header.php';

$old = $old ?? [];
$errors = $errors ?? [];
?>

<nav class="breadcrumb" aria-label="Caminho de navegação">
    <a href="<?= url('admin') ?>">Painel</a>
    <span aria-hidden="true">/</span>
    <a href="<?= url('admin/jornalistas') ?>">Jornalistas</a>
    <span aria-hidden="true">/</span>
    <span>Novo</span>
</nav>

<header class="page-head">
    <div>
        <p class="eyebrow">Equipa editorial</p>
        <h1 class="page-head__title">Novo jornalista</h1>
        <p class="page-head__text">A conta é criada com o perfil de jornalista. Comunica a palavra-passe ao jornalista por um canal seguro.</p>
    </div>
</header>

<section class="panel-card form-card">

    <?php if (!empty($error)): ?>
        <div class="alert alert--error" role="alert"><?= e($error) ?></div>
    <?php elseif (!empty($errors)): ?>
        <div class="alert alert--error" role="alert">Corrige os campos assinalados e tenta novamente.</div>
    <?php endif; ?>

    <form action="<?= url('admin/jornalistas/criar') ?>" method="POST" class="form" novalidate>

        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

        <div class="form-group">
            <label for="name" class="form-label">Nome</label>
            <input type="text" id="name" name="name"
                   class="form-input<?= isset($errors['name']) ? ' is-invalid' : '' ?>"
                   <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="name-erro"' : '' ?>
                   value="<?= e($old['name'] ?? '') ?>"
                   maxlength="100" autocomplete="off" required>
            <?php if (isset($errors['name'])): ?>
                <p class="form-error" id="name-erro"><?= e($errors['name']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email"
                   class="form-input<?= isset($errors['email']) ? ' is-invalid' : '' ?>"
                   <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="email-erro"' : '' ?>
                   value="<?= e($old['email'] ?? '') ?>"
                   placeholder="nome@exemplo.pt"
                   maxlength="150" autocomplete="off" required>
            <?php if (isset($errors['email'])): ?>
                <p class="form-error" id="email-erro"><?= e($errors['email']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Palavra-passe</label>
            <input type="password" id="password" name="password"
                   class="form-input<?= isset($errors['password']) ? ' is-invalid' : '' ?>"
                   <?= isset($errors['password']) ? 'aria-invalid="true" aria-describedby="password-erro"' : '' ?>
                   minlength="8" maxlength="72" autocomplete="new-password" required>
            <?php if (isset($errors['password'])): ?>
                <p class="form-error" id="password-erro"><?= e($errors['password']) ?></p>
            <?php else: ?>
                <p class="form-hint">Mínimo de 8 caracteres.</p>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <a href="<?= url('admin/jornalistas') ?>" class="btn btn--ghost">Cancelar</a>
            <button type="submit" class="btn">Criar jornalista</button>
        </div>

    </form>

</section>

<?php require __DIR__ . '/../../layouts/panel-footer.php'; ?>
