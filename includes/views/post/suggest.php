<?php
declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Helpers;
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="h1">Предложить новость</h1>
        <div class="muted">Уйдёт на модерацию (status=pending).</div>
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
                <?php foreach (($categories ?? []) as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>"><?= Helpers::e($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="field">
            <span>Контент</span>
            <textarea name="content" rows="10" required minlength="20" placeholder="Текст новости..."></textarea>
        </label>
        <label class="field">
            <span>Картинки (до 3)</span>
            <input type="file" name="images[]" accept="image/*" multiple>
        </label>
        <button class="btn btn--gold" type="submit">Отправить на модерацию</button>
    </form>
</section>

