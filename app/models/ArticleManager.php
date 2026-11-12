<?php

require_once __DIR__ . '/Article.php';
require_once __DIR__ . '/../../config/database.php';

class ArticleManager
{
    private mysqli $connection;

    public function __construct()
    {
        $this->connection = Database::connect();
    }

    // CREATE - Criar uma notícia
    public function createArticle(
        string $title,
        string $summary,
        string $content,
        ?string $image,
        int $categoryId,
        int $authorId,
        ?string $publishedAt,
        string $status = Article::STATUS_PENDING
    ): Article {

        $sql = "INSERT INTO articles
                (title, summary, content, image, category_id, author_id, published_at, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->connection->prepare($sql);

        $stmt->bind_param(
            "ssssiiss",
            $title,
            $summary,
            $content,
            $image,
            $categoryId,
            $authorId,
            $publishedAt,
            $status
        );

        $stmt->execute();

        $id = $this->connection->insert_id;

        $stmt->close();

        return new Article(
            $id,
            $title,
            $summary,
            $content,
            $image,
            $categoryId,
            $authorId,
            $publishedAt,
            $status
        );
    }

    // READ - Consultar todas as notícias
    public function getAllArticles(): array
    {
        $sql = "SELECT * FROM articles ORDER BY id DESC";

        $result = $this->connection->query($sql);

        $articles = [];

        while ($row = $result->fetch_assoc()) {
            $articles[] = $this->createArticleFromRow($row);
        }

        return $articles;
    }

    // READ - Consultar uma notícia pelo ID
    public function getArticleById(int $id): ?Article
    {
        $sql = "SELECT * FROM articles WHERE id = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $stmt->close();

        if (!$row) {
            return null;
        }

        return $this->createArticleFromRow($row);
    }

    // UPDATE - Atualizar uma notícia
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

        if ($this->getArticleById($id) === null) {
            return false;
        }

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

        $stmt->execute();
        $stmt->close();

        return true;
    }

    // DELETE - Eliminar uma notícia
    public function deleteArticle(int $id): bool
    {
        $sql = "DELETE FROM articles WHERE id = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $deleted = $stmt->affected_rows > 0;

        $stmt->close();

        return $deleted;
    }

    // SEARCH - Pesquisar notícias
    public function searchArticles(string $search): array
    {
        $sql = "SELECT * FROM articles
                WHERE title LIKE ? OR content LIKE ?
                ORDER BY id DESC";

        $searchTerm = "%" . $search . "%";

        $stmt = $this->connection->prepare($sql);

        $stmt->bind_param(
            "ss",
            $searchTerm,
            $searchTerm
        );

        $stmt->execute();

        $result = $stmt->get_result();

        $articles = [];

        while ($row = $result->fetch_assoc()) {
            $articles[] = $this->createArticleFromRow($row);
        }

        $stmt->close();

        return $articles;
    }

    // FILTER - Filtrar notícias por categoria
    public function filterByCategory(int $categoryId): array
    {
        $sql = "SELECT * FROM articles
                WHERE category_id = ?
                ORDER BY id DESC";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $categoryId);
        $stmt->execute();

        $result = $stmt->get_result();

        $articles = [];

        while ($row = $result->fetch_assoc()) {
            $articles[] = $this->createArticleFromRow($row);
        }

        $stmt->close();

        return $articles;
    }

    // FILTER - Filtrar notícias por autor
    public function filterByAuthor(int $authorId): array
    {
        $sql = "SELECT * FROM articles
                WHERE author_id = ?
                ORDER BY id DESC";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $authorId);
        $stmt->execute();

        $result = $stmt->get_result();

        $articles = [];

        while ($row = $result->fetch_assoc()) {
            $articles[] = $this->createArticleFromRow($row);
        }

        $stmt->close();

        return $articles;
    }

    // READ - Consultar uma notícia pelo ID, apenas se pertencer ao autor indicado
    // (devolve null se não existir ou se for de outro autor)
    public function getArticleByIdForAuthor(int $id, int $authorId): ?Article
    {
        $sql = "SELECT * FROM articles WHERE id = ? AND author_id = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ii", $id, $authorId);
        $stmt->execute();

        $row = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if (!$row) {
            return null;
        }

