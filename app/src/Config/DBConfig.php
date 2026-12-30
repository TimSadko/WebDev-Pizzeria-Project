<?php

namespace App\Config;

class DBConfig {
    public static function connString() : string
    {
        $host = getenv('DB_HOST') ?: ($_ENV['DB_USER'] ?? '127.0.0.1');
        $port = getenv('DB_PORT') ?: ($_ENV['DB_USER'] ?? '3306');
        $name = getenv('DB_NAME') ?: ($_ENV['DB_USER'] ?? '');

        return "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
    }

    public static function user() : string
    {
        return getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? '');
    }

    public static function password() : string
    {
        return getenv('DB_PASS') ?: ($_ENV['DB_PASS'] ?? '');
    }
}