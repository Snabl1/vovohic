<?php
declare(strict_types=1);

use App\Core\Helpers;
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="h1">Dashboard</h1>
        <div class="muted">Статистика за 7 дней + KPI</div>
    </div>

    <div class="kpi">
        <div class="card"><div class="muted">Юзеров</div><div class="h1"><?= (int)($stats['users'] ?? 0) ?></div></div>
        <div class="card"><div class="muted">Постов</div><div class="h1"><?= (int)($stats['posts'] ?? 0) ?></div></div>
        <div class="card"><div class="muted">Предложек pending</div><div class="h1"><?= (int)($stats['pending'] ?? 0) ?></div></div>
        <div class="card"><div class="muted">Комментариев</div><div class="h1"><?= (int)($stats['comments'] ?? 0) ?></div></div>
    </div>

    <div class="grid2" style="margin-top:12px">
        <div class="card">
            <div class="muted">Посты за неделю</div>
            <?php foreach (($postsByDay ?? []) as $r): ?>
                <div class="small"><?= Helpers::e($r['d']) ?> — <b><?= (int)$r['cnt'] ?></b></div>
            <?php endforeach; ?>
        </div>
        <div class="card">
            <div class="muted">Новые юзеры за неделю</div>
            <?php foreach (($usersByDay ?? []) as $r): ?>
                <div class="small"><?= Helpers::e($r['d']) ?> — <b><?= (int)$r['cnt'] ?></b></div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="card" style="margin-top:12px">
        <div class="muted">Популярные категории (за 7 дней)</div>
        <div class="row">
            <?php foreach (($popularCats ?? []) as $r): ?>
                <div class="small"><?= Helpers::e($r['name']) ?> — <b><?= (int)$r['cnt'] ?></b></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

