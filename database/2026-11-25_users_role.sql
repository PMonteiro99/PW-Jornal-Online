-- Migração: perfil dos utilizadores (users.role)
--
-- Quando usar: SÓ em bases de dados antigas, criadas com uma versão de database/schema.sql
-- anterior a 2026-11-25, em que a tabela users ainda não tem a coluna role.
-- Numa instalação nova não é preciso: database/schema.sql já cria a coluna.
--
-- Estrutura esperada depois da migração (igual à de produção):
--   role ENUM('journalist', 'admin') NOT NULL DEFAULT 'journalist'   (depois de created_at)
--
-- Segura para executar mais do que uma vez: se a coluna já existir, não altera nada
-- (MySQL 8 não suporta "ADD COLUMN IF NOT EXISTS", por isso a verificação é feita aqui).
-- Compatível com MySQL 8 e MariaDB 10.4+.

SET @role_existe := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'users'
      AND COLUMN_NAME = 'role'
);

SET @sql := IF(
    @role_existe = 0,
    'ALTER TABLE users ADD COLUMN role ENUM(''journalist'', ''admin'') NOT NULL DEFAULT ''journalist'' AFTER created_at',
    'SELECT ''A coluna users.role já existe: nada a fazer.'' AS aviso'
);

PREPARE migracao FROM @sql;
EXECUTE migracao;
DEALLOCATE PREPARE migracao;

-- Depois da migração, todos os utilizadores existentes ficam 'journalist'.
-- Promover manualmente o(s) administrador(es), por exemplo:
--   UPDATE users SET role = 'admin' WHERE email = 'email.do.administrador@exemplo.pt';
