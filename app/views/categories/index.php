<?php
/*
 * Categorias (Bootstrap).
 *  - Sem $selectedCategory: mostra todas as categorias, cada uma com a sua descrição.
 *  - Com $selectedCategory: mostra as notícias dessa categoria (paginadas).
 *
 * Variáveis enviadas pelo Controller:
 *   $categories       (array)     objetos Category
 *   $selectedCategory (Category)  categoria escolhida (opcional)
 *   $articles         (array)     objetos Article da categoria escolhida (quando há categoria)
 */
$selectedCategory = $selectedCategory ?? null;

$pageTitle = $selectedCategory ? $selectedCategory->getName() : 'Categorias';
$pageDescription = $selectedCategory
    ? $selectedCategory->getDescription()
    : 'Todas as categorias de notícias do Jornal Online.';

require __DIR__ . '/../layouts/header.php';
?>

<?php if ($selectedCategory === null): ?>

    <!-- Todas as categorias -->
    <header class="page-header">
        <h1>Categorias</h1>
        <p class="text-body-secondary mb-0">Escolha um tema para ver as notícias.</p>
    </header>

    <?php if (empty($categories)): ?>

        <section class="alert alert-light border text-center py-5">
            <h2 class="h4">Ainda não há categorias</h2>
            <p class="mb-0">Volte em breve.</p>
        </section>

    <?php else: ?>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($categories as $categoria): ?>
                <div class="col">
                    <a class="card h-100 shadow-sm card-hover text-decoration-none border-start border-danger border-4"
                       href="<?= category_url($categoria->getId()) ?>">
                        <div class="card-body d-flex flex-column">
                            <h2 class="card-title h4"><?= e($categoria->getName()) ?></h2>
                            <p class="card-text text-body-secondary flex-grow-1"><?= e($categoria->getDescription()) ?></p>
                            <span class="fw-semibold text-primary">Ver notícias &rarr;</span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

<?php else: ?>

    <!-- Notícias de uma categoria -->
    <?php $paginacao = paginate(published_only($articles ?? []), 9); ?>

    <header class="category-banner text-white rounded p-4 p-lg-5 mb-4">
        <p class="text-uppercase fw-bold small mb-1" style="color: #ff8fa0; letter-spacing: 0.1em;">Categoria</p>
        <h1 class="display-5 text-white mb-2"><?= e($selectedCategory->getName()) ?></h1>
        <p class="mb-2"><?= e($selectedCategory->getDescription()) ?></p>
        <p class="small mb-0">
            <?= $paginacao['total'] ?> <?= $paginacao['total'] === 1 ? 'notícia' : 'notícias' ?>
        </p>
    </header>

    <?php if ($paginacao['total'] === 0): ?>

        <section class="alert alert-light border text-center py-5">
            <h2 class="h4">Sem notícias nesta categoria</h2>
            <p>Ainda não há notícias publicadas em <?= e($selectedCategory->getName()) ?>.</p>
            <a href="<?= url('categorias') ?>" class="btn btn-primary">Ver todas as categorias</a>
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

<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>