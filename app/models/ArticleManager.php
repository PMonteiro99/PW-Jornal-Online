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

    // READ - Consultar uma notícia através do seu ID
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

    // DELETE - Eliminar uma notícia através do seu ID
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

    // SEARCH - Pesquisar notícias pelo título ou conteúdo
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

    // FILTER - Filtrar notícias através do ID da categoria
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

    // FILTER - Filtrar notícias através do ID do autor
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

    // Resultados de updateArticleForAuthor()
    public const UPDATE_SAVED = 'saved';         // a notícia foi alterada (e fica pendente)
    public const UPDATE_UNCHANGED = 'unchanged'; // pendente e com os mesmos dados: nada a guardar
    public const UPDATE_DENIED = 'denied';       // não existe, não é do autor ou já não é editável

    // UPDATE - Atualizar notícia pendente ou rejeitada do autor
    // Após a edição, a notícia volta a ficar pendente (uma rejeitada reenviada sem alterações também).
    // Devolve uma das constantes UPDATE_*. Uma falha na base de dados lança mysqli_sql_exception.
    public function updateArticleForAuthor(
        int $id,
        int $authorId,
        string $title,
        string $summary,
        string $content,
        int $categoryId,
        ?string $image = null
    ): string {

        $article = $this->getArticleByIdForAuthor($id, $authorId);

        if ($article === null || !$article->isEditableByAuthor()) {
            return self::UPDATE_DENIED;
        }

        if ($this->isUnchanged($article, $title, $summary, $content, $categoryId, $image)) {
            return self::UPDATE_UNCHANGED;
        }

        $sql = "UPDATE articles
                SET title = ?,
                    summary = ?,
                    content = ?,
                    image = COALESCE(?, image),
                    category_id = ?,
                    status = 'pending'
                WHERE id = ? AND author_id = ? AND status IN ('pending', 'rejected')";

        $stmt = $this->connection->prepare($sql);

        // Se $image for null, a imagem atual mantém-se (COALESCE).
        $stmt->bind_param(
            "ssssiii",
            $title,
            $summary,
            $content,
            $image,
            $categoryId,
            $id,
            $authorId
        );

        $stmt->execute();
        $changed = $stmt->affected_rows > 0;
        $stmt->close();

        if ($changed) {
            return self::UPDATE_SAVED;
        }

        // Nenhuma linha alterada: ou a notícia mudou de estado entretanto (ex.: foi aprovada)
        // ou outro pedido já tinha gravado exatamente os mesmos dados.
        $current = $this->getArticleByIdForAuthor($id, $authorId);

        return $current !== null && $this->isUnchanged($current, $title, $summary, $content, $categoryId, $image)
            ? self::UPDATE_UNCHANGED
            : self::UPDATE_DENIED;
    }

    // Uma notícia pendente com os mesmos dados (e sem imagem nova) não tem nada para guardar
    private function isUnchanged(
        Article $article,
        string $title,
        string $summary,
        string $content,
        int $categoryId,
        ?string $image
    ): bool {
        return $article->getStatus() === Article::STATUS_PENDING
            && $image === null
            && $article->getTitle() === $title
            && $article->getSummary() === $summary
            && $article->getContent() === $content
            && $article->getCategoryId() === $categoryId;
    }

    // DELETE - Eliminar notícia pendente ou rejeitada do autor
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

    // READ - Uma notícia publicada pelo ID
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

    // READ - Notícias com um determinado estado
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
        $stmt = $this->connection->prepare(
            "SELECT COUNT(*) FROM articles WHERE status = ?"
        );

        $stmt->bind_param("s", $status);
        $stmt->execute();

        $total = (int) $stmt->get_result()->fetch_row()[0];

        $stmt->close();

        return $total;
    }

    // UPDATE - Aprovar uma notícia pendente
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

    // UPDATE - Rejeitar uma notícia pendente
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
    private function fetchArticles(
        string $sql,
        string $types = "",
        array $params = []
    ): array {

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

    // Indica se alguma notícia ainda usa esta imagem (antes de apagar o ficheiro do disco)
    public function isImageInUse(string $image): bool
    {
        $stmt = $this->connection->prepare("SELECT 1 FROM articles WHERE image = ? LIMIT 1");
        $stmt->bind_param("s", $image);
        $stmt->execute();

        $inUse = $stmt->get_result()->fetch_row() !== null;

        $stmt->close();

        return $inUse;
    }

    // COUNT - Número total de notícias
    public function countArticles(): int
    {
        $result = $this->connection->query(
            "SELECT COUNT(*) FROM articles"
        );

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
