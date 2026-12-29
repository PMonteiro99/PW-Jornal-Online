# API Jornal Online

REST API em Node.js e Express, com interface web. Trabalho Prático 2 de Programação Web, continuação do Jornal Online (Trabalho Prático 1).

Paulo Monteiro, Igor Brito e Keila Santos

## Como executar

1. Iniciar o MySQL no XAMPP.
2. No phpMyAdmin, importar `database/jornal_online.sql`. O ficheiro cria a base de dados `jornal_online` (se já existir, é apagada e criada de novo).
3. Confirmar os dados de acesso em `app/config/db.config.js`.
4. No terminal, dentro desta pasta:

```
npm install
npm start
```

| Endereço | Conteúdo |
|---|---|
| http://localhost:3001/jornalistas.html | Página dos jornalistas |
| http://localhost:3001/api-docs | Documentação Swagger |
| http://localhost:3001/api/users | API dos jornalistas |

## Endpoints

| Método | URI | Descrição | Respostas |
|---|---|---|---|
| GET | `/api/users` | Listar os jornalistas | 200 |
| GET | `/api/users/:id` | Obter um jornalista | 200, 404 |
| POST | `/api/users` | Criar um jornalista | 201, 400, 409 |
| PUT | `/api/users/:id` | Atualizar um jornalista | 200, 400, 404, 409 |
| DELETE | `/api/users/:id` | Apagar um jornalista | 200, 404, 409 |

Todos podem devolver 500 se houver uma falha na base de dados.
