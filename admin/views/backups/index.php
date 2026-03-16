<?php
declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Helpers;

function fmtBytes(int $b): string {
    $u = ['B','KB','MB','GB'];
    $i = 0;
    $v = (float)$b;
    while ($v >= 1024 && $i < count($u) - 1) { $v /= 1024; $i++; }
    return number_format($v, 2) . ' ' . $u[$i];
}
?>
<section class="panel">
    <div class="panel__head">
        <h1 class="h1">Бэкапы проекта</h1>
        <div class="muted">По требованиям t.txt/t2.txt: бэкап до/после важных изменений + ручной.</div>
    </div>

    <form method="post" action="/admin/backups/create" class="form" style="max-width:520px">
        <input type="hidden" name="_csrf" value="<?= Helpers::e(Csrf::token()) ?>">
        <label class="field">
            <span>Label</span>
            <input name="label" value="manual">
        </label>
        <button class="btn btn--gold" type="submit">Создать zip-бэкап</button>
        <div class="muted small">Файлы сохраняются в `storage/backups/`.</div>
    </form>

    <div class="card" style="margin-top:12px">
        <div class="muted">Список</div>
        <table>
            <thead><tr><th>Файл</th><th>Размер</th><th>Дата</th></tr></thead>
            <tbody>
            <?php foreach (($files ?? []) as $f): ?>
                <tr>
                    <td class="small"><?= Helpers::e($f['name']) ?></td>
                    <td class="small"><?= Helpers::e(fmtBytes((int)$f['size'])) ?></td>
                    <td class="small"><?= Helpers::e($f['mtime']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php if (empty($files)): ?>
            <div class="muted">Бэкапов пока нет.</div>
        <?php endif; ?>
    </div>
</section>

