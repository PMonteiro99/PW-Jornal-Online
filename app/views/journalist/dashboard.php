<?php
/*
 * Área do jornalista.
 */
$pageTitle = 'Área do Jornalista';

require __DIR__ . '/../layouts/panel-header.php';

$firstName = explode(' ', trim($_SESSION['user_name'] ?? ''))[0];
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
        <span class="badge">Brevemente</span>
    </header>

    <p class="panel-card__empty">Aqui poderás gerir e publicar as tuas notícias.</p>
</section>

<?php require __DIR__ . '/../layouts/panel-footer.php'; ?>
