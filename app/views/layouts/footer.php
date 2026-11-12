<?php
/*
 * Rodapé comum a todas as páginas públicas (fecha <main>, <body> e <html>).
 */
require_once __DIR__ . '/../helpers.php';
?>
        </div>
    </main>

    <footer class="site-footer py-4 mt-auto">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">

            <p class="mb-0 small">&copy; <?= date('Y') ?> Jornal Online. Todos os direitos reservados.</p>

            <ul class="nav small">
                <li class="nav-item"><a class="nav-link px-2" href="<?= url('categorias') ?>">Categorias</a></li>
                <li class="nav-item"><a class="nav-link px-2" href="<?= url('sobre') ?>">Sobre Nós</a></li>
                <li class="nav-item"><a class="nav-link px-2" href="<?= url('login') ?>">Administração</a></li>
            </ul>

        </div>
    </footer>

    <!-- Bootstrap 5 (menu responsivo e dropdown) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"></script>

    <script src="<?= asset('js/script.js') ?>"></script>
</body>
</html>