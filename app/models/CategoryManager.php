<?php

// Importar a classe Category e a configuração da ligação à base de dados
require_once __DIR__ . '/Category.php';
require_once __DIR__ . '/../../config/database.php';

class CategoryManager
{
    // Ligação à base de dados
    private mysqli $connection;

    // Estabelecer a ligação à base de dados ao criar um CategoryManager
    public function __construct()
    {
        $this->connection = Database::connect();
    }

    // CREATE - Criar uma nova categoria
    public function createCategory(
        string $name,
        string $description
    ): Category {

        // Preparar a instrução SQL para inserir uma categoria
        $sql = "INSERT INTO categories (name, description)
                VALUES (?, ?)";

        // Preparar a instrução e associar os valores aos parâmetros
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ss", $name, $description);
        $stmt->execute();

        // Obter o ID atribuído automaticamente à nova categoria
        $id = $this->connection->insert_id;

        // Libertar os recursos da instrução
        $stmt->close();

        // Devolver a categoria criada como um objeto Category
        return new Category($id, $name, $description);
    }

    // READ - Consultar todas as categorias
    public function getAllCategories(): array
    {
        // Consultar todas as categorias, ordenadas pelo ID
        $sql = "SELECT * FROM categories ORDER BY id ASC";

        $result = $this->connection->query($sql);

        // Criar um array para guardar as categorias encontradas
        $categories = [];

        // Percorrer os resultados da consulta
        while ($row = $result->fetch_assoc()) {

            // Converter cada registo num objeto Category e adicioná-lo ao array
            $categories[] = $this->createCategoryFromRow($row);
        }

        return $categories;
    }

    // READ - Consultar uma categoria através do seu ID
    public function getCategoryById(int $id): ?Category
    {
        // Preparar a consulta para procurar uma categoria específica
        $sql = "SELECT * FROM categories WHERE id = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        // Obter o resultado da consulta
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $stmt->close();

        // Se não existir nenhuma categoria com esse ID, devolver null
        if (!$row) {
            return null;
        }

        // Converter o registo encontrado num objeto Category
        return $this->createCategoryFromRow($row);
    }

    // UPDATE - Atualizar os dados de uma categoria
    public function updateCategory(
        int $id,
        string $name,
        string $description
    ): bool {

        // Verificar se a categoria existe antes de a atualizar
        if ($this->getCategoryById($id) === null) {
            return false;
        }

        // Preparar a instrução SQL para atualizar a categoria
        $sql = "UPDATE categories
                SET name = ?, description = ?
                WHERE id = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ssi", $name, $description, $id);
        $stmt->execute();

        $stmt->close();

        // Indicar que a atualização foi efetuada
        return true;
    }

    // DELETE - Eliminar uma categoria através do seu ID
    public function deleteCategory(int $id): bool
    {
        // Preparar a instrução SQL para eliminar a categoria
        $sql = "DELETE FROM categories WHERE id = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        // Verificar se algum registo foi eliminado
        $deleted = $stmt->affected_rows > 0;

        $stmt->close();

        return $deleted;
    }

    // SEARCH - Pesquisar categorias pelo nome
    public function searchCategories(string $search): array
    {
        // Procurar categorias cujo nome contenha o texto indicado
        $sql = "SELECT * FROM categories
                WHERE name LIKE ?
                ORDER BY id ASC";

        // Adicionar % para permitir encontrar o texto em qualquer parte do nome
        $searchTerm = "%" . $search . "%";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("s", $searchTerm);
        $stmt->execute();

        // Obter os resultados da pesquisa
        $result = $stmt->get_result();

        // Criar um array para guardar as categorias encontradas
        $categories = [];

        // Percorrer os resultados e converter cada registo num objeto Category
        while ($row = $result->fetch_assoc()) {
            $categories[] = $this->createCategoryFromRow($row);
        }

        $stmt->close();

        return $categories;
    }

    // COUNT - Contar o número total de categorias
    public function countCategories(): int
    {
        // Executar uma consulta SQL que devolve a quantidade de categorias
        $result = $this->connection->query("SELECT COUNT(*) FROM categories");

        // Converter o resultado para inteiro e devolvê-lo
        return (int) $result->fetch_row()[0];
    }

    // Converter um registo da base de dados num objeto Category
    private function createCategoryFromRow(array $row): Category
    {
        // Criar um objeto Category com os dados obtidos da base de dados
        return new Category(
            (int) $row['id'],
            $row['name'],
            $row['description']
        );
    }
}