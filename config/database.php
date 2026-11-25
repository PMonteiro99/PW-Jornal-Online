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

        // SSL: obrigatório quando 'ssl_ca' está preenchido (Aiven).
        // Sem 'ssl_ca' (ou vazio), liga sem SSL: só para bases de dados locais (ex.: XAMPP).
        $sslCa = $config['ssl_ca'] ?? '';
        $useSsl = is_string($sslCa) && $sslCa !== '';

        if ($useSsl) {
            // Certificado indicado mas inexistente: falhar, nunca ligar sem SSL por engano.
            if (!is_file($sslCa)) {
                throw new RuntimeException('Certificado CA não encontrado (ver ssl_ca em config/database.local.php).');
            }

            // Configurar a utilização de SSL através do certificado CA.
            $connection->ssl_set(
                null,
                null,
                $sslCa,
                null,
                null
            );
        }

        // Estabelecer a ligação à base de dados.
        $connection->real_connect(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['database'],
            (int) $config['port'],
            null,
            $useSsl ? MYSQLI_CLIENT_SSL : 0
        );

        // Definir UTF-8 para suportar corretamente caracteres especiais.
        $connection->set_charset('utf8mb4');

        // Guardar a ligação para ser reutilizada noutras chamadas.
        self::$connection = $connection;

        // Devolver a ligação estabelecida.
        return self::$connection;
    }
}
