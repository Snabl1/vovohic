<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\AdminView;

final class DashboardController extends AdminBaseController
{
    public function index(): void
    {
        $this->requireEditor();

        $stats = [];
        $stats['users'] = (int)$this->pdo->query('SELECT COUNT(*) c FROM users')->fetch()['c'];
        $stats['posts'] = (int)$this->pdo->query("SELECT COUNT(*) c FROM posts WHERE status='published'")->fetch()['c'];
        $stats['pending'] = (int)$this->pdo->query("SELECT COUNT(*) c FROM suggested_posts WHERE status='pending'")->fetch()['c'];
        $stats['comments'] = (int)$this->pdo->query("SELECT COUNT(*) c FROM comments")->fetch()['c'];

        $popularCats = $this->pdo->query(
            "SELECT c.name, COUNT(*) AS cnt
             FROM posts p JOIN categories c ON c.id=p.category_id
             WHERE p.status='published' AND p.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
             GROUP BY c.id ORDER BY cnt DESC LIMIT 6"
        )->fetchAll();

        $postsByDay = $this->pdo->query(
            "SELECT DATE(created_at) d, COUNT(*) cnt
             FROM posts
             WHERE status='published' AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
             GROUP BY DATE(created_at)
             ORDER BY d ASC"
        )->fetchAll();

        $usersByDay = $this->pdo->query(
            "SELECT DATE(registered_at) d, COUNT(*) cnt
             FROM users
             WHERE registered_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
             GROUP BY DATE(registered_at)
             ORDER BY d ASC"
        )->fetchAll();

        AdminView::render('dashboard/index', [
            'config' => $this->config,
            'stats' => $stats,
            'popularCats' => $popularCats,
            'postsByDay' => $postsByDay,
            'usersByDay' => $usersByDay,
        ]);
    }
}

