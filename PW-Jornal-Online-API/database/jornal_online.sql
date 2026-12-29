-- Base de dados local do Trabalho Prático 2 (mesmas tabelas do Trabalho Prático 1).
-- ATENÇÃO: apaga e volta a criar a base de dados jornal_online.
-- Os dados são só um mínimo para testar; o Igor completa este ficheiro.

DROP DATABASE IF EXISTS jornal_online;
CREATE DATABASE jornal_online CHARACTER SET utf8mb4;
USE jornal_online;

-- Garante os acentos corretos ao importar pela linha de comandos
SET NAMES utf8mb4;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,          -- hash bcrypt
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    role ENUM('journalist', 'admin') NOT NULL DEFAULT 'journalist'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    summary TEXT NOT NULL,
    content LONGTEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    category_id INT NOT NULL,
    author_id INT NOT NULL,
    status ENUM('pending', 'published', 'rejected') NOT NULL DEFAULT 'pending',
    published_at DATETIME DEFAULT NULL,

    -- RESTRICT: não deixa apagar uma categoria ou um jornalista com notícias
    CONSTRAINT fk_article_category FOREIGN KEY (category_id)
        REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_article_author FOREIGN KEY (author_id)
        REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dados de teste (palavra-passe de todos: segredo123)
INSERT INTO users (id, name, email, password, role) VALUES
(1, 'Administrador', 'admin@jornalonline.pt', '$2b$10$7FrPDm/KaCf/3/3BkB5/N.TEOmoJQn7BhULF48ce9mjzwV4MeS5ei', 'admin'),
(2, 'Ana Martins', 'ana.martins@jornalonline.pt', '$2b$10$7FrPDm/KaCf/3/3BkB5/N.TEOmoJQn7BhULF48ce9mjzwV4MeS5ei', 'journalist'),
(3, 'Tiago Rocha', 'tiago.rocha@jornalonline.pt', '$2b$10$7FrPDm/KaCf/3/3BkB5/N.TEOmoJQn7BhULF48ce9mjzwV4MeS5ei', 'journalist');

INSERT INTO categories (id, name, description) VALUES
(1, 'Tecnologia', 'Notícias sobre tecnologia');

-- A Ana tem uma notícia, por isso não pode ser apagada (erro 409)
INSERT INTO articles (title, summary, content, category_id, author_id, status, published_at) VALUES
('Notícia de teste', 'Resumo da notícia de teste.', 'Conteúdo da notícia de teste.', 1, 2, 'published', NOW());
