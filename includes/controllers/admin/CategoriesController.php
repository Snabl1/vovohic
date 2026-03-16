<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\AdminView;
use App\Core\Backup;
use App\Core\Csrf;
use App\Core\Helpers;

final class CategoriesController extends AdminBaseController
{
    public function index(): void
    {
        $this->requireAdmin();

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!Csrf::check($_POST['_csrf'] ?? null)) {
                Helpers::flash('error', 'CSRF токен неверный.');
                Helpers::redirect('/admin/categories');
            }
            Backup::createZip(dirname(__DIR__, 3), $this->config['app']['backups_dir'], 'before_categories');

            $action = (string)($_POST['action'] ?? '');
            if ($action === 'create') {
                $name = trim((string)($_POST['name'] ?? ''));
                $slug = trim((string)($_POST['slug'] ?? ''));
                $order = (int)($_POST['sort_order'] ?? 0);
                if ($name === '' || $slug === '') {
                    Helpers::flash('error', 'Заполните name и slug.');
                    Helpers::redirect('/admin/categories');
                }
                $st = $this->pdo->prepare('INSERT INTO categories (name, slug, sort_order) VALUES (:n,:s,:o)');
                $st->execute([':n' => $name, ':s' => $slug, ':o' => $order]);
                Helpers::flash('success', 'Категория добавлена.');
                Helpers::redirect('/admin/categories');
            }
            if ($action === 'update') {
                $id = (int)($_POST['id'] ?? 0);
                $name = trim((string)($_POST['name'] ?? ''));
                $slug = trim((string)($_POST['slug'] ?? ''));
                $order = (int)($_POST['sort_order'] ?? 0);
                $st = $this->pdo->prepare('UPDATE categories SET name=:n, slug=:s, sort_order=:o WHERE id=:id');
                $st->execute([':id' => $id, ':n' => $name, ':s' => $slug, ':o' => $order]);
                Helpers::flash('success', 'Категория обновлена.');
                Helpers::redirect('/admin/categories');
            }
            if ($action === 'delete') {
                $id = (int)($_POST['id'] ?? 0);
                $moveTo = (int)($_POST['move_to'] ?? 0);
                if ($moveTo <= 0) {
                    Helpers::flash('error', 'При удалении выберите перенос постов в другую категорию.');
                    Helpers::redirect('/admin/categories');
                }
                $this->pdo->beginTransaction();
                try {
                    $st1 = $this->pdo->prepare('UPDATE posts SET category_id=:to WHERE category_id=:from');
                    $st1->execute([':to' => $moveTo, ':from' => $id]);
                    $st2 = $this->pdo->prepare('UPDATE suggested_posts SET category_id=:to WHERE category_id=:from');
                    $st2->execute([':to' => $moveTo, ':from' => $id]);
                    $st = $this->pdo->prepare('DELETE FROM categories WHERE id=:id');
                    $st->execute([':id' => $id]);
                    $this->pdo->commit();
                } catch (\Throwable $e) {
                    $this->pdo->rollBack();
                    Helpers::flash('error', 'Не удалось удалить категорию.');
                    Helpers::redirect('/admin/categories');
                }
                Helpers::flash('success', 'Категория удалена, посты перенесены.');
                Helpers::redirect('/admin/categories');
            }
        }

        $rows = $this->pdo->query('SELECT * FROM categories ORDER BY sort_order ASC, name ASC')->fetchAll();

        AdminView::render('categories/index', [
            'config' => $this->config,
            'rows' => $rows,
        ]);
    }
}

