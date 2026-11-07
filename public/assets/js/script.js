// Jornal Online — script.js
// Menu responsivo: abre/fecha a navegação em ecrãs pequenos.
(function () {
    var botao = document.querySelector('.nav-toggle');
    var menu = document.getElementById('menu-principal');

    if (!botao || !menu) {
        return;
    }

    function definirEstado(aberto) {
        botao.setAttribute('aria-expanded', aberto ? 'true' : 'false');
        menu.classList.toggle('is-open', aberto);
    }

    botao.addEventListener('click', function () {
        definirEstado(botao.getAttribute('aria-expanded') !== 'true');
    });

    // Fechar com a tecla Esc
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            definirEstado(false);
        }
    });
})();