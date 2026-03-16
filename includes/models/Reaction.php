<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class Reaction
{
    public const TYPES = [
        'plus1' => '+1',
        'tomato' => 'Помидоры',
        'afk' => 'АФК',
        'imba' => 'Имба',
        'nerf' => 'Нерф',
    ];

    public static function countsForPost(PDO $pdo, int $postId): array
    {
        $st = $pdo->prepare('SELECT reaction_type, COUNT(*) AS cnt FROM reactions WHERE post_id = :pid GROUP BY reaction_type');
        $st->execute([':pid' => $postId]);
        $rows = $st->fetchAll();
        $out = [];
        foreach (self::TYPES as $k => $_) {
            $out[$k] = 0;
        }
        foreach ($rows as $r) {
            $type = (string)$r['reaction_type'];
            if (array_key_exists($type, $out)) {
                $out[$type] = (int)$r['cnt'];
            }
        }
        return $out;
    }

    public static function userReaction(PDO $pdo, int $postId, int $userId): ?string
    {
        $st = $pdo->prepare('SELECT reaction_type FROM reactions WHERE post_id = :pid AND user_id = :uid LIMIT 1');
        $st->execute([':pid' => $postId, ':uid' => $userId]);
        $row = $st->fetch();
        return $row ? (string)$row['reaction_type'] : null;
    }

    public static function set(PDO $pdo, int $postId, int $userId, string $type): void
    {
        $st = $pdo->prepare(
            'INSERT INTO reactions (user_id, post_id, reaction_type, created_at)
             VALUES (:uid, :pid, :t, NOW())
             ON DUPLICATE KEY UPDATE reaction_type = VALUES(reaction_type), created_at = NOW()'
        );
        $st->execute([':uid' => $userId, ':pid' => $postId, ':t' => $type]);
    }
}

