<?php
declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Helpers;

$viewsDir = __DIR__;
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= Helpers::e(Csrf::token()) ?>">
    <title>Админка • D2NEWS</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        .adminnav{display:flex;gap:10px;flex-wrap:wrap;margin:12px 0}
        .kpi{display:flex;gap:10px;flex-wrap:wrap}
        .kpi .card{min-width:160px}
        table{width:100%;border-collapse:collapse}
        th,td{padding:8px 10px;border-bottom:1px solid rgba(255,255,255,.06);text-align:left;vertical-align:top}
        th{color:var(--muted);font-weight:650}
        .small{font-size:12px}
        textarea{width:100%}
        .row{display:flex;gap:12px;flex-wrap:wrap}
        .row > *{flex:1}
        .danger{color:#ffb3b3}
    </style>
</head>
<body class="d2">
<header class="topbar">
    <div class="container topbar__inner">
        <a class="brand" href="/admin">ADMIN<span>•D2</span></a>
        <nav class="adminnav">
            <a class="chip" href="/admin/suggested">Модерация</a>
            <a class="chip" href="/admin/posts">Посты</a>
            <a class="chip" href="/admin/comments">Комменты</a>
            <a class="chip" href="/admin/categories">Категории</a>
            <a class="chip" href="/admin/users">Юзеры</a>
            <a class="chip chip--gold" href="/admin/backups">Бэкапы</a>
        </nav>
        <div class="userbox" style="margin-left:auto">
            <?php if (Auth::check()): ?>
                <a class="chip" href="/"><?= Helpers::e('@' . (Auth::user()['username'] ?? '')) ?></a>
                <a class="chip" href="/admin/logout">Выйти</a>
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

<script src="/assets/js/app.js"></script>
</body>
</html>

