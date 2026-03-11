<?php
declare(strict_types=1);

use App\Core\Helpers;
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="h1">Пользователи</h1>
        <div class="muted">Сортировка: ?sort=username&dir=ASC</div>
    </div>
    <table>
        <thead>
        <tr>
            <th>ID</th><th>Username</th><th>Role</th><th>Status</th><th>Registered</th><th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach (($rows ?? []) as $r): ?>
            <tr>
                <td><?= (int)$r['id'] ?></td>
                <td>@<?= Helpers::e($r['username']) ?></td>
                <td><?= Helpers::e($r['role']) ?></td>
                <td><?= Helpers::e($r['status']) ?></td>
                <td class="small"><?= Helpers::e($r['registered_at']) ?></td>
                <td><a class="chip chip--gold" href="/admin/users/edit?id=<?= (int)$r['id'] ?>">Открыть</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

