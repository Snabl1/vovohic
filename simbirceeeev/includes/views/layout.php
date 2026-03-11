<?php
declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Helpers;

$viewsDir = __DIR__;
$viewPath = $viewPath ?? '';
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= Helpers::e(Csrf::token()) ?>">
    <title>Dota 2 News Portal</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="d2">
<header class="topbar">
    <div class="container topbar__inner">
        <a class="brand" href="/">D2<span>NEWS</span></a>

        <nav class="tabs" aria-label="Категории">
            <?php foreach (($categories ?? []) as $cat): ?>
                <a class="tab" href="/category?slug=<?= Helpers::e($cat['slug']) ?>"><?= Helpers::e($cat['name']) ?></a>
            <?php endforeach; ?>
        </nav>

        <form class="search" method="get" action="/search">
            <input name="q" placeholder="Поиск по новостям..." value="<?= Helpers::e($_GET['q'] ?? '') ?>">
            <button type="submit">Найти</button>
        </form>

        <div class="userbox">
            <?php if (Auth::check()): ?>
                <a class="chip" href="/profile">@<?= Helpers::e(Auth::user()['username'] ?? '') ?></a>
                <a class="chip chip--gold" href="/suggest">Предложить</a>
                <?php if (Auth::isAdmin()): ?>
                    <a class="chip chip--red" href="/admin">Админ</a>
                <?php endif; ?>
                <a class="chip" href="/logout">Выйти</a>
            <?php else: ?>
                <a class="chip" href="/login">Вход</a>
                <a class="chip chip--gold" href="/register">Регистрация</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="container">
    <?php if ($msg = Helpers::flash('error')): ?>
        <div class="alert alert--err"><?= Helpers::e($msg) ?></div>
    <?php endif; ?>
    <?php if ($msg = Helpers::flash('success')): ?>
        <div class="alert alert--ok"><?= Helpers::e($msg) ?></div>
    <?php endif; ?>

    <?php require $viewPath; ?>
</main>

<footer class="footer">
    <div class="container footer__inner">
        <div class="muted">Стилистика: Dota 2 (тёмный кирпич, золото, кровь).</div>
        <a class="muted link" href="/admin/backups">Просмотр бэкапов</a>
    </div>
</footer>

<script src="/assets/js/app.js"></script>
</body>
</html>

