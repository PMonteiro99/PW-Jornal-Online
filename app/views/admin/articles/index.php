<?php
/*
 * Administração — listagem de todas as notícias.
 *
 * Variáveis enviadas pelo Controller:
 *   $articles   (array)       objetos Article
 *   $categories (array)       objetos Category
 *   $authors    (array)       nomes dos utilizadores, no formato [id => nome]
 *   $loadError  (bool)        true se não foi possível consultar a base de dados
 *   $flash      (array|null)  ['type' => 'success'|'error', 'message' => string]
 *   $csrfToken  (string)      token CSRF para os formulários de eliminação
 */
$pageTitle = 'Gestão de notícias';

require __DIR__ . '/../../layouts/panel-header.php';

$articles = $articles ?? [];
$total = count($articles);
?>

<nav class="breadcrumb" aria-label="Caminho de navegação">
    <a href="<?= url('admin') ?>">Painel</a>
    <span aria-hidden="true">/</span>
    <span>Notícias</span>
</nav>

<header class="page-head">
    <div>
        <p class="eyebrow">Conteúdos</p>
        <h1 class="page-head__title">Gestão de notícias</h1>
        <p class="page-head__text">Consulta as notícias submetidas pelos jornalistas, aprova as pendentes e elimina as que forem inadequadas.</p>
    </div>

    <div class="page-head__side">
        <?php if (!$loadError): ?>
            <p class="page-head__count">
                <strong><?= $total ?></strong> <?= $total === 1 ? 'notícia' : 'notícias' ?>
            </p>
        <?php endif; ?>

        <a href="<?= url('admin/noticias/pendentes') ?>" class="btn">
            Pendentes <?php if (!empty($pendingCount)): ?>(<?= (int) $pendingCount ?>)<?php endif; ?>
        </a>
    </div>
</header>

<?php if (!empty($flash)): ?>
    <div class="alert alert--<?= $flash['type'] === 'success' ? 'success' : 'error' ?>" role="<?= $flash['type'] === 'success' ? 'status' : 'alert' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<?php if ($loadError): ?>

    <div class="alert alert--error" role="alert">
        Não foi possível carregar as notícias. Tenta novamente mais tarde.
    </div>

<?php elseif ($total === 0): ?>

    <section class="panel-empty">
        <h2>Ainda não existem notícias</h2>
        <p>Quando os jornalistas submeterem notícias, estas vão aparecer aqui.</p>
    </section>

<?php else: ?>

    <div class="table-wrap">
        <table class="data-table">
            <caption class="sr-only">Lista de notícias</caption>
            <thead>
                <tr>
                    <th scope="col">Título</th>
                    <th scope="col">Categoria</th>
                    <th scope="col">Autor</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="data-table__actions"><span class="sr-only">Ações</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $article): ?>
                    <?php $date = $article->getPublishedAt(); ?>
                    <tr>
                        <td data-label="Título">
                            <a href="<?= url('admin/noticias/ver?id=' . $article->getId()) ?>" class="data-table__title">
                                <?= e($article->getTitle()) ?>
                            </a>
                        </td>
                        <td data-label="Categoria">
                            <span class="badge badge--category"><?= e(category_name($categories ?? [], $article->getCategoryId())) ?></span>
                        </td>
                        <td data-label="Autor">
                            <?= e(($authors ?? [])[$article->getAuthorId()] ?? 'Autor desconhecido') ?>
                        </td>
                        <td data-label="Estado">
                            <?= article_status_badge($article) ?>

                            <?php if ($date): ?>
                                <time datetime="<?= e(date('c', strtotime($date))) ?>"><?= e(format_date($date, true)) ?></time>
                            <?php endif; ?>
                        </td>
                        <td class="data-table__actions">
                            <a href="<?= url('admin/noticias/ver?id=' . $article->getId()) ?>" class="btn btn--ghost btn--sm">
                                Ver
                            </a>

                            <form action="<?= url('admin/noticias/eliminar') ?>" method="POST"
                                  data-confirm="Esta ação não pode ser desfeita. A notícia será eliminada permanentemente."
                                  data-confirm-title="Eliminar notícia?"
                                  data-confirm-item="<?= e($article->getTitle()) ?>"
                                  data-confirm-button="Eliminar notícia">
                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                <input type="hidden" name="id" value="<?= $article->getId() ?>">
                                <button type="submit" class="btn btn--quiet-danger btn--sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php endif; ?>

<?php require __DIR__ . '/../../layouts/panel-footer.php'; ?>
