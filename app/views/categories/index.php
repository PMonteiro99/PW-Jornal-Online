<?php
/*
 * Categorias.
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
    <header class="search-header">
        <h1>Categorias</h1>
        <p>Escolha um tema para ver as notícias.</p>
    </header>

    <?php if (empty($categories)): ?>

        <section class="empty-state">
            <h2>Ainda não há categorias</h2>
            <p>Volte em breve.</p>
        </section>

    <?php else: ?>

        <div class="category-grid">
            <?php foreach ($categories as $categoria): ?>
                <a class="category-card" href="<?= category_url($categoria->getId()) ?>">
                    <h2 class="category-card__title"><?= e($categoria->getName()) ?></h2>
                    <p class="category-card__text"><?= e($categoria->getDescription()) ?></p>
                    <span class="category-card__link">Ver notícias &rarr;</span>
                </a>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

<?php else: ?>

    <!-- Notícias de uma categoria -->
    <?php $paginacao = paginate(published_only($articles ?? []), 9); ?>

    <header class="category-header">
        <p class="category-header__label">Categoria</p>
        <h1 class="category-header__title"><?= e($selectedCategory->getName()) ?></h1>
        <p class="category-header__text"><?= e($selectedCategory->getDescription()) ?></p>
        <p class="category-header__count">
            <?= $paginacao['total'] ?> <?= $paginacao['total'] === 1 ? 'notícia' : 'notícias' ?>
        </p>
    </header>

    <?php if ($paginacao['total'] === 0): ?>

        <section class="empty-state">
            <h2>Sem notícias nesta categoria</h2>
            <p>Ainda não há notícias publicadas em <?= e($selectedCategory->getName()) ?>.</p>
            <a href="<?= url('categorias') ?>" class="btn">Ver todas as categorias</a>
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