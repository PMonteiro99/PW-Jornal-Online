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
    'pending' => ['label' => 'Pendentes', 'hint' => 'notícias a aguardar aprovação', 'link' => 'admin/noticias/pendentes', 'icon' => 'M12 7v5l3 2M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z'],
    'articles' => ['label' => 'Notícias', 'hint' => 'todos os estados', 'link' => 'admin/noticias', 'icon' => 'M4 5h12v14H6a2 2 0 0 1-2-2V5Zm12 4h4v8a2 2 0 0 1-2 2h-2M7 9h6M7 12h6M7 15h4'],
    'journalists' => ['label' => 'Jornalistas', 'hint' => 'contas da equipa editorial', 'link' => 'admin/jornalistas', 'icon' => 'M16 19v-1a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v1M9.5 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM21 19v-1a4 4 0 0 0-3-3.87M15.5 4.13a3 3 0 0 1 0 5.74'],
    'categories' => ['label' => 'Categorias', 'hint' => 'secções do jornal', 'link' => null, 'icon' => 'M4 4h7v7H4V4Zm9 0h7v7h-7V4ZM4 13h7v7H4v-7Zm9 0h7v7h-7v-7Z'],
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
    <section class="stat-grid" aria-label="Indicadores">
        <?php foreach ($statCards as $key => $card): ?>
            <article class="stat-card">
                <span class="stat-card__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="24" height="24"><path d="<?= $card['icon'] ?>"/></svg>
                </span>

                <div>
                    <p class="stat-card__value"><?= (int) $stats[$key] ?></p>
                    <h2 class="stat-card__label"><?= e($card['label']) ?></h2>
                    <p class="stat-card__hint"><?= e($card['hint']) ?></p>
                </div>

                <?php if ($card['link']): ?>
                    <a href="<?= url($card['link']) ?>" class="stat-card__link">
                        Ver <span class="sr-only"><?= e(mb_strtolower($card['label'])) ?></span> &rarr;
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
            <a href="<?= url('admin/noticias') ?>" class="panel-card__action">Ver todas</a>
        </header>

        <?php if (empty($latest)): ?>
            <p class="panel-card__empty">Ainda não existem notícias submetidas.</p>
        <?php else: ?>
            <ul class="item-list">
                <?php foreach ($latest as $article): ?>
                    <li class="item-list__row">
                        <div>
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
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </li>
            <li>
                <a href="<?= url('admin/noticias') ?>" class="action-list__item">
                    <span>
                        <strong>Gestão de notícias</strong>
                        <small>Consulta e elimina as notícias submetidas pelos jornalistas.</small>
                    </span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </li>
            <li>
                <a href="<?= url('admin/jornalistas') ?>" class="action-list__item">
                    <span>
                        <strong>Gestão de jornalistas</strong>
                        <small>Consulta, cria e elimina as contas dos membros da equipa editorial.</small>
                    </span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </li>
        </ul>
    </section>

</div>

<?php require __DIR__ . '/../layouts/panel-footer.php'; ?>
