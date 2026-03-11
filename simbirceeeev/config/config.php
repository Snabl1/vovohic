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
        'host' => '134.90.167.42',
        'port' => 10306,
        'name' => 'project_Simbirtsev',
        'user' => 'Simbirtsev',
        'pass' => '2gcMjYTrSGZB_7im',
        'charset' => 'utf8mb4',
    ],
];

