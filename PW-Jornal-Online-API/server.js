const express = require('express');
const cors = require('cors');
const swaggerJSDoc = require('swagger-jsdoc');
const swaggerUi = require('swagger-ui-express');

const app = express();
const PORT = process.env.PORT || 3001;

// CORS: outras origens (além deste servidor) que podem usar a API no browser
const corsOptions = {
  origin: ['http://localhost', 'http://127.0.0.1:5500'] // Apache (XAMPP) e Live Server
};
app.use(cors(corsOptions));

// Lê os dados enviados em JSON e coloca-os em req.body
app.use(express.json());

// Entrega as páginas do frontend (HTML, CSS e JS)
app.use(express.static('public'));

// Documentação da API (Swagger)
const swaggerOptions = {
  swaggerDefinition: {
    openapi: '3.0.1',
    info: {
      title: 'API Jornal Online | Documentação',
      version: '1.0.0',
      description: 'REST API do Trabalho Prático 2 de Programação Web'
    }
  },
  apis: ['./app/routes/*.js'] // os comentários @swagger estão nos ficheiros de rotas
};
const swaggerSpec = swaggerJSDoc(swaggerOptions);
app.use('/api-docs', swaggerUi.serve, swaggerUi.setup(swaggerSpec));

// Rota de entrada, apenas para teste
app.get('/', (req, res) => {
  res.json({ message: 'API Jornal Online . IPVC' });
});

// Rotas de cada recurso
require('./app/routes/user.routes.js')(app);
// require('./app/routes/article.routes.js')(app);   // Igor
// require('./app/routes/category.routes.js')(app);  // Keila

app.listen(PORT, () => {
  console.log(`Servidor ativo em http://localhost:${PORT}`);
});
