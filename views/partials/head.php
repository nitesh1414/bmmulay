<?php
/** Shared <head> for the public site. */
$siteName = setting('site_name', 'B M Mulay & Co.');
$pageTitle = $metaTitle ?? \App\Core\Seo::title($title ?? null);
$description = $metaDescription ?? (string) setting('about_short', '');
$ogImageUrl = \App\Core\Seo::ogImage($ogImage ?? null);
$canonical = \App\Core\Seo::canonical();
$noindex = $noindex ?? false;
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, maximum-scale=5">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e(str_limit($description, 300)) ?>">
<?php if ($noindex): ?>
<meta name="robots" content="noindex, follow">
<?php else: ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<?php endif; ?>
<meta name="theme-color" content="#0A2540">
<meta name="color-scheme" content="light">
<meta name="author" content="<?= e($siteName) ?>">
<meta name="geo.region" content="IN-MH">
<meta name="geo.placename" content="<?= e(setting('city', 'Nagpur')) ?>">

<!-- Open Graph -->
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:type" content="<?= e($ogType ?? 'website') ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e(str_limit($description, 280)) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImageUrl) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="en_IN">
<?php if (!empty($post['published_at'])): ?>
<meta property="article:published_time" content="<?= date('c', strtotime((string) $post['published_at'])) ?>">
<meta property="article:section" content="<?= e($post['category_name'] ?? '') ?>">
<?php endif; ?>

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($pageTitle) ?>">
<meta name="twitter:description" content="<?= e(str_limit($description, 200)) ?>">
<meta name="twitter:image" content="<?= e($ogImageUrl) ?>">

<!-- PWA -->
<script>window.BMM_BASE = <?= json_encode(site_base_path(), JSON_UNESCAPED_SLASHES) ?>;</script>
<link rel="manifest" href="<?= url('manifest.webmanifest') ?>">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="B M Mulay">
<link rel="apple-touch-icon" href="<?= asset('brand/apple-touch-icon-180.png') ?>">
<link rel="icon" href="<?= base_url('favicon.ico') ?>" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="<?= asset('brand/favicon-32.png') ?>">
<link rel="icon" type="image/svg+xml" href="<?= asset('brand/logo-mark.svg') ?>">

<!-- Performance -->
<link rel="preload" href="<?= asset('fonts/manrope-latin-400-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= asset('fonts/playfair-display-latin-600-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
<link rel="alternate" type="application/rss+xml" title="<?= e($siteName) ?> — Insights" href="<?= url('feed.xml') ?>">

<?php foreach (($jsonLd ?? []) as $schema): ?>
<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endforeach; ?>
<noscript><style>[data-reveal]{opacity:1 !important;transform:none !important}</style></noscript>
