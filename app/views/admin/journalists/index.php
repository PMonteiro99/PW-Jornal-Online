<?php
/*
 * Administração — listagem dos jornalistas.
 *
 * Variáveis enviadas pelo Controller:
 *   $journalists   (array)       objetos User com perfil 'journalist'
 *   $articleCounts (array)       número de notícias por autor, no formato [id => total]
 *   $loadError     (bool)        true se não foi possível consultar a base de dados
 *   $flash         (array|null)  ['type' => 'success'|'error', 'message' => string]
 *   $csrfToken     (string)      token CSRF para os formulários de eliminação
 */
$pageTitle = 'Gestão de jornalistas';

require __DIR__ . '/../../layouts/panel-header.php';

$journalists = $journalists ?? [];
$articleCounts = $articleCounts ?? [];
$total = count($journalists);
?>

<nav class="breadcrumb" aria-label="Caminho de navegação">
    <a href="<?= url('admin') ?>">Painel</a>
    <span aria-hidden="true">/</span>
    <span>Jornalistas</span>
</nav>

<header class="page-head">
    <div>
        <p class="eyebrow">Equipa editorial</p>
        <h1 class="page-head__title">Gestão de jornalistas</h1>
        <p class="page-head__text">Consulta as contas dos jornalistas, cria novas contas e elimina as que já não são necessárias.</p>
    </div>

    <div class="page-head__side">
        <?php if (!$loadError): ?>
            <p class="page-head__count">
                <strong><?= $total ?></strong> <?= $total === 1 ? 'jornalista' : 'jornalistas' ?>
            </p>
        <?php endif; ?>

        <a href="<?= url('admin/jornalistas/criar') ?>" class="btn"><span aria-hidden="true">+</span> Novo jornalista</a>
    </div>
</header>

<?php if (!empty($flash)): ?>
    <div class="alert alert--<?= $flash['type'] === 'success' ? 'success' : 'error' ?>" role="<?= $flash['type'] === 'success' ? 'status' : 'alert' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<?php if ($loadError): ?>

    <div class="alert alert--error" role="alert">
        Não foi possível carregar os jornalistas. Tenta novamente mais tarde.
    </div>

<?php elseif ($total === 0): ?>

    <section class="panel-empty">
        <h2>Ainda não existem jornalistas</h2>
        <p>Cria a primeira conta para que a equipa editorial possa começar a publicar.</p>
        <p><a href="<?= url('admin/jornalistas/criar') ?>" class="btn">Criar jornalista</a></p>
    </section>

<?php else: ?>

    <div class="table-wrap">
        <table class="data-table">
            <caption class="sr-only">Lista de jornalistas</caption>
            <thead>
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col">Email</th>
                    <th scope="col">Registo</th>
                    <th scope="col">Notícias</th>
                    <th scope="col" class="data-table__actions"><span class="sr-only">Ações</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($journalists as $journalist): ?>
                    <?php
                    $id = $journalist->getId();
                    $articlesTotal = $articleCounts[$id] ?? 0;
                    $createdAt = $journalist->getCreatedAt();
                    ?>
                    <tr>
                        <td data-label="Nome">
                            <a href="<?= url('admin/jornalistas/ver?id=' . $id) ?>" class="data-table__title">
                                <?= e($journalist->getName()) ?>
                            </a>
                        </td>
                        <td data-label="Email">
                            <?= e($journalist->getEmail()) ?>
                        </td>
                        <td data-label="Registo">
                            <?php if ($createdAt): ?>
                                <time datetime="<?= e(date('c', strtotime($createdAt))) ?>"><?= e(format_date($createdAt)) ?></time>
                            <?php else: ?>
                                <span class="muted">Sem data</span>
                            <?php endif; ?>
                        </td>
                        <td data-label="Notícias">
                            <span class="badge<?= $articlesTotal > 0 ? ' badge--category' : '' ?>"><?= $articlesTotal ?></span>
                        </td>
                        <td class="data-table__actions">
                            <a href="<?= url('admin/jornalistas/ver?id=' . $id) ?>" class="btn btn--ghost btn--sm">
                                Ver
                            </a>

                            <?php if ($articlesTotal === 0): ?>
                                <form action="<?= url('admin/jornalistas/eliminar') ?>" method="POST"
                                      data-confirm="Esta ação não pode ser desfeita. A conta do jornalista será eliminada permanentemente."
                                      data-confirm-title="Eliminar jornalista?"
                                      data-confirm-item="<?= e($journalist->getName()) ?>"
                                      data-confirm-button="Eliminar jornalista">
                                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                    <input type="hidden" name="id" value="<?= $id ?>">
                                    <button type="submit" class="btn btn--quiet-danger btn--sm">Eliminar</button>
                                </form>
                            <?php else: ?>
                                <button type="button" class="btn btn--quiet-danger btn--sm" disabled
                                        title="Tem notícias associadas: não pode ser eliminado.">Eliminar</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php endif; ?>

<?php require __DIR__ . '/../../layouts/panel-footer.php'; ?>
