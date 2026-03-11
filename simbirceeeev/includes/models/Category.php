<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class Category
{
    public static function all(PDO $pdo): array
    {
        $st = $pdo->query('SELECT * FROM categories ORDER BY sort_order ASC, name ASC');
        return $st->fetchAll();
    }

    public static function findBySlug(PDO $pdo, string $slug): ?array
    {
        $st = $pdo->prepare('SELECT * FROM categories WHERE slug = :s LIMIT 1');
        $st->execute([':s' => $slug]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function findById(PDO $pdo, int $id): ?array
    {
        $st = $pdo->prepare('SELECT * FROM categories WHERE id = :id LIMIT 1');
        $st->execute([':id' => $id]);
        $row = $st->fetch();
        return $row ?: null;
    }
}

