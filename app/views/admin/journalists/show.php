<?php
/*
 * Administração — consulta de um jornalista.
 *
 * Variáveis enviadas pelo Controller:
 *   $journalist (User)    o jornalista a mostrar
 *   $articles   (array)   objetos Article escritos por este jornalista
 *   $categories (array)   objetos Category
 *   $flash      (array|null)  ['type' => 'success'|'error', 'message' => string]
 *   $csrfToken  (string)  token CSRF para o formulário de eliminação
 */
$pageTitle = $journalist->getName();

require __DIR__ . '/../../layouts/panel-header.php';

$articles = $articles ?? [];
$totalArticles = count($articles);
$createdAt = $journalist->getCreatedAt();
?>

<nav class="breadcrumb" aria-label="Caminho de navegação">
    <a href="<?= url('admin') ?>">Painel</a>
    <span aria-hidden="true">/</span>
    <a href="<?= url('admin/jornalistas') ?>">Jornalistas</a>
    <span aria-hidden="true">/</span>
    <span>Consultar</span>
</nav>

<?php if (!empty($flash)): ?>
    <div class="alert alert--<?= $flash['type'] === 'success' ? 'success' : 'error' ?>" role="alert">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<div class="panel-grid">

    <section class="panel-card">
        <header class="panel-card__head">
            <h1 class="panel-card__title">Dados do jornalista</h1>
            <span class="badge badge--category">Jornalista</span>
        </header>

        <dl class="detail-list">
            <div class="detail-list__row">
                <dt>Nome</dt>
                <dd><?= e($journalist->getName()) ?></dd>
            </div>
            <div class="detail-list__row">
                <dt>Email</dt>
                <dd><a href="mailto:<?= e($journalist->getEmail()) ?>"><?= e($journalist->getEmail()) ?></a></dd>
            </div>
            <div class="detail-list__row">
                <dt>Data de registo</dt>
                <dd>
                    <?php if ($createdAt): ?>
                        <time datetime="<?= e(date('c', strtotime($createdAt))) ?>"><?= e(format_date($createdAt, true)) ?></time>
                    <?php else: ?>
                        <span class="muted">Sem data</span>
                    <?php endif; ?>
                </dd>
            </div>
            <div class="detail-list__row">
                <dt>Notícias</dt>
                <dd><?= $totalArticles ?></dd>
            </div>
        </dl>

        <footer class="panel-article__actions">
            <a href="<?= url('admin/jornalistas') ?>" class="btn btn--ghost">&larr; Voltar aos jornalistas</a>

            <?php if ($totalArticles === 0): ?>
                <form action="<?= url('admin/jornalistas/eliminar') ?>" method="POST"
                      data-confirm="Esta ação não pode ser desfeita. A conta do jornalista será eliminada permanentemente."
                      data-confirm-title="Eliminar jornalista?"
                      data-confirm-item="<?= e($journalist->getName()) ?>"
                      data-confirm-button="Eliminar jornalista">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="id" value="<?= $journalist->getId() ?>">
                    <button type="submit" class="btn btn--quiet-danger">Eliminar conta</button>
                </form>
            <?php endif; ?>
        </footer>
    </section>

    <section class="panel-card">
        <header class="panel-card__head">
            <h2 class="panel-card__title">Notícias do jornalista</h2>
        </header>

        <?php if ($totalArticles === 0): ?>
            <p class="panel-card__empty">Este jornalista ainda não tem notícias associadas.</p>
        <?php else: ?>
            <div class="alert alert--warning">
                Esta conta não pode ser eliminada enquanto tiver notícias associadas.
                Para a eliminar, remove primeiro as notícias abaixo.
            </div>

            <ul class="item-list">
                <?php foreach ($articles as $article): ?>
                    <li class="item-list__row">
                        <div>
                            <a href="<?= url('admin/noticias/ver?id=' . $article->getId()) ?>" class="item-list__title">
                                <?= e($article->getTitle()) ?>
                            </a>
                            <p class="item-list__meta">
                                <?= e(category_name($categories ?? [], $article->getCategoryId())) ?>
                                <?php if ($article->getPublishedAt()): ?>
                                    &middot; <?= e(format_date($article->getPublishedAt())) ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

</div>

<?php require __DIR__ . '/../../layouts/panel-footer.php'; ?>
