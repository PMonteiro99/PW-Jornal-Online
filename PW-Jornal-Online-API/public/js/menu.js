// Menu comum a todas as páginas.
// Cada página só precisa de ter <header id="topo"></header>, de carregar css/menu.css e este ficheiro.

// Tudo fica dentro de uma função, para as variáveis do menu não colidirem com as do ficheiro da página
(function () {
    const ligacoes = [
        { texto: 'Notícias', href: 'noticias.html' },
        { texto: 'Categorias', href: 'categorias.html' },
        { texto: 'Jornalistas', href: 'jornalistas.html' },
        { texto: 'Documentação', href: '/api-docs' }
    ];

    // A ligação da página atual fica destacada
    const paginaAtual = location.pathname.split('/').pop();

    const itens = ligacoes.map(ligacao => {
        const ativa = ligacao.href === paginaAtual;

        return `
            <li>
                <a class="menu-ligacao${ativa ? ' ativa' : ''}" href="${ligacao.href}"${ativa ? ' aria-current="page"' : ''}>
                    ${ligacao.texto}
                </a>
            </li>`;
    }).join('');

    document.getElementById('topo').innerHTML = `
        <nav class="menu-conteudo" aria-label="Menu principal">
            <a class="menu-marca" href="noticias.html">Jornal Online</a>

            <button type="button" class="menu-botao" aria-controls="menu-lista"
                    aria-expanded="false" aria-label="Abrir o menu">&#9776;</button>

            <ul id="menu-lista" class="menu-lista">${itens}</ul>
        </nav>`;

    // No telemóvel, o botão abre e fecha a lista
    const botao = document.querySelector('.menu-botao');
    const lista = document.getElementById('menu-lista');

    botao.addEventListener('click', () => {
        const aberta = lista.classList.toggle('aberta');
        botao.setAttribute('aria-expanded', aberta);
    });
})();