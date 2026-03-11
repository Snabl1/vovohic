<?php
declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Helpers;
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="h1">Новый пост</h1>
        <div class="muted">Админ/редактор может публиковать напрямую.</div>
    </div>
    <form method="post" enctype="multipart/form-data" class="form">
        <input type="hidden" name="_csrf" value="<?= Helpers::e(Csrf::token()) ?>">
        <label class="field">
            <span>Заголовок</span>
            <input name="title" required minlength="5" maxlength="180">
        </label>
        <label class="field">
            <span>Категория</span>
            <select name="category_id" required>
                <option value="">Выберите…</option>
                <?php foreach (($categories ?? []) as $c): ?>
                    <option value="<?= (int)$c['id'] ?>"><?= Helpers::e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="field">
            <span>Статус</span>
            <select name="status">
                <option value="published">published</option>
                <option value="pending">pending</option>
            </select>
        </label>
        <label class="field">
            <span>Картинка (1)</span>
            <input type="file" name="image" accept="image/*">
        </label>
        <label class="field">
            <span>Контент (Markdown можно “как текст”)</span>
            <textarea name="content" rows="12" required minlength="20"></textarea>
        </label>
        <button class="btn btn--gold" type="submit">Создать</button>
    </form>
</section>

