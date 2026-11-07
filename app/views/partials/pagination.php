<?php
/*
 * Barra de paginação.
 * Variáveis: $pagina (página atual) e $paginas (total de páginas).
 */
if ($paginas > 1):
?>
<nav class="pagination" aria-label="Paginação">

    <?php if ($pagina > 1): ?>
        <a class="pagination__item" href="<?= e(page_url($pagina - 1)) ?>" rel="prev">&laquo; Anterior</a>
    <?php else: ?>
        <span class="pagination__item is-disabled">&laquo; Anterior</span>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $paginas; $i++): ?>
        <?php if ($i === $pagina): ?>
            <span class="pagination__item is-active" aria-current="page"><?= $i ?></span>
        <?php else: ?>
            <a class="pagination__item" href="<?= e(page_url($i)) ?>" aria-label="Página <?= $i ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if ($pagina < $paginas): ?>
        <a class="pagination__item" href="<?= e(page_url($pagina + 1)) ?>" rel="next">Seguinte &raquo;</a>
    <?php else: ?>
        <span class="pagination__item is-disabled">Seguinte &raquo;</span>
    <?php endif; ?>

</nav>
<?php endif; ?>