<?php
declare(strict_types=1);

// Реальные настройки (файл в .gitignore)
return [
    'app' => [
        'base_url' => 'http://127.0.0.1:8000',
        'timezone' => 'Europe/Moscow',
        'session_name' => 'd2news_session',
        'uploads_dir' => __DIR__ . '/../public/uploads',
        'logs_dir' => __DIR__ . '/../storage/logs',
        'backups_dir' => __DIR__ . '/../storage/backups',
    ],
    'db' => [
        // Можно переопределять через переменные окружения:
        // DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS, DB_CHARSET
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => (int)(getenv('DB_PORT') ?: 3306),
        'name' => getenv('DB_NAME') ?: 'project_Simbirtsev',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') ?: '',
        'charset' => getenv('DB_CHARSET') ?: 'utf8mb4',
    ],
];

