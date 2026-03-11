<?php
declare(strict_types=1);

namespace App\Core;

final class Upload
{
    public static function saveImage(array $file, string $targetDir, array $allowedMime = ['image/jpeg', 'image/png', 'image/webp'], int $maxBytes = 3_000_000): array
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            return ['ok' => false, 'error' => 'Некорректный файл.'];
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Ошибка загрузки.'];
        }
        if (($file['size'] ?? 0) > $maxBytes) {
            return ['ok' => false, 'error' => 'Файл слишком большой.'];
        }

        $tmp = (string)$file['tmp_name'];
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmp) ?: '';
        if (!in_array($mime, $allowedMime, true)) {
            return ['ok' => false, 'error' => 'Недопустимый тип файла.'];
        }

        $ext = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'bin',
        };

        if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
            return ['ok' => false, 'error' => 'Не удалось создать папку загрузок.'];
        }

        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        $dest = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $name;
        if (!move_uploaded_file($tmp, $dest)) {
            return ['ok' => false, 'error' => 'Не удалось сохранить файл.'];
        }

        return ['ok' => true, 'path' => $name, 'mime' => $mime];
    }
}

