<?php
declare(strict_types=1);

$configPath = __DIR__ . '/../config/config.php';
if (!is_file($configPath)) {
    fwrite(STDERR, "Missing config file: {$configPath}\n");
    exit(1);
}

$config = require $configPath;
$db = $config['db'] ?? null;
if (!is_array($db)) {
    fwrite(STDERR, "Invalid config: missing 'db' array\n");
    exit(1);
}

$host = (string)($db['host'] ?? '127.0.0.1');
$port = (int)($db['port'] ?? 3306);
$name = (string)($db['name'] ?? '');
$user = (string)($db['user'] ?? '');
$pass = (string)($db['pass'] ?? '');
$charset = (string)($db['charset'] ?? 'utf8mb4');

$dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $host, $port, $name, $charset);

fwrite(STDOUT, "DSN: {$dsn}\n");

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->query('SELECT 1');
    fwrite(STDOUT, "OK: connected\n");
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, "ERR: {$e->getMessage()}\n");
    exit(2);
}

