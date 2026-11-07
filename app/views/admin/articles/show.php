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

<article class="panel-card panel-article">

    <header class="panel-article__head">
        <div class="panel-article__badges">
            <span class="badge badge--category"><?= e(category_name($categories ?? [], $article->getCategoryId())) ?></span>

            <?php if (is_published($article)): ?>
                <span class="badge badge--success">Publicada</span>
            <?php else: ?>
                <span class="badge badge--warning">Agendada</span>
            <?php endif; ?>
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

        <form action="<?= url('admin/noticias/eliminar') ?>" method="POST"
              data-confirm="Tens a certeza que queres eliminar esta notícia? Esta ação não pode ser desfeita.">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <input type="hidden" name="id" value="<?= $article->getId() ?>">
            <button type="submit" class="btn btn--danger">Eliminar notícia</button>
        </form>
    </footer>

</article>

<?php require __DIR__ . '/../../layouts/panel-footer.php'; ?>
