<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Upload;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Reaction;

final class AjaxController extends BaseController
{
    private function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public function react(): void
    {
        if (!Auth::check()) {
            $this->json(['ok' => false, 'error' => 'auth'], 401);
        }
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->json(['ok' => false], 405);
        }
        if (!Csrf::check($_POST['_csrf'] ?? null)) {
            $this->json(['ok' => false, 'error' => 'csrf'], 400);
        }
        $postId = (int)($_POST['post_id'] ?? 0);
        $type = (string)($_POST['type'] ?? '');
        if ($postId <= 0 || !array_key_exists($type, Reaction::TYPES)) {
            $this->json(['ok' => false, 'error' => 'bad_request'], 400);
        }
        Reaction::set($this->pdo, $postId, Auth::id(), $type);
        $this->json([
            'ok' => true,
            'counts' => Reaction::countsForPost($this->pdo, $postId),
            'my' => Reaction::userReaction($this->pdo, $postId, Auth::id()),
        ]);
    }

    public function comment(): void
    {
        if (!Auth::check()) {
            $this->json(['ok' => false, 'error' => 'auth'], 401);
        }
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->json(['ok' => false], 405);
        }
        if (!Csrf::check($_POST['_csrf'] ?? null)) {
            $this->json(['ok' => false, 'error' => 'csrf'], 400);
        }

        $postId = (int)($_POST['post_id'] ?? 0);
        $parentId = isset($_POST['parent_id']) && $_POST['parent_id'] !== '' ? (int)$_POST['parent_id'] : null;
        $content = trim((string)($_POST['content'] ?? ''));
        if ($postId <= 0 || mb_strlen($content) < 1) {
            $this->json(['ok' => false, 'error' => 'bad_request'], 400);
        }
        if (!Post::findPublished($this->pdo, $postId)) {
            $this->json(['ok' => false, 'error' => 'post_not_found'], 404);
        }

        $imgPath = null;
        if (!empty($_FILES['image']) && (int)($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $res = Upload::saveImage($_FILES['image'], $this->config['app']['uploads_dir'] . '/comments', maxBytes: 2_000_000);
            if (!$res['ok']) {
                $this->json(['ok' => false, 'error' => $res['error']], 400);
            }
            $imgPath = $res['path'];
        }

        $id = Comment::create($this->pdo, $postId, Auth::id(), $parentId, $content, $imgPath);
        $this->json(['ok' => true, 'id' => $id]);
    }

    public function commentVote(): void
    {
        if (!Auth::check()) {
            $this->json(['ok' => false, 'error' => 'auth'], 401);
        }
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->json(['ok' => false], 405);
        }
        if (!Csrf::check($_POST['_csrf'] ?? null)) {
            $this->json(['ok' => false, 'error' => 'csrf'], 400);
        }
        $commentId = (int)($_POST['comment_id'] ?? 0);
        $vote = (int)($_POST['vote'] ?? 0);
        if ($commentId <= 0 || !in_array($vote, [1, -1], true)) {
            $this->json(['ok' => false, 'error' => 'bad_request'], 400);
        }
        Comment::vote($this->pdo, $commentId, Auth::id(), $vote);
        $this->json(['ok' => true]);
    }

    public function loadMore(): void
    {
        $offset = max(0, (int)($_GET['offset'] ?? 0));
        $limit = min(20, max(1, (int)($_GET['limit'] ?? 10)));
        $catSlug = (string)($_GET['category'] ?? '');
        $categoryId = null;
        if ($catSlug !== '') {
            $st = $this->pdo->prepare('SELECT id FROM categories WHERE slug = :s LIMIT 1');
            $st->execute([':s' => $catSlug]);
            $row = $st->fetch();
            if ($row) {
                $categoryId = (int)$row['id'];
            }
        }
        $posts = Post::feed($this->pdo, $limit, $offset, $categoryId);
        $this->json(['ok' => true, 'posts' => $posts]);
    }
}

