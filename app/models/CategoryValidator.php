<?php

class CategoryValidator
{
    // Validar os dados recebidos de uma categoria
    public function validate(array $data): array
    {
        // Array que irá guardar as mensagens de erro encontradas
        $errors = [];

        // Validar o nome da categoria
        if (
            // Verificar se o nome foi enviado
            !isset($data['name']) ||

            // Verificar se o nome é uma string
            !is_string($data['name']) ||

            // Verificar se o nome não está vazio ou contém apenas espaços
            empty(trim($data['name']))
        ) {
            // Guardar uma mensagem de erro caso o nome seja inválido
            $errors['name'] = 'O nome da categoria é obrigatório.';

        // Verificar se o nome ultrapassa os 100 caracteres
        } elseif (strlen($data['name']) > 100) {
            $errors['name'] = 'O nome não pode ultrapassar 100 caracteres.';
        }

        // Validar a descrição da categoria
        if (
            // Verificar se a descrição foi enviada
            !isset($data['description']) ||

            // Verificar se a descrição é uma string
            !is_string($data['description']) ||

            // Verificar se a descrição não está vazia ou contém apenas espaços
            empty(trim($data['description']))
        ) {
            // Guardar uma mensagem de erro caso a descrição seja inválida
            $errors['description'] = 'A descrição da categoria é obrigatória.';
        }

        // Devolver o array com os erros encontrados (vazio se não existirem erros)
        return $errors;
    }

    // Verificar se todos os dados da categoria são válidos
    public function isValid(array $data): bool
    {
        // Devolver true se não existirem erros, ou false caso contrário
        return empty($this->validate($data));
    }
}