const sql = require('./db.js');

// Construtor
const User = function (user) {
  this.name = user.name;
  this.email = user.email;
  this.password = user.password; // já em hash (ver controller)
};

// Todas as consultas usam role = 'journalist': os administradores nunca são
// devolvidos nem alterados. A password também nunca é lida.

// Listar todos os jornalistas
User.selectAll = result => {
  const query = "SELECT id, name, email, created_at FROM users WHERE role = 'journalist' ORDER BY name";

  sql.query(query, (err, res) => {
    if (err) {
      console.log('error: ', err);
      result(err, null);
      return;
    }
    result(null, res);
  });
};

// Procurar um jornalista pelo id
User.findById = (id, result) => {
  const query = "SELECT id, name, email, created_at FROM users WHERE id = ? AND role = 'journalist'";

  sql.query(query, [id], (err, res) => {
    if (err) {
      console.log('error: ', err);
      result(err, null);
      return;
    }
    if (res.length === 0) {
      result({ user: 'not_found' }, null);
      return;
    }
    result(null, res[0]);
  });
};

// Inserir um jornalista
User.insert = (newUser, result) => {
  const query = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'journalist')";

  sql.query(query, [newUser.name, newUser.email, newUser.password], (err, res) => {
    if (err) {
      console.log('error: ', err);
      result(err, null);
      return;
    }
    result(null, { id: res.insertId, name: newUser.name, email: newUser.email });
  });
};

// Atualizar um jornalista. A password só muda se for enviada uma nova.
User.updateById = (id, user, result) => {
  let query = 'UPDATE users SET name = ?, email = ?';
  const values = [user.name, user.email];

  if (user.password) {
    query += ', password = ?';
    values.push(user.password);
  }

  query += " WHERE id = ? AND role = 'journalist'";
  values.push(id);

  sql.query(query, values, (err, res) => {
    if (err) {
      console.log('error: ', err);
      result(err, null);
      return;
    }
    if (res.affectedRows === 0) {
      result({ user: 'not_found' }, null);
      return;
    }
    result(null, { id: id, name: user.name, email: user.email });
  });
};

// Apagar um jornalista
User.delete = (id, result) => {
  sql.query("DELETE FROM users WHERE id = ? AND role = 'journalist'", [id], (err, res) => {
    if (err) {
      console.log('error: ', err);
      result(err, null);
      return;
    }
    if (res.affectedRows === 0) {
      result({ user: 'not_found' }, null);
      return;
    }
    result(null, res);
  });
};

module.exports = User;
