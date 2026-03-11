<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\Category;
use App\Models\Post;

final class ProfileController extends BaseController
{
    public function index(): void
    {
        if (!Auth::check()) {
            header('Location: /login');
            exit;
        }

        $categories = Category::all($this->pdo);
        $userId = Auth::id();

        $posts = Post::byAuthor($this->pdo, $userId, 50, 0);

        $st = $this->pdo->prepare(
            "SELECT sp.*,
                    c.name AS category_name, c.slug AS category_slug
             FROM suggested_posts sp
             JOIN categories c ON c.id = sp.category_id
             WHERE sp.author_id = :aid
             ORDER BY sp.created_at DESC
             LIMIT 50"
        );
        $st->execute([':aid' => $userId]);
        $suggested = $st->fetchAll();

        $karmaSt = $this->pdo->prepare(
            "SELECT COUNT(*) AS karma
             FROM reactions r
             JOIN posts p ON p.id = r.post_id
             WHERE p.author_id = :aid AND p.status='published'"
        );
        $karmaSt->execute([':aid' => $userId]);
        $karma = (int)(($karmaSt->fetch()['karma'] ?? 0));

        $regSt = $this->pdo->prepare('SELECT registered_at FROM users WHERE id = :id');
        $regSt->execute([':id' => $userId]);
        $registeredAt = (string)(($regSt->fetch()['registered_at'] ?? ''));

        View::render('profile/index', [
            'config' => $this->config,
            'categories' => $categories,
            'posts' => $posts,
            'suggested' => $suggested,
            'karma' => $karma,
            'registeredAt' => $registeredAt,
        ]);
    }
}

