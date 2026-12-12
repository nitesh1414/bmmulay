<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

final class Post
{
    public const STATUSES = ['draft', 'published', 'scheduled'];

    /** Published posts with category and author joined. */
    public static function publishedQuery(): string
    {
        return "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.color AS category_color,
                       u.name AS author_name, u.email AS author_email
                FROM posts p
                LEFT JOIN categories c ON c.id = p.category_id
                LEFT JOIN users u ON u.id = p.author_id
                WHERE p.status = 'published' AND p.published_at <= :now";
    }

    public static function published(int $limit = 9, int $page = 1, ?string $category = null, ?string $search = null): array
    {
        $sql = self::publishedQuery();
        $params = ['now' => date('Y-m-d H:i:s')];

        if ($category) {
            $sql .= ' AND c.slug = ?';
            $params[] = $category;
        }
        if ($search) {
            $sql .= ' AND (p.title LIKE ? OR p.excerpt LIKE ? OR p.content LIKE ?)';
            $like = '%' . $search . '%';
            array_push($params, $like, $like, $like);
        }
        $sql .= ' ORDER BY p.is_featured DESC, p.published_at DESC';

        return DB::paginate($sql, $params, $limit, $page);
    }

    public static function featured(int $limit = 3): array
    {
        return DB::all(
            self::publishedQuery() . ' AND p.is_featured = 1 ORDER BY p.published_at DESC LIMIT ' . $limit,
            ['now' => date('Y-m-d H:i:s')]
        );
    }

    public static function latest(int $limit = 3, ?int $excludeId = null): array
    {
        $sql = self::publishedQuery();
        $params = ['now' => date('Y-m-d H:i:s')];
        if ($excludeId) {
            $sql .= ' AND p.id <> ?';
            $params[] = $excludeId;
        }
        $sql .= ' ORDER BY p.published_at DESC LIMIT ' . $limit;
        return DB::all($sql, $params);
    }

    public static function findBySlug(string $slug): ?array
    {
        return DB::get(self::publishedQuery() . ' AND p.slug = :slug', ['now' => date('Y-m-d H:i:s'), 'slug' => $slug]);
    }

    public static function find(int $id): ?array
    {
        return DB::get('SELECT * FROM posts WHERE id = ?', [$id]);
    }

    public static function related(array $post, int $limit = 3): array
    {
        return DB::all(
            self::publishedQuery() . ' AND p.id <> :id ORDER BY (p.category_id = :category) DESC, p.published_at DESC LIMIT ' . $limit,
            ['now' => date('Y-m-d H:i:s'), 'id' => $post['id'], 'category' => $post['category_id']]
        );
    }

    public static function tags(int $postId): array
    {
        return DB::all(
            'SELECT t.* FROM tags t INNER JOIN post_tags pt ON pt.tag_id = t.id WHERE pt.post_id = ? ORDER BY t.name',
            [$postId]
        );
    }

    public static function incrementViews(int $postId): void
    {
        $key = 'viewed_post_' . $postId;
        if (!empty($_SESSION[$key])) {
            return;
        }
        $_SESSION[$key] = true;
        DB::run('UPDATE posts SET views = views + 1 WHERE id = ?', [$postId]);
    }

    /** Admin listing with filters. */
    public static function adminList(?string $status = null, ?string $search = null, int $page = 1): array
    {
        $sql = 'SELECT p.*, c.name AS category_name, u.name AS author_name
                FROM posts p
                LEFT JOIN categories c ON c.id = p.category_id
                LEFT JOIN users u ON u.id = p.author_id
                WHERE 1 = 1';
        $params = [];
        if ($status && in_array($status, self::STATUSES, true)) {
            $sql .= ' AND p.status = ?';
            $params[] = $status;
        }
        if ($search) {
            $sql .= ' AND (p.title LIKE ? OR p.slug LIKE ?)';
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        $sql .= ' ORDER BY p.created_at DESC';
        return DB::paginate($sql, $params, 12, $page);
    }

    public static function counts(): array
    {
        return [
            'all'       => (int) DB::value('SELECT COUNT(*) FROM posts'),
            'published' => (int) DB::value("SELECT COUNT(*) FROM posts WHERE status = 'published'"),
            'draft'     => (int) DB::value("SELECT COUNT(*) FROM posts WHERE status = 'draft'"),
            'scheduled' => (int) DB::value("SELECT COUNT(*) FROM posts WHERE status = 'scheduled'"),
        ];
    }

    /** @return array<string, int> */
    public static function tagsForPost(int $postId): array
    {
        return array_map(static fn (array $t): int => (int) $t['id'], self::tags($postId));
    }

    public static function syncTags(int $postId, string $tagInput): void
    {
        DB::delete('post_tags', 'post_id = ?', [$postId]);
        $names = array_filter(array_map('trim', explode(',', $tagInput)));
        foreach (array_unique($names) as $name) {
            $slug = slugify($name);
            if ($slug === '') {
                continue;
            }
            $tagId = (int) DB::value('SELECT id FROM tags WHERE slug = ?', [$slug]);
            if (!$tagId) {
                DB::run('INSERT INTO tags (name, slug) VALUES (?, ?)', [$name, $slug]);
                $tagId = (int) DB::value('SELECT id FROM tags WHERE slug = ?', [$slug]);
            }
            if ($tagId && !DB::value('SELECT post_id FROM post_tags WHERE post_id = ? AND tag_id = ?', [$postId, $tagId])) {
                DB::run('INSERT INTO post_tags (post_id, tag_id) VALUES (?, ?)', [$postId, $tagId]);
            }
        }
    }

    public static function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = slugify($base);
        $candidate = $slug;
        $i = 2;
        while (true) {
            $sql = 'SELECT id FROM posts WHERE slug = ?' . ($ignoreId ? ' AND id <> ?' : '');
            $params = $ignoreId ? [$candidate, $ignoreId] : [$candidate];
            if (!DB::value($sql, $params)) {
                return $candidate;
            }
            $candidate = $slug . '-' . $i++;
        }
    }
}
