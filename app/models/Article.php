
<?php

class Article
{
    // Atributos privados que representam os dados de uma notícia.
    private int $id;
    private string $title;
    private string $summary;
    private string $content;
    private ?string $image;
    private int $categoryId;
    private int $authorId;
    private ?string $publishedAt;

    // Construtor: recebe os dados e inicializa os atributos da notícia.
    public function __construct(
        int $id,
        string $title,
        string $summary,
        string $content,
        ?string $image,
        int $categoryId,
        int $authorId,
        ?string $publishedAt
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->summary = $summary;
        $this->content = $content;
        $this->image = $image;
        $this->categoryId = $categoryId;
        $this->authorId = $authorId;
        $this->publishedAt = $publishedAt;
    }

    // GETTERS: permitem consultar os valores dos atributos privados.
    public function getId(): int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getSummary(): string { return $this->summary; }
    public function getContent(): string { return $this->content; }
    public function getImage(): ?string { return $this->image; }
    public function getCategoryId(): int { return $this->categoryId; }
    public function getAuthorId(): int { return $this->authorId; }
    public function getPublishedAt(): ?string { return $this->publishedAt; }

    // SETTERS: permitem modificar os valores dos atributos privados.
    public function setTitle(string $title): void { $this->title = $title; }
    public function setSummary(string $summary): void { $this->summary = $summary; }
    public function setContent(string $content): void { $this->content = $content; }
    public function setImage(?string $image): void { $this->image = $image; }
    public function setCategoryId(int $categoryId): void { $this->categoryId = $categoryId; }
    public function setAuthorId(int $authorId): void { $this->authorId = $authorId; }
    public function setPublishedAt(?string $publishedAt): void { $this->publishedAt = $publishedAt; }
}
