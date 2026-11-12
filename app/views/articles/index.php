<?php
/*
 * Lista de notícias, com pesquisa por texto e paginação (Bootstrap).
 *
 * Variáveis enviadas pelo Controller:
 *   $articles   (array)  objetos Article (todas, ou só as que correspondem à pesquisa)
 *   $query      (string) texto pesquisado (opcional; vazio = lista completa)
 *   $categories (array)  objetos Category
 */
$query = trim($query ?? '');
$pageTitle = $query !== '' ? 'Pesquisa: ' . $query : 'Notícias';

require __DIR__ . '/../layouts/header.php';

$paginacao = paginate(published_only($articles ?? []), 9);
$total = $paginacao['total'];
?>

<header class="page-header">
    <h1><?= $query !== '' ? 'Pesquisa' : 'Notícias' ?></h1>

    <p class="text-body-secondary mb-0">
        <?php if ($query !== ''): ?>
            <?= $total ?> <?= $total === 1 ? 'resultado' : 'resultados' ?>
            para <strong>&ldquo;<?= e($query) ?>&rdquo;</strong>
        <?php else: ?>
            <?= $total ?> <?= $total === 1 ? 'notícia publicada' : 'notícias publicadas' ?>
        <?php endif; ?>
    </p>
</header>

<?php if ($total === 0): ?>

    <section class="alert alert-light border text-center py-5">
        <?php if ($query !== ''): ?>
            <h2 class="h4">Sem resultados</h2>
            <p>Não encontrámos notícias para &ldquo;<?= e($query) ?>&rdquo;. Tente outras palavras.</p>
        <?php else: ?>
            <h2 class="h4">Ainda não há notícias</h2>
            <p>Volte em breve para ficar a par das últimas novidades.</p>
        <?php endif; ?>
        <a href="<?= url('/') ?>" class="btn btn-primary">Voltar ao início</a>
    </section>

<?php else: ?>

    <?php
    $articles = $paginacao['itens'];
    include __DIR__ . '/../partials/article-grid.php';

    $pagina = $paginacao['pagina'];
    $paginas = $paginacao['paginas'];
    include __DIR__ . '/../partials/pagination.php';
    ?>

<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>