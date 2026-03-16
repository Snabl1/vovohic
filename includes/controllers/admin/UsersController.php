<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\AdminView;
use App\Core\Auth;
use App\Core\Backup;
use App\Core\Csrf;
use App\Core\Helpers;
use App\Models\User;

final class UsersController extends AdminBaseController
{
    public function index(): void
    {
        $this->requireAdmin();
        $sort = (string)($_GET['sort'] ?? 'registered_at');
        $dir = (string)($_GET['dir'] ?? 'DESC');
        $rows = User::list($this->pdo, 300, 0, $sort, $dir);

        AdminView::render('users/index', [
            'config' => $this->config,
            'rows' => $rows,
            'sort' => $sort,
            'dir' => $dir,
        ]);
    }

    public function edit(): void
    {
        $this->requireAdmin();
        $id = (int)($_GET['id'] ?? 0);
        $u = $id ? User::findById($this->pdo, $id) : null;
        if (!$u) {
            Helpers::redirect('/admin/users');
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!Csrf::check($_POST['_csrf'] ?? null)) {
                Helpers::flash('error', 'CSRF токен неверный.');
                Helpers::redirect('/admin/users/edit?id=' . $id);
            }

            Backup::createZip(dirname(__DIR__, 3), $this->config['app']['backups_dir'], 'before_user_admin');

            $role = (string)($_POST['role'] ?? $u['role']);
            $status = (string)($_POST['status'] ?? $u['status']);
            $banReason = trim((string)($_POST['ban_reason'] ?? ''));
            $resetPass = (string)($_POST['new_password'] ?? '');
            $hidePosts = isset($_POST['hide_posts']);

            if (!in_array($role, ['user', 'editor', 'admin'], true)) {
                $role = (string)$u['role'];
            }
            if (!in_array($status, ['active', 'banned'], true)) {
                $status = (string)$u['status'];
            }

            $this->pdo->beginTransaction();
            try {
                $st = $this->pdo->prepare('UPDATE users SET role=:r, status=:s WHERE id=:id');
                $st->execute([':r' => $role, ':s' => $status, ':id' => $id]);

                if ($resetPass !== '') {
                    if (strlen($resetPass) < 6) {
                        throw new \RuntimeException('Пароль минимум 6 символов.');
                    }
                    $hash = password_hash($resetPass, PASSWORD_DEFAULT);
                    $st2 = $this->pdo->prepare('UPDATE users SET password=:p WHERE id=:id');
                    $st2->execute([':p' => $hash, ':id' => $id]);
                }

                if ($status === 'banned' && $hidePosts) {
                    $st3 = $this->pdo->prepare("UPDATE posts SET status='banned' WHERE author_id=:id");
                    $st3->execute([':id' => $id]);
                }

                if ($status === 'banned' && $banReason !== '') {
                    $log = $this->pdo->prepare('INSERT INTO moderation_log (moderator_id, entity_type, entity_id, action, note, created_at) VALUES (:m,:t,:eid,:a,:n,NOW())');
                    $log->execute([':m' => Auth::id(), ':t' => 'user', ':eid' => $id, ':a' => 'ban', ':n' => $banReason]);
                }

                $this->pdo->commit();
            } catch (\Throwable $e) {
                $this->pdo->rollBack();
                Helpers::flash('error', $e->getMessage());
                Helpers::redirect('/admin/users/edit?id=' . $id);
            }

            Backup::createZip(dirname(__DIR__, 3), $this->config['app']['backups_dir'], 'after_user_admin');
            Helpers::flash('success', 'Сохранено.');
            Helpers::redirect('/admin/users/edit?id=' . $id);
        }

        AdminView::render('users/edit', [
            'config' => $this->config,
            'u' => $u,
        ]);
    }
}

