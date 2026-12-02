<?php

declare(strict_types=1);

namespace App\Database;

use PDO;

final class Database
{
    private static ?PDO $connection = null;

    public static function connect(?string $path = null): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $path ??= dirname(__DIR__, 2) . '/storage/app.sqlite';

        $pdo = new PDO('sqlite:' . $path);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        self::migrate($pdo);

        return self::$connection = $pdo;
    }

    private static function migrate(PDO $pdo): void
    {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                password_hash TEXT NOT NULL,
                created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
            )'
        );
    }
}
