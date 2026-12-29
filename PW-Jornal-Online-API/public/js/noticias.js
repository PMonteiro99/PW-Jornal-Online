const API = '/api/articles';

const lista = document.getElementById('lista');
const formulario = document.getElementById('formulario');
const mensagem = document.getElementById('mensagem');
const cancelar = document.getElementById('cancelar');

let idEmEdicao = null;

// Fazer pedidos à API
async function pedir(url, metodo = 'GET', dados = null) {
    const opcoes = {
        method: metodo
    };

    if (dados) {
        opcoes.headers = {
            'Content-Type': 'application/json'
        };

        opcoes.body = JSON.stringify(dados);
    }

    const resposta = await fetch(url, opcoes);
    const resultado = await resposta.json();

    if (!resposta.ok) {
        throw new Error(resultado.message);
    }

    return resultado;
}

// Mostrar mensagens
function mostrarMensagem(texto, tipo) {
    mensagem.textContent = texto;
    mensagem.className = 'alert alert-' + tipo;
    mensagem.hidden = false;
}

// Criar botões
function criarBotao(texto, classe, acao) {
    const botao = document.createElement('button');

    botao.type = 'button';
    botao.textContent = texto;
    botao.className = 'btn btn-sm ' + classe;

    botao.addEventListener('click', acao);

    return botao;
}

// Carregar notícias
async function carregarLista() {
    try {
        const title = document.getElementById('pesquisa').value;
        const category_id = document.getElementById('filtro-categoria').value;

        let url = API;

        const parametros = [];

        if (title) {
            parametros.push('title=' + encodeURIComponent(title));
        }

        if (category_id) {
            parametros.push('category_id=' + encodeURIComponent(category_id));
        }

        if (parametros.length > 0) {
            url += '?' + parametros.join('&');
        }

        const noticias = await pedir(url);

        lista.innerHTML = '';

        noticias.forEach(noticia => {
            const linha = lista.insertRow();

            linha.insertCell().textContent = noticia.id;
            linha.insertCell().textContent = noticia.title;
            linha.insertCell().textContent = noticia.category_id;
            linha.insertCell().textContent = noticia.author_id;

            const acoes = linha.insertCell();

            acoes.append(
                criarBotao('Editar', 'btn-warning me-1', () => editar(noticia.id)),
                criarBotao('Apagar', 'btn-danger', () => apagar(noticia))
            );
        });

    } catch (erro) {
        mostrarMensagem(erro.message, 'danger');
    }
}

// Editar notícia
async function editar(id) {
    try {
        const noticia = await pedir(`${API}/${id}`);

        idEmEdicao = id;

        document.getElementById('title').value = noticia.title;
        document.getElementById('summary').value = noticia.summary;
        document.getElementById('content').value = noticia.content;
        document.getElementById('image').value = noticia.image || '';
        document.getElementById('category_id').value = noticia.category_id;
        document.getElementById('author_id').value = noticia.author_id;

        document.getElementById('titulo-formulario').textContent = 'Editar Notícia';

        cancelar.hidden = false;

    } catch (erro) {
        mostrarMensagem(erro.message, 'danger');
    }
}

// Apagar notícia
async function apagar(noticia) {
    if (!confirm(`Queres apagar a notícia "${noticia.title}"?`)) {
        return;
    }

    try {
        const resultado = await pedir(`${API}/${noticia.id}`, 'DELETE');

        if (idEmEdicao === noticia.id) {
            limparFormulario();
        }

        mostrarMensagem(resultado.message, 'success');

        carregarLista();

    } catch (erro) {
        mostrarMensagem(erro.message, 'danger');
    }
}

// Limpar formulário
function limparFormulario() {
    idEmEdicao = null;

    formulario.reset();

    document.getElementById('titulo-formulario').textContent = 'Nova Notícia';

    cancelar.hidden = true;
}

// Criar ou atualizar notícia
formulario.addEventListener('submit', async evento => {
    evento.preventDefault();

    const dados = {
        title: document.getElementById('title').value,
        summary: document.getElementById('summary').value,
        content: document.getElementById('content').value,
        image: document.getElementById('image').value || null,
        category_id: Number(document.getElementById('category_id').value),
        author_id: Number(document.getElementById('author_id').value)
    };

    try {
        if (idEmEdicao) {
            await pedir(`${API}/${idEmEdicao}`, 'PUT', dados);

            mostrarMensagem('Notícia atualizada com sucesso.', 'success');

        } else {
            await pedir(API, 'POST', dados);

            mostrarMensagem('Notícia criada com sucesso.', 'success');
        }

        limparFormulario();

        carregarLista();

    } catch (erro) {
        mostrarMensagem(erro.message, 'danger');
    }
});

// Filtrar notícias
document.getElementById('filtrar').addEventListener('click', carregarLista);

// Cancelar edição
cancelar.addEventListener('click', limparFormulario);

// Carregar notícias ao abrir a página
carregarLista();