<?php
/*
 * Rodapé comum à área reservada (fecha <main>, <body> e <html>).
 */
require_once __DIR__ . '/../helpers.php';
?>
        </div>
    </main>

    <footer class="panel-footer">
        <p>&copy; <?= date('Y') ?> Jornal Online &middot; Área reservada à equipa editorial</p>
    </footer>

    <script src="<?= asset('js/script.js') ?>"></script>
</body>
</html>
