<?php
declare(strict_types=1);

use App\Core\Auth;
use App\Core\Helpers;
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="h1">Профиль @<?= Helpers::e(Auth::user()['username'] ?? '') ?></h1>
        <div class="muted">Кармa: <?= (int)$karma ?> • Регистрация: <?= Helpers::e($registeredAt) ?></div>
    </div>

    <div class="grid2">
        <div>
            <h2 class="h2">Мои опубликованные новости</h2>
            <div class="feed">
                <?php foreach (($posts ?? []) as $p): ?>
                    <article class="card">
                        <div class="card__meta">
                            <span class="badge"><?= Helpers::e($p['category_name']) ?></span>
                            <span class="muted"><?= Helpers::e($p['created_at']) ?> • статус: <?= Helpers::e($p['status']) ?></span>
                        </div>
                        <a class="card__title" href="/post?id=<?= (int)$p['id'] ?>"><?= Helpers::e($p['title']) ?></a>
                    </article>
                <?php endforeach; ?>
                <?php if (empty($posts)): ?>
                    <div class="muted">Пока нет публикаций.</div>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <h2 class="h2">На модерации</h2>
            <div class="feed">
                <?php foreach (($suggested ?? []) as $s): ?>
                    <article class="card">
                        <div class="card__meta">
                            <span class="badge"><?= Helpers::e($s['category_name']) ?></span>
                            <span class="muted"><?= Helpers::e($s['created_at']) ?> • <?= Helpers::e($s['status']) ?></span>
                        </div>
                        <div class="card__title"><?= Helpers::e($s['title']) ?></div>
                        <?php if (!empty($s['moderator_comment'])): ?>
                            <div class="alert alert--warn">Комментарий модератора: <?= Helpers::e($s['moderator_comment']) ?></div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
                <?php if (empty($suggested)): ?>
                    <div class="muted">Пока нет предложенных новостей.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

