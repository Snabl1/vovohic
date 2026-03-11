<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Category;
use App\Models\Post;

final class HomeController extends BaseController
{
    public function index(): void
    {
        $categories = Category::all($this->pdo);
        $posts = Post::feed($this->pdo, 10, 0);
        View::render('home/index', [
            'config' => $this->config,
            'categories' => $categories,
            'posts' => $posts,
        ]);
    }
}

