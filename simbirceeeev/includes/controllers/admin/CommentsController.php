<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\AdminView;
use App\Core\Auth;
use App\Core\Backup;
use App\Core\Csrf;
use App\Core\Helpers;

final class CommentsController extends AdminBaseController
{
    public function index(): void
    {
        $this->requireEditor();

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!Csrf::check($_POST['_csrf'] ?? null)) {
                Helpers::flash('error', 'CSRF токен неверный.');
                Helpers::redirect('/admin/comments');
            }
            Backup::createZip(dirname(__DIR__, 3), $this->config['app']['backups_dir'], 'before_comment_mod');

            $action = (string)($_POST['action'] ?? '');
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0 && $action === 'delete') {
                $st = $this->pdo->prepare('DELETE FROM comments WHERE id=:id');
                $st->execute([':id' => $id]);
                $log = $this->pdo->prepare('INSERT INTO moderation_log (moderator_id, entity_type, entity_id, action, note, created_at) VALUES (:m,:t,:eid,:a,:n,NOW())');
                $log->execute([':m' => Auth::id(), ':t' => 'comment', ':eid' => $id, ':a' => 'delete', ':n' => null]);
                Helpers::flash('success', 'Комментарий удалён.');
                Helpers::redirect('/admin/comments');
            }
            if ($id > 0 && $action === 'edit') {
                $content = trim((string)($_POST['content'] ?? ''));
                if ($content !== '') {
                    $st = $this->pdo->prepare('UPDATE comments SET content=:c WHERE id=:id');
                    $st->execute([':id' => $id, ':c' => $content]);
                    $log = $this->pdo->prepare('INSERT INTO moderation_log (moderator_id, entity_type, entity_id, action, note, created_at) VALUES (:m,:t,:eid,:a,:n,NOW())');
                    $log->execute([':m' => Auth::id(), ':t' => 'comment', ':eid' => $id, ':a' => 'edit', ':n' => null]);
                    Helpers::flash('success', 'Комментарий обновлён.');
                }
                Helpers::redirect('/admin/comments');
            }
        }

        $rows = $this->pdo->query(
            "SELECT c.id, c.content, c.created_at, c.post_id, u.username
             FROM comments c
             JOIN users u ON u.id=c.user_id
             ORDER BY c.created_at DESC
             LIMIT 200"
        )->fetchAll();

        AdminView::render('comments/index', [
            'config' => $this->config,
            'rows' => $rows,
        ]);
    }
}

