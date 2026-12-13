<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Cache;
use App\Core\DB;
use App\Core\View;

/**
 * Dynamic PWA manifest and service worker (paths follow app.url).
 */
final class PwaController
{
    public function manifest(): void
    {
        header('Content-Type: application/manifest+json; charset=UTF-8');
        header('Cache-Control: public, max-age=3600');

        $name = (string) setting('site_name', 'B M Mulay & Co.');
        $manifest = [
            'id'               => base_url('?source=pwa'),
            'name'             => $name . ' — Chartered Accountants',
            'short_name'       => 'B M Mulay',
            'description'      => (string) setting('about_short', 'Tax, GST and appeals handled with care.'),
            'start_url'        => base_url('?source=pwa'),
            'scope'            => base_url(''),
            'display'          => 'standalone',
            'display_override' => ['standalone', 'minimal-ui', 'browser'],
            'orientation'      => 'portrait-primary',
            'background_color' => '#FBF7F0',
            'theme_color'      => '#0A2540',
            'lang'             => 'en-IN',
            'dir'              => 'ltr',
            'categories'       => ['business', 'finance', 'productivity'],
            'prefer_related_applications' => false,
            'icons'            => [
                ['src' => base_url('assets/brand/icon-192.png'), 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => base_url('assets/brand/icon-512.png'), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => base_url('assets/brand/icon-maskable-512.png'), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
                ['src' => base_url('assets/brand/logo-mark.svg'), 'sizes' => 'any', 'type' => 'image/svg+xml', 'purpose' => 'any'],
            ],
            'screenshots'      => [
                [
                    'src'         => base_url('assets/img/pwa/screenshot-wide.png'),
                    'sizes'       => '1280x800',
                    'type'        => 'image/png',
                    'form_factor' => 'wide',
                    'label'       => 'B M Mulay & Co. — home page',
                ],
                [
                    'src'         => base_url('assets/img/pwa/screenshot-narrow.png'),
                    'sizes'       => '390x844',
                    'type'        => 'image/png',
                    'form_factor' => 'narrow',
                    'label'       => 'B M Mulay & Co. on a phone',
                ],
            ],
            'shortcuts'        => [
                [
                    'name'       => 'File my return',
                    'short_name' => 'ITR',
                    'url'        => base_url('services/income-tax-return-filing?source=pwa'),
                    'icons'      => [['src' => base_url('assets/brand/icon-192.png'), 'sizes' => '192x192']],
                ],
                [
                    'name'       => 'GST services',
                    'short_name' => 'GST',
                    'url'        => base_url('services/gst-registration-returns?source=pwa'),
                    'icons'      => [['src' => base_url('assets/brand/icon-192.png'), 'sizes' => '192x192']],
                ],
                [
                    'name'       => 'Insights',
                    'short_name' => 'Blog',
                    'url'        => base_url('blog?source=pwa'),
                    'icons'      => [['src' => base_url('assets/brand/icon-192.png'), 'sizes' => '192x192']],
                ],
                [
                    'name'       => 'Call the office',
                    'short_name' => 'Call',
                    'url'        => 'tel:' . preg_replace('/[^0-9+]/', '', (string) setting('phone', '')),
                ],
            ],
        ];

        echo json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    public function serviceWorker(): void
    {
        header('Content-Type: application/javascript; charset=UTF-8');
        header('Cache-Control: no-cache, must-revalidate');
        header('Service-Worker-Allowed: ' . (site_base_path() !== '' ? site_base_path() . '/' : '/'));

        $version = Cache::version();
        Cache::put('sw_version', $version);

        $offline = [
            'home'     => base_url(),
            'blog'     => base_url('blog'),
            'services' => base_url('services'),
            'contact'  => base_url('contact'),
            'offline'  => base_url('offline'),
        ];
        $precache = [
            base_url(),
            base_url('offline'),
            base_url('assets/brand/icon-192.png'),
            base_url('assets/brand/icon-512.png'),
            base_url('assets/brand/logo-lockup.svg'),
            base_url('assets/css/app.css'),
            base_url('assets/js/app.js'),
            base_url('assets/fonts/manrope-latin-400-normal.woff2'),
            base_url('assets/fonts/manrope-latin-700-normal.woff2'),
            base_url('assets/fonts/playfair-display-latin-600-normal.woff2'),
            base_url('assets/img/hero-800.webp'),
        ];

        View::render('partials/service-worker', [
            'version'  => substr(md5((string) $version), 0, 10),
            'precache' => $precache,
            'offline'  => $offline,
        ]);
    }

    public function offline(): void
    {
        View::render('pages/offline', [
            'title'   => 'You are offline',
            'noindex' => true,
        ], 'layouts/site');
    }
}
