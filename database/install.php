<?php
/**
 * B M Mulay & Co. — installer.
 *
 *   php database/install.php            (create tables, admin user, demo content)
 *   php database/install.php --fresh    (drop existing tables first)
 *
 * Safe to run from the browser too: http://yoursite/database/install.php
 */

declare(strict_types=1);

use App\Core\DB;

if (PHP_SAPI === 'cli') {
    $_SERVER['HTTP_HOST'] = $_SERVER['HTTP_HOST'] ?? 'localhost';
}

define('BMM_ROOT', dirname(__DIR__));
$configFile = BMM_ROOT . '/config/config.php';
$isCli = PHP_SAPI === 'cli';

/** Print a line in either CLI or browser mode. */
function out(string $message, string $class = ''): void
{
    if (PHP_SAPI === 'cli') {
        echo $message . PHP_EOL;
        return;
    }
    echo '<p' . ($class ? ' style="color:' . $class . '"' : '') . '>' . htmlspecialchars($message) . '</p>';
}

if (!is_file($configFile)) {
    if ($isCli) {
        fwrite(STDERR, "Missing config/config.php — copy config/config.example.php first.\n");
        exit(1);
    }
    echo '<p>Missing <code>config/config.php</code>. Copy <code>config/config.example.php</code> to '
       . '<code>config/config.php</code> and add your database credentials.</p>';
    exit;
}

$config = require $configFile;
$GLOBALS['bmm_config'] = $config;
date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Kolkata');

// Load the application bootstrap so the App\ autoloader, config and error
// handling are all available here (this is what registers App\Core\DB).
// This must run BEFORE any output: the bootstrap calls session_start(), which
// PHP refuses once headers have been sent.
require BMM_ROOT . '/app/bootstrap.php';

// Page shell (after the bootstrap, now that headers can still be sent).
if (!$isCli) {
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><meta charset="utf-8"><title>Install — '
       . htmlspecialchars($config['app']['name'] ?? 'B M Mulay')
       . '</title><body style="font-family:system-ui;max-width:720px;margin:8vh auto;line-height:1.6;color:#0A2540">'
       . '<h1 style="font-size:22px">Installing B M Mulay &amp; Co. CMS</h1>';
}

// The bootstrap handler renders an HTML error page for web requests. In the
// installer we handle errors ourselves so the report stays readable in a
// terminal as well as in the browser.
if ($isCli) {
    set_exception_handler(static function (Throwable $e): void {
        fwrite(STDERR, "\n✗ " . get_class($e) . ': ' . $e->getMessage() . "\n");
        fwrite(STDERR, '  in ' . $e->getFile() . ':' . $e->getLine() . "\n");
        exit(1);
    });
}

// ---------------------------------------------------------------------------
// Safety: once installed, require the admin session to run again
// ---------------------------------------------------------------------------
$installed = false;
try {
    $installed = (bool) DB::value('SELECT COUNT(*) FROM users');
} catch (Throwable) {
    $installed = false;
}

if ($installed && !$isCli && empty($_SESSION['admin_id'])) {
    out('The site is already installed. Sign in to the CMS as an administrator to re-run setup.', '#b45309');
    exit;
}

$fresh = $isCli && in_array('--fresh', $argv ?? [], true);

try {
    // Connect without a database first so we can create it if needed
    $db = $config['db'];
    $dsn = "mysql:host={$db['host']};port={$db['port']};charset={$db['charset']}";
    $pdo = new PDO($dsn, $db['user'], $db['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$db['name']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$db['name']}`");
    DB::useConnection($pdo);
    out('✓ Connected to MySQL database "' . $db['name'] . '".');
} catch (PDOException $e) {
    out('✗ Could not connect to MySQL: ' . $e->getMessage(), '#b91c1c');
    out('Check the db section in config/config.php (host, name, user, password) and make sure MySQL is running.');
    exit(1);
}

if ($fresh) {
    out('Dropping existing tables (--fresh)…');
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
    foreach (['post_tags', 'posts', 'tags', 'categories', 'media', 'enquiries', 'announcements', 'faqs',
              'testimonials', 'team_members', 'home_blocks', 'pages', 'services', 'settings', 'remember_tokens',
              'login_attempts', 'users'] as $table) {
        $pdo->exec("DROP TABLE IF EXISTS `$table`");
    }
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
}

// ---------------------------------------------------------------------------
// Schema
// ---------------------------------------------------------------------------
$sql = file_get_contents(__DIR__ . '/schema.sql');
if ($sql === false) {
    out('✗ Could not read database/schema.sql', '#b91c1c');
    exit(1);
}
/**
 * Split schema.sql into statements.
 *
 * Comment lines must be stripped *inside* each chunk, not by dropping a whole
 * chunk: every CREATE TABLE follows a "-- Section" comment, so a naive
 * "skip statements starting with --" filter silently skipped most tables.
 */
$statements = [];
foreach (preg_split('/;\s*(?:\r?\n|$)/', $sql) ?: [] as $chunk) {
    $lines = [];
    foreach (preg_split('/\r?\n/', $chunk) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '--') || str_starts_with($line, '#')) {
            continue;
        }
        $lines[] = $line;
    }
    if ($lines) {
        $statements[] = implode("\n", $lines);
    }
}
if (!$statements) {
    out('✗ database/schema.sql contained no SQL statements.', '#b91c1c');
    exit(1);
}
foreach ($statements as $statement) {
    $pdo->exec($statement);
}
out('✓ Schema created (' . count($statements) . ' statements).');

