<?php
declare(strict_types=1);

namespace App\Core;

final class Bootstrap
{
    public static function init(array $config): void
    {
        date_default_timezone_set($config['app']['timezone'] ?? 'UTC');

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_name($config['app']['session_name'] ?? 'app_session');
            session_start([
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
                'use_strict_mode' => true,
            ]);
        }
    }
}

