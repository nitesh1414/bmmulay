<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Seo;
use App\Core\View;
use App\Models\Content;
use App\Models\Post;
use App\Models\Service;

final class HomeController
{
    public function index(): void
    {
        $data = [
            'title'        => null,
            'metaTitle'    => setting('site_name') . ' — ' . setting('tagline'),
            'metaDescription' => setting('about_short'),
            'bodyClass'    => 'home',
            'services'     => Service::featured(6),
            'serviceGroups'=> Service::grouped(),
            'posts'        => Post::latest(3),
            'testimonials' => Content::testimonials(),
            'team'         => Content::team(),
            'faqs'         => array_slice(Content::faqs(), 0, 6),
            'stats'        => Content::stats(),
            'announcements'=> Content::announcements(),
            'about'        => Content::homeBlock('about'),
            'gstBlock'     => Content::homeBlock('gst'),
            'jsonLd'       => [Seo::organizationJsonLd()],
        ];

        View::render('pages/home', $data, 'layouts/site');
    }
}
