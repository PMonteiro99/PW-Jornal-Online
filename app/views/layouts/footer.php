<?php
/*
 * Rodapé comum a todas as páginas públicas (fecha <main>, <body> e <html>).
 */
require_once __DIR__ . '/../helpers.php';
?>
            </div>
        </main>

        <footer class="site-footer">
            <div class="container site-footer__inner">

                <p>&copy; <?= date('Y') ?> Jornal Online. Todos os direitos reservados.</p>

                <p>
                    <a href="<?= url('categories') ?>">Categorias</a>
                    &nbsp;|&nbsp;
                    <a href="<?= url('about') ?>">Sobre Nós</a>
                    &nbsp;|&nbsp;
                    <a href="<?= url('login') ?>">Administração</a>
                </p>

            </div>
        </footer>

    </div>

    <script src="<?= asset('js/script.js') ?>"></script>
</body>
</html>