// ---------------------------------------------------------------------------
// Administrator
// ---------------------------------------------------------------------------
$admin = $config['admin'] ?? [];
$existingAdmin = DB::get('SELECT id FROM users WHERE email = ?', [$admin['email'] ?? '']);
if (!$existingAdmin) {
    DB::insert('users', [
        'name'          => $admin['name'] ?? 'Administrator',
        'email'         => $admin['email'] ?? 'admin@example.com',
        'password_hash' => password_hash($admin['password'] ?? 'Admin@12345', PASSWORD_DEFAULT),
        'role'          => 'admin',
        'is_active'     => 1,
        'created_at'    => date('Y-m-d H:i:s'),
    ]);
    out('✓ Administrator created: ' . ($admin['email'] ?? ''));
} else {
    out('• Administrator already exists: ' . ($admin['email'] ?? ''));
}

// ---------------------------------------------------------------------------
// Default settings + demo content
// ---------------------------------------------------------------------------
$seed = require __DIR__ . '/seed.php';

foreach ($seed['settings'] as $key => $value) {
    // Do not overwrite settings that were already edited in the CMS.
    $exists = DB::value('SELECT `key` FROM settings WHERE `key` = ?', [$key]);
    if ($exists === null) {
        DB::run('INSERT INTO settings (`key`, `value`) VALUES (?, ?)', [$key, (string) $value]);
    }
}
out('✓ Settings seeded (' . count($seed['settings']) . ' keys).');

