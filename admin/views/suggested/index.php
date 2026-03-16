<?php
declare(strict_types=1);

use App\Core\Helpers;
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="h1">Предложенные новости (pending)</h1>
        <div class="muted">Публикация / отклонение / редактирование / предпросмотр</div>
    </div>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Заголовок</th>
            <th>Категория</th>
            <th>Автор</th>
            <th>Создано</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach (($rows ?? []) as $r): ?>
            <tr>
                <td><?= (int)$r['id'] ?></td>
                <td><?= Helpers::e($r['title']) ?></td>
                <td><?= Helpers::e($r['category_name']) ?></td>
                <td><?= Helpers::e($r['username']) ?></td>
                <td class="small"><?= Helpers::e($r['created_at']) ?></td>
                <td><a class="chip chip--gold" href="/admin/suggested/review?id=<?= (int)$r['id'] ?>">Открыть</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?php if (empty($rows)): ?>
        <div class="muted">Нет предложек на модерации.</div>
    <?php endif; ?>
</section>

