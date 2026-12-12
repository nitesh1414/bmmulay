<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Core\Cache;
use App\Core\DB;
use App\Core\Request;
use App\Core\Validator;
use App\Core\View;
use App\Models\Page;

final class PageController
{
    public function index(): void
    {
        View::render('admin/pages/index', [
            'title' => 'Pages',
            'pages' => Page::all(),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        View::render('admin/pages/form', [
            'title'  => 'New page',
            'page'   => null,
            'errors' => $_SESSION['_errors'] ?? [],
        ], 'layouts/admin');
        unset($_SESSION['_errors']);
    }

    public function edit(string $id): void
    {
        $page = Page::find((int) $id);
        if (!$page) {
            flash('error', 'Page not found.');
            redirect('admin/pages');
        }
        View::render('admin/pages/form', [
            'title'  => 'Edit page',
            'page'   => $page,
            'errors' => $_SESSION['_errors'] ?? [],
        ], 'layouts/admin');
        unset($_SESSION['_errors']);
    }

    public function store(): void
    {
        Request::verifyCsrf();
        $data = $this->validated();
        $data['created_at'] = date('Y-m-d H:i:s');
        DB::insert('pages', $data);
        Cache::forget('sw_version');
        flash('success', 'Page created.');
        redirect('admin/pages');
    }

    public function update(string $id): void
    {
        Request::verifyCsrf();
        $page = Page::find((int) $id);
        if (!$page) {
            flash('error', 'Page not found.');
            redirect('admin/pages');
        }
        DB::update('pages', $this->validated((int) $page['id']), 'id = :page_id', ['page_id' => $page['id']]);
        Cache::forget('sw_version');
        flash('success', 'Page updated.');
        redirect('admin/pages/' . $page['id'] . '/edit');
    }

    public function destroy(string $id): void
    {
        Request::verifyCsrf();
        DB::delete('pages', 'id = ?', [$id]);
        Cache::forget('sw_version');
        flash('success', 'Page deleted.');
        redirect('admin/pages');
    }

    /** @return array<string, mixed> */
    private function validated(?int $ignoreId = null): array
    {
        $data = [
            'title'            => Request::input('title', '') ?? '',
            'slug'             => Request::input('slug', '') ?? '',
            'content'          => Request::raw('content', '') ?? '',
            'status'           => Request::input('status', 'draft') === 'published' ? 'published' : 'draft',
            'show_in_footer'   => Request::bool('show_in_footer') ? 1 : 0,
            'sort_order'       => Request::int('sort_order'),
            'meta_title'       => Request::input('meta_title', '') ?? '',
            'meta_description' => Request::input('meta_description', '') ?? '',
        ];

        $validator = Validator::make($data, [
            'title'   => 'required|min:3|max:200',
            'content' => 'required|min:20',
        ]);
        if ($validator->fails()) {
            Request::backWithErrors($validator->errors(), $data, 'admin/pages/create');
        }

        $data['slug'] = Page::uniqueSlug($data['slug'] !== '' ? $data['slug'] : $data['title'], $ignoreId);
        $data['meta_title'] = $data['meta_title'] ?: null;
        $data['meta_description'] = $data['meta_description'] ?: null;
        return $data;
    }
}
