<?php
declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Helpers;
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="h1">Категории</h1>
        <div class="muted">CRUD + перенос при удалении</div>
    </div>

    <div class="grid2">
        <div class="card">
            <div class="muted">Создать</div>
            <form method="post" class="form">
                <input type="hidden" name="_csrf" value="<?= Helpers::e(Csrf::token()) ?>">
                <input type="hidden" name="action" value="create">
                <label class="field"><span>Name</span><input name="name" required></label>
                <label class="field"><span>Slug</span><input name="slug" required></label>
                <label class="field"><span>Sort order</span><input name="sort_order" type="number" value="0"></label>
                <button class="btn btn--gold" type="submit">Добавить</button>
            </form>
        </div>

        <div class="card">
            <div class="muted">Удаление</div>
            <form method="post" class="form">
                <input type="hidden" name="_csrf" value="<?= Helpers::e(Csrf::token()) ?>">
                <input type="hidden" name="action" value="delete">
                <label class="field">
                    <span>Удалить категорию</span>
                    <select name="id" required>
                        <option value="">Выберите…</option>
                        <?php foreach (($rows ?? []) as $r): ?>
                            <option value="<?= (int)$r['id'] ?>"><?= Helpers::e($r['name']) ?> (<?= Helpers::e($r['slug']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field">
                    <span>Перенести посты в</span>
                    <select name="move_to" required>
                        <option value="">Выберите…</option>
                        <?php foreach (($rows ?? []) as $r): ?>
                            <option value="<?= (int)$r['id'] ?>"><?= Helpers::e($r['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button class="btn" type="submit">Удалить + перенести</button>
            </form>
        </div>
    </div>

    <div class="card" style="margin-top:12px">
        <div class="muted">Список</div>
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Slug</th><th>Order</th><th>Update</th></tr></thead>
            <tbody>
            <?php foreach (($rows ?? []) as $r): ?>
                <tr>
                    <td><?= (int)$r['id'] ?></td>
                    <td><?= Helpers::e($r['name']) ?></td>
                    <td><?= Helpers::e($r['slug']) ?></td>
                    <td><?= (int)$r['sort_order'] ?></td>
                    <td>
                        <form method="post" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                            <input type="hidden" name="_csrf" value="<?= Helpers::e(Csrf::token()) ?>">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                            <input name="name" value="<?= Helpers::e($r['name']) ?>">
                            <input name="slug" value="<?= Helpers::e($r['slug']) ?>">
                            <input name="sort_order" type="number" value="<?= (int)$r['sort_order'] ?>" style="width:100px">
                            <button class="btn btn--gold" type="submit">Сохранить</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

