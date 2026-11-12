<?php
/*
 * Área do jornalista — listagem das notícias do jornalista autenticado.
 *
 * Variáveis enviadas pelo Controller:
 *   $articles   (array)       objetos Article (apenas do jornalista autenticado)
 *   $categories (array)       objetos Category
 *   $loadError  (bool)        true se não foi possível consultar a base de dados
 *   $flash      (array|null)  ['type' => 'success'|'error', 'message' => string]
 *   $csrfToken  (string)      token CSRF para os formulários de eliminação
 */
$pageTitle = 'As minhas notícias';

require __DIR__ . '/../../layouts/panel-header.php';

$articles = $articles ?? [];
$total = count($articles);
?>

<nav class="breadcrumb" aria-label="Caminho de navegação">
    <a href="<?= url('jornalista') ?>">Painel</a>
    <span aria-hidden="true">/</span>
    <span>As minhas notícias</span>
</nav>

<header class="page-head">
    <div>
        <p class="eyebrow">Redação</p>
        <h1 class="page-head__title">As minhas notícias</h1>
        <p class="page-head__text">Escreve novas notícias e edita ou elimina as que já publicaste.</p>
    </div>

    <div class="page-head__side">
        <?php if (!$loadError): ?>
            <p class="page-head__count">
                <strong><?= $total ?></strong> <?= $total === 1 ? 'notícia' : 'notícias' ?>
            </p>
        <?php endif; ?>

        <a href="<?= url('jornalista/noticias/criar') ?>" class="btn">+ Nova notícia</a>
    </div>
</header>

<?php if (!empty($flash)): ?>
    <div class="alert alert--<?= $flash['type'] === 'success' ? 'success' : 'error' ?>" role="<?= $flash['type'] === 'success' ? 'status' : 'alert' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<?php if ($loadError): ?>

    <div class="alert alert--error" role="alert">
        Não foi possível carregar as tuas notícias. Tenta novamente mais tarde.
    </div>

<?php elseif ($total === 0): ?>

    <section class="panel-empty">
        <h2>Ainda não escreveste notícias</h2>
        <p>Usa o botão «Nova notícia» para escreveres a primeira.</p>
    </section>

<?php else: ?>

    <div class="table-wrap">
        <table class="data-table">
            <caption class="sr-only">Lista das minhas notícias</caption>
            <thead>
                <tr>
                    <th scope="col">Título</th>
                    <th scope="col">Categoria</th>
                    <th scope="col">Publicação</th>
                    <th scope="col" class="data-table__actions"><span class="sr-only">Ações</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $article): ?>
                    <?php $date = $article->getPublishedAt(); ?>
                    <tr>
                        <td data-label="Título">
                            <a href="<?= url('jornalista/noticias/editar?id=' . $article->getId()) ?>" class="data-table__title">
                                <?= e($article->getTitle()) ?>
                            </a>
                        </td>
                        <td data-label="Categoria">
                            <span class="badge badge--category"><?= e(category_name($categories ?? [], $article->getCategoryId())) ?></span>
                        </td>
                        <td data-label="Publicação">
                            <?php if ($date): ?>
                                <time datetime="<?= e(date('c', strtotime($date))) ?>"><?= e(format_date($date, true)) ?></time>
                            <?php else: ?>
                                <span class="muted">Sem data</span>
                            <?php endif; ?>

                            <?php if (!is_published($article)): ?>
                                <span class="badge badge--warning">Agendada</span>
                            <?php endif; ?>
                        </td>
                        <td class="data-table__actions">
                            <a href="<?= url('jornalista/noticias/editar?id=' . $article->getId()) ?>" class="btn btn--ghost btn--sm">
                                Editar
                            </a>

                            <form action="<?= url('jornalista/noticias/eliminar') ?>" method="POST"
                                  data-confirm="Tens a certeza que queres eliminar a notícia «<?= e($article->getTitle()) ?>»? Esta ação não pode ser desfeita.">
                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                <input type="hidden" name="id" value="<?= $article->getId() ?>">
                                <button type="submit" class="btn btn--danger btn--sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php endif; ?>

<?php require __DIR__ . '/../../layouts/panel-footer.php'; ?>
