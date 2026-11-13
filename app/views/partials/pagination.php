<?php
/*
 * Barra de paginação.
 * Variáveis: $pagina (página atual) e $paginas (total de páginas).
 */
if ($paginas > 1):
?>
<nav class="pager" aria-label="Paginação">
    <ul class="pager__list">

        <li class="pager__item pager__item--edge<?= $pagina > 1 ? '' : ' is-disabled' ?>">
            <?php if ($pagina > 1): ?>
                <a class="pager__link" href="<?= e(page_url($pagina - 1)) ?>" rel="prev">&larr; Anterior</a>
            <?php else: ?>
                <span class="pager__link" aria-disabled="true">&larr; Anterior</span>
            <?php endif; ?>
        </li>

        <?php for ($i = 1; $i <= $paginas; $i++): ?>
            <li class="pager__item<?= $i === $pagina ? ' is-current' : '' ?>">
                <?php if ($i === $pagina): ?>
                    <span class="pager__link" aria-current="page"><?= $i ?></span>
                <?php else: ?>
                    <a class="pager__link" href="<?= e(page_url($i)) ?>" aria-label="Página <?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            </li>
        <?php endfor; ?>

        <li class="pager__item pager__item--edge<?= $pagina < $paginas ? '' : ' is-disabled' ?>">
            <?php if ($pagina < $paginas): ?>
                <a class="pager__link" href="<?= e(page_url($pagina + 1)) ?>" rel="next">Seguinte &rarr;</a>
            <?php else: ?>
                <span class="pager__link" aria-disabled="true">Seguinte &rarr;</span>
            <?php endif; ?>
        </li>

    </ul>
</nav>
<?php endif; ?>
