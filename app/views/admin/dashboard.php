<?php
/*
 * Painel de administração.
 *
 * Variáveis enviadas pelo Controller:
 *   $stats      (array|null)  ['pending' => int, 'articles' => int, 'journalists' => int, 'categories' => int]
 *   $latest     (array)       objetos Article mais recentes
 *   $categories (array)       objetos Category
 *   $authors    (array)       nomes dos utilizadores, no formato [id => nome]
 */
$pageTitle = 'Painel de Administração';

require __DIR__ . '/../layouts/panel-header.php';

$stats = $stats ?? null;
$latest = $latest ?? [];
$firstName = explode(' ', trim($_SESSION['user_name'] ?? ''))[0];

$statCards = [
    'pending' => ['label' => 'Pendentes', 'hint' => 'a aguardar aprovação', 'link' => 'admin/noticias/pendentes'],
    'articles' => ['label' => 'Notícias', 'hint' => 'em todos os estados', 'link' => 'admin/noticias'],
    'journalists' => ['label' => 'Jornalistas', 'hint' => 'contas da equipa editorial', 'link' => 'admin/jornalistas'],
    'categories' => ['label' => 'Categorias', 'hint' => 'secções do jornal', 'link' => null],
];
?>

<header class="page-head">
    <div>
        <p class="eyebrow">Painel de administração</p>
        <h1 class="page-head__title">Olá, <?= e($firstName) ?></h1>
        <p class="page-head__text">Acompanha a atividade do Jornal Online e gere os conteúdos publicados.</p>
    </div>

    <p class="page-head__date"><?= e(format_date(date('Y-m-d'))) ?></p>
</header>

<?php if ($stats === null): ?>
    <div class="alert alert--error" role="alert">
        Não foi possível obter os indicadores da base de dados. Tenta novamente mais tarde.
    </div>
<?php else: ?>
    <section class="ledger" aria-label="Indicadores">
        <?php foreach ($statCards as $key => $card): ?>
            <?php $urgente = $key === 'pending' && (int) $stats[$key] > 0; ?>
            <article class="ledger__cell<?= $urgente ? ' ledger__cell--alert' : '' ?>">
                <h2 class="ledger__label"><?= e($card['label']) ?></h2>
                <p class="ledger__value"><?= (int) $stats[$key] ?></p>
                <p class="ledger__hint"><?= e($card['hint']) ?></p>

                <?php if ($card['link']): ?>
                    <a href="<?= url($card['link']) ?>" class="ledger__link">
                        <?= $urgente ? 'Rever agora' : 'Ver' ?> <span class="sr-only"><?= e(mb_strtolower($card['label'])) ?></span> <span aria-hidden="true">&rarr;</span>
                    </a>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<div class="panel-grid">

    <section class="panel-card">
        <header class="panel-card__head">
            <h2 class="panel-card__title">Últimas notícias</h2>
            <a href="<?= url('admin/noticias') ?>" class="panel-card__action">Ver todas <span aria-hidden="true">&rarr;</span></a>
        </header>

        <?php if (empty($latest)): ?>
            <p class="panel-card__empty">Ainda não existem notícias submetidas.</p>
        <?php else: ?>
            <ul class="item-list">
                <?php foreach ($latest as $article): ?>
                    <li class="item-list__row">
                        <div class="item-list__main">
                            <a href="<?= url('admin/noticias/ver?id=' . $article->getId()) ?>" class="item-list__title">
                                <?= e($article->getTitle()) ?>
                            </a>
                            <p class="item-list__meta">
                                <?= e(category_name($categories ?? [], $article->getCategoryId())) ?>
                                &middot;
                                <?= e(($authors ?? [])[$article->getAuthorId()] ?? 'Autor desconhecido') ?>
                            </p>
                        </div>

                        <?= article_status_badge($article) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="panel-card">
        <header class="panel-card__head">
            <h2 class="panel-card__title">Gestão</h2>
        </header>

        <ul class="action-list">
            <li>
                <a href="<?= url('admin/noticias/pendentes') ?>" class="action-list__item">
                    <span>
                        <strong>Aprovar notícias</strong>
                        <small>Lê as notícias submetidas e decide se são publicadas ou rejeitadas.</small>
                    </span>
                    <span class="action-list__arrow" aria-hidden="true">&rarr;</span>
                </a>
            </li>
            <li>
                <a href="<?= url('admin/noticias') ?>" class="action-list__item">
                    <span>
                        <strong>Gestão de notícias</strong>
                        <small>Consulta e elimina as notícias submetidas pelos jornalistas.</small>
                    </span>
                    <span class="action-list__arrow" aria-hidden="true">&rarr;</span>
                </a>
            </li>
            <li>
                <a href="<?= url('admin/jornalistas') ?>" class="action-list__item">
                    <span>
                        <strong>Gestão de jornalistas</strong>
                        <small>Consulta, cria e elimina as contas dos membros da equipa editorial.</small>
                    </span>
                    <span class="action-list__arrow" aria-hidden="true">&rarr;</span>
                </a>
            </li>
        </ul>
    </section>

</div>

<?php require __DIR__ . '/../layouts/panel-footer.php'; ?>
