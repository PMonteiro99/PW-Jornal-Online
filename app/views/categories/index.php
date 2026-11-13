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
    <header class="page-intro">
        <p class="kicker kicker--muted">Índice</p>
        <h1 class="page-intro__title">Categorias</h1>
        <p class="page-intro__count">Escolha um tema para ver as notícias.</p>
    </header>

    <?php if (empty($categories)): ?>

        <section class="empty-state">
            <h2 class="empty-state__title">Ainda não há categorias</h2>
            <p class="empty-state__text">Volte em breve.</p>
        </section>

    <?php else: ?>

        <ol class="section-index">
            <?php $numero = 0; ?>
            <?php foreach ($categories as $categoria): ?>
                <li class="section-index__item">
                    <a class="section-index__link" href="<?= category_url($categoria->getId()) ?>">
                        <span class="section-index__number" aria-hidden="true"><?= str_pad((string) ++$numero, 2, '0', STR_PAD_LEFT) ?></span>
                        <span class="section-index__body">
                            <span class="section-index__name"><?= e($categoria->getName()) ?></span>
                            <span class="section-index__desc"><?= e($categoria->getDescription()) ?></span>
                        </span>
                        <span class="section-index__go">Ver notícias <span aria-hidden="true">&rarr;</span></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ol>

    <?php endif; ?>

<?php else: ?>

    <!-- Notícias de uma categoria -->
    <?php $paginacao = paginate(published_only($articles ?? []), 9); ?>

    <header class="section-front">
        <nav aria-label="Caminho de navegação">
            <ol class="crumbs">
                <li><a href="<?= url('/') ?>">Início</a></li>
                <li><a href="<?= url('categorias') ?>">Categorias</a></li>
                <li aria-current="page"><?= e($selectedCategory->getName()) ?></li>
            </ol>
        </nav>

        <h1 class="section-front__title"><?= e($selectedCategory->getName()) ?></h1>

        <div class="section-front__meta">
            <p class="section-front__desc"><?= e($selectedCategory->getDescription()) ?></p>
            <p class="section-front__count">
                <?= $paginacao['total'] ?> <?= $paginacao['total'] === 1 ? 'notícia' : 'notícias' ?>
            </p>
        </div>
    </header>

    <?php if ($paginacao['total'] === 0): ?>

        <section class="empty-state">
            <h2 class="empty-state__title">Sem notícias nesta categoria</h2>
            <p class="empty-state__text">Ainda não há notícias publicadas em <?= e($selectedCategory->getName()) ?>.</p>
            <a href="<?= url('categorias') ?>" class="btn-editorial">Ver todas as categorias</a>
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

            <aside class="col-lg-3 offset-xl-1 d-none d-lg-block" aria-labelledby="outras-titulo">
                <div class="side-index">
                    <h2 class="rail-title" id="outras-titulo">Outras secções</h2>
                    <ul class="side-index__list">
                        <?php foreach ($categories ?? [] as $categoria): ?>
                            <?php if ($categoria->getId() !== $selectedCategory->getId()): ?>
                                <li><a href="<?= category_url($categoria->getId()) ?>"><?= e($categoria->getName()) ?></a></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>
        </div>

    <?php endif; ?>

<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
