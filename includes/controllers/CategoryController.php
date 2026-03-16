<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Category;
use App\Models\Post;

final class CategoryController extends BaseController
{
    public function show(): void
    {
        $slug = (string)($_GET['slug'] ?? '');
        $categories = Category::all($this->pdo);
        $cat = Category::findBySlug($this->pdo, $slug);
        if (!$cat) {
            http_response_code(404);
            View::render('errors/404', ['config' => $this->config, 'categories' => $categories], null);
            return;
        }

        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $posts = Post::feed($this->pdo, $limit, $offset, (int)$cat['id']);

        View::render('category/show', [
            'config' => $this->config,
            'categories' => $categories,
            'category' => $cat,
            'posts' => $posts,
            'page' => $page,
        ]);
    }
}

