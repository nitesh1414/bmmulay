<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Html;
use App\Core\Seo;
use App\Core\View;
use App\Models\Content;
use App\Models\Service;

final class ServiceController
{
    public function show(string $slug): void
    {
        $service = Service::findBySlug($slug);
        if (!$service) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Service not found'], 'layouts/site');
            return;
        }

        $others = array_values(array_filter(
            Service::active(),
            static fn (array $s): bool => $s['id'] !== $service['id']
        ));
        $faqs = Content::faqs($service['category']);
        if (!$faqs) {
            $faqs = array_slice(Content::faqs(), 0, 4);
        }

        $schema = [];
        foreach ($faqs as $faq) {
            $schema[] = ['question' => $faq['question'], 'answer' => $faq['answer']];
        }

        View::render('pages/service', [
            'service'         => $service,
            'title'           => $service['title'],
            'metaTitle'       => $service['meta_title'] ?: $service['title'] . ' — B M Mulay & Co.',
            'metaDescription' => $service['meta_description'] ?: $service['short_desc'],
            'content'         => Html::render($service['description']),
            'bullets'         => Service::bullets($service),
            'others'          => array_slice($others, 0, 5),
            'faqs'            => array_slice($faqs, 0, 5),
            'jsonLd'          => [Seo::faqJsonLd($schema), Seo::breadcrumbJsonLd([
                'Home'     => '',
                'Services' => 'services',
                $service['title'] => 'services/' . $service['slug'],
            ])],
        ], 'layouts/site');
    }
}
