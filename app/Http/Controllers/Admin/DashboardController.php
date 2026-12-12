<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Core\Auth;
use App\Core\DB;
use App\Core\View;
use App\Models\Enquiry;
use App\Models\Post;

final class DashboardController
{
    public function index(): void
    {
        $recentPosts = DB::all(
            'SELECT p.id, p.title, p.slug, p.status, p.updated_at, p.published_at, c.name AS category_name
             FROM posts p LEFT JOIN categories c ON c.id = p.category_id
             ORDER BY p.updated_at DESC LIMIT 6'
        );

        $latestEnquiries = DB::all('SELECT * FROM enquiries ORDER BY created_at DESC LIMIT 5');

        $stats = [
            'posts'      => Post::counts(),
            'services'   => (int) DB::value('SELECT COUNT(*) FROM services WHERE is_active = 1'),
            'pages'      => (int) DB::value('SELECT COUNT(*) FROM pages'),
            'enquiries'  => (int) DB::value('SELECT COUNT(*) FROM enquiries'),
            'new_enquiries' => Enquiry::newCount(),
            'views'      => (int) DB::value('SELECT COALESCE(SUM(views), 0) FROM posts'),
            'published_pages' => (int) DB::value("SELECT COUNT(*) FROM pages WHERE status = 'published'"),
        ];

        // Publishing activity for the last six months (grouped in PHP so the
        // query stays portable and cheap).
        $since = date('Y-m-d H:i:s', strtotime('-6 months'));
        $rows = DB::all('SELECT published_at FROM posts WHERE published_at >= ?', [$since]);
        $buckets = [];
        foreach ($rows as $row) {
            $key = date('Y-m', strtotime((string) $row['published_at']));
            $buckets[$key] = ($buckets[$key] ?? 0) + 1;
        }
        ksort($buckets);
        $activity = [];
        foreach ($buckets as $key => $total) {
            $activity[] = ['label' => date('M Y', strtotime($key . '-01')), 'total' => $total];
        }

        View::render('admin/dashboard', [
            'title'           => 'Dashboard',
            'recentPosts'     => $recentPosts,
            'latestEnquiries' => $latestEnquiries,
            'stats'           => $stats,
            'activity'        => $activity,
            'user'            => Auth::user(),
        ], 'layouts/admin');
    }
}
