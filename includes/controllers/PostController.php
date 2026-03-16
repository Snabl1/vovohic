<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Helpers;
use App\Core\Upload;
use App\Core\View;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Reaction;

final class PostController extends BaseController
{
    public function show(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $categories = Category::all($this->pdo);
        $post = $id ? Post::findPublished($this->pdo, $id) : null;
        if (!$post) {
            http_response_code(404);
            View::render('errors/404', ['config' => $this->config, 'categories' => $categories], null);
            return;
        }

        Post::incrementViews($this->pdo, $id);
        $reactions = Reaction::countsForPost($this->pdo, $id);
        $myReaction = Auth::check() ? Reaction::userReaction($this->pdo, $id, Auth::id()) : null;
        $commentsTree = Comment::forPost($this->pdo, $id);

        View::render('post/show', [
            'config' => $this->config,
            'categories' => $categories,
            'post' => $post,
            'reactions' => $reactions,
            'myReaction' => $myReaction,
            'commentsTree' => $commentsTree,
        ]);
    }

    public function suggest(): void
    {
        if (!Auth::check()) {
            Helpers::redirect('/login');
        }

        $categories = Category::all($this->pdo);

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!Csrf::check($_POST['_csrf'] ?? null)) {
                Helpers::flash('error', 'CSRF токен неверный.');
                Helpers::redirect('/suggest');
            }

            $title = trim((string)($_POST['title'] ?? ''));
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $content = trim((string)($_POST['content'] ?? ''));

            if (mb_strlen($title) < 5) {
                Helpers::flash('error', 'Заголовок слишком короткий.');
                Helpers::redirect('/suggest');
            }
            if ($categoryId <= 0) {
                Helpers::flash('error', 'Выберите категорию.');
                Helpers::redirect('/suggest');
            }
            if (mb_strlen($content) < 20) {
                Helpers::flash('error', 'Контент слишком короткий.');
                Helpers::redirect('/suggest');
            }

            $images = [];
            if (!empty($_FILES['images']) && isset($_FILES['images']['name']) && is_array($_FILES['images']['name'])) {
                $count = min(3, count($_FILES['images']['name']));
                for ($i = 0; $i < $count; $i++) {
                    if (($_FILES['images']['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                        continue;
                    }
                    $file = [
                        'name' => $_FILES['images']['name'][$i] ?? '',
                        'type' => $_FILES['images']['type'][$i] ?? '',
                        'tmp_name' => $_FILES['images']['tmp_name'][$i] ?? '',
                        'error' => $_FILES['images']['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                        'size' => $_FILES['images']['size'][$i] ?? 0,
                    ];
                    $res = Upload::saveImage($file, $this->config['app']['uploads_dir'] . '/posts');
                    if (!$res['ok']) {
                        Helpers::flash('error', 'Картинка: ' . $res['error']);
                        Helpers::redirect('/suggest');
                    }
                    $images[] = $res['path'];
                }
            }

            $st = $this->pdo->prepare(
                'INSERT INTO suggested_posts (title, content, category_id, author_id, status, created_at, updated_at, images_json)
                 VALUES (:t, :c, :cid, :aid, :st, NOW(), NOW(), :imgs)'
            );
            $st->execute([
                ':t' => $title,
                ':c' => $content,
                ':cid' => $categoryId,
                ':aid' => Auth::id(),
                ':st' => 'pending',
                ':imgs' => json_encode($images, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ]);

            Helpers::flash('success', 'Новость отправлена на модерацию.');
            Helpers::redirect('/profile');
        }

        View::render('post/suggest', [
            'config' => $this->config,
            'categories' => $categories,
        ]);
    }
}

