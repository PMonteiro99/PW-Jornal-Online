<?php
/*
 * Administração — consulta de uma notícia.
 *
 * Variáveis enviadas pelo Controller:
 *   $article    (Article)  a notícia a mostrar
 *   $categories (array)    objetos Category
 *   $authors    (array)    nomes dos utilizadores, no formato [id => nome]
 *   $csrfToken  (string)   token CSRF para o formulário de eliminação
 */
$pageTitle = $article->getTitle();

require __DIR__ . '/../../layouts/panel-header.php';

$date = $article->getPublishedAt();
?>

<nav class="breadcrumb" aria-label="Caminho de navegação">
    <a href="<?= url('admin') ?>">Painel</a>
    <span aria-hidden="true">/</span>
    <a href="<?= url('admin/noticias') ?>">Notícias</a>
    <span aria-hidden="true">/</span>
    <span>Consultar</span>
</nav>

<?php if (!empty($flash)): ?>
    <div class="alert alert--<?= $flash['type'] === 'success' ? 'success' : 'error' ?>" role="<?= $flash['type'] === 'success' ? 'status' : 'alert' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<?php if ($article->getStatus() === Article::STATUS_PENDING): ?>
    <div class="alert alert--warning" role="status">
        Esta notícia aguarda aprovação. Lê o conteúdo e decide no fim da página se é publicada ou rejeitada.
    </div>
<?php endif; ?>

<article class="panel-card panel-article">

    <header class="panel-article__head">
        <div class="panel-article__badges">
            <span class="badge badge--category"><?= e(category_name($categories ?? [], $article->getCategoryId())) ?></span>

            <?= article_status_badge($article) ?>
        </div>

        <h1 class="panel-article__title"><?= e($article->getTitle()) ?></h1>

        <p class="panel-article__meta">
            Por <strong><?= e(($authors ?? [])[$article->getAuthorId()] ?? 'Autor desconhecido') ?></strong>
            &middot;
            <?php if ($date): ?>
                <time datetime="<?= e(date('c', strtotime($date))) ?>"><?= e(format_date($date, true)) ?></time>
            <?php else: ?>
                Sem data de publicação
            <?php endif; ?>
        </p>
    </header>

    <p class="panel-article__lead"><?= e($article->getSummary()) ?></p>

    <?php if ($article->getImage()): ?>
        <figure class="panel-article__figure">
            <?= article_image($article, 'panel-article__img') ?>
        </figure>
    <?php endif; ?>

    <!-- Texto: cada linha em branco separa um parágrafo (o conteúdo é escapado) -->
    <div class="panel-article__content">
        <?php foreach (preg_split('/\R{2,}/', trim($article->getContent())) as $paragraph): ?>
            <p><?= nl2br(e($paragraph)) ?></p>
        <?php endforeach; ?>
    </div>

    <footer class="panel-article__actions">
        <a href="<?= url('admin/noticias') ?>" class="btn btn--ghost">&larr; Voltar às notícias</a>

        <?php if ($article->getStatus() === Article::STATUS_PENDING): ?>
            <form action="<?= url('admin/noticias/aprovar') ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <input type="hidden" name="id" value="<?= $article->getId() ?>">
                <button type="submit" class="btn">Aprovar e publicar</button>
            </form>

            <form action="<?= url('admin/noticias/rejeitar') ?>" method="POST"
                  data-confirm="A notícia não será publicada. O autor poderá revê-la e submetê-la de novo."
                  data-confirm-title="Rejeitar notícia?"
                  data-confirm-item="<?= e($article->getTitle()) ?>"
                  data-confirm-button="Rejeitar notícia">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <input type="hidden" name="id" value="<?= $article->getId() ?>">
                <button type="submit" class="btn btn--ghost">Rejeitar</button>
            </form>
        <?php endif; ?>

        <form action="<?= url('admin/noticias/eliminar') ?>" method="POST"
              data-confirm="Esta ação não pode ser desfeita. A notícia será eliminada permanentemente."
              data-confirm-title="Eliminar notícia?"
              data-confirm-item="<?= e($article->getTitle()) ?>"
              data-confirm-button="Eliminar notícia">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <input type="hidden" name="id" value="<?= $article->getId() ?>">
            <button type="submit" class="btn btn--danger">Eliminar notícia</button>
        </form>
    </footer>

</article>

<?php require __DIR__ . '/../../layouts/panel-footer.php'; ?>
