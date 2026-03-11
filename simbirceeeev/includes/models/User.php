<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class User
{
    public static function findByUsername(PDO $pdo, string $username): ?array
    {
        $st = $pdo->prepare('SELECT * FROM users WHERE username = :u LIMIT 1');
        $st->execute([':u' => $username]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function findById(PDO $pdo, int $id): ?array
    {
        $st = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $st->execute([':id' => $id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function create(PDO $pdo, string $username, string $passwordHash): int
    {
        $st = $pdo->prepare('INSERT INTO users (username, password, role, status, registered_at) VALUES (:u, :p, :r, :s, NOW())');
        $st->execute([
            ':u' => $username,
            ':p' => $passwordHash,
            ':r' => 'user',
            ':s' => 'active',
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function list(PDO $pdo, int $limit = 200, int $offset = 0, string $sort = 'registered_at', string $dir = 'DESC'): array
    {
        $allowedSort = ['registered_at', 'username', 'role', 'status', 'id'];
        if (!in_array($sort, $allowedSort, true)) {
            $sort = 'registered_at';
        }
        $dir = strtoupper($dir) === 'ASC' ? 'ASC' : 'DESC';

        $st = $pdo->prepare("SELECT id, username, role, status, registered_at FROM users ORDER BY {$sort} {$dir} LIMIT :l OFFSET :o");
        $st->bindValue(':l', $limit, PDO::PARAM_INT);
        $st->bindValue(':o', $offset, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }
}

