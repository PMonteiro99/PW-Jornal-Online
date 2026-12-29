const Article = require('../models/article.model.js');

// Lê os dados do pedido e retira os espaços a mais
const lerDados = body => {
  const dados = body || {};

  return {
    title: String(dados.title || '').trim(),
    summary: String(dados.summary || '').trim(),
    content: String(dados.content || '').trim(),
    image: dados.image || null,
    category_id: Number(dados.category_id) || 0,
    author_id: Number(dados.author_id) || 0
  };
};

// Valida os dados da notícia
const validar = dados => {
  if (!dados.title) return 'O título é obrigatório.';
  if (dados.title.length > 255) return 'O título não pode ultrapassar 255 caracteres.';

  if (!dados.summary) return 'O resumo é obrigatório.';
  if (!dados.content) return 'O conteúdo é obrigatório.';

  if (!dados.category_id) return 'A categoria é obrigatória.';
  if (!dados.author_id) return 'O autor é obrigatório.';

  return null;
};

// Converte o id do URL em número
const lerId = req => Number(req.params.id) || 0;

// Transforma um erro do model na resposta HTTP correta
const responderErro = (err, res) => {
  if (err.article === 'not_found') {
    res.status(404).send({
      message: 'Não foi encontrada a notícia indicada.'
    });
  } else if (err.code === 'ER_NO_REFERENCED_ROW_2') {
    res.status(400).send({
      message: 'A categoria ou o autor indicado não existe.'
    });
  } else {
    res.status(500).send({
      message: 'Ocorreu um erro ao processar o pedido.'
    });
  }
};

// Devolver todas as notícias ou filtrar por título e categoria
exports.selectAll = (req, res) => {
  const title = String(req.query.title || '').trim();
  const category_id = Number(req.query.category_id) || 0;

  Article.selectAll(title, category_id, (err, data) => {
    if (err) return responderErro(err, res);

    res.send(data);
  });
};

// Devolver uma notícia pelo id
exports.findById = (req, res) => {
  Article.findById(lerId(req), (err, data) => {
    if (err) return responderErro(err, res);

    res.send(data);
  });
};

// Inserir uma nova notícia
exports.insert = (req, res) => {
  const dados = lerDados(req.body);
  const erro = validar(dados);

  if (erro) {
    return res.status(400).send({
      message: erro
    });
  }

  Article.insert(new Article(dados), (err, data) => {
    if (err) return responderErro(err, res);

    res.status(201).send(data);
  });
};

// Atualizar uma notícia pelo id
exports.update = (req, res) => {
  const dados = lerDados(req.body);
  const erro = validar(dados);

  if (erro) {
    return res.status(400).send({
      message: erro
    });
  }

  Article.updateById(lerId(req), new Article(dados), (err, data) => {
    if (err) return responderErro(err, res);

    res.send(data);
  });
};

// Apagar uma notícia pelo id
exports.delete = (req, res) => {
  Article.delete(lerId(req), (err, data) => {
    if (err) return responderErro(err, res);

    res.send({
      message: 'A notícia foi eliminada com sucesso.'
    });
  });
};