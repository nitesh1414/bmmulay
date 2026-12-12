<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Html;
use App\Core\Seo;
use App\Core\View;
use App\Models\Content;
use App\Models\Page;
use App\Models\Service;

final class PageController
{
    public function show(string $slug): void
    {
        // A few marketing routes are hand-built views rather than CMS pages
        $special = ['services', 'contact', 'faq'];
        if (in_array($slug, $special, true)) {
            (new self())->{$slug}();
            return;
        }

        $page = Page::findBySlug($slug);
        if (!$page) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Page not found'], 'layouts/site');
            return;
        }

        View::render('pages/page', [
            'page'            => $page,
            'title'           => $page['title'],
            'metaTitle'       => $page['meta_title'] ?: $page['title'],
            'metaDescription' => $page['meta_description'] ?: excerpt((string) $page['content'], 160),
            'content'         => Html::render($page['content']),
        ], 'layouts/site');
    }

    public function services(): void
    {
        View::render('pages/services', [
            'title'           => 'Services',
            'metaTitle'       => 'Tax, GST, audit and appeal services — B M Mulay & Co.',
            'metaDescription' => 'Income tax returns, GST registration and returns, appeals and representation, statutory and tax audits, and business compliance services in Nagpur.',
            'services'        => Service::active(),
            'grouped'         => Service::grouped(),
            'faqs'            => Content::faqs(),
        ], 'layouts/site');
    }

    public function faq(): void
    {
        $faqs = Content::faqs();
        $grouped = [];
        foreach ($faqs as $faq) {
            $grouped[$faq['category']][] = $faq;
        }
        // FAQ JSON-LD built from the same source
        $schema = [];
        foreach ($faqs as $faq) {
            $schema[] = ['question' => $faq['question'], 'answer' => $faq['answer']];
        }

        View::render('pages/faq', [
            'title'           => 'Frequently asked questions',
            'metaTitle'       => 'Tax and GST FAQs — B M Mulay & Co.',
            'metaDescription' => 'Answers to the questions we hear most about income tax returns, GST registration, notices, appeals and audit in India.',
            'grouped'         => $grouped,
            'jsonLd'          => [Seo::faqJsonLd($schema)],
        ], 'layouts/site');
    }

    public function contact(): void
    {
        View::render('pages/contact', [
            'title'           => 'Contact us',
            'metaTitle'       => 'Contact B M Mulay & Co. — Chartered Accountants, Nagpur',
            'metaDescription' => 'Talk to a chartered accountant in Nagpur about your income tax return, GST filing, notice or audit. Call, WhatsApp or send us a message.',
            'services'        => Service::active(),
            'errors'          => $_SESSION['_errors'] ?? [],
            'success'         => $_SESSION['_contact_success'] ?? null,
        ], 'layouts/site');
        unset($_SESSION['_errors'], $_SESSION['_old'], $_SESSION['_contact_success']);
    }
}
