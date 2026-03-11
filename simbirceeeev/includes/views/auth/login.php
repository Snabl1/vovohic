<?php
declare(strict_types=1);

use App\Core\Csrf;
?>
<section class="panel narrow">
    <h1 class="h1">Вход</h1>
    <form method="post" class="form">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES) ?>">
        <label class="field">
            <span>Логин</span>
            <input name="username" required>
        </label>
        <label class="field">
            <span>Пароль</span>
            <input type="password" name="password" required>
        </label>
        <button class="btn btn--gold" type="submit">Войти</button>
    </form>
</section>

