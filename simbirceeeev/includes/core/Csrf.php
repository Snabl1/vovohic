<?php
declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public static function token(): string
    {
        if (!isset($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return (string)$_SESSION['_csrf'];
    }

    public static function check(?string $token): bool
    {
        if (!$token || !isset($_SESSION['_csrf'])) {
            return false;
        }
        return hash_equals((string)$_SESSION['_csrf'], (string)$token);
    }
}

