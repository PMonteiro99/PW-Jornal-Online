-- Migração: estado editorial das notícias (aprovação pelo administrador)
-- Executada na base de dados da Aiven em 2026-11-12.
--
-- 1) A coluna é criada com DEFAULT 'published' para que as notícias que já existiam
--    continuem publicadas (sem precisar de UPDATE).
-- 2) Depois, o valor por omissão passa a 'pending': uma notícia nova só fica pública
--    depois de aprovada por um administrador.

ALTER TABLE articles
    ADD COLUMN status ENUM('pending', 'published', 'rejected') NOT NULL DEFAULT 'published' AFTER author_id;

ALTER TABLE articles
    ALTER COLUMN status SET DEFAULT 'pending';
