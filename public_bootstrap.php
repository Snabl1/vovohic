<?php
declare(strict_types=1);

use App\Core\Bootstrap;
use App\Core\DB;

$config = require __DIR__ . '/config/config.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $rel = substr($class, strlen($prefix));
    $parts = explode('\\', $rel);
    if (count($parts) > 0) {
        $originalFirst = $parts[0];
        $parts[0] = strtolower($parts[0]); // Core -> core, Controllers -> controllers, Models -> models

        // For controller sub-namespaces (e.g. App\Controllers\Admin\...), directories are lowercase (controllers/admin)
        if (strtolower($originalFirst) === 'controllers' && isset($parts[1])) {
            $parts[1] = strtolower($parts[1]);
        }
    }
    $relPath = implode(DIRECTORY_SEPARATOR, $parts) . '.php';
    $path = __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . $relPath;
    if (is_file($path)) {
        require $path;
    }
});

Bootstrap::init($config);
$pdo = DB::pdo($config);

