<?php
declare(strict_types=1);

/**
 * Скопируй в config.php и заполни реальными данными.
 * Этот файл не должен быть доступен из web (лежит вне public/).
 */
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
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'project_Simbirtsev',
        'user' => '***',
        'pass' => '***',
        'charset' => 'utf8mb4',
    ],
];

