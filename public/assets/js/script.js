// Jornal Online — script.js
// (O menu responsivo do site público é tratado pelo Bootstrap.)

// Confirmação antes de submeter formulários com data-confirm (ex.: eliminar uma notícia).
(function () {
    document.addEventListener('submit', function (e) {
        var mensagem = e.target.getAttribute('data-confirm');

        if (mensagem && !window.confirm(mensagem)) {
            e.preventDefault();
        }
    });
})();