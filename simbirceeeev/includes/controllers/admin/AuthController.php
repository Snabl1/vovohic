<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\AdminView;
use App\Core\Csrf;
use App\Core\Helpers;
use App\Models\User;

final class AuthController extends AdminBaseController
{
    public function login(): void
    {
        if (Auth::check() && Auth::isEditorOrAdmin()) {
            Helpers::redirect('/admin');
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!Csrf::check($_POST['_csrf'] ?? null)) {
                Helpers::flash('error', 'CSRF токен неверный.');
                Helpers::redirect('/admin/login');
            }
            $username = trim((string)($_POST['username'] ?? ''));
            $pass = (string)($_POST['password'] ?? '');
            $u = User::findByUsername($this->pdo, $username);
            if (!$u || !password_verify($pass, (string)$u['password'])) {
                Helpers::flash('error', 'Неверные данные.');
                Helpers::redirect('/admin/login');
            }
            if (($u['status'] ?? '') === 'banned') {
                Helpers::flash('error', 'Аккаунт заблокирован.');
                Helpers::redirect('/admin/login');
            }
            if (!in_array((string)$u['role'], ['editor', 'admin'], true)) {
                Helpers::flash('error', 'Нет доступа в админку.');
                Helpers::redirect('/admin/login');
            }
            Auth::login($u);
            Helpers::redirect('/admin');
        }

        AdminView::render('auth/login', ['config' => $this->config]);
    }

    public function logout(): void
    {
        Auth::logout();
        Helpers::redirect('/admin/login');
    }
}

