const Category = require('../models/category.model.js');

// Lê os dados do pedido e retira os espaços a mais
const lerDados = body => {
  const dados = body || {};

  return {
    name: String(dados.name || '').trim(),
    description: String(dados.description || '').trim()
  };
};

// Valida os dados da categoria. Devolve a mensagem de erro ou null se estiver tudo certo.
const validar = dados => {
  if (!dados.name) return 'O nome é obrigatório.';
  if (dados.name.length > 100) return 'O nome não pode ultrapassar 100 caracteres.';

  if (!dados.description) return 'A descrição é obrigatória.';

  return null;
};

// Converte o id do URL em número. Um id inválido passa a 0, que nunca existe (404).
const lerId = req => Number(req.params.id) || 0;

// Transforma um erro do model na resposta HTTP correta
const responderErro = (err, res) => {
  if (err.category === 'not_found') {
    res.status(404).send({ message: 'Não foi encontrada a categoria indicada.' });
  } else if (err.code === 'ER_DUP_ENTRY') {
    res.status(409).send({ message: 'Já existe uma categoria com este nome.' });
  } else if (err.code === 'ER_ROW_IS_REFERENCED_2') {
    res.status(409).send({ message: 'Esta categoria tem notícias associadas e não pode ser apagada.' });
  } else {
    res.status(500).send({ message: 'Ocorreu um erro ao processar o pedido.' });
  }
};

// Devolver todas as categorias (ou filtrar pelo nome, total ou parcial)
exports.selectAll = (req, res) => {
  const name = String(req.query.name || '').trim();

  Category.selectAll(name, (err, data) => {
    if (err) return responderErro(err, res);
    res.send(data);
  });
};

// Devolver uma categoria pelo id
exports.findById = (req, res) => {
  Category.findById(lerId(req), (err, data) => {
    if (err) return responderErro(err, res);
    res.send(data);
  });
};

// Inserir uma nova categoria
exports.insert = (req, res) => {
  const dados = lerDados(req.body);
  const erro = validar(dados);

  if (erro) return res.status(400).send({ message: erro });

  Category.insert(new Category(dados), (err, data) => {
    if (err) return responderErro(err, res);
    res.status(201).send(data);
  });
};

// Atualizar uma categoria pelo id
exports.update = (req, res) => {
  const dados = lerDados(req.body);
  const erro = validar(dados);

  if (erro) return res.status(400).send({ message: erro });

  Category.updateById(lerId(req), new Category(dados), (err, data) => {
    if (err) return responderErro(err, res);
    res.send(data);
  });
};

// Apagar uma categoria pelo id
exports.delete = (req, res) => {
  Category.delete(lerId(req), (err, data) => {
    if (err) return responderErro(err, res);
    res.send({ message: 'A categoria foi eliminada com sucesso.' });
  });
};