<?php
namespace App\Infrastructure\Adapters\Database;

class PdoConnection {
    private static ?\PDO $pdo = null;

    public static function get(array $config): \PDO {
        if (self::$pdo === null) {
            self::$pdo = new \PDO($config['dsn'], $config['user'], $config['pass'], $config['options']);
        }
        return self::$pdo;
    }
}
