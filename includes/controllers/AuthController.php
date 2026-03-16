<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Helpers;
use App\Core\View;
use App\Models\Category;
use App\Models\User;

final class AuthController extends BaseController
{
    public function register(): void
    {
        $categories = Category::all($this->pdo);

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!Csrf::check($_POST['_csrf'] ?? null)) {
                Helpers::flash('error', 'CSRF токен неверный.');
                Helpers::redirect('/register');
            }

            $username = trim((string)($_POST['username'] ?? ''));
            $pass1 = (string)($_POST['password'] ?? '');
            $pass2 = (string)($_POST['password2'] ?? '');

            if (!preg_match('/^[a-zA-Z0-9]{3,}$/', $username)) {
                Helpers::flash('error', 'Логин: латиница/цифры, минимум 3 символа.');
                Helpers::redirect('/register');
            }
            if (strlen($pass1) < 6) {
                Helpers::flash('error', 'Пароль минимум 6 символов.');
                Helpers::redirect('/register');
            }
            if ($pass1 !== $pass2) {
                Helpers::flash('error', 'Пароли не совпадают.');
                Helpers::redirect('/register');
            }
            if (User::findByUsername($this->pdo, $username)) {
                Helpers::flash('error', 'Логин уже занят.');
                Helpers::redirect('/register');
            }

            $hash = password_hash($pass1, PASSWORD_DEFAULT);
            $id = User::create($this->pdo, $username, $hash);
            $u = User::findById($this->pdo, $id);
            Auth::login($u);
            Helpers::flash('success', 'Регистрация успешна.');
            Helpers::redirect('/');
        }

        View::render('auth/register', [
            'config' => $this->config,
            'categories' => $categories,
        ]);
    }

    public function login(): void
    {
        $categories = Category::all($this->pdo);

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!Csrf::check($_POST['_csrf'] ?? null)) {
                Helpers::flash('error', 'CSRF токен неверный.');
                Helpers::redirect('/login');
            }

            $username = trim((string)($_POST['username'] ?? ''));
            $pass = (string)($_POST['password'] ?? '');
            $u = User::findByUsername($this->pdo, $username);
            if (!$u || !password_verify($pass, (string)$u['password'])) {
                Helpers::flash('error', 'Неверный логин или пароль.');
                Helpers::redirect('/login');
            }
            if (($u['status'] ?? '') === 'banned') {
                Helpers::flash('error', 'Аккаунт заблокирован.');
                Helpers::redirect('/login');
            }
            Auth::login($u);
            Helpers::flash('success', 'Вы вошли.');
            Helpers::redirect('/');
        }

        View::render('auth/login', [
            'config' => $this->config,
            'categories' => $categories,
        ]);
    }

    public function logout(): void
    {
        Auth::logout();
        Helpers::redirect('/');
    }
}

