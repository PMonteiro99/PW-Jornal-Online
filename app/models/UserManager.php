<?php

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/../../config/database.php';

class UserManager
{
    private mysqli $connection;

    public function __construct()
    {
        $this->connection = Database::connect();
    }

    // READ - Nomes de todos os utilizadores, no formato [id => nome]
    public function getUserNames(): array
    {
        $result = $this->connection->query("SELECT id, name FROM users");

        $names = [];

        while ($row = $result->fetch_assoc()) {
            $names[(int) $row['id']] = $row['name'];
        }

        return $names;
    }

    // COUNT - Número de utilizadores com um determinado perfil
    public function countByRole(string $role): int
    {
        $sql = "SELECT COUNT(*) FROM users WHERE role = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("s", $role);
        $stmt->execute();

        $total = (int) $stmt->get_result()->fetch_row()[0];

        $stmt->close();

        return $total;
    }

    // READ - Consultar todos os jornalistas (os administradores nunca são incluídos)
    public function getJournalists(): array
    {
        $sql = "SELECT id, name, email, created_at
                FROM users
                WHERE role = 'journalist'
                ORDER BY name ASC";

        $result = $this->connection->query($sql);

        $journalists = [];

        while ($row = $result->fetch_assoc()) {
            $journalists[] = $this->createUserFromRow($row);
        }

        return $journalists;
    }

    // READ - Consultar um jornalista pelo ID (devolve null se não existir ou não for jornalista)
    public function getJournalistById(int $id): ?User
    {
        $sql = "SELECT id, name, email, created_at
                FROM users
                WHERE id = ? AND role = 'journalist'";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $row = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if (!$row) {
            return null;
        }

        return $this->createUserFromRow($row);
    }

    // Verificar se já existe um utilizador com este email
    public function emailExists(string $email): bool
    {
        $sql = "SELECT 1 FROM users WHERE email = ? LIMIT 1";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $exists = $stmt->get_result()->fetch_row() !== null;

        $stmt->close();

        return $exists;
    }

    // CREATE - Criar um jornalista (o perfil é sempre 'journalist')
    public function createJournalist(
        string $name,
        string $email,
        string $password
    ): User {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password, role)
                VALUES (?, ?, ?, 'journalist')";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("sss", $name, $email, $hash);
        $stmt->execute();

        $id = $this->connection->insert_id;

        $stmt->close();

        return $this->getJournalistById($id);
    }

    // DELETE - Eliminar um jornalista (nunca elimina administradores)
    public function deleteJournalist(int $id): bool
    {
        $sql = "DELETE FROM users WHERE id = ? AND role = 'journalist'";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $deleted = $stmt->affected_rows > 0;

        $stmt->close();

        return $deleted;
    }

    // Converter um registo da base de dados num objeto User.
    // A palavra-passe nunca é lida nestas consultas, por isso fica vazia.
    private function createUserFromRow(array $row): User
    {
        return new User(
            (int) $row['id'],
            $row['name'],
            $row['email'],
            '',
            $row['created_at']
        );
    }
}
