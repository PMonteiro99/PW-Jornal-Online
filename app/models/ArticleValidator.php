<?php

class ArticleValidator
{
    // Validar os dados recebidos de uma notícia
    public function validate(array $data): array
    {
        // Array que irá guardar as mensagens de erro encontradas
        $errors = [];

        // Validar o título da notícia
        if (empty(trim($data['title'] ?? ''))) {
            // Verificar se o título foi preenchido
            $errors['title'] = 'O título é obrigatório.';

        // Verificar se o título ultrapassa os 255 caracteres
        } elseif (strlen($data['title']) > 255) {
            $errors['title'] = 'O título não pode ultrapassar 255 caracteres.';
        }

        // Validar o resumo da notícia
        if (empty(trim($data['summary'] ?? ''))) {
            // O resumo não pode estar vazio ou conter apenas espaços
            $errors['summary'] = 'O resumo é obrigatório.';
        }

        // Validar o conteúdo da notícia
        if (empty(trim($data['content'] ?? ''))) {
            // O conteúdo não pode estar vazio ou conter apenas espaços
            $errors['content'] = 'O conteúdo é obrigatório.';
        }

        // Validar a categoria associada à notícia
        if (
            // Verificar se foi indicado um ID de categoria
            !isset($data['categoryId']) ||

            // Verificar se o valor indicado é um número inteiro válido
            filter_var($data['categoryId'], FILTER_VALIDATE_INT) === false ||

            // Garantir que o ID é superior a zero
            (int) $data['categoryId'] <= 0
        ) {
            $errors['categoryId'] = 'A categoria é obrigatória e deve ter um ID válido.';
        }

        // Validar o autor associado à notícia
        if (
            // Verificar se foi indicado um ID de autor
            !isset($data['authorId']) ||

            // Verificar se o valor indicado é um número inteiro válido
            filter_var($data['authorId'], FILTER_VALIDATE_INT) === false ||

            // Garantir que o ID é superior a zero
            (int) $data['authorId'] <= 0
        ) {
            $errors['authorId'] = 'O autor é obrigatório e deve ter um ID válido.';
        }

        // Validar a imagem (campo opcional)
        if (
            // Verificar se foi enviado um valor para a imagem
            isset($data['image']) &&

            // Permitir que o valor seja null
            $data['image'] !== null &&

            // Se não for null, tem de ser uma string
            !is_string($data['image'])
        ) {
            $errors['image'] = 'A imagem deve ser um texto válido.';
        }

        // Validar a data de publicação (campo opcional)
        if (
            // Verificar se foi enviada uma data
            isset($data['publishedAt']) &&

            // Ignorar valores null
            $data['publishedAt'] !== null &&

            // Ignorar valores vazios
            $data['publishedAt'] !== ''
        ) {
            // Converter a data para um objeto DateTime
            // O formato esperado é ano-mês-dia horas:minutos:segundos
            $date = DateTime::createFromFormat(
                '!Y-m-d H:i:s',
                $data['publishedAt']
            );

            // Verificar se a data foi convertida corretamente
            // e se mantém exatamente o formato esperado
            if (
                !$date ||
                $date->format('Y-m-d H:i:s') !== $data['publishedAt']
            ) {
                $errors['publishedAt'] = 'A data de publicação é inválida. Utilize o formato AAAA-MM-DD HH:MM:SS.';
            }
        }

        // Devolver o array com os erros encontrados
        // Se não existirem erros, o array estará vazio
        return $errors;
    }

    // Verificar se todos os dados da notícia são válidos
    public function isValid(array $data): bool
    {
        // Devolver true se não existirem erros, ou false caso contrário
        return empty($this->validate($data));
    }
}