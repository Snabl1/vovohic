<?php
declare(strict_types=1);

use App\Core\Auth;
use App\Core\Helpers;

/**
 * @var array $nodes
 * @var int $depth
 */
?>
<?php foreach ($nodes as $c): ?>
    <div class="comment" style="margin-left: <?= (int)$depth * 18 ?>px">
        <div class="comment__head">
            <span class="comment__user">@<?= Helpers::e($c['username']) ?></span>
            <span class="muted"><?= Helpers::e($c['created_at']) ?></span>
            <span class="comment__votes">
                <button class="vote" data-vote="1" data-comment-id="<?= (int)$c['id'] ?>">▲</button>
                <span class="muted"><?= (int)$c['likes'] ?> / <?= (int)$c['dislikes'] ?></span>
                <button class="vote" data-vote="-1" data-comment-id="<?= (int)$c['id'] ?>">▼</button>
            </span>
        </div>
        <div class="comment__body"><?= nl2br(Helpers::e($c['content'])) ?></div>
        <?php if (!empty($c['image_path'])): ?>
            <div class="comment__img">
                <img src="/uploads/comments/<?= Helpers::e($c['image_path']) ?>" alt="">
            </div>
        <?php endif; ?>
        <?php if (Auth::check()): ?>
            <button class="reply" data-parent-id="<?= (int)$c['id'] ?>" data-username="<?= Helpers::e($c['username']) ?>">Ответить</button>
        <?php endif; ?>
    </div>
    <?php if (!empty($c['children'])): ?>
        <?php $nodes = $c['children']; $depth = $depth + 1; require __DIR__ . '/_comments.php'; ?>
    <?php endif; ?>
<?php endforeach; ?>

