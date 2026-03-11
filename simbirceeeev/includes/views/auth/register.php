<?php
declare(strict_types=1);

use App\Core\Csrf;
?>
<section class="panel narrow">
    <h1 class="h1">Регистрация</h1>
    <form method="post" class="form">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES) ?>">
        <label class="field">
            <span>Логин</span>
            <input name="username" required minlength="3" pattern="[a-zA-Z0-9]{3,}" placeholder="Invoker123">
        </label>
        <label class="field">
            <span>Пароль</span>
            <input type="password" name="password" required minlength="6">
        </label>
        <label class="field">
            <span>Повтор пароля</span>
            <input type="password" name="password2" required minlength="6">
        </label>
        <button class="btn btn--gold" type="submit">Создать аккаунт</button>
    </form>
</section>

