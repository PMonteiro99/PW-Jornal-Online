-- Estrutura da base de dados do Jornal Online (instalação nova).
-- Corresponde à estrutura em produção (Aiven, MySQL 8.4) a 2026-11-25.
-- Compatível com MySQL 8 e MariaDB 10.4+. Não insere dados (ver README.md: primeiro administrador).
--
-- Ordem de criação: users e categories antes de articles (chaves estrangeiras).
-- Numa base de dados já existente, usar as migrações em database/ em vez deste ficheiro
-- (CREATE TABLE IF NOT EXISTS não acrescenta colunas a tabelas que já existam).


-- Tabela dos utilizadores
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,          -- hash gerado por password_hash()
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,  -- NULL explícito: igual em MySQL 8 e MariaDB
    -- Perfil: 'journalist' (escreve notícias) ou 'admin' (aprova notícias e gere jornalistas).
    -- O valor por omissão é o perfil com menos permissões; a aplicação só cria jornalistas.
    role ENUM('journalist', 'admin') NOT NULL DEFAULT 'journalist'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Tabela das categorias
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Tabela dos artigos
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    summary TEXT NOT NULL,
    content LONGTEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,         -- caminho relativo a public/ (ex.: uploads/articles/....jpg)
    category_id INT NOT NULL,
    author_id INT NOT NULL,
    -- Estado editorial: pending (a aguardar aprovacao), published (aprovada e publica), rejected (rejeitada)
    status ENUM('pending', 'published', 'rejected') NOT NULL DEFAULT 'pending',
    published_at DATETIME DEFAULT NULL,

    CONSTRAINT fk_article_category
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_article_author
        FOREIGN KEY (author_id)
        REFERENCES users(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
