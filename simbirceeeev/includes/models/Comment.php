<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class Comment
{
    public static function forPost(PDO $pdo, int $postId): array
    {
        $st = $pdo->prepare(
            "SELECT c.*, u.username,
                    COALESCE(SUM(CASE WHEN cv.vote = 1 THEN 1 ELSE 0 END), 0) AS likes,
                    COALESCE(SUM(CASE WHEN cv.vote = -1 THEN 1 ELSE 0 END), 0) AS dislikes
             FROM comments c
             JOIN users u ON u.id = c.user_id
             LEFT JOIN comment_votes cv ON cv.comment_id = c.id
             WHERE c.post_id = :pid
             GROUP BY c.id
             ORDER BY c.created_at ASC"
        );
        $st->execute([':pid' => $postId]);
        $rows = $st->fetchAll();

        // Build tree
        $byId = [];
        foreach ($rows as $r) {
            $r['children'] = [];
            $byId[(int)$r['id']] = $r;
        }
        $tree = [];
        foreach ($byId as $id => &$node) {
            $parentId = $node['parent_id'] !== null ? (int)$node['parent_id'] : null;
            if ($parentId !== null && isset($byId[$parentId])) {
                $byId[$parentId]['children'][] = &$node;
            } else {
                $tree[] = &$node;
            }
        }
        unset($node);
        return $tree;
    }

    public static function create(PDO $pdo, int $postId, int $userId, ?int $parentId, string $content, ?string $imagePath): int
    {
        $st = $pdo->prepare(
            'INSERT INTO comments (post_id, user_id, parent_id, content, created_at, image_path)
             VALUES (:pid, :uid, :par, :c, NOW(), :img)'
        );
        $st->execute([
            ':pid' => $postId,
            ':uid' => $userId,
            ':par' => $parentId,
            ':c' => $content,
            ':img' => $imagePath,
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function vote(PDO $pdo, int $commentId, int $userId, int $vote): void
    {
        $vote = $vote > 0 ? 1 : -1;
        $st = $pdo->prepare(
            'INSERT INTO comment_votes (comment_id, user_id, vote, created_at)
             VALUES (:cid, :uid, :v, NOW())
             ON DUPLICATE KEY UPDATE vote = VALUES(vote), created_at = NOW()'
        );
        $st->execute([':cid' => $commentId, ':uid' => $userId, ':v' => $vote]);
    }
}

