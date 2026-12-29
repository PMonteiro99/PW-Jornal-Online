const API = '/api/users';

const lista = document.getElementById('lista');
const formulario = document.getElementById('formulario');
const mensagem = document.getElementById('mensagem');
const cancelar = document.getElementById('cancelar');

// id do jornalista em edição (null = estamos a criar um novo)
let idEmEdicao = null;

// Faz um pedido à API. Se a resposta for um erro (4xx ou 5xx), lança a mensagem recebida.
async function pedir(url, metodo = 'GET', dados = null) {
  const opcoes = { method: metodo };

  if (dados) {
    opcoes.headers = { 'Content-Type': 'application/json' };
    opcoes.body = JSON.stringify(dados);
  }

  const resposta = await fetch(url, opcoes);
  const resultado = await resposta.json();

  if (!resposta.ok) throw new Error(resultado.message);
  return resultado;
}

function mostrarMensagem(texto, tipo) {
  mensagem.textContent = texto;
  mensagem.className = 'mensagem ' + tipo; // "sucesso" ou "erro"
  mensagem.hidden = false;
}

function criarBotao(texto, classe, acao) {
  const botao = document.createElement('button');
  botao.type = 'button';
  botao.textContent = texto;
  botao.className = classe;
  botao.addEventListener('click', acao);
  return botao;
}

// GET /api/users: preenche a tabela
async function carregarLista() {
  try {
    const jornalistas = await pedir(API);
    lista.innerHTML = '';

    jornalistas.forEach(jornalista => {
      const linha = lista.insertRow();
      // textContent mostra o valor como texto, por isso nunca é executado como HTML
      linha.insertCell().textContent = jornalista.name;
      linha.insertCell().textContent = jornalista.email;
      linha.insertCell().textContent = new Date(jornalista.created_at).toLocaleDateString('pt-PT');

      linha.insertCell().append(
        criarBotao('Editar', 'secundario', () => editar(jornalista.id)),
        criarBotao('Apagar', 'perigo', () => apagar(jornalista))
      );
    });
  } catch (erro) {
    mostrarMensagem(erro.message, 'erro');
  }
}

// GET /api/users/:id: coloca os dados do jornalista no formulário
async function editar(id) {
  try {
    const jornalista = await pedir(`${API}/${id}`);

    idEmEdicao = id;
    document.getElementById('name').value = jornalista.name;
    document.getElementById('email').value = jornalista.email;
    document.getElementById('password').value = '';
    document.getElementById('titulo-formulario').textContent = 'Editar jornalista';
    document.getElementById('ajuda-password').textContent = 'Deixa em branco para manter a atual.';
    cancelar.hidden = false;
    document.getElementById('name').focus();
  } catch (erro) {
    mostrarMensagem(erro.message, 'erro');
  }
}

// DELETE /api/users/:id
async function apagar(jornalista) {
  if (!confirm(`Apagar o jornalista ${jornalista.name}?`)) return;

  try {
    const resultado = await pedir(`${API}/${jornalista.id}`, 'DELETE');
    if (idEmEdicao === jornalista.id) limparFormulario();
    mostrarMensagem(resultado.message, 'sucesso');
    carregarLista();
  } catch (erro) {
    mostrarMensagem(erro.message, 'erro');
  }
}

// Volta ao modo "Novo jornalista"
function limparFormulario() {
  idEmEdicao = null;
  formulario.reset();
  document.getElementById('titulo-formulario').textContent = 'Novo jornalista';
  document.getElementById('ajuda-password').textContent = 'Mínimo de 8 caracteres.';
  cancelar.hidden = true;
}

// POST /api/users (criar) ou PUT /api/users/:id (editar)
formulario.addEventListener('submit', async evento => {
  evento.preventDefault(); // impede o browser de recarregar a página

  const dados = {
    name: document.getElementById('name').value,
    email: document.getElementById('email').value,
    password: document.getElementById('password').value
  };

  try {
    if (idEmEdicao) {
      await pedir(`${API}/${idEmEdicao}`, 'PUT', dados);
      mostrarMensagem('Jornalista atualizado com sucesso.', 'sucesso');
    } else {
      await pedir(API, 'POST', dados);
      mostrarMensagem('Jornalista criado com sucesso.', 'sucesso');
    }
    limparFormulario();
    carregarLista();
  } catch (erro) {
    mostrarMensagem(erro.message, 'erro');
  }
});

cancelar.addEventListener('click', limparFormulario);

carregarLista();
