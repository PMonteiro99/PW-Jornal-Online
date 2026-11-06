<?php

class Article
{
    private int $id;
    private string $title;
    private string $summary;
    private string $content;
    private ?string $image;
    private string $category;
    private string $author;
    private ?string $publishedAt;

    public function __construct(
        int $id,
        string $title,
        string $summary,
        string $content,
        ?string $image,
        string $category,
        string $author,
        ?string $publishedAt
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->summary = $summary;
        $this->content = $content;
        $this->image = $image;
        $this->category = $category;
        $this->author = $author;
        $this->publishedAt = $publishedAt;
    }

    // Consultar os atributos

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSummary(): string
    {
        return $this->summary;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function getPublishedAt(): ?string
    {
        return $this->publishedAt;
    }

    // Alterar os atributos

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function setSummary(string $summary): void
    {
        $this->summary = $summary;
    }

    public function setContent(string $content): void
    {
        $this->content = $content;
    }

    public function setImage(?string $image): void
    {
        $this->image = $image;
    }

    public function setCategory(string $category): void
    {
        $this->category = $category;
    }

    public function setAuthor(string $author): void
    {
        $this->author = $author;
    }

    public function setPublishedAt(?string $publishedAt): void
    {
        $this->publishedAt = $publishedAt;
    }
}


