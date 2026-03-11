<?php
declare(strict_types=1);

use App\Core\Helpers;
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="h1">Лента новостей</h1>
        <div class="muted">Бесконечная лента: “Загрузить ещё”.</div>
    </div>

    <div id="feed" class="feed" data-offset="<?= count($posts ?? []) ?>">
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
    </div>

    <div class="panel__foot">
        <button class="btn btn--gold" id="loadMore">Загрузить ещё</button>
    </div>
</section>

