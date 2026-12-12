<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Html;
use App\Core\Seo;
use App\Core\View;
use App\Models\Category;
use App\Models\Post;

final class BlogController
{
    public function index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $categorySlug = isset($_GET['category']) && $_GET['category'] !== '' ? (string) $_GET['category'] : null;
        $search = isset($_GET['q']) && trim((string) $_GET['q']) !== '' ? trim((string) $_GET['q']) : null;

        $category = $categorySlug ? Category::findBySlug($categorySlug) : null;
        $result = Post::published(9, $page, $categorySlug, $search);

        $title = 'Insights & updates';
        if ($category) {
            $title = $category['name'] . ' articles';
        } elseif ($search) {
            $title = 'Search: ' . $search;
        }

        View::render('pages/blog/index', [
            'title'           => $title,
            'metaTitle'       => $title . ' — B M Mulay & Co.',
            'metaDescription' => $category['description'] ?? 'Practical notes on income tax, GST, audit and compliance from the team at B M Mulay & Co., Nagpur.',
            'posts'           => $result['items'],
            'pagination'      => $result,
            'categories'      => Category::withCounts(),
            'activeCategory'  => $category,
            'activeSearch'    => $search,
            'featured'        => $page === 1 && !$category && !$search ? Post::featured(1) : [],
            'jsonLd'          => [],
        ], 'layouts/site');
    }

    public function show(string $slug): void
    {
        $post = Post::findBySlug($slug);
        if (!$post) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Article not found'], 'layouts/site');
            return;
        }

        Post::incrementViews((int) $post['id']);

        $published = [
            'title'        => $post['title'],
            'excerpt'      => $post['excerpt'],
            'cover_image'  => $post['cover_image'],
            'published_at' => $post['published_at'],
            'updated_at'   => $post['updated_at'],
            'author_name'  => $post['author_name'] ?? 'B M Mulay & Co.',
            'slug'         => $post['slug'],
        ];

        View::render('pages/blog/show', [
            'post'            => $post,
            'title'           => $post['title'],
            'metaTitle'       => $post['meta_title'] ?: $post['title'],
            'metaDescription' => $post['meta_description'] ?: $post['excerpt'],
            'ogImage'         => $post['cover_image'],
            'ogType'          => 'article',
            'bodyClass'       => 'article',
            'content'         => Html::render($post['content']),
            'tags'            => Post::tags((int) $post['id']),
            'related'         => Post::related($post, 3),
            'jsonLd'          => [Seo::articleJsonLd($published)],
        ], 'layouts/site');
    }

    public function feed(): void
    {
        header('Content-Type: application/rss+xml; charset=UTF-8');
        echo Seo::rss();
    }

    public function sitemap(): void
    {
        header('Content-Type: application/xml; charset=UTF-8');
        echo Seo::xmlSitemap();
    }
}
