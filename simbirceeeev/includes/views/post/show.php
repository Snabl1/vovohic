<?php
declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Helpers;
use App\Models\Reaction;
?>
<article class="panel">
    <div class="panel__head">
        <div class="muted">
            <a class="badge" href="/category?slug=<?= Helpers::e($post['category_slug']) ?>"><?= Helpers::e($post['category_name']) ?></a>
            <span>от <?= Helpers::e($post['username']) ?> • <?= Helpers::e($post['created_at']) ?> • 👁 <?= (int)$post['views'] ?></span>
        </div>
        <h1 class="h1"><?= Helpers::e($post['title']) ?></h1>
    </div>

    <?php if (!empty($post['image_path'])): ?>
        <div class="heroimg">
            <img src="/uploads/posts/<?= Helpers::e($post['image_path']) ?>" alt="">
        </div>
    <?php endif; ?>

    <div class="post__content"><?= nl2br(Helpers::e($post['content'])) ?></div>

    <section class="reactions" data-post-id="<?= (int)$post['id'] ?>">
        <div class="muted">Реакции:</div>
        <?php foreach (Reaction::TYPES as $k => $label): ?>
            <button class="react <?= ($myReaction ?? '') === $k ? 'react--on' : '' ?>" data-type="<?= Helpers::e($k) ?>">
                <?= Helpers::e($label) ?> <span class="cnt" data-cnt="<?= Helpers::e($k) ?>"><?= (int)($reactions[$k] ?? 0) ?></span>
            </button>
        <?php endforeach; ?>
        <?php if (!Auth::check()): ?>
            <div class="muted">Чтобы реагировать — войдите.</div>
        <?php endif; ?>
    </section>
</article>

<section class="panel">
    <div class="panel__head">
        <h2 class="h2">Комментарии</h2>
        <div class="muted">Древовидные ответы через parent_id, лайки/дизлайки.</div>
    </div>

    <?php if (Auth::check()): ?>
        <form id="commentForm" class="form" enctype="multipart/form-data">
            <input type="hidden" name="_csrf" value="<?= Helpers::e(Csrf::token()) ?>">
            <input type="hidden" name="post_id" value="<?= (int)$post['id'] ?>">
            <input type="hidden" name="parent_id" id="parent_id" value="">
            <label class="field">
                <span>Комментарий</span>
                <textarea name="content" id="commentContent" rows="4" required></textarea>
            </label>
            <label class="field">
                <span>Картинка (опционально)</span>
                <input type="file" name="image" accept="image/*">
            </label>
            <button class="btn btn--gold" type="submit">Отправить</button>
        </form>
    <?php else: ?>
        <div class="muted">Войдите, чтобы писать комментарии.</div>
    <?php endif; ?>

    <div id="comments" class="comments">
        <?php $nodes = $commentsTree ?? []; $depth = 0; require __DIR__ . '/_comments.php'; ?>
    </div>
</section>

