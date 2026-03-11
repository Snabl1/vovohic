<?php
declare(strict_types=1);

use App\Core\Helpers;
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="h1"><?= Helpers::e($category['name'] ?? '') ?></h1>
        <div class="muted">Страница категории</div>
    </div>

    <div class="feed">
        <?php foreach (($posts ?? []) as $p): ?>
            <article class="card">
                <div class="card__meta">
                    <span class="badge"><?= Helpers::e($p['category_name']) ?></span>
                    <span class="muted">от <?= Helpers::e($p['username'] ?? '') ?> • <?= Helpers::e($p['created_at']) ?></span>
                </div>
                <a class="card__title" href="/post?id=<?= (int)$p['id'] ?>"><?= Helpers::e($p['title']) ?></a>
                <div class="card__excerpt"><?= Helpers::e(mb_substr(strip_tags((string)$p['content']), 0, 180)) ?>...</div>
            </article>
        <?php endforeach; ?>
        <?php if (empty($posts)): ?>
            <div class="muted">Пока пусто.</div>
        <?php endif; ?>
    </div>

    <div class="panel__foot">
        <a class="btn" href="/category?slug=<?= Helpers::e($category['slug']) ?>&page=<?= (int)$page + 1 ?>">Следующая страница</a>
    </div>
</section>

