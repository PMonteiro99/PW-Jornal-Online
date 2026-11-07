<?php

class UserValidator
{
    // Validar os dados de um novo utilizador
    public function validate(array $data): array
    {
        $errors = [];

        $name = (string) ($data['name'] ?? '');
        $email = (string) ($data['email'] ?? '');
        $password = (string) ($data['password'] ?? '');

        // Validar nome
        if (!mb_check_encoding($name, 'UTF-8')) {
            $errors['name'] = 'O nome contém caracteres inválidos.';
        } elseif (trim($name) === '') {
            $errors['name'] = 'O nome é obrigatório.';
        } elseif (mb_strlen(trim($name)) > 100) {
            $errors['name'] = 'O nome não pode ultrapassar 100 caracteres.';
        }

        // Validar email
        if (!mb_check_encoding($email, 'UTF-8')) {
            $errors['email'] = 'O email contém caracteres inválidos.';
        } elseif (trim($email) === '') {
            $errors['email'] = 'O email é obrigatório.';
        } elseif (mb_strlen(trim($email)) > 150) {
            $errors['email'] = 'O email não pode ultrapassar 150 caracteres.';
        } elseif (filter_var(trim($email), FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'O email não tem um formato válido.';
        }

        // Validar palavra-passe (password_hash() só considera os primeiros 72 bytes)
        if (!mb_check_encoding($password, 'UTF-8')) {
            $errors['password'] = 'A palavra-passe contém caracteres inválidos.';
        } elseif ($password === '') {
            $errors['password'] = 'A palavra-passe é obrigatória.';
        } elseif (mb_strlen($password) < 8) {
            $errors['password'] = 'A palavra-passe deve ter pelo menos 8 caracteres.';
        } elseif (strlen($password) > 72) {
            $errors['password'] = 'A palavra-passe não pode ultrapassar 72 caracteres.';
        }

        return $errors;
    }

    // Verificar se os dados são válidos
    public function isValid(array $data): bool
    {
        return empty($this->validate($data));
    }
}
