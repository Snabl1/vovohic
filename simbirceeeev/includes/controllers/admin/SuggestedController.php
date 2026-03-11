<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\AdminView;
use App\Core\Auth;
use App\Core\Backup;
use App\Core\Csrf;
use App\Core\Helpers;
use App\Models\Category;
use App\Models\Post;

final class SuggestedController extends AdminBaseController
{
    public function index(): void
    {
        $this->requireEditor();
        $rows = $this->pdo->query(
            "SELECT sp.*, u.username, c.name AS category_name
             FROM suggested_posts sp
             JOIN users u ON u.id = sp.author_id
             JOIN categories c ON c.id = sp.category_id
             WHERE sp.status='pending'
             ORDER BY sp.created_at ASC"
        )->fetchAll();

        AdminView::render('suggested/index', [
            'config' => $this->config,
            'rows' => $rows,
        ]);
    }

    public function review(): void
    {
        $this->requireEditor();
        $id = (int)($_GET['id'] ?? 0);
        $st = $this->pdo->prepare(
            "SELECT sp.*, u.username, c.name AS category_name
             FROM suggested_posts sp
             JOIN users u ON u.id = sp.author_id
             JOIN categories c ON c.id = sp.category_id
             WHERE sp.id=:id LIMIT 1"
        );
        $st->execute([':id' => $id]);
        $sp = $st->fetch();
        if (!$sp) {
            Helpers::redirect('/admin/suggested');
        }

        $categories = Category::all($this->pdo);
        $images = [];
        if (!empty($sp['images_json'])) {
            $decoded = json_decode((string)$sp['images_json'], true);
            if (is_array($decoded)) {
                $images = $decoded;
            }
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!Csrf::check($_POST['_csrf'] ?? null)) {
                Helpers::flash('error', 'CSRF токен неверный.');
                Helpers::redirect('/admin/suggested/review?id=' . $id);
            }

            // Backup before moderation action (t.txt/t2.txt)
            Backup::createZip(dirname(__DIR__, 3), $this->config['app']['backups_dir'], 'before_moderation');

            $action = (string)($_POST['action'] ?? '');
            $title = trim((string)($_POST['title'] ?? $sp['title']));
            $content = trim((string)($_POST['content'] ?? $sp['content']));
            $categoryId = (int)($_POST['category_id'] ?? $sp['category_id']);

            if ($action === 'publish') {
                $postId = Post::create($this->pdo, [
                    'title' => $title,
                    'content' => $content,
                    'category_id' => $categoryId,
                    'author_id' => (int)$sp['author_id'],
                    'status' => 'published',
                    'image_path' => $images[0] ?? null,
                ]);

                $up = $this->pdo->prepare("UPDATE suggested_posts SET status='approved', updated_at=NOW() WHERE id=:id");
                $up->execute([':id' => $id]);

                $log = $this->pdo->prepare('INSERT INTO moderation_log (moderator_id, entity_type, entity_id, action, note, created_at) VALUES (:m, :t, :eid, :a, :n, NOW())');
                $log->execute([':m' => Auth::id(), ':t' => 'suggested_post', ':eid' => $id, ':a' => 'publish', ':n' => 'post_id=' . $postId]);

                Backup::createZip(dirname(__DIR__, 3), $this->config['app']['backups_dir'], 'after_publish');
                Helpers::flash('success', 'Опубликовано.');
                Helpers::redirect('/admin/suggested');
            }

            if ($action === 'reject') {
                $reason = trim((string)($_POST['reason'] ?? ''));
                $up = $this->pdo->prepare("UPDATE suggested_posts SET status='rejected', moderator_comment=:r, updated_at=NOW() WHERE id=:id");
                $up->execute([':id' => $id, ':r' => $reason !== '' ? $reason : 'Отклонено модератором.']);

                $log = $this->pdo->prepare('INSERT INTO moderation_log (moderator_id, entity_type, entity_id, action, note, created_at) VALUES (:m, :t, :eid, :a, :n, NOW())');
                $log->execute([':m' => Auth::id(), ':t' => 'suggested_post', ':eid' => $id, ':a' => 'reject', ':n' => $reason]);

                Backup::createZip(dirname(__DIR__, 3), $this->config['app']['backups_dir'], 'after_reject');
                Helpers::flash('success', 'Отклонено.');
                Helpers::redirect('/admin/suggested');
            }

            if ($action === 'save') {
                $up = $this->pdo->prepare('UPDATE suggested_posts SET title=:t, content=:c, category_id=:cid, updated_at=NOW() WHERE id=:id');
                $up->execute([':id' => $id, ':t' => $title, ':c' => $content, ':cid' => $categoryId]);
                Helpers::flash('success', 'Сохранено.');
                Helpers::redirect('/admin/suggested/review?id=' . $id);
            }
        }

        AdminView::render('suggested/review', [
            'config' => $this->config,
            'sp' => $sp,
            'categories' => $categories,
            'images' => $images,
        ]);
    }
}

