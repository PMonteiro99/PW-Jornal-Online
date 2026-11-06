
<?php

class ArticleValidator
{
    // Validar os dados de uma notícia
    public function validate(array $data): array
    {
        $errors = [];

        // Validar título
        if (empty(trim($data['title'] ?? ''))) {
            $errors['title'] = 'O título é obrigatório.';
        } elseif (strlen($data['title']) > 255) {
            $errors['title'] = 'O título não pode ultrapassar 255 caracteres.';
        }

        // Validar resumo
        if (empty(trim($data['summary'] ?? ''))) {
            $errors['summary'] = 'O resumo é obrigatório.';
        }

        // Validar conteúdo
        if (empty(trim($data['content'] ?? ''))) {
            $errors['content'] = 'O conteúdo é obrigatório.';
        }

        // Validar categoria
        if (empty(trim($data['category'] ?? ''))) {
            $errors['category'] = 'A categoria é obrigatória.';
        }

        // Validar autor
        if (empty(trim($data['author'] ?? ''))) {
            $errors['author'] = 'O autor é obrigatório.';
        }

        // Validar imagem (opcional)
        if (
            isset($data['image']) &&
            $data['image'] !== null &&
            !is_string($data['image'])
        ) {
            $errors['image'] = 'A imagem deve ser um texto válido.';
        }

        // Validar data de publicação (opcional)
        if (
            isset($data['publishedAt']) &&
            $data['publishedAt'] !== null
        ) {
            $date = DateTime::createFromFormat(
                '!Y-m-d',
                $data['publishedAt']
            );

            if (
                !$date ||
                $date->format('Y-m-d') !== $data['publishedAt']
            ) {
                $errors['publishedAt'] = 'A data de publicação é inválida. Utilize o formato AAAA-MM-DD.';
            }
        }

        return $errors;
    }

    // Verificar se os dados são válidos
    public function isValid(array $data): bool
    {
        return empty($this->validate($data));
    }
}
