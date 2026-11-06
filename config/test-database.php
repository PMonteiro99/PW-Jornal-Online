
<?php

require_once __DIR__ . '/config/database.php';

try {
    $connection = Database::connect();

    $result = $connection->query("SELECT DATABASE() AS db");

    $data = $result->fetch_assoc();

    echo "Ligação estabelecida com sucesso!<br>";
    echo "Base de dados: " . htmlspecialchars($data['db']);

} catch (Throwable $e) {

    echo "Erro na ligação: " . htmlspecialchars($e->getMessage());

}
