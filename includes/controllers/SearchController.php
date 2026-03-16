<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Category;
use App\Models\Post;

final class SearchController extends BaseController
{
    public function index(): void
    {
        $categories = Category::all($this->pdo);
        $q = trim((string)($_GET['q'] ?? ''));
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $posts = $q !== '' ? Post::search($this->pdo, $q, $limit, $offset) : [];

        View::render('search/index', [
            'config' => $this->config,
            'categories' => $categories,
            'q' => $q,
            'posts' => $posts,
            'page' => $page,
        ]);
    }
}

