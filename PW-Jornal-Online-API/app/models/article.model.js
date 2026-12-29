
const sql = require("./db.js");

// Construtor
const Article = function(article) {
  this.title = article.title;
  this.summary = article.summary;
  this.content = article.content;
  this.image = article.image;
  this.category_id = article.category_id;
  this.author_id = article.author_id;
}

// Inserir uma nova notícia
Article.insert = (newArticle, result) => {
  sql.query(
    'INSERT INTO articles SET ?',
    newArticle,
    (err, res) => {
      if (err) {
        console.log('error: ', err);
        result(err, null);
        return;
      }

      console.log("Notícia inserida: ", {
        id: res.insertId,
        ...newArticle
      });

      result(null, {
        id: res.insertId,
        ...newArticle
      });
    }
  );
};

// Procurar uma notícia pelo id
Article.findById = (id, result) => {
  sql.query(
    'SELECT * FROM articles WHERE id = ?',
    [id],
    (err, res) => {
      if (err) {
        console.log('error: ', err);
        result(err, null);
        return;
      }

      if (res.length) {
        console.log('Notícia encontrada: ', res[0]);
        result(null, res[0]);
        return;
      }

      // Caso a notícia não seja encontrada
      result({ article: "not_found" }, null);
    }
  );
};

// Listar todas as notícias ou filtrar por título e categoria
Article.selectAll = (title, category_id, result) => {
  let query = 'SELECT * FROM articles';
  const params = [];
  const conditions = [];

  if (title) {
    conditions.push('title LIKE ?');
    params.push(`%${title}%`);
  }

  if (category_id) {
    conditions.push('category_id = ?');
    params.push(category_id);
  }

  if (conditions.length > 0) {
    query += ' WHERE ' + conditions.join(' AND ');
  }

  query += ' ORDER BY id DESC';

  sql.query(query, params, (err, res) => {
    if (err) {
      console.log('error: ', err);
      result(err, null);
      return;
    }

    console.log("Notícias: ", res);
    result(null, res);
  });
};

// Atualizar uma notícia pelo id
Article.updateById = (id, article, result) => {
  sql.query(
    'UPDATE articles SET title = ?, summary = ?, content = ?, image = ?, category_id = ?, author_id = ? WHERE id = ?',
    [
      article.title,
      article.summary,
      article.content,
      article.image,
      article.category_id,
      article.author_id,
      id
    ],
    (err, res) => {
      if (err) {
        console.log('error: ', err);
        result(err, null);
        return;
      }

      if (res.affectedRows == 0) {
        // Notícia não encontrada
        result({ article: "not_found" }, null);
        return;
      }

      console.log('Notícia atualizada: ', {
        id: id,
        ...article
      });

      result(null, {
        id: id,
        ...article
      });
    }
  );
};

// Eliminar uma notícia pelo id
Article.delete = (id, result) => {
  sql.query(
    'DELETE FROM articles WHERE id = ?',
    [id],
    (err, res) => {
      if (err) {
        console.log('error: ', err);
        result(err, null);
        return;
      }

      if (res.affectedRows == 0) {
        // Notícia não encontrada
        result({ article: "not_found" }, null);
        return;
      }

      console.log("Notícia eliminada com o id: ", id);
      result(null, res);
    }
  );
};

module.exports = Article;
