<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\AdminView;
use App\Core\Auth;
use App\Core\Backup;
use App\Core\Csrf;
use App\Core\Helpers;
use App\Core\Upload;
use App\Models\Category;
use App\Models\Post;

final class PostsController extends AdminBaseController
{
    public function index(): void
    {
        $this->requireEditor();
        $rows = $this->pdo->query(
            "SELECT p.*, u.username, c.name AS category_name
             FROM posts p
             JOIN users u ON u.id=p.author_id
             JOIN categories c ON c.id=p.category_id
             ORDER BY p.created_at DESC
             LIMIT 200"
        )->fetchAll();

        AdminView::render('posts/index', [
            'config' => $this->config,
            'rows' => $rows,
        ]);
    }

    public function create(): void
    {
        $this->requireEditor();
        $categories = Category::all($this->pdo);

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!Csrf::check($_POST['_csrf'] ?? null)) {
                Helpers::flash('error', 'CSRF токен неверный.');
                Helpers::redirect('/admin/posts/new');
            }

            Backup::createZip(dirname(__DIR__, 3), $this->config['app']['backups_dir'], 'before_admin_post');

            $title = trim((string)($_POST['title'] ?? ''));
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $content = trim((string)($_POST['content'] ?? ''));
            $status = (string)($_POST['status'] ?? 'published');
            if (!in_array($status, ['published', 'pending'], true)) {
                $status = 'published';
            }

            if (mb_strlen($title) < 5 || mb_strlen($content) < 20 || $categoryId <= 0) {
                Helpers::flash('error', 'Заполните поля корректно.');
                Helpers::redirect('/admin/posts/new');
            }

            $img = null;
            if (!empty($_FILES['image']) && (int)($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $res = Upload::saveImage($_FILES['image'], $this->config['app']['uploads_dir'] . '/posts', maxBytes: 3_000_000);
                if (!$res['ok']) {
                    Helpers::flash('error', $res['error']);
                    Helpers::redirect('/admin/posts/new');
                }
                $img = $res['path'];
            }

            $id = Post::create($this->pdo, [
                'title' => $title,
                'content' => $content,
                'category_id' => $categoryId,
                'author_id' => Auth::id(),
                'status' => $status,
                'image_path' => $img,
            ]);

            Backup::createZip(dirname(__DIR__, 3), $this->config['app']['backups_dir'], 'after_admin_post');
            Helpers::flash('success', 'Пост создан.');
            Helpers::redirect('/post?id=' . $id);
        }

        AdminView::render('posts/create', [
            'config' => $this->config,
            'categories' => $categories,
        ]);
    }
}

