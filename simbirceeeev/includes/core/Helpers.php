<?php
declare(strict_types=1);

namespace App\Core;

final class Helpers
{
    public static function e(?string $s): string
    {
        return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function redirect(string $to): void
    {
        header('Location: ' . $to);
        exit;
    }

    public static function flash(string $key, ?string $value = null): ?string
    {
        if ($value !== null) {
            $_SESSION['_flash'][$key] = $value;
            return null;
        }
        $v = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return is_string($v) ? $v : null;
    }

    public static function url(string $path): string
    {
        $path = '/' . ltrim($path, '/');
        return $path;
    }
}

