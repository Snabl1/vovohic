<?php
declare(strict_types=1);

$configPath = __DIR__ . '/../config/config.php';
$config = require $configPath;

$db = $config['db'] ?? [];
$host = (string)($db['host'] ?? '127.0.0.1');
$port = (int)($db['port'] ?? 3306);
$name = (string)($db['name'] ?? 'project_Simbirtsev');
$user = (string)($db['user'] ?? 'root');
$pass = (string)($db['pass'] ?? '');
$charset = (string)($db['charset'] ?? 'utf8mb4');

if (!in_array('mysql', PDO::getAvailableDrivers(), true)) {
    fwrite(STDERR, "Missing PDO MySQL driver (pdo_mysql). Enable it in php.ini.\n");
    exit(3);
}

$dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $host, $port, $name, $charset);

$requiredTables = [
    'users',
    'categories',
    'posts',
    'suggested_posts',
    'comments',
    'comment_votes',
    'reactions',
    'moderation_log',
];

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $rows = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_NUM);
    $tables = array_map(static fn(array $r): string => (string)$r[0], $rows);
    $tablesLower = array_flip(array_map('strtolower', $tables));

    $missing = [];
    foreach ($requiredTables as $t) {
        if (!isset($tablesLower[strtolower($t)])) {
            $missing[] = $t;
        }
    }

    if ($missing) {
        fwrite(STDERR, 'Missing tables: ' . implode(', ', $missing) . PHP_EOL);
        exit(2);
    }

    fwrite(STDOUT, "OK: schema looks imported (required tables exist)\n");
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, "ERR: {$e->getMessage()}\n");
    exit(1);
}

