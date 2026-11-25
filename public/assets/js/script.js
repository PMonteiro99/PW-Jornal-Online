// Jornal Online — script.js
// (O menu responsivo do site público é tratado pelo Bootstrap.)

// Confirmação antes de submeter formulários com data-confirm (ex.: eliminar uma notícia).
// Mostra uma janela própria do site (em vez do confirm() do navegador). Atributos do <form>:
//   data-confirm         mensagem (obrigatório)
//   data-confirm-title   título da janela        (por omissão: "Confirmar ação")
//   data-confirm-item    nome do elemento afetado (ex.: título da notícia; opcional)
//   data-confirm-button  texto do botão de confirmação (por omissão: "Confirmar")
// Ao confirmar, o próprio formulário POST é submetido (com o seu token CSRF).
(function () {
    var dialogo = null;
    var formPendente = null;
    var focoAnterior = null;
    var cliqueNoFundo = false;

    var suportaDialog = typeof HTMLDialogElement === 'function';

    function criarElemento(tag, classe, texto) {
        var el = document.createElement(tag);

        if (classe) {
            el.className = classe;
        }
        if (texto) {
            el.textContent = texto;
        }

        return el;
    }

    // Cria a janela uma única vez (o texto é sempre inserido com textContent: sem risco de XSS).
    function criarDialogo() {
        var d = criarElemento(suportaDialog ? 'dialog' : 'div', 'confirm-dialog');
        d.setAttribute('role', 'alertdialog');
        d.setAttribute('aria-modal', 'true');
        d.setAttribute('aria-labelledby', 'confirm-dialog-titulo');
        d.setAttribute('aria-describedby', 'confirm-dialog-mensagem');

        var caixa = criarElemento('div', 'confirm-dialog__box');

        var fechar = criarElemento('button', 'confirm-dialog__close');
        fechar.type = 'button';
        fechar.setAttribute('aria-label', 'Fechar');
        fechar.innerHTML = '<span aria-hidden="true">&times;</span>';

        var cabecalho = criarElemento('div', 'confirm-dialog__head');
        var icone = criarElemento('span', 'confirm-dialog__icon');
        icone.setAttribute('aria-hidden', 'true');
        icone.innerHTML = '<svg viewBox="0 0 24 24" width="24" height="24"><path d="M12 9v4m0 4h.01M10.3 3.9 2.4 17.6A2 2 0 0 0 4.1 20.6h15.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>';
        var titulo = criarElemento('h2', 'confirm-dialog__title');
        titulo.id = 'confirm-dialog-titulo';
        cabecalho.appendChild(icone);
        cabecalho.appendChild(titulo);

        var item = criarElemento('p', 'confirm-dialog__item');
        var mensagem = criarElemento('p', 'confirm-dialog__text');
        mensagem.id = 'confirm-dialog-mensagem';

        var acoes = criarElemento('div', 'confirm-dialog__actions');
        var cancelar = criarElemento('button', 'btn btn--ghost', 'Cancelar');
        cancelar.type = 'button';
        var confirmar = criarElemento('button', 'btn btn--danger');
        confirmar.type = 'button';
        acoes.appendChild(cancelar);
        acoes.appendChild(confirmar);

        caixa.appendChild(fechar);
        caixa.appendChild(cabecalho);
        caixa.appendChild(item);
        caixa.appendChild(mensagem);
        caixa.appendChild(acoes);
        d.appendChild(caixa);

        cancelar.addEventListener('click', fecharDialogo);
        fechar.addEventListener('click', fecharDialogo);

        confirmar.addEventListener('click', function () {
            var form = formPendente;

            if (!form) {
                return;
            }

            confirmar.disabled = true;
            cancelar.disabled = true;
            form.setAttribute('data-confirmado', 'true');
            // submit() não volta a disparar o evento "submit": envia o POST tal como está.
            HTMLFormElement.prototype.submit.call(form);
        });

        // Fechar ao clicar no fundo escurecido (fora da caixa). Cliques no conteúdo não fecham,
        // nem um clique que comece dentro da caixa e termine fora (ex.: ao selecionar texto).
        d.addEventListener('mousedown', function (e) {
            cliqueNoFundo = e.target === d;
        });
        d.addEventListener('click', function (e) {
            if (e.target === d && cliqueNoFundo) {
                fecharDialogo();
            }
            cliqueNoFundo = false;
        });

        // Tecla Esc: com <dialog> o navegador dispara "cancel"; sem <dialog>, tratamos aqui.
        d.addEventListener('cancel', function (e) {
            e.preventDefault();
            fecharDialogo();
        });
        d.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                e.preventDefault();
                fecharDialogo();
                return;
            }

            // Tab e Shift+Tab circulam apenas pelos botões da janela.
            if (e.key === 'Tab') {
                var focaveis = [fechar, cancelar, confirmar].filter(function (b) {
                    return !b.disabled;
                });
                var primeiro = focaveis[0];
                var ultimo = focaveis[focaveis.length - 1];

                if (e.shiftKey && document.activeElement === primeiro) {
                    e.preventDefault();
                    ultimo.focus();
                } else if (!e.shiftKey && document.activeElement === ultimo) {
                    e.preventDefault();
                    primeiro.focus();
                }
            }
        });

        document.body.appendChild(d);

        return {
            el: d,
            titulo: titulo,
            item: item,
            mensagem: mensagem,
            cancelar: cancelar,
            confirmar: confirmar
        };
    }

    function abrirDialogo(form) {
        if (!dialogo) {
            dialogo = criarDialogo();
        }

        formPendente = form;
        focoAnterior = document.activeElement;

        var nome = form.getAttribute('data-confirm-item') || '';

        dialogo.titulo.textContent = form.getAttribute('data-confirm-title') || 'Confirmar ação';
        dialogo.mensagem.textContent = form.getAttribute('data-confirm');
        dialogo.item.textContent = nome;
        dialogo.item.hidden = nome === '';
        dialogo.confirmar.textContent = form.getAttribute('data-confirm-button') || 'Confirmar';
        dialogo.confirmar.disabled = false;
        dialogo.cancelar.disabled = false;

        if (suportaDialog) {
            dialogo.el.showModal();
        } else {
            dialogo.el.classList.add('is-open');
        }

        document.body.classList.add('has-dialog');

        // O foco começa em "Cancelar" (a opção segura).
        dialogo.cancelar.focus();
    }

    function fecharDialogo() {
        if (!dialogo) {
            return;
        }

        if (suportaDialog) {
            if (dialogo.el.open) {
                dialogo.el.close();
            }
        } else {
            dialogo.el.classList.remove('is-open');
        }

        document.body.classList.remove('has-dialog');
        formPendente = null;

        // Devolver o foco ao botão que abriu a janela.
        if (focoAnterior && typeof focoAnterior.focus === 'function') {
            focoAnterior.focus();
        }
        focoAnterior = null;
    }

    document.addEventListener('submit', function (e) {
        var form = e.target;

        if (!form.hasAttribute('data-confirm') || form.getAttribute('data-confirmado') === 'true') {
            return;
        }

        e.preventDefault();
        abrirDialogo(form);
    });

    // Ao voltar à página com o botão "Recuar" (cache do navegador), repor o estado inicial.
    window.addEventListener('pageshow', function (e) {
        if (!e.persisted) {
            return;
        }

        document.querySelectorAll('form[data-confirmado]').forEach(function (form) {
            form.removeAttribute('data-confirmado');
        });
        fecharDialogo();
    });
})();

// Imagens das notícias (data-fallback, geradas por article_image()): se não carregarem
// (ex.: URL externo indisponível), são trocadas pelo mesmo bloco "Jornal Online" usado sem imagem.
(function () {
    function substituir(img) {
        var bloco = document.createElement('div');
        // Mantém as classes da imagem (w-100 h-100, form-preview...), para o bloco ocupar o mesmo espaço
        bloco.className = 'img-placeholder d-flex align-items-center justify-content-center ' + img.className;
        bloco.setAttribute('role', 'img');
        bloco.setAttribute('aria-label', 'Imagem indisponível');
        bloco.appendChild(document.createElement('span')).textContent = 'Jornal Online';
        img.replaceWith(bloco);
    }

    // O evento "error" não sobe na árvore: escuta-se na fase de captura.
    document.addEventListener('error', function (e) {
        if (e.target.tagName === 'IMG' && e.target.hasAttribute('data-fallback')) {
            substituir(e.target);
        }
    }, true);

    // Imagens que já falharam antes de este script carregar
    document.querySelectorAll('img[data-fallback]').forEach(function (img) {
        if (img.complete && img.naturalWidth === 0) {
            substituir(img);
        }
    });
})();