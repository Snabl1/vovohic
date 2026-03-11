<?php
declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Helpers;
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="h1">Модерация комментариев</h1>
        <div class="muted">Удалить или отредактировать.</div>
    </div>

    <table>
        <thead><tr><th>ID</th><th>Пост</th><th>Юзер</th><th>Текст</th><th>Создано</th><th></th></tr></thead>
        <tbody>
        <?php foreach (($rows ?? []) as $r): ?>
            <tr>
                <td><?= (int)$r['id'] ?></td>
                <td><a class="link" href="/post?id=<?= (int)$r['post_id'] ?>">#<?= (int)$r['post_id'] ?></a></td>
                <td>@<?= Helpers::e($r['username']) ?></td>
                <td class="small"><?= Helpers::e(mb_substr((string)$r['content'], 0, 160)) ?></td>
                <td class="small"><?= Helpers::e($r['created_at']) ?></td>
                <td>
                    <form method="post" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                        <input type="hidden" name="_csrf" value="<?= Helpers::e(Csrf::token()) ?>">
                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                        <input type="hidden" name="action" value="delete">
                        <button class="btn" type="submit">Удалить</button>
                    </form>
                    <form method="post" style="margin-top:6px">
                        <input type="hidden" name="_csrf" value="<?= Helpers::e(Csrf::token()) ?>">
                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                        <input type="hidden" name="action" value="edit">
                        <textarea name="content" rows="2"><?= Helpers::e($r['content']) ?></textarea>
                        <button class="btn btn--gold" type="submit">Сохранить</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