        return $this->createArticleFromRow($row);
    }

    // UPDATE - Atualizar o texto e a categoria de uma notícia pendente ou rejeitada do autor indicado.
    // A notícia volta a ficar pendente (precisa de nova aprovação). O autor, a imagem e a data mantêm-se.
    // Devolve false se a notícia não for do autor ou se já estiver publicada.
    public function updateArticleForAuthor(
        int $id,
        int $authorId,
        string $title,
        string $summary,
        string $content,
        int $categoryId
    ): bool {

        $article = $this->getArticleByIdForAuthor($id, $authorId);

        if ($article === null || !$article->isEditableByAuthor()) {
            return false;
        }

        $sql = "UPDATE articles
                SET title = ?,
                    summary = ?,
                    content = ?,
                    category_id = ?,
                    status = 'pending'
                WHERE id = ? AND author_id = ? AND status IN ('pending', 'rejected')";

        $stmt = $this->connection->prepare($sql);

        $stmt->bind_param(
            "sssiii",
            $title,
            $summary,
            $content,
            $categoryId,
            $id,
            $authorId
        );

        $stmt->execute();
        $stmt->close();

        return true;
    }

    // DELETE - Eliminar uma notícia pendente ou rejeitada, apenas se pertencer ao autor indicado
    // (as notícias publicadas só podem ser eliminadas pelo administrador)
    public function deleteArticleForAuthor(int $id, int $authorId): bool
    {
        $sql = "DELETE FROM articles
                WHERE id = ? AND author_id = ? AND status IN ('pending', 'rejected')";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ii", $id, $authorId);
        $stmt->execute();

        $deleted = $stmt->affected_rows > 0;

        $stmt->close();

        return $deleted;
    }

    // ------------------------------------------------------------------
    // Site público: apenas notícias com estado 'published'
    // ------------------------------------------------------------------

    // READ - Notícias publicadas
    public function getPublishedArticles(): array
    {
        return $this->fetchArticles(
            "SELECT * FROM articles WHERE status = 'published' ORDER BY id DESC"
        );
    }

    // READ - Uma notícia publicada pelo ID (null se não existir ou não estiver publicada)
    public function getPublishedArticleById(int $id): ?Article
    {
        $articles = $this->fetchArticles(
            "SELECT * FROM articles WHERE id = ? AND status = 'published'",
            "i",
            [$id]
        );

        return $articles[0] ?? null;
    }

    // SEARCH - Pesquisar nas notícias publicadas
    public function searchPublishedArticles(string $search): array
    {
        $searchTerm = "%" . $search . "%";

        return $this->fetchArticles(
            "SELECT * FROM articles
             WHERE status = 'published' AND (title LIKE ? OR content LIKE ?)
             ORDER BY id DESC",
            "ss",
            [$searchTerm, $searchTerm]
        );
    }

    // FILTER - Notícias publicadas de uma categoria
    public function filterPublishedByCategory(int $categoryId): array
    {
        return $this->fetchArticles(
            "SELECT * FROM articles
             WHERE status = 'published' AND category_id = ?
             ORDER BY id DESC",
            "i",
            [$categoryId]
        );
    }

    // ------------------------------------------------------------------
    // Moderação (administrador)
    // ------------------------------------------------------------------

    // READ - Notícias com um determinado estado (as mais antigas primeiro)
    public function getArticlesByStatus(string $status): array
    {
        return $this->fetchArticles(
            "SELECT * FROM articles WHERE status = ? ORDER BY id ASC",
            "s",
            [$status]
        );
    }

    // COUNT - Número de notícias com um determinado estado
    public function countByStatus(string $status): int
    {
        $stmt = $this->connection->prepare("SELECT COUNT(*) FROM articles WHERE status = ?");
        $stmt->bind_param("s", $status);
        $stmt->execute();

        $total = (int) $stmt->get_result()->fetch_row()[0];

        $stmt->close();

        return $total;
    }

    // UPDATE - Aprovar uma notícia pendente: fica publicada com a data indicada
    // (devolve false se a notícia não existir ou já não estiver pendente)
    public function approveArticle(int $id, string $publishedAt): bool
    {
        $sql = "UPDATE articles
                SET status = 'published', published_at = ?
                WHERE id = ? AND status = 'pending'";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("si", $publishedAt, $id);
        $stmt->execute();

        $changed = $stmt->affected_rows > 0;

        $stmt->close();

        return $changed;
    }

    // UPDATE - Rejeitar uma notícia pendente (não fica pública)
    // (devolve false se a notícia não existir ou já não estiver pendente)
    public function rejectArticle(int $id): bool
    {
        $sql = "UPDATE articles
                SET status = 'rejected'
                WHERE id = ? AND status = 'pending'";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $changed = $stmt->affected_rows > 0;

        $stmt->close();

        return $changed;
    }

    // Executa uma consulta preparada e devolve a lista de objetos Article
    private function fetchArticles(string $sql, string $types = "", array $params = []): array
    {
        $stmt = $this->connection->prepare($sql);

        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();

        $result = $stmt->get_result();

        $articles = [];

        while ($row = $result->fetch_assoc()) {
            $articles[] = $this->createArticleFromRow($row);
        }

        $stmt->close();

        return $articles;
    }

    // COUNT - Número total de notícias
    public function countArticles(): int
    {
        $result = $this->connection->query("SELECT COUNT(*) FROM articles");

        return (int) $result->fetch_row()[0];
    }

    // Converter um registo da base de dados num objeto Article
    private function createArticleFromRow(array $row): Article
    {
        return new Article(
            (int) $row['id'],
            $row['title'],
            $row['summary'],
            $row['content'],
            $row['image'],
            (int) $row['category_id'],
            (int) $row['author_id'],
            $row['published_at'],
            $row['status'] ?? Article::STATUS_PENDING
        );
    }
}
