
<?php

// Configurar o MySQLi para apresentar erros como exceções.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

class Database
{
    // Guardar a ligação à base de dados para reutilizá-la.
    private static ?mysqli $connection = null;

    // Estabelecer e devolver a ligação à base de dados.
    public static function connect(): mysqli
    {
        // Verificar se já existe uma ligação ativa.
        // Se existir, reutilizá-la em vez de criar outra.
        if (self::$connection !== null) {
            return self::$connection;
        }

        // Carregar as configurações e credenciais da base de dados.
        $config = require __DIR__ . '/database.local.php';

        // Inicializar uma nova ligação MySQLi.
        $connection = mysqli_init();

        // Configurar a utilização de SSL através do certificado CA.
        $connection->ssl_set(
            null,
            null,
            $config['ssl_ca'],
            null,
            null
        );

        // Estabelecer a ligação à base de dados Aiven.
        $connection->real_connect(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['database'],
            $config['port'],
            null,
            MYSQLI_CLIENT_SSL
        );

        // Definir UTF-8 para suportar corretamente caracteres especiais.
        $connection->set_charset('utf8mb4');

        // Guardar a ligação para ser reutilizada noutras chamadas.
        self::$connection = $connection;

        // Devolver a ligação estabelecida.
        return self::$connection;
    }
}
