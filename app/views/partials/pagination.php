<?php
/*
 * Barra de paginação (Bootstrap).
 * Variáveis: $pagina (página atual) e $paginas (total de páginas).
 */
if ($paginas > 1):
?>
<nav class="mt-5" aria-label="Paginação">
    <ul class="pagination justify-content-center flex-wrap">

        <li class="page-item<?= $pagina > 1 ? '' : ' disabled' ?>">
            <?php if ($pagina > 1): ?>
                <a class="page-link" href="<?= e(page_url($pagina - 1)) ?>" rel="prev">&laquo; Anterior</a>
            <?php else: ?>
                <span class="page-link">&laquo; Anterior</span>
            <?php endif; ?>
        </li>

        <?php for ($i = 1; $i <= $paginas; $i++): ?>
            <li class="page-item<?= $i === $pagina ? ' active' : '' ?>">
                <?php if ($i === $pagina): ?>
                    <span class="page-link" aria-current="page"><?= $i ?></span>
                <?php else: ?>
                    <a class="page-link" href="<?= e(page_url($i)) ?>" aria-label="Página <?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            </li>
        <?php endfor; ?>

        <li class="page-item<?= $pagina < $paginas ? '' : ' disabled' ?>">
            <?php if ($pagina < $paginas): ?>
                <a class="page-link" href="<?= e(page_url($pagina + 1)) ?>" rel="next">Seguinte &raquo;</a>
            <?php else: ?>
                <span class="page-link">Seguinte &raquo;</span>
            <?php endif; ?>
        </li>

    </ul>
</nav>
<?php endif; ?>