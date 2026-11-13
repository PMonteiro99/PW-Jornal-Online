<?php
/*
 * Rodapé comum a todas as páginas públicas (fecha <main>, <body> e <html>).
 * Usa $categories (enviado pelo Controller) para listar as secções do jornal.
 */
require_once __DIR__ . '/../helpers.php';

$categoriasRodape = $categories ?? [];
?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">

            <div class="row g-4 g-lg-5 site-footer__top">

                <div class="col-12 col-lg-4">
                    <a class="site-footer__brand" href="<?= url('/') ?>">Jornal<span>Online</span></a>
                    <p class="site-footer__about">
                        Notícias organizadas por secções, escritas pela nossa redação e revistas
                        pela equipa editorial antes de serem publicadas.
                    </p>
                </div>

                <nav class="col-6 col-md-4 col-lg-3 offset-lg-1" aria-labelledby="rodape-seccoes">
                    <h2 class="site-footer__heading" id="rodape-seccoes">Secções</h2>
                    <ul class="site-footer__links">
                        <?php foreach (array_slice($categoriasRodape, 0, 8) as $categoria): ?>
                            <li><a href="<?= category_url($categoria->getId()) ?>"><?= e($categoria->getName()) ?></a></li>
                        <?php endforeach; ?>
                        <li><a href="<?= url('categorias') ?>">Todas as categorias</a></li>
                    </ul>
                </nav>

                <nav class="col-6 col-md-4 col-lg-2" aria-labelledby="rodape-jornal">
                    <h2 class="site-footer__heading" id="rodape-jornal">O jornal</h2>
                    <ul class="site-footer__links">
                        <li><a href="<?= url('/') ?>">Início</a></li>
                        <li><a href="<?= url('noticias') ?>">Últimas notícias</a></li>
                        <li><a href="<?= url('sobre') ?>">Sobre Nós</a></li>
                    </ul>
                </nav>

                <nav class="col-12 col-md-4 col-lg-2" aria-labelledby="rodape-equipa">
                    <h2 class="site-footer__heading" id="rodape-equipa">Equipa</h2>
                    <ul class="site-footer__links">
                        <li><a href="<?= url('login') ?>">Administração</a></li>
                    </ul>
                </nav>

            </div>

            <div class="site-footer__bottom">
                <p class="mb-0">&copy; <?= date('Y') ?> Jornal Online. Todos os direitos reservados.</p>
                <p class="mb-0">Projeto de Programação Web &middot; ESTG &middot; IPVC</p>
            </div>

        </div>
    </footer>

    <!-- Bootstrap 5 (menu responsivo e dropdown) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"></script>

    <script src="<?= asset('js/script.js') ?>"></script>
</body>
</html>
