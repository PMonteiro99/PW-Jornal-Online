
<?php

require_once __DIR__ . '/Category.php';

class CategoryManager
{
    private array $categories = [];

    private int $nextId = 1;

    // CREATE - Criar uma categoria
    public function createCategory(
        string $name,
        string $description
    ): Category {

        $category = new Category(
            $this->nextId,
            $name,
            $description
        );

        $this->categories[$this->nextId] = $category;

        $this->nextId++;

        return $category;
    }

    // READ - Consultar todas as categorias
    public function getAllCategories(): array
    {
        return array_values($this->categories);
    }

    // READ - Consultar uma categoria pelo ID
    public function getCategoryById(int $id): ?Category
    {
        return $this->categories[$id] ?? null;
    }

    // UPDATE - Atualizar uma categoria
    public function updateCategory(
        int $id,
        string $name,
        string $description
    ): bool {

        $category = $this->getCategoryById($id);

        if ($category === null) {
            return false;
        }

        $category->setName($name);
        $category->setDescription($description);

        return true;
    }

    // DELETE - Eliminar uma categoria
    public function deleteCategory(int $id): bool
    {
        if (!isset($this->categories[$id])) {
            return false;
        }

        unset($this->categories[$id]);

        return true;
    }

    // SEARCH - Pesquisar categorias pelo nome
    public function searchCategories(string $search): array
    {
        $results = [];

        foreach ($this->categories as $category) {

            if (
                stripos($category->getName(), $search) !== false
            ) {
                $results[] = $category;
            }
        }

        return $results;
    }
}
