
<?php

class CategoryValidator
{
    // Validar os dados de uma categoria
    public function validate(array $data): array
    {
        $errors = [];

        // Validar nome
        if (
            !isset($data['name']) ||
            !is_string($data['name']) ||
            empty(trim($data['name']))
        ) {
            $errors['name'] = 'O nome da categoria é obrigatório.';
        } elseif (strlen($data['name']) > 100) {
            $errors['name'] = 'O nome não pode ultrapassar 100 caracteres.';
        }

        // Validar descrição
        if (
            !isset($data['description']) ||
            !is_string($data['description']) ||
            empty(trim($data['description']))
        ) {
            $errors['description'] = 'A descrição da categoria é obrigatória.';
        }

        return $errors;
    }

    // Verificar se os dados são válidos
    public function isValid(array $data): bool
    {
        return empty($this->validate($data));
    }
}
