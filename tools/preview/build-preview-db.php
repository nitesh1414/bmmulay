<?php
/**
 * Builds database/preview.sqlite from schema.sql + the demo seed content so the
 * site can be previewed locally without a MySQL server (PHP-WASM preview only).
 * Production installs use database/install.php with MySQL.
 *
 *   php tools/preview/build-preview-db.php
 */

declare(strict_types=1);

$root = dirname(__DIR__, 2);
define('BMM_ROOT', $root);
$config = require $root . '/config/config.php';
$GLOBALS['bmm_config'] = $config;
date_default_timezone_set('Asia/Kolkata');
require $root . '/app/helpers.php';
require $root . '/app/Core/DB.php';

$dbFile = $root . '/database/preview.sqlite';
if (is_file($dbFile)) {
    unlink($dbFile);
}

$pdo = new PDO('sqlite:' . $dbFile, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$pdo->exec('PRAGMA journal_mode = WAL');

// Translate the MySQL schema into SQLite-friendly DDL (line based, so the
// column list stays valid).
$schema = (string) file_get_contents($root . '/database/schema.sql');
$tables = [];
$parts = explode('CREATE TABLE IF NOT EXISTS', $schema);
array_shift($parts);
foreach ($parts as $part) {
    $part = ltrim($part);
    if (!preg_match('/^(\w+)\s*\(/', $part, $m)) {
        continue;
    }
    $tableName = $m[1];
    $body = substr($part, strlen($m[0]));
    $end = strpos($body, 'ENGINE=');
    $body = $end === false ? $body : substr($body, 0, $end);
    $body = preg_replace('/\)\s*$/', '', trim($body));

    $columns = [];
    foreach (explode("\n", str_replace("\r", '', $body)) as $rawLine) {
        $line = rtrim(trim($rawLine), ',');
        if ($line === '' || preg_match('/^(PRIMARY KEY|UNIQUE KEY|KEY|FULLTEXT KEY|CONSTRAINT|INDEX)\b/i', $line)) {
            continue;
        }
        $line = preg_replace('/\b(INT|BIGINT|SMALLINT|TINYINT)(\(\d+\))?\s*UNSIGNED\b/i', 'INTEGER', $line);
        $line = preg_replace('/\b(INT|CHECKTINYINT)(\(\d+\))/i', 'INTEGER', $line);
        $line = str_replace('TINYINT(1)', 'INTEGER', $line);
        $line = preg_replace('/\bVARCHAR\(\d+\)/', 'TEXT', $line);
        $line = preg_replace('/\bCHAR\(\d+\)/', 'TEXT', $line);
        $line = str_replace(['MEDIUMTEXT', 'LONGTEXT'], 'TEXT', $line);
        $line = preg_replace('/\bENUM\(`[^)]*\)/', 'TEXT', $line);
        $line = preg_replace('/\bENUM\([^)]*\)/', 'TEXT', $line);
        $line = str_replace('DATETIME', 'TEXT', $line);
        $line = str_replace('AUTO_INCREMENT', '', $line);
        $line = str_replace('ON UPDATE CURRENT_TIMESTAMP', '', $line);
        $line = str_replace('DEFAULT CURRENT_TIMESTAMP', "DEFAULT (datetime('now','localtime'))", $line);
        $line = trim(preg_replace('/\s+/', ' ', $line));
        if ($line !== '') {
            $columns[] = $line;
        }
    }

    $autoIncrement = str_contains($body, 'AUTO_INCREMENT');
    foreach ($columns as $index => $column) {
        if ($autoIncrement && preg_match('/^`?id`?\s+INTEGER\b/i', $column)) {
            $columns[$index] = 'id INTEGER PRIMARY KEY AUTOINCREMENT';
        }
    }

    $tables[] = 'CREATE TABLE IF NOT EXISTS ' . $tableName . " (\n  " . implode(",\n  ", $columns) . "\n)";
}

foreach ($tables as $sql) {
    try {
        $pdo->exec($sql);
    } catch (Throwable $e) {
        echo "DDL failed:\n$sql\n" . $e->getMessage() . "\n";
        exit(1);
    }
}

if (!getenv('PREVIEW_QUIET')) {
    echo 'Schema created (' . count($tables) . " tables).\n";
}

use App\Core\DB;

DB::useConnection($pdo);

$seed = require $root . '/database/seed.php';
foreach ($seed['settings'] as $key => $value) {
    DB::run('INSERT OR REPLACE INTO settings (`key`, `value`) VALUES (?, ?)', [$key, (string) $value]);
}
$admin = $config['admin'];
DB::insert('users', [
    'name'          => $admin['name'],
    'email'         => $admin['email'],
    'password_hash' => password_hash($admin['password'], PASSWORD_DEFAULT),
    'role'          => 'admin',
    'is_active'     => 1,
    'created_at'    => date('Y-m-d H:i:s'),
]);

foreach ($seed['services'] as $service) {
    DB::insert('services', $service + [
        'slug'      => slugify($service['title']),
        'is_active' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
    ]);
}
foreach ($seed['home_blocks'] as $block) {
    DB::insert('home_blocks', $block + ['is_active' => 1, 'updated_at' => date('Y-m-d H:i:s')]);
}
foreach ($seed['team'] as $member) {
    DB::insert('team_members', $member + ['is_active' => 1, 'created_at' => date('Y-m-d H:i:s')]);
}
foreach ($seed['testimonials'] as $testimonial) {
    DB::insert('testimonials', $testimonial + ['is_active' => 1, 'created_at' => date('Y-m-d H:i:s')]);
}
foreach ($seed['faqs'] as $faq) {
    DB::insert('faqs', $faq + ['is_active' => 1]);
}
foreach ($seed['announcements'] as $announcement) {
    DB::insert('announcements', $announcement + ['is_active' => 1, 'created_at' => date('Y-m-d H:i:s')]);
}
$categoryIds = [];
foreach ($seed['categories'] as $category) {
    DB::insert('categories', $category + ['created_at' => date('Y-m-d H:i:s')]);
    $categoryIds[$category['slug']] = (int) DB::value('SELECT id FROM categories WHERE slug = ?', [$category['slug']]);
}

$pages = require $root . '/database/content/pages.php';
foreach ($pages as $slug => $page) {
    DB::insert('pages', [
        'title'            => $page['title'],
        'slug'             => $slug,
        'content'          => $page['content'],
        'status'           => 'published',
        'show_in_footer'   => $page['show_in_footer'] ?? 0,
        'sort_order'       => $page['sort_order'] ?? 0,
        'meta_title'       => $page['meta_title'] ?? null,
        'meta_description' => $page['meta_description'] ?? null,
        'created_at'       => date('Y-m-d H:i:s'),
        'updated_at'       => date('Y-m-d H:i:s'),
    ]);
}

$authorId = (int) DB::value('SELECT id FROM users LIMIT 1');
$posts = require $root . '/database/content/posts.php';
foreach ($posts as $slug => $post) {
    $postId = DB::insert('posts', [
        'title'         => $post['title'],
        'slug'          => $slug,
        'excerpt'       => $post['excerpt'],
        'content'       => $post['body'],
        'cover_image'   => $post['cover'] ?? null,
        'cover_alt'     => $post['alt'] ?? null,
        'category_id'   => $categoryIds[$post['category']] ?? null,
        'author_id'     => $authorId,
        'status'        => 'published',
        'is_featured'   => $post['featured'] ?? 0,
        'read_minutes'  => read_time($post['body']),
        'published_at'  => $post['published'],
        'created_at'    => date('Y-m-d H:i:s'),
        'updated_at'    => date('Y-m-d H:i:s'),
    ]);
    foreach ($post['tags'] ?? [] as $tag) {
        $tagSlug = slugify($tag);
        DB::run('INSERT OR IGNORE INTO tags (name, slug) VALUES (?, ?)', [$tag, $tagSlug]);
        $tagId = (int) DB::value('SELECT id FROM tags WHERE slug = ?', [$tagSlug]);
        DB::run('INSERT OR IGNORE INTO post_tags (post_id, tag_id) VALUES (?, ?)', [$postId, $tagId]);
    }
}

// A couple of sample enquiries so the admin inbox has something to show.
DB::insert('enquiries', [
    'name' => 'Devendra Pande', 'email' => 'devendra@example.com', 'phone' => '+91 98220 00001',
    'service' => 'Statutory & Tax Audit', 'subject' => 'Tax audit for FY 2025-26',
    'message' => "We have crossed the 44AB threshold this year. Could you share a document checklist and an indicative fee?\nOur books are in Tally, year ending 31 March.",
    'status' => 'new', 'ip' => '127.0.0.1', 'created_at' => date('Y-m-d H:i:s', time() - 3600 * 20),
]);
DB::insert('enquiries', [
    'name' => 'Sunita Deshmukh', 'email' => 'sunita@example.com', 'phone' => '+91 98220 00002',
    'service' => 'Income Tax Return Filing', 'subject' => 'Section 143(1) adjustment',
    'message' => 'I received an intimation reducing my refund because of a TDS mismatch with my previous employer. Can you help with the rectification?',
    'status' => 'in_progress', 'ip' => '127.0.0.1', 'created_at' => date('Y-m-d H:i:s', time() - 3600 * 60),
]);

echo "Seeded: " . count($pages) . " pages, " . count($posts) . " posts, " . count($seed['services']) . " services.\n";
echo "SQLite file: database/preview.sqlite (" . round(filesize($dbFile) / 1024) . " KB)\n";
