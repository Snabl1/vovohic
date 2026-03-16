<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class Post
{
    public static function feed(PDO $pdo, int $limit, int $offset, ?int $categoryId = null, string $status = 'published'): array
    {
        $where = 'p.status = :st';
        $params = [':st' => $status];
        if ($categoryId !== null) {
            $where .= ' AND p.category_id = :cid';
            $params[':cid'] = $categoryId;
        }

        $sql = "SELECT p.*, u.username, c.name AS category_name, c.slug AS category_slug
                FROM posts p
                JOIN users u ON u.id = p.author_id
                JOIN categories c ON c.id = p.category_id
                WHERE {$where}
                ORDER BY p.created_at DESC
                LIMIT :l OFFSET :o";
        $st = $pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $st->bindValue($k, $v);
        }
        $st->bindValue(':l', $limit, PDO::PARAM_INT);
        $st->bindValue(':o', $offset, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function findPublished(PDO $pdo, int $id): ?array
    {
        $st = $pdo->prepare(
            "SELECT p.*, u.username, c.name AS category_name, c.slug AS category_slug
             FROM posts p
             JOIN users u ON u.id = p.author_id
             JOIN categories c ON c.id = p.category_id
             WHERE p.id = :id AND p.status = 'published'
             LIMIT 1"
        );
        $st->execute([':id' => $id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function incrementViews(PDO $pdo, int $id): void
    {
        $st = $pdo->prepare('UPDATE posts SET views = views + 1 WHERE id = :id');
        $st->execute([':id' => $id]);
    }

    public static function create(PDO $pdo, array $data): int
    {
        $st = $pdo->prepare(
            'INSERT INTO posts (title, content, category_id, author_id, status, views, created_at, updated_at, image_path)
             VALUES (:t, :c, :cid, :aid, :st, 0, NOW(), NOW(), :img)'
        );
        $st->execute([
            ':t' => $data['title'],
            ':c' => $data['content'],
            ':cid' => $data['category_id'],
            ':aid' => $data['author_id'],
            ':st' => $data['status'],
            ':img' => $data['image_path'] ?? null,
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function search(PDO $pdo, string $q, int $limit, int $offset): array
    {
        $st = $pdo->prepare(
            "SELECT p.*, u.username, c.name AS category_name, c.slug AS category_slug
             FROM posts p
             JOIN users u ON u.id = p.author_id
             JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published' AND (p.title LIKE :q OR p.content LIKE :q)
             ORDER BY p.created_at DESC
             LIMIT :l OFFSET :o"
        );
        $like = '%' . $q . '%';
        $st->bindValue(':q', $like, PDO::PARAM_STR);
        $st->bindValue(':l', $limit, PDO::PARAM_INT);
        $st->bindValue(':o', $offset, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function byAuthor(PDO $pdo, int $authorId, int $limit, int $offset): array
    {
        $st = $pdo->prepare(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM posts p
             JOIN categories c ON c.id = p.category_id
             WHERE p.author_id = :aid
             ORDER BY p.created_at DESC
             LIMIT :l OFFSET :o"
        );
        $st->bindValue(':aid', $authorId, PDO::PARAM_INT);
        $st->bindValue(':l', $limit, PDO::PARAM_INT);
        $st->bindValue(':o', $offset, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }
}

