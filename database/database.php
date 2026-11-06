<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

class Database
{
    private static ?mysqli $connection = null;

    public static function connect(): mysqli
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $config = require __DIR__ . '/database.local.php';

        $connection = mysqli_init();

        $connection->ssl_set(
            null,
            null,
            $config['ssl_ca'],
            null,
            null
        );

        $connection->real_connect(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['database'],
            $config['port'],
            null,
            MYSQLI_CLIENT_SSL
        );

        $connection->set_charset('utf8mb4');

        self::$connection = $connection;

        return self::$connection;
    }
}
