<?php
declare(strict_types=1);

use App\Core\Helpers;
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="h1">Посты</h1>
        <a class="btn btn--gold" href="/admin/posts/new">Создать пост</a>
    </div>
    <table>
        <thead>
        <tr>
            <th>ID</th><th>Заголовок</th><th>Категория</th><th>Автор</th><th>Статус</th><th>Создано</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach (($rows ?? []) as $r): ?>
            <tr>
                <td><?= (int)$r['id'] ?></td>
                <td><a class="link" href="/post?id=<?= (int)$r['id'] ?>"><?= Helpers::e($r['title']) ?></a></td>
                <td><?= Helpers::e($r['category_name']) ?></td>
                <td><?= Helpers::e($r['username']) ?></td>
                <td><?= Helpers::e($r['status']) ?></td>
                <td class="small"><?= Helpers::e($r['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

