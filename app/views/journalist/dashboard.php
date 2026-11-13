<?php
/*
 * Área do jornalista.
 */
$pageTitle = 'Área do Jornalista';

require __DIR__ . '/../layouts/panel-header.php';

$firstName = explode(' ', trim($_SESSION['user_name'] ?? ''))[0];
$statusCounts = $statusCounts ?? null;
$articleCount = $statusCounts === null ? null : array_sum($statusCounts);

// Indicadores por estado (só apresentação)
$estados = [
    Article::STATUS_PUBLISHED => ['Publicadas', 'visíveis no site', 'published'],
    Article::STATUS_PENDING => ['Pendentes', 'a aguardar aprovação', 'pending'],
    Article::STATUS_REJECTED => ['Rejeitadas', 'para rever e voltar a submeter', 'rejected'],
];
?>

<header class="page-head">
    <div>
        <p class="eyebrow">Área do jornalista</p>
        <h1 class="page-head__title">Bem-vindo, <?= e($firstName) ?></h1>
        <p class="page-head__text">Bem-vindo à área reservada aos jornalistas.</p>
    </div>

    <p class="page-head__date"><?= e(format_date(date('Y-m-d'))) ?></p>
</header>

<?php if ($articleCount !== null && $articleCount > 0): ?>
    <section class="ledger ledger--three" aria-label="As minhas notícias por estado">
        <?php foreach ($estados as $estado => [$rotulo, $dica, $tom]): ?>
            <article class="ledger__cell ledger__cell--<?= $tom ?>">
                <h2 class="ledger__label"><?= e($rotulo) ?></h2>
                <p class="ledger__value"><?= (int) ($statusCounts[$estado] ?? 0) ?></p>
                <p class="ledger__hint"><?= e($dica) ?></p>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<section class="panel-card">
    <header class="panel-card__head">
        <h2 class="panel-card__title">As minhas notícias</h2>
        <a href="<?= url('jornalista/noticias') ?>" class="panel-card__action">Ver todas <span aria-hidden="true">&rarr;</span></a>
    </header>

    <p class="panel-card__empty">
        <?php if ($articleCount === null): ?>
            Gere e publica as tuas notícias.
        <?php elseif ($articleCount === 0): ?>
            Ainda não escreveste notícias.
        <?php else: ?>
            Tens <strong><?= $articleCount ?></strong> <?= $articleCount === 1 ? 'notícia' : 'notícias' ?>:
            <?= (int) $statusCounts[Article::STATUS_PUBLISHED] ?> publicada<?= $statusCounts[Article::STATUS_PUBLISHED] === 1 ? '' : 's' ?>,
            <?= (int) $statusCounts[Article::STATUS_PENDING] ?> pendente<?= $statusCounts[Article::STATUS_PENDING] === 1 ? '' : 's' ?>
            e <?= (int) $statusCounts[Article::STATUS_REJECTED] ?> rejeitada<?= $statusCounts[Article::STATUS_REJECTED] === 1 ? '' : 's' ?>.
        <?php endif; ?>
    </p>

    <div class="form-actions">
        <a href="<?= url('jornalista/noticias') ?>" class="btn btn--ghost">Gerir notícias</a>
        <a href="<?= url('jornalista/noticias/criar') ?>" class="btn"><span aria-hidden="true">+</span> Nova notícia</a>
    </div>
</section>

<?php require __DIR__ . '/../layouts/panel-footer.php'; ?>
