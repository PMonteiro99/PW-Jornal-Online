<?php

/**
 * Funções auxiliares usadas pelas Views (só apresentação).
 * São carregadas automaticamente por app/views/layouts/header.php.
 */

// Escapa texto para HTML (protege contra XSS). Usar SEMPRE ao mostrar dados.
function e(?string $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// URL de uma página da aplicação. Ex.: url('articles/3')
// BASE_URL (definida em public/index.php) permite correr o site numa subpasta.
function url(string $caminho = ''): string
{
    $base = rtrim(defined('BASE_URL') ? BASE_URL : '', '/');

    return $base . '/' . ltrim($caminho, '/');
}

// URL de um ficheiro dentro de public/assets. Ex.: asset('css/style.css')
function asset(string $ficheiro): string
{
    return url('assets/' . ltrim($ficheiro, '/'));
}

// URL de uma imagem de notícia: aceita um URL completo ou um caminho relativo a public/
function image_url(string $imagem): string
{
    return preg_match('#^https?://#i', $imagem) ? $imagem : url($imagem);
}

// Caminho do pedido atual, sem BASE_URL. Ex.: "/articles/3"
function current_path(): string
{
    $caminho = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base = rtrim(defined('BASE_URL') ? BASE_URL : '', '/');

    if ($base !== '' && strpos($caminho, $base) === 0) {
        $caminho = substr($caminho, strlen($base));
    }

    return '/' . trim($caminho, '/');
}

// Indica se estamos na página $caminho (ou, com $seccao = true, numa página dentro dela)
function is_current(string $caminho, bool $seccao = false): bool
{
    $caminho = '/' . trim($caminho, '/');
    $atual = current_path();

    return $atual === $caminho || ($seccao && strpos($atual, $caminho . '/') === 0);
}