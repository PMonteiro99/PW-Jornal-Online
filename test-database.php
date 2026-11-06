<?php

require_once __DIR__ . '/config/database.php';

try {
    $connection = Database::connect();

    echo "Ligação ao Aiven estabelecida com sucesso!<br>";
    echo "Base de dados: " . $connection->query("SELECT DATABASE()")->fetch_row()[0] . "<br>";
    echo "Versão MySQL: " . $connection->server_info;

} catch (Throwable $e) {
    echo "Erro na ligação: " . $e->getMessage();
}