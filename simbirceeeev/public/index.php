<?php
declare(strict_types=1);

use App\Core\Bootstrap;
use App\Core\DB;
use App\Core\Router;
use App\Core\View;

require __DIR__ . '/../public_bootstrap.php';

$path = Router::path();

// User routes
switch (true) {
    case $path === '/':
        (new App\Controllers\HomeController($pdo, $config))->index();
        break;
    case $path === '/register':
        (new App\Controllers\AuthController($pdo, $config))->register();
        break;
    case $path === '/login':
        (new App\Controllers\AuthController($pdo, $config))->login();
        break;
    case $path === '/logout':
        (new App\Controllers\AuthController($pdo, $config))->logout();
        break;
    case $path === '/post':
        (new App\Controllers\PostController($pdo, $config))->show();
        break;
    case $path === '/category':
        (new App\Controllers\CategoryController($pdo, $config))->show();
        break;
    case $path === '/suggest':
        (new App\Controllers\PostController($pdo, $config))->suggest();
        break;
    case $path === '/profile':
        (new App\Controllers\ProfileController($pdo, $config))->index();
        break;
    case $path === '/search':
        (new App\Controllers\SearchController($pdo, $config))->index();
        break;

    // AJAX
    case $path === '/ajax/react':
        (new App\Controllers\AjaxController($pdo, $config))->react();
        break;
    case $path === '/ajax/comment':
        (new App\Controllers\AjaxController($pdo, $config))->comment();
        break;
    case $path === '/ajax/comment-vote':
        (new App\Controllers\AjaxController($pdo, $config))->commentVote();
        break;
    case $path === '/ajax/load-more':
        (new App\Controllers\AjaxController($pdo, $config))->loadMore();
        break;

    // Admin entry
    case str_starts_with($path, '/admin'):
        require __DIR__ . '/../admin/index.php';
        break;
    default:
        http_response_code(404);
        View::render('errors/404', ['config' => $config], null);
}

