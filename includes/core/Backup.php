<?php
declare(strict_types=1);

namespace App\Core;

final class Backup
{
    public static function createZip(string $projectRoot, string $backupsDir, string $label): array
    {
        if (!is_dir($backupsDir) && !mkdir($backupsDir, 0775, true) && !is_dir($backupsDir)) {
            return ['ok' => false, 'error' => 'Не удалось создать папку бэкапов.'];
        }

        $safeLabel = preg_replace('/[^a-zA-Z0-9._-]+/', '_', $label) ?: 'backup';
        $ts = date('Ymd_His');
        $zipPath = rtrim($backupsDir, '/\\') . DIRECTORY_SEPARATOR . "{$ts}_{$safeLabel}.zip";

        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE) !== true) {
            return ['ok' => false, 'error' => 'Не удалось создать zip.'];
        }

        $exclude = [
            realpath($projectRoot . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'backups') ?: '',
            realpath($projectRoot . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'logs') ?: '',
            realpath($projectRoot . DIRECTORY_SEPARATOR . 'vendor') ?: '',
        ];

        $it = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($projectRoot, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($it as $file) {
            /** @var \SplFileInfo $file */
            $full = $file->getRealPath();
            if (!$full) {
                continue;
            }
            $skip = false;
            foreach ($exclude as $ex) {
                if ($ex !== '' && str_starts_with($full, $ex)) {
                    $skip = true;
                    break;
                }
            }
            if ($skip) {
                continue;
            }
            $rel = ltrim(str_replace($projectRoot, '', $full), '/\\');
            $zip->addFile($full, $rel);
        }

        $zip->close();
        return ['ok' => true, 'path' => $zipPath];
    }
}

