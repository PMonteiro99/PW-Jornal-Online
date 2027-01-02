/**
 * @swagger
 * tags:
 *   name: Categorias
 *   description: Gestão das categorias
 *
 * components:
 *   schemas:
 *     Category:
 *       type: object
 *       properties:
 *         id:
 *           type: integer
 *           example: 1
 *         name:
 *           type: string
 *           example: "Tecnologia"
 *         description:
 *           type: string
 *           example: "Notícias sobre tecnologia"
 *
 *     CategoryInput:
 *       type: object
 *       required:
 *         - name
 *         - description
 *       properties:
 *         name:
 *           type: string
 *           maxLength: 100
 *           example: "Tecnologia"
 *         description:
 *           type: string
 *           example: "Notícias sobre tecnologia"
 *
 *     CategoryMessage:
 *       type: object
 *       properties:
 *         message:
 *           type: string
 *           example: "A categoria foi eliminada com sucesso."
 */
module.exports = app => {
  const categories = require('../controllers/category.controller.js');
  const router = require('express').Router();

  /**
   * @swagger
   * /api/categories:
   *   get:
   *     summary: Devolve todas as categorias
   *     tags: [Categorias]
   *     parameters:
   *       - in: query
   *         name: name
   *         schema:
   *           type: string
   *         description: Filtrar categorias pelo nome (total ou parcial)
   *         example: Tecno
   *     responses:
   *       200:
   *         description: Lista de categorias
   *         content:
   *           application/json:
   *             schema:
   *               type: array
   *               items:
   *                 $ref: '#/components/schemas/Category'
   *       500:
   *         description: Erro interno do servidor
   */
  router.get('/', categories.selectAll);

  /**
   * @swagger
   * /api/categories/{id}:
   *   get:
   *     summary: Devolve uma categoria pelo id
   *     tags: [Categorias]
   *     parameters:
   *       - in: path
   *         name: id
   *         required: true
   *         schema:
   *           type: integer
   *         example: 1
   *     responses:
   *       200:
   *         description: Dados da categoria
   *         content:
   *           application/json:
   *             schema:
   *               $ref: '#/components/schemas/Category'
   *       404:
   *         description: Categoria não encontrada
   *       500:
   *         description: Erro interno do servidor
   */
  router.get('/:id', categories.findById);

  /**
   * @swagger
   * /api/categories:
   *   post:
   *     summary: Cria uma categoria
   *     tags: [Categorias]
   *     requestBody:
   *       required: true
   *       content:
   *         application/json:
   *           schema:
   *             $ref: '#/components/schemas/CategoryInput'
   *     responses:
   *       201:
   *         description: Categoria criada
   *         content:
   *           application/json:
   *             schema:
   *               $ref: '#/components/schemas/Category'
   *       400:
   *         description: Dados inválidos (nome ou descrição em falta)
   *       409:
   *         description: Já existe uma categoria com este nome
   *       500:
   *         description: Erro interno do servidor
   */
  router.post('/', categories.insert);

  /**
   * @swagger
   * /api/categories/{id}:
   *   put:
   *     summary: Atualiza uma categoria pelo id
   *     tags: [Categorias]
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
   *             $ref: '#/components/schemas/CategoryInput'
   *     responses:
   *       200:
   *         description: Categoria atualizada
   *         content:
   *           application/json:
   *             schema:
   *               $ref: '#/components/schemas/Category'
   *       400:
   *         description: Dados inválidos
   *       404:
   *         description: Categoria não encontrada
   *       409:
   *         description: Já existe uma categoria com este nome
   *       500:
   *         description: Erro interno do servidor
   */
  router.put('/:id', categories.update);

  /**
   * @swagger
   * /api/categories/{id}:
   *   delete:
   *     summary: Apaga uma categoria pelo id
   *     tags: [Categorias]
   *     parameters:
   *       - in: path
   *         name: id
   *         required: true
   *         schema:
   *           type: integer
   *         example: 1
   *     responses:
   *       200:
   *         description: Categoria apagada
   *         content:
   *           application/json:
   *             schema:
   *               $ref: '#/components/schemas/CategoryMessage'
   *       404:
   *         description: Categoria não encontrada
   *       409:
   *         description: A categoria tem notícias associadas e não pode ser apagada
   *       500:
   *         description: Erro interno do servidor
   */
  router.delete('/:id', categories.delete);

  // Prefixo comum a todas as rotas deste ficheiro
  app.use('/api/categories', router);
};