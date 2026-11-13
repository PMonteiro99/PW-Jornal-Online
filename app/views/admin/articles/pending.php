<?php
/*
 * Administração — notícias pendentes de aprovação.
 *
 * Variáveis enviadas pelo Controller:
 *   $articles   (array)       objetos Article com estado 'pending' (as mais antigas primeiro)
 *   $categories (array)       objetos Category
 *   $authors    (array)       nomes dos utilizadores, no formato [id => nome]
 *   $loadError  (bool)        true se não foi possível consultar a base de dados
 *   $flash      (array|null)  ['type' => 'success'|'error', 'message' => string]
 *   $csrfToken  (string)      token CSRF para os formulários de aprovação e rejeição
 */
$pageTitle = 'Notícias pendentes';

require __DIR__ . '/../../layouts/panel-header.php';

$articles = $articles ?? [];
$total = count($articles);
?>

<nav class="breadcrumb" aria-label="Caminho de navegação">
    <a href="<?= url('admin') ?>">Painel</a>
    <span aria-hidden="true">/</span>
    <a href="<?= url('admin/noticias') ?>">Notícias</a>
    <span aria-hidden="true">/</span>
    <span>Pendentes</span>
</nav>

<header class="page-head">
    <div>
        <p class="eyebrow">Aprovação</p>
        <h1 class="page-head__title">Notícias pendentes</h1>
        <p class="page-head__text">Lê cada notícia submetida pelos jornalistas e decide se é publicada ou rejeitada.</p>
    </div>

    <?php if (!$loadError): ?>
        <p class="page-head__count">
            <strong><?= $total ?></strong> <?= $total === 1 ? 'pendente' : 'pendentes' ?>
        </p>
    <?php endif; ?>
</header>

<?php if (!empty($flash)): ?>
    <div class="alert alert--<?= $flash['type'] === 'success' ? 'success' : 'error' ?>" role="<?= $flash['type'] === 'success' ? 'status' : 'alert' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<?php if ($loadError): ?>

    <div class="alert alert--error" role="alert">
        Não foi possível carregar as notícias pendentes. Tenta novamente mais tarde.
    </div>

<?php elseif ($total === 0): ?>

    <section class="panel-empty">
        <h2>Não há notícias por aprovar</h2>
        <p>Quando um jornalista submeter uma notícia, esta vai aparecer aqui.</p>
    </section>

<?php else: ?>

    <div class="table-wrap">
        <table class="data-table">
            <caption class="sr-only">Notícias pendentes de aprovação</caption>
            <thead>
                <tr>
                    <th scope="col">Título</th>
                    <th scope="col">Categoria</th>
                    <th scope="col">Autor</th>
                    <th scope="col" class="data-table__actions"><span class="sr-only">Ações</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $article): ?>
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
                        <td class="data-table__actions">
                            <a href="<?= url('admin/noticias/ver?id=' . $article->getId()) ?>" class="btn btn--ghost btn--sm">
                                Ler
                            </a>

                            <form action="<?= url('admin/noticias/aprovar') ?>" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                <input type="hidden" name="id" value="<?= $article->getId() ?>">
                                <button type="submit" class="btn btn--approve btn--sm">Aprovar</button>
                            </form>

                            <form action="<?= url('admin/noticias/rejeitar') ?>" method="POST"
                                  data-confirm="A notícia não será publicada. O autor poderá revê-la e submetê-la de novo."
                                  data-confirm-title="Rejeitar notícia?"
                                  data-confirm-item="<?= e($article->getTitle()) ?>"
                                  data-confirm-button="Rejeitar notícia">
                                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                <input type="hidden" name="id" value="<?= $article->getId() ?>">
                                <button type="submit" class="btn btn--reject btn--sm">Rejeitar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php endif; ?>

<?php require __DIR__ . '/../../layouts/panel-footer.php'; ?>
