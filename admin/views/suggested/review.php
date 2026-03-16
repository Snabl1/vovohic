<?php
declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Helpers;
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="h1">Модерация предложки #<?= (int)$sp['id'] ?></h1>
        <div class="muted">Автор: @<?= Helpers::e($sp['username']) ?> • <?= Helpers::e($sp['created_at']) ?></div>
    </div>

    <div class="grid2">
        <div class="card">
            <div class="muted">Редактирование перед публикацией</div>
            <form method="post" class="form">
                <input type="hidden" name="_csrf" value="<?= Helpers::e(Csrf::token()) ?>">
                <input type="hidden" name="action" value="save">
                <label class="field">
                    <span>Заголовок</span>
                    <input name="title" value="<?= Helpers::e($sp['title']) ?>">
                </label>
                <label class="field">
                    <span>Категория</span>
                    <select name="category_id">
                        <?php foreach (($categories ?? []) as $c): ?>
                            <option value="<?= (int)$c['id'] ?>" <?= (int)$c['id'] === (int)$sp['category_id'] ? 'selected' : '' ?>>
                                <?= Helpers::e($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field">
                    <span>Контент</span>
                    <textarea name="content" rows="10"><?= Helpers::e($sp['content']) ?></textarea>
                </label>
                <button class="btn" type="submit">Сохранить правки</button>
            </form>
        </div>

        <div class="card">
            <div class="muted">Предпросмотр (как на сайте)</div>
            <div class="badge"><?= Helpers::e($sp['category_name']) ?></div>
            <div class="h2" style="margin-top:8px"><?= Helpers::e($sp['title']) ?></div>
            <div class="small muted">Картинки: <?= count($images ?? []) ?></div>
            <?php foreach (($images ?? []) as $img): ?>
                <div style="margin-top:8px">
                    <img style="width:100%;border-radius:12px;border:1px solid rgba(255,255,255,.06)" src="/uploads/posts/<?= Helpers::e($img) ?>" alt="">
                </div>
            <?php endforeach; ?>
            <div style="margin-top:10px"><?= nl2br(Helpers::e($sp['content'])) ?></div>
        </div>
    </div>

    <div class="row" style="margin-top:12px">
        <form method="post" style="flex:1">
            <input type="hidden" name="_csrf" value="<?= Helpers::e(Csrf::token()) ?>">
            <input type="hidden" name="action" value="publish">
            <input type="hidden" name="title" value="<?= Helpers::e($sp['title']) ?>">
            <input type="hidden" name="content" value="<?= Helpers::e($sp['content']) ?>">
            <input type="hidden" name="category_id" value="<?= (int)$sp['category_id'] ?>">
            <button class="btn btn--gold" type="submit">Опубликовать</button>
        </form>

        <form method="post" style="flex:2">
            <input type="hidden" name="_csrf" value="<?= Helpers::e(Csrf::token()) ?>">
            <input type="hidden" name="action" value="reject">
            <label class="field">
                <span>Отклонить с причиной (уйдёт юзеру)</span>
                <input name="reason" placeholder="Напр.: недостаточно пруфов/скриншотов">
            </label>
            <button class="btn" type="submit">Отклонить</button>
        </form>
    </div>
</section>

