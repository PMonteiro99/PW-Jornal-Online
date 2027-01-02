const sql = require('./db.js');

// Construtor
const Category = function (category) {
  this.name = category.name;
  this.description = category.description;
};

// Inserir uma nova categoria
Category.insert = (newCategory, result) => {
  sql.query(
    'INSERT INTO categories (name, description) VALUES (?, ?)',
    [newCategory.name, newCategory.description],
    (err, res) => {
      if (err) {
        console.log('error: ', err);
        result(err, null);
        return;
      }

      result(null, { id: res.insertId, ...newCategory });
    }
  );
};

// Procurar uma categoria pelo id
Category.findById = (id, result) => {
  sql.query('SELECT * FROM categories WHERE id = ?', [id], (err, res) => {
    if (err) {
      console.log('error: ', err);
      result(err, null);
      return;
    }

    if (res.length === 0) {
      // Caso a categoria não seja encontrada
      result({ category: 'not_found' }, null);
      return;
    }

    result(null, res[0]);
  });
};

// Listar todas as categorias ou filtrar pelo nome (total ou parcial)
Category.selectAll = (name, result) => {
  let query = 'SELECT * FROM categories';
  const params = [];

  if (name) {
    query += ' WHERE name LIKE ?';
    params.push(`%${name}%`);
  }

  query += ' ORDER BY name';

  sql.query(query, params, (err, res) => {
    if (err) {
      console.log('error: ', err);
      result(err, null);
      return;
    }

    result(null, res);
  });
};

// Atualizar uma categoria pelo id
Category.updateById = (id, category, result) => {
  sql.query(
    'UPDATE categories SET name = ?, description = ? WHERE id = ?',
    [category.name, category.description, id],
    (err, res) => {
      if (err) {
        console.log('error: ', err);
        result(err, null);
        return;
      }

      if (res.affectedRows === 0) {
        // Categoria não encontrada
        result({ category: 'not_found' }, null);
        return;
      }

      result(null, { id: id, ...category });
    }
  );
};

// Eliminar uma categoria pelo id
Category.delete = (id, result) => {
  sql.query('DELETE FROM categories WHERE id = ?', [id], (err, res) => {
    if (err) {
      console.log('error: ', err);
      result(err, null);
      return;
    }

    if (res.affectedRows === 0) {
      // Categoria não encontrada
      result({ category: 'not_found' }, null);
      return;
    }

    result(null, res);
  });
};

module.exports = Category;