/**
 * @swagger
 * tags:
 *   name: Jornalistas
 *   description: Gestão dos jornalistas
 *
 * components:
 *   schemas:
 *     User:
 *       type: object
 *       properties:
 *         id:
 *           type: integer
 *           example: 2
 *         name:
 *           type: string
 *           example: "Ana Martins"
 *         email:
 *           type: string
 *           example: "ana.martins@jornalonline.pt"
 *         created_at:
 *           type: string
 *           format: date-time
 *           description: Data de registo (só nos pedidos GET)
 *     UserInput:
 *       type: object
 *       required: [name, email]
 *       properties:
 *         name:
 *           type: string
 *           example: "Rita Sousa"
 *         email:
 *           type: string
 *           example: "rita.sousa@jornalonline.pt"
 *         password:
 *           type: string
 *           description: Entre 8 e 72 caracteres. Obrigatória no POST e opcional no PUT.
 *           example: "segredo123"
 *     Message:
 *       type: object
 *       properties:
 *         message:
 *           type: string
 *   responses:
 *     BadRequest:
 *       description: Dados em falta ou inválidos
 *       content:
 *         application/json:
 *           schema:
 *             $ref: '#/components/schemas/Message'
 *     NotFound:
 *       description: Registo não encontrado
 *       content:
 *         application/json:
 *           schema:
 *             $ref: '#/components/schemas/Message'
 *     Conflict:
 *       description: O pedido entra em conflito com dados existentes
 *       content:
 *         application/json:
 *           schema:
 *             $ref: '#/components/schemas/Message'
 *     ServerError:
 *       description: Erro interno do servidor
 *       content:
 *         application/json:
 *           schema:
 *             $ref: '#/components/schemas/Message'
 */
module.exports = app => {
  const users = require('../controllers/user.controller.js');
  const router = require('express').Router();

  /**
   * @swagger
   * /api/users:
   *   get:
   *     summary: Devolve todos os jornalistas
   *     tags: [Jornalistas]
   *     responses:
   *       200:
   *         description: Lista de jornalistas
   *         content:
   *           application/json:
   *             schema:
   *               type: array
   *               items:
   *                 $ref: '#/components/schemas/User'
   *       500:
   *         $ref: '#/components/responses/ServerError'
   */
  router.get('/', users.selectAll);

  /**
   * @swagger
   * /api/users/{id}:
   *   get:
   *     summary: Devolve um jornalista pelo id
   *     tags: [Jornalistas]
   *     parameters:
   *       - in: path
   *         name: id
   *         required: true
   *         schema:
   *           type: integer
   *         example: 2
   *     responses:
   *       200:
   *         description: Dados do jornalista
   *         content:
   *           application/json:
   *             schema:
   *               $ref: '#/components/schemas/User'
   *       404:
   *         $ref: '#/components/responses/NotFound'
   *       500:
   *         $ref: '#/components/responses/ServerError'
   */
  router.get('/:id', users.findById);

  /**
   * @swagger
   * /api/users:
   *   post:
   *     summary: Cria um jornalista
   *     tags: [Jornalistas]
   *     requestBody:
   *       required: true
   *       content:
   *         application/json:
   *           schema:
   *             $ref: '#/components/schemas/UserInput'
   *     responses:
   *       201:
   *         description: Jornalista criado
   *         content:
   *           application/json:
   *             schema:
   *               $ref: '#/components/schemas/User'
   *       400:
   *         $ref: '#/components/responses/BadRequest'
   *       409:
   *         $ref: '#/components/responses/Conflict'
   *       500:
   *         $ref: '#/components/responses/ServerError'
   */
  router.post('/', users.insert);

  /**
   * @swagger
   * /api/users/{id}:
   *   put:
   *     summary: Atualiza um jornalista pelo id
   *     description: Sem o campo password, a palavra-passe atual mantém-se.
   *     tags: [Jornalistas]
   *     parameters:
   *       - in: path
   *         name: id
   *         required: true
   *         schema:
   *           type: integer
   *         example: 2
   *     requestBody:
   *       required: true
   *       content:
   *         application/json:
   *           schema:
   *             $ref: '#/components/schemas/UserInput'
   *     responses:
   *       200:
   *         description: Jornalista atualizado
   *         content:
   *           application/json:
   *             schema:
   *               $ref: '#/components/schemas/User'
   *       400:
   *         $ref: '#/components/responses/BadRequest'
   *       404:
   *         $ref: '#/components/responses/NotFound'
   *       409:
   *         $ref: '#/components/responses/Conflict'
   *       500:
   *         $ref: '#/components/responses/ServerError'
   */
  router.put('/:id', users.update);

  /**
   * @swagger
   * /api/users/{id}:
   *   delete:
   *     summary: Apaga um jornalista pelo id
   *     description: Um jornalista com notícias não pode ser apagado (409).
   *     tags: [Jornalistas]
   *     parameters:
   *       - in: path
   *         name: id
   *         required: true
   *         schema:
   *           type: integer
   *         example: 3
   *     responses:
   *       200:
   *         description: Jornalista apagado
   *         content:
   *           application/json:
   *             schema:
   *               $ref: '#/components/schemas/Message'
   *       404:
   *         $ref: '#/components/responses/NotFound'
   *       409:
   *         $ref: '#/components/responses/Conflict'
   *       500:
   *         $ref: '#/components/responses/ServerError'
   */
  router.delete('/:id', users.delete);

  // Prefixo comum a todas as rotas deste ficheiro
  app.use('/api/users', router);
};
