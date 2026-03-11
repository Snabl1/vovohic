<?php
declare(strict_types=1);

namespace App\Core;

final class Auth
{
    public static function id(): ?int
    {
        return isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null;
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return self::id() !== null;
    }

    public static function login(array $userRow): void
    {
        $_SESSION['user'] = [
            'id' => (int)$userRow['id'],
            'username' => (string)$userRow['username'],
            'role' => (string)$userRow['role'],
            'status' => (string)$userRow['status'],
        ];
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
    }

    public static function isRole(string $role): bool
    {
        $u = self::user();
        return $u !== null && ($u['role'] ?? '') === $role;
    }

    public static function isAdmin(): bool
    {
        $u = self::user();
        return $u !== null && in_array($u['role'] ?? '', ['admin'], true);
    }

    public static function isEditorOrAdmin(): bool
    {
        $u = self::user();
        return $u !== null && in_array($u['role'] ?? '', ['editor', 'admin'], true);
    }
}

