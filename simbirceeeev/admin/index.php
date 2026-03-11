<?php
declare(strict_types=1);

use App\Core\Router;
use App\Core\View;

require __DIR__ . '/../public_bootstrap.php';

$path = Router::path(); // starts with /admin
$sub = substr($path, strlen('/admin'));
$sub = $sub === '' ? '/' : $sub;

switch (true) {
    case $sub === '/' || $sub === '':
        (new App\Controllers\Admin\DashboardController($pdo, $config))->index();
        break;
    case $sub === '/login':
        (new App\Controllers\Admin\AuthController($pdo, $config))->login();
        break;
    case $sub === '/logout':
        (new App\Controllers\Admin\AuthController($pdo, $config))->logout();
        break;
    case $sub === '/posts':
        (new App\Controllers\Admin\PostsController($pdo, $config))->index();
        break;
    case $sub === '/posts/new':
        (new App\Controllers\Admin\PostsController($pdo, $config))->create();
        break;
    case $sub === '/suggested':
        (new App\Controllers\Admin\SuggestedController($pdo, $config))->index();
        break;
    case $sub === '/suggested/review':
        (new App\Controllers\Admin\SuggestedController($pdo, $config))->review();
        break;
    case $sub === '/comments':
        (new App\Controllers\Admin\CommentsController($pdo, $config))->index();
        break;
    case $sub === '/users':
        (new App\Controllers\Admin\UsersController($pdo, $config))->index();
        break;
    case $sub === '/users/edit':
        (new App\Controllers\Admin\UsersController($pdo, $config))->edit();
        break;
    case $sub === '/categories':
        (new App\Controllers\Admin\CategoriesController($pdo, $config))->index();
        break;
    case $sub === '/backups':
        (new App\Controllers\Admin\BackupsController($pdo, $config))->index();
        break;
    case $sub === '/backups/create':
        (new App\Controllers\Admin\BackupsController($pdo, $config))->create();
        break;
    default:
        http_response_code(404);
        View::render('errors/404', ['config' => $config], null);
}

