<?php
declare(strict_types=1);

namespace App\Core;

final class AdminView
{
    public static function render(string $view, array $params = [], ?string $layout = 'layout'): void
    {
        extract($params, EXTR_SKIP);

        $viewsDir = __DIR__ . '/../../admin/views';
        $viewPath = $viewsDir . '/' . ltrim($view, '/');
        if (!str_ends_with($viewPath, '.php')) {
            $viewPath .= '.php';
        }

        if ($layout !== null) {
            $layoutPath = $viewsDir . '/' . $layout . '.php';
            require $layoutPath;
            return;
        }

        require $viewPath;
    }
}

