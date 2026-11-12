<?php

// Importar a classe Article e a configuração da ligação à base de dados
require_once __DIR__ . '/Article.php';
require_once __DIR__ . '/../../config/database.php';

class ArticleManager
{
    // Guardar a ligação à base de dados
    private mysqli $connection;

    // Estabelecer a ligação à base de dados ao criar um ArticleManager
    public function __construct()
    {
        $this->connection = Database::connect();
    }

    // CREATE - Criar uma nova notícia
    public function createArticle(
        string $title,
        string $summary,
        string $content,
        ?string $image,
        int $categoryId,
        int $authorId,
        ?string $publishedAt
    ): Article {

        // Preparar a instrução SQL para inserir uma notícia
        $sql = "INSERT INTO articles
                (title, summary, content, image, category_id, author_id, published_at)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->connection->prepare($sql);

        // Associar os valores aos parâmetros da instrução SQL
        // s = string | i = integer
        $stmt->bind_param(
            "ssssiis",
            $title,
            $summary,
            $content,
            $image,
            $categoryId,
            $authorId,
            $publishedAt
        );

        // Executar a instrução SQL
        $stmt->execute();

        // Obter o ID atribuído automaticamente à notícia criada
        $id = $this->connection->insert_id;

        // Libertar os recursos da instrução
        $stmt->close();

        // Devolver a notícia criada como um objeto Article
        return new Article(
            $id,
            $title,
            $summary,
            $content,
            $image,
            $categoryId,
            $authorId,
            $publishedAt
        );
    }

    // READ - Consultar todas as notícias
    public function getAllArticles(): array
    {
        // Consultar todas as notícias, começando pelas mais recentes
        $sql = "SELECT * FROM articles ORDER BY id DESC";

        $result = $this->connection->query($sql);

        // Criar um array para guardar as notícias encontradas
        $articles = [];

        // Percorrer todos os registos devolvidos pela consulta
        while ($row = $result->fetch_assoc()) {

            // Converter cada registo num objeto Article e adicioná-lo ao array
            $articles[] = $this->createArticleFromRow($row);
        }

        return $articles;
    }

    // READ - Consultar uma notícia através do seu ID
    public function getArticleById(int $id): ?Article
    {
        // Preparar a consulta para procurar uma notícia específica
        $sql = "SELECT * FROM articles WHERE id = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        // Obter o resultado da consulta
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $stmt->close();

        // Se não existir uma notícia com esse ID, devolver null
        if (!$row) {
            return null;
        }

        // Converter o registo encontrado num objeto Article
        return $this->createArticleFromRow($row);
    }

    // UPDATE - Atualizar os dados de uma notícia
    public function updateArticle(
        int $id,
        string $title,
        string $summary,
        string $content,
        ?string $image,
        int $categoryId,
        int $authorId,
        ?string $publishedAt
    ): bool {

        // Verificar se a notícia existe antes de a atualizar
        if ($this->getArticleById($id) === null) {
            return false;
        }

        // Preparar a instrução SQL para atualizar os dados da notícia
        $sql = "UPDATE articles
                SET title = ?,
                    summary = ?,
                    content = ?,
                    image = ?,
                    category_id = ?,
                    author_id = ?,
                    published_at = ?
                WHERE id = ?";

        $stmt = $this->connection->prepare($sql);

        // Associar os novos valores aos parâmetros da instrução SQL
        // Os parâmetros correspondem aos campos a atualizar e ao ID da notícia
        $stmt->bind_param(
            "ssssiisi",
            $title,
            $summary,
            $content,
            $image,
            $categoryId,
            $authorId,
            $publishedAt,
            $id
        );

        // Executar a atualização e libertar os recursos da instrução
        $stmt->execute();
        $stmt->close();

        return true;
    }

    // DELETE - Eliminar uma notícia através do seu ID
    public function deleteArticle(int $id): bool
    {
        // Preparar a instrução SQL para eliminar a notícia
        $sql = "DELETE FROM articles WHERE id = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        // Verificar se algum registo foi eliminado
        $deleted = $stmt->affected_rows > 0;

        $stmt->close();

        return $deleted;
    }

    // SEARCH - Pesquisar notícias pelo título ou conteúdo
    public function searchArticles(string $search): array
    {
        // Procurar notícias que contenham o texto indicado no título ou conteúdo
        $sql = "SELECT * FROM articles
                WHERE title LIKE ? OR content LIKE ?
                ORDER BY id DESC";

        // Adicionar % para permitir encontrar o texto em qualquer parte do campo
        $searchTerm = "%" . $search . "%";

        $stmt = $this->connection->prepare($sql);

        // Associar o termo de pesquisa aos dois parâmetros da consulta
        $stmt->bind_param(
            "ss",
            $searchTerm,
            $searchTerm
        );

        $stmt->execute();

        // Obter os resultados da pesquisa
        $result = $stmt->get_result();

        // Criar um array para guardar as notícias encontradas
        $articles = [];

        // Percorrer os resultados e converter cada registo num objeto Article
        while ($row = $result->fetch_assoc()) {
            $articles[] = $this->createArticleFromRow($row);
        }

        $stmt->close();

        return $articles;
    }

    // FILTER - Filtrar notícias através do ID da categoria
    public function filterByCategory(int $categoryId): array
    {
        // Consultar as notícias associadas à categoria indicada
        $sql = "SELECT * FROM articles
                WHERE category_id = ?
                ORDER BY id DESC";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $categoryId);
        $stmt->execute();

        // Obter os resultados da consulta
        $result = $stmt->get_result();

        // Criar um array para guardar as notícias encontradas
        $articles = [];

        // Percorrer os resultados e converter cada registo num objeto Article
        while ($row = $result->fetch_assoc()) {
            $articles[] = $this->createArticleFromRow($row);
        }

        $stmt->close();

        return $articles;
    }

    // FILTER - Filtrar notícias através do ID do autor
    public function filterByAuthor(int $authorId): array
    {
        // Consultar as notícias escritas pelo autor indicado
        $sql = "SELECT * FROM articles
                WHERE author_id = ?
                ORDER BY id DESC";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $authorId);
        $stmt->execute();

        // Obter os resultados da consulta
        $result = $stmt->get_result();

        // Criar um array para guardar as notícias encontradas
        $articles = [];

        // Percorrer os resultados e converter cada registo num objeto Article
        while ($row = $result->fetch_assoc()) {
            $articles[] = $this->createArticleFromRow($row);
        }

        $stmt->close();

        return $articles;
    }

    // COUNT - Contar o número total de notícias
    public function countArticles(): int
    {
        // Executar uma consulta SQL que devolve a quantidade total de notícias
        $result = $this->connection->query("SELECT COUNT(*) FROM articles");

        // Converter o resultado para inteiro e devolvê-lo
        return (int) $result->fetch_row()[0];
    }

    // Converter um registo da base de dados num objeto Article
    private function createArticleFromRow(array $row): Article
    {
        // Criar um objeto Article com os dados obtidos da base de dados
        return new Article(
            (int) $row['id'],
            $row['title'],
            $row['summary'],
            $row['content'],
            $row['image'],
            (int) $row['category_id'],
            (int) $row['author_id'],
            $row['published_at']
        );
    }
}