if (($config['seed_demo_content'] ?? true) !== false) {
    // Services
    foreach ($seed['services'] as $service) {
        $service += ['slug' => slugify($service['title'])];
        if (DB::value('SELECT id FROM services WHERE slug = ?', [$service['slug']])) {
            continue;
        }
        DB::run(
            'INSERT INTO services (title, slug, category, icon, short_desc, description, bullet_points, price_note,
                is_featured, is_active, sort_order, created_at, updated_at)
             VALUES (:title, :slug, :category, :icon, :short_desc, :description, :bullet_points, :price_note,
                :is_featured, 1, :sort_order, NOW(), NOW())',
            $service
        );
    }
    out('✓ Services seeded (' . count($seed['services']) . ').');

    foreach ($seed['home_blocks'] as $block) {
        if (DB::value('SELECT id FROM home_blocks WHERE block_key = ?', [$block['block_key']])) {
            continue;
        }
        DB::run(
            'INSERT INTO home_blocks (block_key, label, title, subtitle, body, image, cta_label, cta_url, sort_order, is_active)
             VALUES (:block_key, :label, :title, :subtitle, :body, :image, :cta_label, :cta_url, :sort_order, 1)',
            $block
        );
    }
    out('✓ Home page blocks seeded.');

    foreach ($seed['team'] as $member) {
        $already = DB::value('SELECT id FROM team_members WHERE name = ?', [$member['name']]);
        if (!$already) {
            DB::insert('team_members', $member + ['is_active' => 1]);
        }
    }
    foreach ($seed['testimonials'] as $testimonial) {
        $already = DB::value('SELECT id FROM testimonials WHERE name = ?', [$testimonial['name']]);
        if (!$already) {
            DB::insert('testimonials', $testimonial + ['is_active' => 1]);
        }
    }
    foreach ($seed['faqs'] as $faq) {
        $already = DB::value('SELECT id FROM faqs WHERE question = ?', [$faq['question']]);
        if (!$already) {
            DB::insert('faqs', $faq + ['is_active' => 1]);
        }
    }
    foreach ($seed['announcements'] as $announcement) {
        $already = DB::value('SELECT id FROM announcements WHERE title = ?', [$announcement['title']]);
        if (!$already) {
            DB::insert('announcements', $announcement + ['is_active' => 1]);
        }
    }
    $categoryIds = [];
    foreach ($seed['categories'] as $category) {
        $existingId = (int) DB::value('SELECT id FROM categories WHERE slug = ?', [$category['slug']]);
        if (!$existingId) {
            DB::run(
                'INSERT INTO categories (name, slug, description, color) VALUES (:name, :slug, :description, :color)',
                $category
            );
            $existingId = (int) DB::value('SELECT id FROM categories WHERE slug = ?', [$category['slug']]);
        }
        $categoryIds[$category['slug']] = $existingId;
    }
    out('✓ Team, testimonials, FAQs, announcements and categories seeded.');

    // CMS pages
    $pages = require __DIR__ . '/content/pages.php';
    foreach ($pages as $slug => $page) {
        if (DB::value('SELECT id FROM pages WHERE slug = ?', [$slug])) {
            continue;
        }
        DB::run(
            'INSERT INTO pages (title, slug, content, status, show_in_footer, sort_order, meta_title, meta_description)
             VALUES (:title, :slug, :content, "published", :show_in_footer, :sort_order, :meta_title, :meta_description)',
            [
                'title'            => $page['title'],
                'slug'             => $slug,
                'content'          => $page['content'],
                'show_in_footer'   => $page['show_in_footer'] ?? 0,
                'sort_order'       => $page['sort_order'] ?? 0,
                'meta_title'       => $page['meta_title'] ?? null,
                'meta_description' => $page['meta_description'] ?? null,
            ]
        );
    }
    out('✓ Pages seeded (' . count($pages) . ').');

    // Blog posts + tags
    $posts = require __DIR__ . '/content/posts.php';
    $authorId = (int) DB::value('SELECT id FROM users ORDER BY id LIMIT 1');
    $created = 0;
    foreach ($posts as $slug => $post) {
        if (DB::value('SELECT id FROM posts WHERE slug = ?', [$slug])) {
            continue;
        }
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
        ]);
        foreach ($post['tags'] ?? [] as $tag) {
            $tagSlug = slugify($tag);
            $tagId = (int) DB::value('SELECT id FROM tags WHERE slug = ?', [$tagSlug]);
            if (!$tagId) {
                DB::run('INSERT INTO tags (name, slug) VALUES (?, ?)', [$tag, $tagSlug]);
                $tagId = (int) DB::value('SELECT id FROM tags WHERE slug = ?', [$tagSlug]);
            }
            if ($tagId && !DB::value('SELECT post_id FROM post_tags WHERE post_id = ? AND tag_id = ?', [$postId, $tagId])) {
                DB::run('INSERT INTO post_tags (post_id, tag_id) VALUES (?, ?)', [$postId, $tagId]);
            }
        }
        $created++;
    }
    out('✓ Blog posts seeded (' . $created . ').');
} else {
    out('• Demo content skipped (seed_demo_content = false).');
}

// ---------------------------------------------------------------------------
// Folders
// ---------------------------------------------------------------------------
foreach (['uploads', 'storage/cache', 'storage/sessions'] as $dir) {
    if (!is_dir(BMM_ROOT . '/' . $dir)) {
        @mkdir(BMM_ROOT . '/' . $dir, 0775, true);
    }
}

out('');
out('Installation complete.');
out('CMS login: ' . ($config['app']['url'] ?? '') . '/admin  →  ' . ($admin['email'] ?? '') . ' / ' . ($admin['password'] ?? ''));

if (!$isCli) {
    echo '<p><a href="' . htmlspecialchars(($config['app']['url'] ?? '') . '/admin/login')
        . '" style="display:inline-block;background:#0A2540;color:#fff;padding:12px 20px;border-radius:8px;text-decoration:none">'
        . 'Go to the CMS</a></p>';
    echo '<p style="color:#b45309">Delete or rename <code>database/install.php</code> after setup for extra safety.</p>';
    echo '</body>';
}
