<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Permitir o acesso direto aos ficheiros existentes,
// como CSS, JavaScript e imagens.
$file = __DIR__ . $path;

if ($path !== '/' && is_file($file)) {
    return false;
}

// Encaminhar os restantes pedidos para o index.php
require_once __DIR__ . '/index.php';