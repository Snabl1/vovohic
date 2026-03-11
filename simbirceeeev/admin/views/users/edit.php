<?php
declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Helpers;
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="h1">Юзер #<?= (int)$u['id'] ?> @<?= Helpers::e($u['username']) ?></h1>
        <div class="muted">Роль/бан/сброс пароля</div>
    </div>

    <form method="post" class="form">
        <input type="hidden" name="_csrf" value="<?= Helpers::e(Csrf::token()) ?>">

        <div class="row">
            <label class="field">
                <span>Role</span>
                <select name="role">
                    <?php foreach (['user','editor','admin'] as $r): ?>
                        <option value="<?= $r ?>" <?= $r === $u['role'] ? 'selected' : '' ?>><?= $r ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span>Status</span>
                <select name="status">
                    <?php foreach (['active','banned'] as $s): ?>
                        <option value="<?= $s ?>" <?= $s === $u['status'] ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>

        <label class="field">
            <span>Причина бана (для истории)</span>
            <input name="ban_reason" placeholder="Напр.: токсик/спам/читер">
        </label>

        <label class="field">
            <span>Сбросить пароль (мин 6)</span>
            <input name="new_password" type="password" placeholder="Новый пароль">
        </label>

        <label class="field">
            <span><input type="checkbox" name="hide_posts"> Скрыть все посты забаненного (status=posts.banned)</span>
        </label>

        <button class="btn btn--gold" type="submit">Сохранить</button>
        <div class="muted small">registered_at: <?= Helpers::e($u['registered_at'] ?? '') ?></div>
    </form>
</section>

