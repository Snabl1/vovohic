<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class DB
{
    private static ?PDO $pdo = null;

    private static function logError(array $config, string $message): void
    {
        $logsDir = $config['app']['logs_dir'] ?? null;
        if (!is_string($logsDir) || $logsDir === '') {
            return;
        }

        if (!is_dir($logsDir)) {
            @mkdir($logsDir, 0777, true);
        }

        $file = rtrim($logsDir, "\\/") . DIRECTORY_SEPARATOR . 'db.log';
        $line = sprintf("[%s] %s%s", date('c'), $message, PHP_EOL);
        @file_put_contents($file, $line, FILE_APPEND);
    }

    public static function pdo(array $config): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $db = $config['db'];
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $db['host'],
            (int)($db['port'] ?? 3306),
            $db['name'],
            $db['charset'] ?? 'utf8mb4'
        );

        if (!in_array('mysql', PDO::getAvailableDrivers(), true)) {
            self::logError($config, 'PDO MySQL driver is missing (enable pdo_mysql).');
            http_response_code(500);
            echo 'DB connection error. Missing PDO MySQL driver (pdo_mysql).';
            exit;
        }

        try {
            self::$pdo = new PDO($dsn, $db['user'], $db['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            self::logError($config, sprintf('PDOException: %s (dsn=%s)', $e->getMessage(), $dsn));
            http_response_code(500);
            echo 'DB connection error.';
            exit;
        }

        return self::$pdo;
    }
}

