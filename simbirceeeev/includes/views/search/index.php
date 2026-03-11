<?php
declare(strict_types=1);

use App\Core\Helpers;
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="h1">Поиск</h1>
        <div class="muted">Запрос: <?= Helpers::e($q) ?></div>
    </div>

    <div class="feed">
        <?php foreach (($posts ?? []) as $p): ?>
            <article class="card">
                <div class="card__meta">
                    <a class="badge" href="/category?slug=<?= Helpers::e($p['category_slug']) ?>"><?= Helpers::e($p['category_name']) ?></a>
                    <span class="muted">от <?= Helpers::e($p['username']) ?> • <?= Helpers::e($p['created_at']) ?></span>
                </div>
                <a class="card__title" href="/post?id=<?= (int)$p['id'] ?>"><?= Helpers::e($p['title']) ?></a>
                <div class="card__excerpt"><?= Helpers::e(mb_substr(strip_tags((string)$p['content']), 0, 180)) ?>...</div>
            </article>
        <?php endforeach; ?>
        <?php if ($q === ''): ?>
            <div class="muted">Введите запрос в поиск.</div>
        <?php elseif (empty($posts)): ?>
            <div class="muted">Ничего не найдено.</div>
        <?php endif; ?>
    </div>
</section>

