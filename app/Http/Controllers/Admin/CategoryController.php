<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Core\DB;
use App\Core\Request;
use App\Core\View;
use App\Models\Category;

final class CategoryController
{
    public function index(): void
    {
        $categories = DB::all(
            'SELECT c.*, COUNT(p.id) AS post_count FROM categories c
             LEFT JOIN posts p ON p.category_id = c.id GROUP BY c.id ORDER BY c.name'
        );
        View::render('admin/categories', [
            'title'      => 'Categories',
            'categories' => $categories,
        ], 'layouts/admin');
    }

    public function store(): void
    {
        Request::verifyCsrf();
        $name = Request::input('name', '') ?? '';
        if ($name === '') {
            flash('error', 'Category name is required.');
            redirect('admin/categories');
        }
        DB::insert('categories', [
            'name'        => $name,
            'slug'        => Category::uniqueSlug(Request::input('slug', '') ?: $name),
            'description' => Request::input('description', '') ?: null,
            'color'       => Request::input('color', '#12504E') ?: '#12504E',
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
        flash('success', 'Category added.');
        redirect('admin/categories');
    }

    public function update(string $id): void
    {
        Request::verifyCsrf();
        $category = Category::find((int) $id);
        if (!$category) {
            flash('error', 'Category not found.');
            redirect('admin/categories');
        }
        DB::update('categories', [
            'name'        => Request::input('name', '') ?: $category['name'],
            'description' => Request::input('description', '') ?: null,
            'color'       => Request::input('color', '') ?: '#12504E',
        ], 'id = :id', ['id' => $category['id']]);
        flash('success', 'Category updated.');
        redirect('admin/categories');
    }

    public function destroy(string $id): void
    {
        Request::verifyCsrf();
        DB::delete('categories', 'id = ?', [(int) $id]);
        flash('success', 'Category deleted. Posts in it are now uncategorised.');
        redirect('admin/categories');
    }
}
