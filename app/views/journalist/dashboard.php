<?php
/*
 * Área do jornalista.
 */
$pageTitle = 'Área do Jornalista';

require __DIR__ . '/../layouts/panel-header.php';

$firstName = explode(' ', trim($_SESSION['user_name'] ?? ''))[0];
$articleCount = $articleCount ?? null;
?>

<header class="page-head">
    <div>
        <p class="eyebrow">Área do jornalista</p>
        <h1 class="page-head__title">Bem-vindo, <?= e($firstName) ?></h1>
        <p class="page-head__text">Bem-vindo à área reservada aos jornalistas.</p>
    </div>

    <p class="page-head__date"><?= e(format_date(date('Y-m-d'))) ?></p>
</header>

<section class="panel-card">
    <header class="panel-card__head">
        <h2 class="panel-card__title">As minhas notícias</h2>
        <a href="<?= url('jornalista/noticias') ?>" class="panel-card__action">Ver todas</a>
    </header>

    <p class="panel-card__empty">
        <?php if ($articleCount === null): ?>
            Gere e publica as tuas notícias.
        <?php elseif ($articleCount === 0): ?>
            Ainda não escreveste notícias.
        <?php else: ?>
            Tens <strong><?= $articleCount ?></strong> <?= $articleCount === 1 ? 'notícia' : 'notícias' ?>.
        <?php endif; ?>
    </p>

    <div class="form-actions">
        <a href="<?= url('jornalista/noticias') ?>" class="btn btn--ghost">Gerir notícias</a>
        <a href="<?= url('jornalista/noticias/criar') ?>" class="btn">+ Nova notícia</a>
    </div>
</section>

<?php require __DIR__ . '/../layouts/panel-footer.php'; ?>
