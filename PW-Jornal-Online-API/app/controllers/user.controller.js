const bcrypt = require('bcryptjs');
const User = require('../models/user.model.js');

// Lê os dados do pedido e retira os espaços a mais
const lerDados = body => {
  const dados = body || {};
  return {
    name: String(dados.name || '').trim(),
    email: String(dados.email || '').trim(),
    password: String(dados.password || '')
  };
};

// Valida os dados. Devolve a mensagem de erro ou null se estiver tudo certo.
const validar = (dados, passwordObrigatoria) => {
  if (!dados.name) return 'O nome é obrigatório.';
  if (dados.name.length > 100) return 'O nome não pode ultrapassar 100 caracteres.';

  if (!dados.email) return 'O email é obrigatório.';
  if (dados.email.length > 150) return 'O email não pode ultrapassar 150 caracteres.';
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(dados.email)) return 'O email não tem um formato válido.';

  if (passwordObrigatoria && !dados.password) return 'A palavra-passe é obrigatória.';
  if (dados.password && dados.password.length < 8) return 'A palavra-passe deve ter pelo menos 8 caracteres.';
  if (dados.password.length > 72) return 'A palavra-passe não pode ultrapassar 72 caracteres.';

  return null;
};

// Converte o id do URL em número. Um id inválido passa a 0, que nunca existe (404).
const lerId = req => Number(req.params.id) || 0;

// Transforma um erro do model na resposta HTTP correta
const responderErro = (err, res) => {
  if (err.user === 'not_found') {
    res.status(404).send({ message: 'Não foi encontrado o jornalista indicado.' });
  } else if (err.code === 'ER_DUP_ENTRY') {
    res.status(409).send({ message: 'Já existe um utilizador com este email.' });
  } else if (err.code === 'ER_ROW_IS_REFERENCED_2') {
    res.status(409).send({ message: 'Este jornalista tem notícias associadas e não pode ser apagado.' });
  } else {
    res.status(500).send({ message: 'Ocorreu um erro ao processar o pedido.' });
  }
};

// Devolver todos os jornalistas
exports.selectAll = (req, res) => {
  User.selectAll((err, data) => {
    if (err) return responderErro(err, res);
    res.send(data);
  });
};

// Devolver um jornalista pelo id
exports.findById = (req, res) => {
  User.findById(lerId(req), (err, data) => {
    if (err) return responderErro(err, res);
    res.send(data);
  });
};

// Inserir um novo jornalista
exports.insert = (req, res) => {
  const dados = lerDados(req.body);
  const erro = validar(dados, true);
  if (erro) return res.status(400).send({ message: erro });

  // Guardar apenas o hash da palavra-passe
  bcrypt.hash(dados.password, 10, (err, hash) => {
    if (err) return responderErro(err, res);

    dados.password = hash;
    User.insert(new User(dados), (err, data) => {
      if (err) return responderErro(err, res);
      res.status(201).send(data);
    });
  });
};

// Atualizar um jornalista pelo id (a palavra-passe é opcional)
exports.update = (req, res) => {
  const dados = lerDados(req.body);
  const erro = validar(dados, false);
  if (erro) return res.status(400).send({ message: erro });

  const guardar = () => {
    User.updateById(lerId(req), new User(dados), (err, data) => {
      if (err) return responderErro(err, res);
      res.send(data);
    });
  };

  // Sem palavra-passe nova, não há hash para calcular
  if (!dados.password) return guardar();

  bcrypt.hash(dados.password, 10, (err, hash) => {
    if (err) return responderErro(err, res);
    dados.password = hash;
    guardar();
  });
};

// Apagar um jornalista pelo id
exports.delete = (req, res) => {
  User.delete(lerId(req), (err, data) => {
    if (err) return responderErro(err, res);
    res.send({ message: 'O jornalista foi eliminado com sucesso.' });
  });
};
