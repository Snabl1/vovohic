<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use PDO;

abstract class AdminBaseController
{
    public function __construct(
        protected PDO $pdo,
        protected array $config
    ) {}

    protected function requireEditor(): void
    {
        if (!Auth::check() || !Auth::isEditorOrAdmin()) {
            header('Location: /admin/login');
            exit;
        }
    }

    protected function requireAdmin(): void
    {
        if (!Auth::check() || !Auth::isAdmin()) {
            header('Location: /admin/login');
            exit;
        }
    }
}

