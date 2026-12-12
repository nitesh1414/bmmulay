<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Core\Auth;
use App\Core\Cache;
use App\Core\DB;
use App\Core\Request;
use App\Core\Upload;
use App\Core\Validator;
use App\Core\View;
use App\Models\Category;
use App\Models\Media;
use App\Models\Post;

final class PostController
{
    public function index(): void
    {
        $status = isset($_GET['status']) && $_GET['status'] !== '' ? (string) $_GET['status'] : null;
        $search = isset($_GET['q']) && trim((string) $_GET['q']) !== '' ? trim((string) $_GET['q']) : null;
        $page = max(1, (int) ($_GET['page'] ?? 1));

        View::render('admin/posts/index', [
            'title'      => 'Blog posts',
            'result'     => Post::adminList($status, $search, $page),
            'counts'     => Post::counts(),
            'activeStatus' => $status,
            'search'     => $search,
        ], 'layouts/admin');
    }

    public function create(): void
    {
        View::render('admin/posts/form', [
            'title'      => 'New post',
            'post'       => null,
            'categories' => Category::all(),
            'errors'     => $_SESSION['_errors'] ?? [],
        ], 'layouts/admin');
        unset($_SESSION['_errors'], $_SESSION['_old']);
    }

    public function edit(string $id): void
    {
        $post = Post::find((int) $id);
        if (!$post) {
            flash('error', 'That post no longer exists.');
            redirect('admin/posts');
        }
        $tags = array_map(static fn (array $t): string => (string) $t['name'], Post::tags((int) $post['id']));

        View::render('admin/posts/form', [
            'title'      => 'Edit post',
            'post'       => $post,
            'categories' => Category::all(),
            'tagString'  => implode(', ', $tags),
            'errors'     => $_SESSION['_errors'] ?? [],
        ], 'layouts/admin');
        unset($_SESSION['_errors'], $_SESSION['_old']);
    }

    public function store(): void
    {
        Request::verifyCsrf();
        $data = $this->validatedData();

        $slug = $data['slug'] !== '' ? $data['slug'] : $data['title'];
        $data['slug'] = Post::uniqueSlug($slug);
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
        $data['author_id'] = Auth::id();
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['read_minutes'] = read_time((string) ($data['content'] ?? ''));

        $id = DB::insert('posts', $data);
        Post::syncTags($id, (string) ($_POST['tags'] ?? ''));
        Cache::forget('sw_version');
        flash('success', 'Post created.');
        redirect('admin/posts/' . $id . '/edit');
    }

    public function update(string $id): void
    {
        Request::verifyCsrf();
        $post = Post::find((int) $id);
        if (!$post) {
            flash('error', 'That post no longer exists.');
            redirect('admin/posts');
        }

        $data = $this->validatedData();
        $slug = $data['slug'] !== '' ? $data['slug'] : $data['title'];
        $data['slug'] = Post::uniqueSlug($slug, (int) $post['id']);
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
        $data['read_minutes'] = read_time((string) ($data['content'] ?? ''));

        DB::update('posts', $data, 'id = :post_id', ['post_id' => $post['id']]);
        Post::syncTags((int) $post['id'], (string) ($_POST['tags'] ?? ''));
        Cache::forget('sw_version');
        flash('success', 'Post updated.');
        redirect('admin/posts/' . $post['id'] . '/edit');
    }

    public function destroy(string $id): void
    {
        Request::verifyCsrf();
        $post = Post::find((int) $id);
        if ($post) {
            DB::delete('posts', 'id = ?', [$id]);
            Cache::forget('sw_version');
            flash('success', 'Post deleted.');
        }
        redirect('admin/posts');
    }

    /** Upload a cover image from the post form (returns JSON for the editor). */
    public function upload(): void
    {
        Request::verifyCsrf();
        header('Content-Type: application/json');
        $result = Upload::image(Request::file('image') ?? [], 'post');
        if (!$result['ok']) {
            http_response_code(422);
            echo json_encode(['error' => $result['error']]);
            return;
        }
        Media::record(Request::file('image') ?? [], $result['path'], Auth::id());
        echo json_encode(['path' => $result['path'], 'url' => upload_url($result['path'])]);
    }

    /** @return array<string, mixed> */
    private function validatedData(): array
    {
        $raw = [
            'title'            => Request::input('title', '') ?? '',
            'slug'             => Request::input('slug', '') ?? '',
            'excerpt'          => Request::input('excerpt', '') ?? '',
            'content'          => Request::raw('content', '') ?? '',
            'cover_image'      => Request::input('cover_image', '') ?? '',
            'cover_alt'        => Request::input('cover_alt', '') ?? '',
            'category_id'      => Request::int('category_id'),
            'status'           => Request::input('status', 'draft') ?? 'draft',
            'is_featured'      => Request::bool('is_featured') ? 1 : 0,
            'published_at'     => Request::input('published_at', '') ?? '',
            'meta_title'       => Request::input('meta_title', '') ?? '',
            'meta_description' => Request::input('meta_description', '') ?? '',
        ];

        $validator = Validator::make($raw, [
            'title'   => 'required|min:4|max:200',
            'excerpt' => 'required|min:20|max:400',
            'content' => 'required|min:50',
        ]);
        if ($validator->fails()) {
            Request::backWithErrors($validator->errors(), $raw, 'admin/posts/create');
        }

        // Optional inline cover upload
        $file = Request::file('cover_file');
        if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $result = Upload::image($file, 'post');
            if ($result['ok']) {
                Media::record($file, $result['path'], Auth::id());
                $raw['cover_image'] = $result['path'];
            } else {
                Request::backWithErrors(['cover_file' => $result['error']], $raw, 'admin/posts/create');
            }
        }

        if (!in_array($raw['status'], Post::STATUSES, true)) {
            $raw['status'] = 'draft';
        }

        $publishedAt = $raw['published_at'] !== '' ? date('Y-m-d H:i:s', strtotime($raw['published_at'])) : null;
        if ($raw['status'] === 'scheduled' && !$publishedAt) {
            $publishedAt = date('Y-m-d H:i:s', time() + 3600);
        }

        return [
            'title'            => trim($raw['title']),
            'slug'             => trim($raw['slug']),
            'excerpt'          => trim($raw['excerpt']),
            'content'          => $raw['content'],
            'cover_image'      => $raw['cover_image'] ?: null,
            'cover_alt'        => $raw['cover_alt'] ?: null,
            'category_id'      => $raw['category_id'] ?: null,
            'status'           => $raw['status'],
            'is_featured'      => $raw['is_featured'],
            'published_at'     => $publishedAt,
            'meta_title'       => $raw['meta_title'] ?: null,
            'meta_description' => $raw['meta_description'] ?: null,
        ];
    }
}
