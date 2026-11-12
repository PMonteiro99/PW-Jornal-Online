
<?php

class Category
{
    // Atributos privados que representam uma categoria.
    private int $id;
    private string $name;
    private string $description;

    // Construtor: recebe os dados e inicializa os atributos da categoria.
    public function __construct(
        int $id,
        string $name,
        string $description
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
    }

    // GETTERS: permitem consultar os valores dos atributos privados.

    // Devolver o ID da categoria.
    public function getId(): int
    {
        return $this->id;
    }

    // Devolver o nome da categoria.
    public function getName(): string
    {
        return $this->name;
    }

    // Devolver a descrição da categoria.
    public function getDescription(): string
    {
        return $this->description;
    }

    // SETTERS: permitem alterar os valores dos atributos privados.

    // Alterar o nome da categoria.
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    // Alterar a descrição da categoria.
    public function setDescription(string $description): void
    {
        $this->description = $description;
    }
}
