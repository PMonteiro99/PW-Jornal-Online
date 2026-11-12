
<?php

class User
{
    // Atributos privados que representam um utilizador.
    private int $id;
    private string $name;
    private string $email;
    private string $password;
    private ?string $createdAt;

    // Construtor: recebe os dados e inicializa os atributos do utilizador.
    public function __construct(
        int $id,
        string $name,
        string $email,
        string $password,
        ?string $createdAt
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->createdAt = $createdAt;
    }

    // GETTERS: permitem consultar os valores dos atributos privados.

    // Devolver o ID do utilizador.
    public function getId(): int
    {
        return $this->id;
    }

    // Devolver o nome do utilizador.
    public function getName(): string
    {
        return $this->name;
    }

    // Devolver o endereço de email do utilizador.
    public function getEmail(): string
    {
        return $this->email;
    }

    // Devolver a palavra-passe armazenada.
    public function getPassword(): string
    {
        return $this->password;
    }

    // Devolver a data de criação da conta.
    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    // SETTERS: permitem alterar os valores dos atributos privados.

    // Alterar o nome do utilizador.
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    // Alterar o endereço de email do utilizador.
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    // Alterar a palavra-passe do utilizador.
    public function setPassword(string $password): void
    {
        $this->password = $password;
    }
}
