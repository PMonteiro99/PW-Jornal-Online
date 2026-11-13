<?php
/*
 * Lista de notícias, com pesquisa por texto e paginação.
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

<header class="page-intro<?= $query !== '' ? ' page-intro--search' : '' ?>">
    <p class="kicker kicker--muted"><?= $query !== '' ? 'Resultados da pesquisa' : 'Arquivo' ?></p>
    <h1 class="page-intro__title"><?= $query !== '' ? 'Pesquisa' : 'Notícias' ?></h1>

    <?php if ($query !== ''): ?>
        <!-- Refinar a pesquisa: mesmo pedido GET /noticias?q=... do cabeçalho -->
        <form class="search-panel" action="<?= url('noticias') ?>" method="GET" role="search">
            <label for="pesquisa-pagina" class="visually-hidden">Pesquisar notícias</label>
            <input type="search" class="search-panel__input" id="pesquisa-pagina" name="q"
                   value="<?= e($query) ?>" maxlength="100" required>
            <button type="submit" class="btn-editorial">Pesquisar</button>
        </form>
    <?php endif; ?>

    <p class="page-intro__count">
        <?php if ($query !== ''): ?>
            <?= $total ?> <?= $total === 1 ? 'resultado' : 'resultados' ?>
            para <strong>&ldquo;<?= e($query) ?>&rdquo;</strong>
        <?php else: ?>
            <?= $total ?> <?= $total === 1 ? 'notícia publicada' : 'notícias publicadas' ?>
        <?php endif; ?>
    </p>
</header>

<?php if ($total === 0): ?>

    <section class="empty-state">
        <?php if ($query !== ''): ?>
            <h2 class="empty-state__title">Sem resultados</h2>
            <p class="empty-state__text">Não encontrámos notícias para &ldquo;<?= e($query) ?>&rdquo;. Tente outras palavras.</p>
        <?php else: ?>
            <h2 class="empty-state__title">Ainda não há notícias</h2>
            <p class="empty-state__text">Volte em breve para ficar a par das últimas novidades.</p>
        <?php endif; ?>
        <a href="<?= url('/') ?>" class="btn-editorial">Voltar ao início</a>
    </section>

<?php else: ?>

    <div class="row">
        <div class="col-lg-9 col-xl-8">
            <?php
            $articles = $paginacao['itens'];
            include __DIR__ . '/../partials/article-list.php';

            $pagina = $paginacao['pagina'];
            $paginas = $paginacao['paginas'];
            include __DIR__ . '/../partials/pagination.php';
            ?>
        </div>

        <?php if (!empty($categories)): ?>
            <aside class="col-lg-3 offset-xl-1 d-none d-lg-block" aria-labelledby="seccoes-titulo">
                <div class="side-index">
                    <h2 class="rail-title" id="seccoes-titulo">Secções</h2>
                    <ul class="side-index__list">
                        <?php foreach ($categories as $categoria): ?>
                            <li><a href="<?= category_url($categoria->getId()) ?>"><?= e($categoria->getName()) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>
        <?php endif; ?>
    </div>

<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
