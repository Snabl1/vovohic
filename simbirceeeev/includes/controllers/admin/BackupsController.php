<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\AdminView;
use App\Core\Backup;
use App\Core\Csrf;
use App\Core\Helpers;

final class BackupsController extends AdminBaseController
{
    public function index(): void
    {
        $this->requireEditor();
        $dir = $this->config['app']['backups_dir'];
        $files = [];
        if (is_dir($dir)) {
            foreach (scandir($dir) ?: [] as $f) {
                if ($f === '.' || $f === '..') continue;
                if (!str_ends_with($f, '.zip')) continue;
                $full = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $f;
                $files[] = [
                    'name' => $f,
                    'size' => is_file($full) ? filesize($full) : 0,
                    'mtime' => is_file($full) ? date('Y-m-d H:i:s', filemtime($full)) : '',
                ];
            }
        }
        usort($files, fn($a, $b) => strcmp($b['name'], $a['name']));

        AdminView::render('backups/index', [
            'config' => $this->config,
            'files' => $files,
        ]);
    }

    public function create(): void
    {
        $this->requireEditor();
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            Helpers::redirect('/admin/backups');
        }
        if (!Csrf::check($_POST['_csrf'] ?? null)) {
            Helpers::flash('error', 'CSRF токен неверный.');
            Helpers::redirect('/admin/backups');
        }
        $label = trim((string)($_POST['label'] ?? 'manual'));
        $res = Backup::createZip(dirname(__DIR__, 3), $this->config['app']['backups_dir'], $label);
        if (!$res['ok']) {
            Helpers::flash('error', $res['error']);
        } else {
            Helpers::flash('success', 'Бэкап создан.');
        }
        Helpers::redirect('/admin/backups');
    }
}

