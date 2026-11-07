<?php

require_once __DIR__ . '/Category.php';
require_once __DIR__ . '/../../config/database.php';

class CategoryManager
{
    private mysqli $connection;

    public function __construct()
    {
        $this->connection = Database::connect();
    }

    // CREATE - Criar uma categoria
    public function createCategory(
        string $name,
        string $description
    ): Category {

        $sql = "INSERT INTO categories (name, description)
                VALUES (?, ?)";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ss", $name, $description);
        $stmt->execute();

        $id = $this->connection->insert_id;

        $stmt->close();

        return new Category($id, $name, $description);
    }

    // READ - Consultar todas as categorias
    public function getAllCategories(): array
    {
        $sql = "SELECT * FROM categories ORDER BY id ASC";

        $result = $this->connection->query($sql);

        $categories = [];

        while ($row = $result->fetch_assoc()) {
            $categories[] = $this->createCategoryFromRow($row);
        }

        return $categories;
    }

    // READ - Consultar uma categoria pelo ID
    public function getCategoryById(int $id): ?Category
    {
        $sql = "SELECT * FROM categories WHERE id = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $stmt->close();

        if (!$row) {
            return null;
        }

        return $this->createCategoryFromRow($row);
    }

    // UPDATE - Atualizar uma categoria
    public function updateCategory(
        int $id,
        string $name,
        string $description
    ): bool {

        if ($this->getCategoryById($id) === null) {
            return false;
        }

        $sql = "UPDATE categories
                SET name = ?, description = ?
                WHERE id = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ssi", $name, $description, $id);
        $stmt->execute();

        $stmt->close();

        return true;
    }

    // DELETE - Eliminar uma categoria
    public function deleteCategory(int $id): bool
    {
        $sql = "DELETE FROM categories WHERE id = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $deleted = $stmt->affected_rows > 0;

        $stmt->close();

        return $deleted;
    }

    // SEARCH - Pesquisar categorias pelo nome
    public function searchCategories(string $search): array
    {
        $sql = "SELECT * FROM categories
                WHERE name LIKE ?
                ORDER BY id ASC";

        $searchTerm = "%" . $search . "%";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("s", $searchTerm);
        $stmt->execute();

        $result = $stmt->get_result();

        $categories = [];

        while ($row = $result->fetch_assoc()) {
            $categories[] = $this->createCategoryFromRow($row);
        }

        $stmt->close();

        return $categories;
    }

    // COUNT - Número total de categorias
    public function countCategories(): int
    {
        $result = $this->connection->query("SELECT COUNT(*) FROM categories");

        return (int) $result->fetch_row()[0];
    }

    // Converter um registo da base de dados num objeto Category
    private function createCategoryFromRow(array $row): Category
    {
        return new Category(
            (int) $row['id'],
            $row['name'],
            $row['description']
        );
    }
}
