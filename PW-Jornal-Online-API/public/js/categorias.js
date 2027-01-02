const API = '/api/categories';

const lista = document.getElementById('lista');
const total = document.getElementById('total');
const formulario = document.getElementById('formulario');
const formularioPesquisa = document.getElementById('formulario-pesquisa');
const mensagem = document.getElementById('mensagem');
const cancelar = document.getElementById('cancelar');
const tituloFormulario = document.getElementById('titulo-formulario');

// Id da categoria que está a ser editada (null quando se cria uma nova)
let idEmEdicao = null;

// Fazer pedidos à API
async function pedir(url, metodo = 'GET', dados = null) {
    const opcoes = { method: metodo };

    if (dados) {
        opcoes.headers = { 'Content-Type': 'application/json' };
        opcoes.body = JSON.stringify(dados);
    }

    const resposta = await fetch(url, opcoes);
    const resultado = await resposta.json();

    // Os erros da API (400, 404, 409...) trazem uma mensagem para mostrar
    if (!resposta.ok) {
        throw new Error(resultado.message);
    }

    return resultado;
}

// Mostrar mensagens de sucesso ou de erro
function mostrarMensagem(texto, tipo) {
    mensagem.textContent = texto;
    mensagem.className = 'alert alert-' + tipo;
    mensagem.hidden = false;
}

// Criar um botão da tabela
function criarBotao(texto, classe, acao) {
    const botao = document.createElement('button');

    botao.type = 'button';
    botao.textContent = texto;
    botao.className = 'btn btn-sm ' + classe;
    botao.addEventListener('click', acao);

    return botao;
}

// Carregar a lista (com o filtro por nome, se existir)
async function carregarLista() {
    try {
        const nome = document.getElementById('pesquisa').value.trim();
        const url = nome ? `${API}?name=${encodeURIComponent(nome)}` : API;

        const categorias = await pedir(url);

        lista.innerHTML = '';
        total.textContent = categorias.length + (categorias.length === 1 ? ' categoria' : ' categorias');

        if (categorias.length === 0) {
            const linha = lista.insertRow();
            const celula = linha.insertCell();

            celula.colSpan = 4;
            celula.className = 'text-center text-muted py-4';
            celula.textContent = 'Não existem categorias.';
            return;
        }

        categorias.forEach(categoria => {
            const linha = lista.insertRow();

            // textContent nunca interpreta HTML, por isso não há XSS
            linha.insertCell().textContent = categoria.id;
            linha.insertCell().textContent = categoria.name;
            linha.insertCell().textContent = categoria.description;

            const acoes = linha.insertCell();
            acoes.className = 'text-nowrap';
            acoes.append(
                criarBotao('Editar', 'btn-warning me-1', () => editar(categoria.id)),
                criarBotao('Apagar', 'btn-danger', () => apagar(categoria))
            );
        });

    } catch (erro) {
        mostrarMensagem(erro.message, 'danger');
    }
}

// Passar uma categoria para o formulário, para a editar
async function editar(id) {
    try {
        const categoria = await pedir(`${API}/${id}`);

        idEmEdicao = id;

        document.getElementById('name').value = categoria.name;
        document.getElementById('description').value = categoria.description;

        tituloFormulario.textContent = 'Editar Categoria';
        cancelar.hidden = false;
        document.getElementById('name').focus();

    } catch (erro) {
        mostrarMensagem(erro.message, 'danger');
    }
}

// Apagar uma categoria (a API recusa se tiver notícias associadas)
async function apagar(categoria) {
    if (!confirm(`Queres apagar a categoria "${categoria.name}"?`)) {
        return;
    }

    try {
        const resultado = await pedir(`${API}/${categoria.id}`, 'DELETE');

        if (idEmEdicao === categoria.id) {
            limparFormulario();
        }

        mostrarMensagem(resultado.message, 'success');
        carregarLista();

    } catch (erro) {
        mostrarMensagem(erro.message, 'danger');
    }
}

// Voltar o formulário ao estado inicial (criar)
function limparFormulario() {
    idEmEdicao = null;
    formulario.reset();

    tituloFormulario.textContent = 'Nova Categoria';
    cancelar.hidden = true;
}

// Guardar: cria (POST) ou atualiza (PUT), conforme o estado do formulário
formulario.addEventListener('submit', async evento => {
    evento.preventDefault();

    const dados = {
        name: document.getElementById('name').value,
        description: document.getElementById('description').value
    };

    try {
        if (idEmEdicao) {
            await pedir(`${API}/${idEmEdicao}`, 'PUT', dados);
        } else {
            await pedir(API, 'POST', dados);
        }

        mostrarMensagem(
            idEmEdicao ? 'A categoria foi atualizada com sucesso.' : 'A categoria foi criada com sucesso.',
            'success'
        );

        limparFormulario();
        carregarLista();

    } catch (erro) {
        mostrarMensagem(erro.message, 'danger');
    }
});

// Pesquisar por nome
formularioPesquisa.addEventListener('submit', evento => {
    evento.preventDefault();
    carregarLista();
});

cancelar.addEventListener('click', limparFormulario);

carregarLista();