// Menu comum a todas as páginas.
// Cada página só precisa de ter <header id="topo"></header> e de carregar este ficheiro.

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
        <li class="nav-item">
            <a class="nav-link${ativa ? ' active' : ''}" href="${ligacao.href}"${ativa ? ' aria-current="page"' : ''}>
                ${ligacao.texto}
            </a>
        </li>`;
}).join('');

document.getElementById('topo').innerHTML = `
    <nav class="navbar navbar-expand-md navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="noticias.html">Jornal Online</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#menu" aria-controls="menu" aria-expanded="false"
                    aria-label="Abrir o menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">${itens}</ul>
            </div>
        </div>
    </nav>`;