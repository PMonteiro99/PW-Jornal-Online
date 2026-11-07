<?php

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
}
