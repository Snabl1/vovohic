<?php
declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Helpers;
?>
<section class="panel narrow">
    <h1 class="h1">Вход в админку</h1>
    <form method="post" class="form">
        <input type="hidden" name="_csrf" value="<?= Helpers::e(Csrf::token()) ?>">
        <label class="field">
            <span>Логин</span>
            <input name="username" required>
        </label>
        <label class="field">
            <span>Пароль</span>
            <input type="password" name="password" required>
        </label>
        <button class="btn btn--gold" type="submit">Войти</button>
        <div class="muted small">Доступ: editor/admin. Seed admin: <b>admin/admin123</b></div>
    </form>
</section>

