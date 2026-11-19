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
        <p class="page-head__text">Escreve novas notícias e acompanha a aprovação. Podes editar ou eliminar as notícias pendentes ou rejeitadas; as publicadas ficam bloqueadas.</p>
    </div>

    <div class="page-head__side">
        <?php if (!$loadError): ?>
            <p class="page-head__count">
                <strong><?= $total ?></strong> <?= $total === 1 ? 'notícia' : 'notícias' ?>
            </p>
        <?php endif; ?>

        <a href="<?= url('jornalista/noticias/criar') ?>" class="btn"><span aria-hidden="true">+</span> Nova notícia</a>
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
                    <th scope="col">Estado</th>
                    <th scope="col" class="data-table__actions"><span class="sr-only">Ações</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $article): ?>
                    <?php
                    $date = $article->getPublishedAt();
                    $editable = $article->isEditableByAuthor();
                    ?>
                    <tr>
                        <td data-label="Título">
                                  <?php if ($article->getImage()): ?>
                                <img src="<?= e(image_url($article->getImage())) ?>" alt="" class="data-table__thumb" loading="lazy">
                            <?php endif; ?>
                            <?php if ($editable): ?>
                                <a href="<?= url('jornalista/noticias/editar?id=' . $article->getId()) ?>" class="data-table__title">
                                    <?= e($article->getTitle()) ?>
                                </a>
                            <?php else: ?>
                                <span class="data-table__title"><?= e($article->getTitle()) ?></span>
                            <?php endif; ?>
                        </td>
                        <td data-label="Categoria">
                            <span class="badge badge--category"><?= e(category_name($categories ?? [], $article->getCategoryId())) ?></span>
                        </td>
                        <td data-label="Estado">
                            <?= article_status_badge($article) ?>

                            <?php if ($date && $article->getStatus() === Article::STATUS_PUBLISHED): ?>
                                <time datetime="<?= e(date('c', strtotime($date))) ?>"><?= e(format_date($date, true)) ?></time>
                            <?php endif; ?>
                        </td>
                        <td class="data-table__actions">
                            <?php if ($editable): ?>
                                <a href="<?= url('jornalista/noticias/editar?id=' . $article->getId()) ?>" class="btn btn--ghost btn--sm">
                                    Editar
                                </a>

                                <form action="<?= url('jornalista/noticias/eliminar') ?>" method="POST"
                                      data-confirm="Esta ação não pode ser desfeita. A notícia será eliminada permanentemente."
                                      data-confirm-title="Eliminar notícia?"
                                      data-confirm-item="<?= e($article->getTitle()) ?>"
                                      data-confirm-button="Eliminar notícia">
                                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                    <input type="hidden" name="id" value="<?= $article->getId() ?>">
                                    <button type="submit" class="btn btn--quiet-danger btn--sm">Eliminar</button>
                                </form>
                            <?php elseif (is_published($article)): ?>
                                <a href="<?= article_url($article->getId()) ?>" class="btn btn--ghost btn--sm">
                                    Ver no site
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php endif; ?>

<?php require __DIR__ . '/../../layouts/panel-footer.php'; ?>
