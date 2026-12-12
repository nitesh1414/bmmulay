<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Core\Cache;
use App\Core\DB;
use App\Core\Request;
use App\Core\Validator;
use App\Core\View;
use App\Models\Service;

final class ServiceController
{
    public function index(): void
    {
        View::render('admin/services/index', [
            'title'    => 'Services',
            'services' => Service::all(),
            'categories' => Service::CATEGORIES,
        ], 'layouts/admin');
    }

    public function create(): void
    {
        View::render('admin/services/form', [
            'title'      => 'New service',
            'service'    => null,
            'categories' => Service::CATEGORIES,
            'icons'      => Service::ICONS,
            'errors'     => $_SESSION['_errors'] ?? [],
        ], 'layouts/admin');
        unset($_SESSION['_errors']);
    }

    public function edit(string $id): void
    {
        $service = Service::find((int) $id);
        if (!$service) {
            flash('error', 'Service not found.');
            redirect('admin/services');
        }
        View::render('admin/services/form', [
            'title'      => 'Edit service',
            'service'    => $service,
            'categories' => Service::CATEGORIES,
            'icons'      => Service::ICONS,
            'errors'     => $_SESSION['_errors'] ?? [],
        ], 'layouts/admin');
        unset($_SESSION['_errors']);
    }

    public function store(): void
    {
        Request::verifyCsrf();
        $data = $this->validated();
        DB::insert('services', $data + ['created_at' => date('Y-m-d H:i:s')]);
        Cache::forget('sw_version');
        flash('success', 'Service created.');
        redirect('admin/services');
    }

    public function update(string $id): void
    {
        Request::verifyCsrf();
        $service = Service::find((int) $id);
        if (!$service) {
            flash('error', 'Service not found.');
            redirect('admin/services');
        }
        $data = $this->validated((int) $service['id']);
        DB::update('services', $data, 'id = :service_id', ['service_id' => $service['id']]);
        Cache::forget('sw_version');
        flash('success', 'Service updated.');
        redirect('admin/services');
    }

    public function destroy(string $id): void
    {
        Request::verifyCsrf();
        DB::delete('services', 'id = ?', [$id]);
        Cache::forget('sw_version');
        flash('success', 'Service deleted.');
        redirect('admin/services');
    }

    /** @return array<string, mixed> */
    private function validated(?int $ignoreId = null): array
    {
        $data = [
            'title'            => Request::input('title', '') ?? '',
            'slug'             => Request::input('slug', '') ?? '',
            'category'         => Request::input('category', 'income-tax') ?? 'income-tax',
            'icon'             => Request::input('icon', 'document') ?? 'document',
            'short_desc'       => Request::input('short_desc', '') ?? '',
            'description'      => Request::raw('description', '') ?? '',
            'bullet_points'    => Request::input('bullet_points', '') ?? '',
            'price_note'       => Request::input('price_note', '') ?? '',
            'sort_order'       => Request::int('sort_order'),
            'is_featured'      => Request::bool('is_featured') ? 1 : 0,
            'is_active'        => Request::bool('is_active') ? 1 : 0,
            'meta_title'       => Request::input('meta_title', '') ?? '',
            'meta_description' => Request::input('meta_description', '') ?? '',
        ];

        $validator = Validator::make($data, [
            'title'      => 'required|min:3|max:150',
            'short_desc' => 'required|min:20|max:320',
            'category'   => 'required|in:' . implode(',', array_keys(Service::CATEGORIES)),
        ]);
        if ($validator->fails()) {
            Request::backWithErrors($validator->errors(), $data, 'admin/services/create');
        }

        $data['slug'] = Service::uniqueSlug($data['slug'] !== '' ? $data['slug'] : $data['title'], $ignoreId);
        $data['meta_title'] = $data['meta_title'] ?: null;
        $data['meta_description'] = $data['meta_description'] ?: null;
        $data['price_note'] = $data['price_note'] ?: null;
        return $data;
    }
}
