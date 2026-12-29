/**
 * @swagger
 * tags:
 *   name: Notícias
 *   description: Gestão das notícias
 *
 * components:
 *   schemas:
 *     Article:
 *       type: object
 *       properties:
 *         id:
 *           type: integer
 *           example: 1
 *         title:
 *           type: string
 *           example: "Novidades no mundo da tecnologia"
 *         summary:
 *           type: string
 *           example: "As últimas novidades tecnológicas."
 *         content:
 *           type: string
 *           example: "Conteúdo completo da notícia."
 *         image:
 *           type: string
 *           nullable: true
 *           example: "tecnologia.jpg"
 *         category_id:
 *           type: integer
 *           example: 1
 *         author_id:
 *           type: integer
 *           example: 2
 *
 *     ArticleInput:
 *       type: object
 *       required:
 *         - title
 *         - summary
 *         - content
 *         - category_id
 *         - author_id
 *       properties:
 *         title:
 *           type: string
 *           example: "Novidades no mundo da tecnologia"
 *         summary:
 *           type: string
 *           example: "As últimas novidades tecnológicas."
 *         content:
 *           type: string
 *           example: "Conteúdo completo da notícia."
 *         image:
 *           type: string
 *           nullable: true
 *           example: "tecnologia.jpg"
 *         category_id:
 *           type: integer
 *           example: 1
 *         author_id:
 *           type: integer
 *           example: 2
 *
 *     ArticleMessage:
 *       type: object
 *       properties:
 *         message:
 *           type: string
 */
module.exports = app => {
  const articles = require('../controllers/article.controller.js');
  const router = require('express').Router();

  /**
   * @swagger
   * /api/articles:
   *   get:
   *     summary: Devolve todas as notícias
   *     tags: [Notícias]
   *     parameters:
   *       - in: query
   *         name: title
   *         schema:
   *           type: string
   *         description: Filtrar notícias pelo título
   *       - in: query
   *         name: category_id
   *         schema:
   *           type: integer
   *         description: Filtrar notícias pela categoria
   *     responses:
   *       200:
   *         description: Lista de notícias
   *         content:
   *           application/json:
   *             schema:
   *               type: array
   *               items:
   *                 $ref: '#/components/schemas/Article'
   *       500:
   *         description: Erro interno do servidor
   */
  router.get('/', articles.selectAll);

  /**
   * @swagger
   * /api/articles/{id}:
   *   get:
   *     summary: Devolve uma notícia pelo id
   *     tags: [Notícias]
   *     parameters:
   *       - in: path
   *         name: id
   *         required: true
   *         schema:
   *           type: integer
   *         example: 1
   *     responses:
   *       200:
   *         description: Dados da notícia
   *         content:
   *           application/json:
   *             schema:
   *               $ref: '#/components/schemas/Article'
   *       404:
   *         description: Notícia não encontrada
   *       500:
   *         description: Erro interno do servidor
   */
  router.get('/:id', articles.findById);

  /**
   * @swagger
   * /api/articles:
   *   post:
   *     summary: Cria uma notícia
   *     tags: [Notícias]
   *     requestBody:
   *       required: true
   *       content:
   *         application/json:
   *           schema:
   *             $ref: '#/components/schemas/ArticleInput'
   *     responses:
   *       201:
   *         description: Notícia criada
   *         content:
   *           application/json:
   *             schema:
   *               $ref: '#/components/schemas/Article'
   *       400:
   *         description: Dados inválidos
   *       500:
   *         description: Erro interno do servidor
   */
  router.post('/', articles.insert);

  /**
   * @swagger
   * /api/articles/{id}:
   *   put:
   *     summary: Atualiza uma notícia pelo id
   *     tags: [Notícias]
   *     parameters:
   *       - in: path
   *         name: id
   *         required: true
   *         schema:
   *           type: integer
   *         example: 1
   *     requestBody:
   *       required: true
   *       content:
   *         application/json:
   *           schema:
   *             $ref: '#/components/schemas/ArticleInput'
   *     responses:
   *       200:
   *         description: Notícia atualizada
   *       400:
   *         description: Dados inválidos
   *       404:
   *         description: Notícia não encontrada
   *       500:
   *         description: Erro interno do servidor
   */
  router.put('/:id', articles.update);

  /**
   * @swagger
   * /api/articles/{id}:
   *   delete:
   *     summary: Apaga uma notícia pelo id
   *     tags: [Notícias]
   *     parameters:
   *       - in: path
   *         name: id
   *         required: true
   *         schema:
   *           type: integer
   *         example: 1
   *     responses:
   *       200:
   *         description: Notícia apagada
   *       404:
   *         description: Notícia não encontrada
   *       500:
   *         description: Erro interno do servidor
   */
  router.delete('/:id', articles.delete);

  // Prefixo comum a todas as rotas deste ficheiro
  app.use('/api/articles', router);
};