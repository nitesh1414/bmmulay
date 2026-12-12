<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Builds page <head> metadata, Open Graph/Twitter tags and JSON-LD,
 * plus sitemap/RSS helpers.
 */
final class Seo
{
    public static function title(?string $pageTitle = null): string
    {
        $site = (string) setting('site_name', (string) config('app.name'));
        return $pageTitle ? $pageTitle . ' | ' . $site : $site . ' — ' . (string) setting('tagline', 'Chartered Accountants');
    }

    public static function ogImage(?string $image = null): string
    {
        return $image ? Upload::url($image) : base_url('assets/img/og-default.jpg');
    }

    public static function canonical(): string
    {
        return base_url(current_path());
    }

    /** LocalBusiness / AccountingService JSON-LD for the site footer. */
    public static function organizationJsonLd(): array
    {
        $address = setting('address_line', '') . ', ' . setting('city', '') . ', ' . setting('state', '') . ' ' . setting('pincode', '');
        return [
            '@context'    => 'https://schema.org',
            '@type'       => 'AccountingService',
            'name'        => (string) setting('site_name', 'B M Mulay & Co.'),
            'description' => (string) setting('tagline', 'Chartered Accountants'),
            'url'         => base_url(),
            'logo'        => base_url('assets/brand/logo-mark-512.png'),
            'image'       => base_url('assets/img/og-default.jpg'),
            'telephone'   => (string) setting('phone', ''),
            'email'       => (string) setting('email', ''),
            'priceRange'  => '₹₹',
            'address'     => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => (string) setting('address_line', ''),
                'addressLocality' => (string) setting('city', ''),
                'addressRegion'   => (string) setting('state', ''),
                'postalCode'      => (string) setting('pincode', ''),
                'addressCountry'  => 'IN',
            ],
            'geo'         => ['@type' => 'GeoCoordinates', 'latitude' => 21.1458, 'longitude' => 79.0882],
            'openingHoursSpecification' => [[
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens'     => '10:00',
                'closes'    => '19:00',
            ]],
            'areaServed'  => ['Nagpur', 'Maharashtra', 'India'],
            'address_hint' => $address,
        ];
    }

    public static function breadcrumbJsonLd(array $crumbs): array
    {
        $items = [];
        $position = 1;
        foreach ($crumbs as $label => $href) {
            $items[] = [
                '@type'    => 'ListItem',
                'position' => $position++,
                'name'     => $label,
                'item'     => url($href),
            ];
        }
        return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }

    public static function articleJsonLd(array $post): array
    {
        return [
            '@context'         => 'https://schema.org',
            '@type'            => 'BlogPosting',
            'headline'         => $post['title'],
            'description'      => $post['excerpt'],
            'image'            => self::ogImage($post['cover_image'] ?? null),
            'datePublished'    => date('c', strtotime((string) $post['published_at'])),
            'dateModified'     => date('c', strtotime((string) ($post['updated_at'] ?: $post['published_at']))),
            'author'           => [
                '@type' => 'Person',
                'name'  => $post['author_name'] ?? 'B M Mulay & Co.',
            ],
            'publisher'        => [
                '@type' => 'Organization',
                'name'  => (string) setting('site_name', 'B M Mulay & Co.'),
                'logo'  => ['@type' => 'ImageObject', 'url' => base_url('assets/brand/logo-mark-512.png')],
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id'   => base_url('blog/' . $post['slug']),
            ],
        ];
    }

    public static function faqJsonLd(array $faqs): array
    {
        $items = [];
        foreach ($faqs as $faq) {
            $items[] = [
                '@type'          => 'Question',
                'name'           => $faq['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($faq['answer'])],
            ];
        }
        return ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $items];
    }

    public static function xmlSitemap(): string
    {
        $urls = [
            ['loc' => base_url(), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => base_url('services'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => base_url('about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => base_url('blog'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => base_url('contact'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => base_url('faq'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => base_url('privacy-policy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => base_url('terms'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        foreach (DB::all("SELECT slug, updated_at FROM services WHERE is_active = 1") as $row) {
            $urls[] = [
                'loc'        => base_url('services/' . $row['slug']),
                'lastmod'    => date('c', strtotime((string) $row['updated_at'])),
                'priority'   => '0.8',
                'changefreq' => 'monthly',
            ];
        }
        foreach (DB::all("SELECT slug, updated_at FROM posts WHERE status = 'published' ORDER BY published_at DESC") as $row) {
            $urls[] = [
                'loc'        => base_url('blog/' . $row['slug']),
                'lastmod'    => date('c', strtotime((string) $row['updated_at'])),
                'priority'   => '0.7',
                'changefreq' => 'monthly',
            ];
        }
        foreach (DB::all("SELECT slug, updated_at FROM pages WHERE status = 'published'") as $row) {
            $urls[] = [
                'loc'        => base_url('p/' . $row['slug']),
                'lastmod'    => date('c', strtotime((string) $row['updated_at'])),
                'priority'   => '0.4',
                'changefreq' => 'yearly',
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $url) {
            $xml .= "  <url>\n    <loc>" . htmlspecialchars($url['loc'], ENT_XML1) . "</loc>\n";
            if (!empty($url['lastmod'])) {
                $xml .= '    <lastmod>' . $url['lastmod'] . "</lastmod>\n";
            }
            $xml .= '    <changefreq>' . ($url['changefreq'] ?? 'monthly') . "</changefreq>\n";
            $xml .= '    <priority>' . ($url['priority'] ?? '0.5') . "</priority>\n  </url>\n";
        }
        $xml .= '</urlset>';
        return $xml;
    }

    public static function rss(): string
    {
        $posts = DB::all(
            "SELECT p.*, u.name AS author_name FROM posts p LEFT JOIN users u ON u.id = p.author_id
             WHERE p.status = 'published' ORDER BY p.published_at DESC LIMIT 20"
        );
        $site = (string) setting('site_name', 'B M Mulay & Co.');
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . "\n<channel>\n";
        $xml .= '  <title>' . htmlspecialchars($site, ENT_XML1) . "</title>\n";
        $xml .= '  <link>' . base_url('blog') . "</link>\n";
        $xml .= '  <description>' . htmlspecialchars((string) setting('tagline', ''), ENT_XML1) . "</description>\n";
        $xml .= '  <language>en-in</language>' . "\n";
        $xml .= '  <atom:link href="' . base_url('feed.xml') . '" rel="self" type="application/rss+xml"/>' . "\n";
        foreach ($posts as $post) {
            $xml .= "  <item>\n";
            $xml .= '    <title>' . htmlspecialchars((string) $post['title'], ENT_XML1) . "</title>\n";
            $xml .= '    <link>' . base_url('blog/' . $post['slug']) . "</link>\n";
            $xml .= '    <guid isPermaLink="true">' . base_url('blog/' . $post['slug']) . "</guid>\n";
            $xml .= '    <pubDate>' . date(DATE_RSS, strtotime((string) $post['published_at'])) . "</pubDate>\n";
            $xml .= '    <description>' . htmlspecialchars((string) $post['excerpt'], ENT_XML1) . "</description>\n";
            $xml .= "  </item>\n";
        }
        $xml .= "</channel>\n</rss>";
        return $xml;
    }
}
