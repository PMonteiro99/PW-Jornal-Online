# Jornal Online

Jornal online desenvolvido no âmbito da unidade curricular de Programação Web (ESTG · IPVC).
Os leitores consultam notícias organizadas por categorias; os jornalistas escrevem e submetem
notícias; os administradores reveem-nas e decidem o que é publicado.

O projeto é feito em **PHP 8 orientado a objetos**, com uma **arquitetura MVC própria**
(sem frameworks) e acesso à base de dados por **MySQLi** com consultas preparadas.

---

## Índice

1. [Funcionalidades](#1-funcionalidades)
2. [Requisitos](#2-requisitos)
3. [Instalação](#3-instalação)
4. [Configuração da base de dados](#4-configuração-da-base-de-dados)
5. [Criar a estrutura da base de dados](#5-criar-a-estrutura-da-base-de-dados)
6. [Migrações (bases de dados existentes)](#6-migrações-bases-de-dados-existentes)
7. [Primeiro administrador](#7-primeiro-administrador)
8. [Iniciar o servidor local](#8-iniciar-o-servidor-local)
9. [Arquitetura MVC](#9-arquitetura-mvc)
10. [Perfis e permissões](#10-perfis-e-permissões)
11. [Fluxo editorial: submissão, aprovação e rejeição](#11-fluxo-editorial-submissão-aprovação-e-rejeição)
12. [Segurança](#12-segurança)
13. [Conteúdo demonstrativo e créditos das imagens](#13-conteúdo-demonstrativo-e-créditos-das-imagens)

---

## 1. Funcionalidades

**Site público (leitores)**
- Página inicial com notícia em destaque, últimas notícias e lista de mais notícias.
- Listagem de todas as notícias publicadas, com paginação.
- Pesquisa por texto no título e no conteúdo.
- Páginas por categoria e página individual de cada notícia (autor, data e tempo de leitura).
- Página «Sobre nós». Design responsivo (computador e telemóvel).

**Área do jornalista**
- Painel com o número das suas notícias pendentes, publicadas e rejeitadas.
- Criar notícias com título, resumo, conteúdo, categoria e imagem opcional (JPG, PNG ou WebP).
- Editar ou eliminar as suas notícias enquanto estão pendentes ou rejeitadas.

**Área de administração**
- Painel com indicadores: total de notícias, notícias pendentes, jornalistas e categorias.
- Lista de notícias pendentes: aprovar (publica) ou rejeitar.
- Consultar e eliminar qualquer notícia.
- Gerir jornalistas: criar, consultar e eliminar contas.

---

## 2. Requisitos

| Componente | Versão |
|---|---|
| PHP | 8.1 ou superior (testado com PHP 8.5) |
| Base de dados | MySQL 8 ou MariaDB 10.4 ou superior (produção: MySQL 8.4 na Aiven; testado também com MariaDB 10.4 do XAMPP) |

**Extensões PHP**

| Extensão | Necessária? | Para quê |
|---|---|---|
| `mysqli` | Obrigatória | Ligação à base de dados |
| `mbstring` | Obrigatória | Texto com acentos (cortes de texto, validações) |
| `openssl` | Obrigatória para ligações SSL (ex.: Aiven) | Ligação cifrada à base de dados |
| `gd` | Opcional | Redimensiona e comprime as imagens enviadas. Sem `gd`, as imagens são guardadas tal como foram enviadas |
| `exif` | Opcional | Corrige a rotação das fotografias tiradas com telemóvel (só com `gd`) |

Para confirmar as extensões ativas: `php -m`.

**Limites de upload** (`php.ini`): as imagens podem ter até 2 MB. Confirma que
`upload_max_filesize` é pelo menos `2M` e `post_max_size` pelo menos `8M`.

---

## 3. Instalação

```bash
git clone https://github.com/PMonteiro99/PW-Jornal-Online.git
cd PW-Jornal-Online
```

Não há dependências a instalar (não é usado Composer). O Bootstrap é carregado a partir de uma CDN.

A pasta `public/uploads/articles/` tem de ter permissão de escrita para o PHP
(é onde ficam as imagens enviadas pelos jornalistas).

---

## 4. Configuração da base de dados

As credenciais **nunca** ficam no código nem no Git. São lidas de um ficheiro local,
`config/database.local.php`, que tens de criar (está no `.gitignore`):

```php
<?php

return [
    'host'     => '127.0.0.1',
    'port'     => 3306,
    'username' => 'utilizador',
    'password' => 'palavra-passe',
    'database' => 'jornal_online',
    'ssl_ca'   => '',   // vazio = sem SSL (base de dados local)
];
```

**SSL**
- Com `ssl_ca` **vazio** (ou sem esta chave), a ligação é feita **sem SSL**. Usa esta opção apenas
  numa base de dados local (ex.: XAMPP).
- Com `ssl_ca` **preenchido**, a ligação usa **SSL obrigatoriamente**. Indica o caminho absoluto do
  certificado da autoridade de certificação (CA) do servidor, por exemplo
  `__DIR__ . '/../certificates/ca.pem'`. É o caso da Aiven: descarrega o certificado CA na consola
  da Aiven e guarda-o em `certificates/ca.pem` (também está no `.gitignore`).
- Se `ssl_ca` estiver preenchido mas o ficheiro não existir, a aplicação recusa ligar
  (nunca liga sem SSL por engano).

A ligação é feita em `config/database.php` (classe `Database`), sempre com `utf8mb4`.

---

## 5. Criar a estrutura da base de dados

Numa **instalação nova**, cria uma base de dados vazia e importa `database/schema.sql`:

```bash
mysql -h 127.0.0.1 -u root -p -e "CREATE DATABASE jornal_online CHARACTER SET utf8mb4"
mysql -h 127.0.0.1 -u root -p jornal_online < database/schema.sql
```

(Também pode ser importado pelo phpMyAdmin: separador **Importar**.)

O ficheiro cria três tabelas:

| Tabela | Conteúdo |
|---|---|
| `users` | Utilizadores, com o perfil `role` (`journalist` ou `admin`; por omissão `journalist`) |
| `categories` | Categorias (nome único) |
| `articles` | Notícias, com estado `status` (`pending`, `published` ou `rejected`), autor e categoria |

As notícias estão ligadas a `users` e `categories` por chaves estrangeiras com `ON DELETE RESTRICT`:
não é possível apagar um utilizador ou uma categoria que ainda tenha notícias.

O ficheiro **não cria dados**. Depois da importação:

1. Cria o primeiro administrador ([secção 7](#7-primeiro-administrador)).
2. Cria as categorias (não há página de gestão de categorias; são criadas na base de dados):

   ```sql
   INSERT INTO categories (name, description) VALUES
     ('Tecnologia', 'Notícias sobre tecnologia'),
     ('Política',   'Política local, nacional e internacional'),
     ('Desporto',   'Modalidades, competições e atletas'),
     ('Economia',   'Empresas, emprego, preços e finanças');
   ```

3. Inicia sessão como administrador e cria as contas dos jornalistas na área de administração.

---

## 6. Migrações (bases de dados existentes)

As migrações em `database/` servem **apenas para bases de dados criadas com versões antigas do
`schema.sql`**. Numa instalação nova não são necessárias: o `schema.sql` já inclui tudo.

| Ficheiro | Quando usar |
|---|---|
| `2026-11-12_articles_status.sql` | A tabela `articles` não tem a coluna `status`. As notícias existentes ficam publicadas. **Executar uma única vez.** |
| `2026-11-25_users_role.sql` | A tabela `users` não tem a coluna `role`. Pode ser executada mais do que uma vez: se a coluna já existir, não altera nada. |

Para verificar se uma coluna existe:

```sql
SHOW COLUMNS FROM users LIKE 'role';
SHOW COLUMNS FROM articles LIKE 'status';
```

Depois de `2026-11-25_users_role.sql`, **todos os utilizadores existentes ficam `journalist`**.
Promove o administrador manualmente:

```sql
UPDATE users SET role = 'admin' WHERE email = 'email.do.administrador@exemplo.pt';
```

---

## 7. Primeiro administrador

A aplicação só cria contas de jornalista. O primeiro administrador é criado diretamente na base de
dados, com a palavra-passe guardada como *hash* gerado por `password_hash()` (nunca em texto simples).

**1) Gerar o hash.** Corre o comando abaixo, escreve a palavra-passe e carrega em Enter
(a palavra-passe não fica no histórico da consola, ao contrário de a escreveres no próprio comando):

```bash
php -r "echo password_hash(trim(fgets(STDIN)), PASSWORD_DEFAULT), PHP_EOL;"
```

Usa uma palavra-passe com pelo menos 8 caracteres. O resultado é parecido com
`$2y$10$...` (60 caracteres).

**2) Criar o utilizador**, colando o hash obtido:

```sql
INSERT INTO users (name, email, password, role)
VALUES ('Administrador', 'admin@exemplo.pt', 'COLAR_AQUI_O_HASH', 'admin');
```

**3)** Inicia sessão em `/login` com esse email e palavra-passe.

---

## 8. Iniciar o servidor local

Com o servidor embutido do PHP, a partir da raiz do projeto:

```bash
php -S localhost:8000 -t public public/router.php
```

Abre <http://localhost:8000>. A área reservada está em <http://localhost:8000/login>.

- O `public/router.php` serve os ficheiros estáticos (CSS, JS, imagens) e envia os restantes
  pedidos para `public/index.php`.
- Os erros do PHP **não aparecem nas páginas** (para não revelar caminhos do servidor); aparecem na
  consola onde o servidor foi iniciado.
- Em Apache, o *DocumentRoot* tem de ser a pasta `public/` e todos os pedidos que não sejam
  ficheiros existentes têm de ser reencaminhados para `index.php` (o projeto não inclui essa
  configuração de *rewrite*).

---

## 9. Arquitetura MVC

```
public/            ponto de entrada (único diretório acessível pela web)
  index.php        front controller: sessão, rotas e despacho
  router.php       router para o servidor embutido do PHP
  assets/          CSS, JavaScript, tipos de letra e imagens das notícias demonstrativas
  uploads/         imagens enviadas pelos jornalistas
core/
  Router.php       associa método + caminho (ex.: GET /noticias) a um controller
  Controller.php   classe base: views, redirecionamentos, sessão, CSRF, permissões
  ImageUploader.php validação e gravação das imagens enviadas
app/
  controllers/     um controller por área (Home, Article, Category, Auth, Admin, Journalist...)
  models/          entidades (Article, Category, User), Managers (acesso à BD) e Validators
  views/           HTML: layouts/, partials/ e uma pasta por área
config/            ligação à base de dados (credenciais em database.local.php, fora do Git)
database/          schema.sql, migrações e o script do conteúdo demonstrativo (seeds/)
```

**Percurso de um pedido:** `public/index.php` → `Router` → método do *controller* →
*Manager* (consulta preparada MySQLi) → objetos do *model* → *view*.

- Os **Managers** (`ArticleManager`, `CategoryManager`, `UserManager`) concentram todo o SQL.
- Os **Validators** validam os dados dos formulários antes de chegarem à base de dados.
- As **views** só apresentam dados; os textos são sempre escapados com a função `e()`.

---

## 10. Perfis e permissões

| | Visitante | Jornalista | Administrador |
|---|:-:|:-:|:-:|
| Ler notícias publicadas, pesquisar, ver categorias | ✓ | ✓ | ✓ |
| Criar notícias (ficam pendentes) | | ✓ | |
| Editar / eliminar as **próprias** notícias pendentes ou rejeitadas | | ✓ | |
| Aprovar / rejeitar notícias pendentes | | | ✓ |
| Eliminar qualquer notícia | | | ✓ |
| Criar, consultar e eliminar jornalistas | | | ✓ |

- O perfil é guardado em `users.role` e verificado em **cada** ação do servidor
  (`requireRole()`); um pedido sem sessão é enviado para `/login` e um perfil errado recebe `403`.
- Um jornalista nunca acede às notícias de outro jornalista: as consultas filtram sempre pelo autor
  da sessão.
- Um jornalista com notícias associadas não pode ser eliminado (o administrador vê uma mensagem a
  explicar porquê). Um administrador não pode eliminar a própria conta.

---

## 11. Fluxo editorial: submissão, aprovação e rejeição

```
 Jornalista cria  ──►  pending  ──(administrador aprova)──►  published  (visível no site)
                          ▲  │
                          │  └──(administrador rejeita)──►  rejected
                          │                                    │
                          └────────(jornalista edita)──────────┘
```

1. **Submissão.** O jornalista cria a notícia; fica `pending` (pendente) e **não** aparece no site.
2. **Revisão.** O administrador vê as pendentes em *Administração → Notícias pendentes*.
3. **Aprovação.** A notícia passa a `published`, recebe a data de publicação e aparece no site.
4. **Rejeição.** A notícia passa a `rejected` e continua invisível. O jornalista pode corrigi-la;
   ao guardar, volta a `pending` para nova revisão.
5. **Depois de publicada**, o jornalista já não a pode alterar nem eliminar; só o administrador a
   pode eliminar.

Editar uma notícia pendente sem mudar nada não grava nada e o jornalista é informado disso.

---

## 12. Segurança

**Sessões**
- Cookie de sessão `HttpOnly`, `SameSite=Lax` e `Secure` quando o site é servido por HTTPS;
  modo estrito de sessões ativo.
- O identificador da sessão é renovado no login; o logout apaga a sessão e o cookie.
- As palavras-passe são guardadas com `password_hash()` e verificadas com `password_verify()`.

**CSRF**
- Todos os formulários que alteram dados (incluindo **login** e **terminar sessão**) enviam um
  *token* CSRF guardado na sessão, comparado com `hash_equals()`. Sem *token* válido, o pedido é
  recusado.
- O *token* é renovado depois do login.

**Dados e base de dados**
- Todas as consultas usam *prepared statements* do MySQLi.
- Todo o texto apresentado é escapado (`e()` → `htmlspecialchars`).
- Dados com formato errado (ex.: um campo enviado como lista) são tratados como inválidos e
  recebem a mensagem de validação normal; os erros do PHP nunca são mostrados ao visitante.

**Uploads de imagens**
- Tipo verificado pelo **conteúdo** do ficheiro (não pelo nome): só JPG, PNG e WebP.
- Máximo de 2 MB e 6000 px por lado.
- O nome original é ignorado: cada ficheiro recebe um nome aleatório e a extensão é decidida pelo
  servidor.
- Em Apache, `public/uploads/.htaccess` impede a execução de scripts nessa pasta.
- Uma imagem só é apagada do disco quando nenhuma notícia a usa; as imagens em `public/assets/`
  nunca são apagadas pela aplicação.
- Se uma imagem não existir ou não carregar, é mostrado um bloco alternativo em vez de uma imagem
  partida.

---

## 13. Conteúdo demonstrativo e créditos das imagens

A base de dados de produção contém **10 notícias demonstrativas** em quatro categorias
(Tecnologia 3, Política 2, Desporto 3, Economia 2), assinadas pela conta de jornalista
«Redação Jornal Online».

- **Todas descrevem cenários fictícios**, passados no município inventado de Ribeira Alta. Cada
  notícia termina com o aviso: *«Conteúdo demonstrativo: os factos, pessoas, entidades e locais
  referidos nesta notícia são fictícios.»*
- Foram inseridas pelo fluxo normal: criadas como `pending` e aprovadas com o mesmo método usado
  pelo botão «Aprovar».
- O script usado está em `database/seeds/2026-11-25_conteudo_demo.php` (com os textos em
  `conteudo-demo.data.php`). Foi feito para uma **única execução** na base de dados de produção:
  antes de escrever, confirma que a base de dados está exatamente no estado esperado e, caso
  contrário, recusa-se a correr. Não se destina a instalações novas.

**Imagens**

As fotografias estão em `public/assets/images/news/` (JPEG, 1600×1067 px) e vêm do
[Unsplash](https://unsplash.com), ao abrigo da [Licença Unsplash](https://unsplash.com/license).
Os créditos de cada fotografia (fotógrafo e ligação ao original) estão em
[`public/assets/images/news/CREDITS.md`](public/assets/images/news/CREDITS.md).

Os tipos de letra (Newsreader e Public Sans) estão em `public/assets/fonts/`, com as respetivas
licenças OFL.
