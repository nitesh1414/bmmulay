<?php
/** CMS admin layout. */
require_once BMM_ROOT . '/views/partials/icons.php';
require_once BMM_ROOT . '/views/partials/admin_nav.php';

$user = $currentUser ?? \App\Core\Auth::user();
$notifications = (int) \App\Models\Enquiry::newCount();
$current = current_path();
$pageTitle = $title ?? 'Dashboard';
$flashList = $flashMessages ?? [];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · CMS — <?= e(setting('site_name')) ?></title>
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#0A2540">
<link rel="icon" href="<?= asset('brand/favicon-32.png') ?>">
<link rel="preload" href="<?= asset('fonts/manrope-latin-400-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= asset('fonts/manrope-latin-700-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= asset('fonts/playfair-display-latin-600-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body>
<div class="admin-shell">
  <aside class="sidebar" id="sidebar">
    <a class="sidebar__brand" href="<?= url('admin') ?>">
      <img src="<?= asset('brand/logo-mark.svg') ?>" alt="" width="36" height="36">
      <span>
        <strong>B M MULAY &amp; CO.</strong>
        <span>Content studio</span>
      </span>
    </a>

    <nav class="sidebar__nav">
      <div class="sidebar__group">Overview</div>
      <a href="<?= url('admin') ?>" class="<?= $current === 'admin' ? 'is-active' : '' ?>"><?= icon('dashboard') ?> Dashboard</a>
      <a href="<?= url('admin/enquiries') ?>" class="<?= str_starts_with($current, 'admin/enquiries') ? 'is-active' : '' ?>">
        <?= icon('inbox') ?> Enquiries <?php if ($notifications): ?><span class="badge"><?= $notifications ?></span><?php endif; ?>
      </a>

      <div class="sidebar__group">Content</div>
      <a href="<?= url('admin/posts') ?>" class="<?= str_starts_with($current, 'admin/posts') ? 'is-active' : '' ?>"><?= icon('pen') ?> Blog posts</a>
      <a href="<?= url('admin/categories') ?>" class="<?= str_starts_with($current, 'admin/categories') ? 'is-active' : '' ?>"><?= icon('tag') ?> Categories</a>
      <a href="<?= url('admin/services') ?>" class="<?= str_starts_with($current, 'admin/services') ? 'is-active' : '' ?>"><?= icon('briefcase') ?> Services</a>
      <a href="<?= url('admin/pages') ?>" class="<?= str_starts_with($current, 'admin/pages') ? 'is-active' : '' ?>"><?= icon('file-text') ?> Pages</a>
      <a href="<?= url('admin/home-sections') ?>" class="<?= str_starts_with($current, 'admin/home-sections') ? 'is-active' : '' ?>"><?= icon('layers') ?> Home sections</a>
      <a href="<?= url('admin/media') ?>" class="<?= str_starts_with($current, 'admin/media') ? 'is-active' : '' ?>"><?= icon('image') ?> Media library</a>

      <div class="sidebar__group">Firm profile</div>
      <a href="<?= url('admin/team') ?>" class="<?= str_starts_with($current, 'admin/team') ? 'is-active' : '' ?>"><?= icon('users') ?> Team</a>
      <a href="<?= url('admin/testimonials') ?>" class="<?= str_starts_with($current, 'admin/testimonials') ? 'is-active' : '' ?>"><?= icon('quote') ?> Testimonials</a>
      <a href="<?= url('admin/faqs') ?>" class="<?= str_starts_with($current, 'admin/faqs') ? 'is-active' : '' ?>"><?= icon('help') ?> FAQs</a>
      <a href="<?= url('admin/announcements') ?>" class="<?= str_starts_with($current, 'admin/announcements') ? 'is-active' : '' ?>"><?= icon('sparkle') ?> Announcements</a>

      <div class="sidebar__group">Configuration</div>
      <a href="<?= url('admin/settings') ?>" class="<?= str_starts_with($current, 'admin/settings') ? 'is-active' : '' ?>"><?= icon('settings') ?> Site settings</a>
      <a href="<?= url('admin/account') ?>" class="<?= str_starts_with($current, 'admin/account') ? 'is-active' : '' ?>"><?= icon('user') ?> My account</a>
    </nav>

    <div class="sidebar__foot">
      <a href="<?= url('') ?>" target="_blank" rel="noopener"><?= icon('external') ?> View live site</a>
      <form method="post" action="<?= url('admin/logout') ?>">
        <?= csrf_field() ?>
        <button type="submit" style="all:unset;display:flex;gap:.5rem;align-items:center;padding:6px 8px;color:rgba(255,255,255,.6);font-size:.82rem;cursor:pointer;width:100%">
          <?= icon('logout') ?> Sign out
        </button>
      </form>
    </div>
  </aside>

  <div class="admin-main">
    <header class="topbar">
      <button class="nav-launcher" type="button" data-nav-toggle aria-label="Toggle menu"><?= icon('menu') ?></button>
      <h1><?= e($pageTitle) ?></h1>
      <span class="topbar__spacer"></span>
      <a class="icon-btn" href="<?= url('') ?>" target="_blank" rel="noopener" title="View site"><?= icon('external') ?></a>
      <div class="topbar__user">
        <span class="topbar__avatar"><?= e(initials($user['name'] ?? 'CA')) ?></span>
        <span class="small" style="display:none"><?= e($user['name'] ?? '') ?></span>
      </div>
    </header>

    <div class="content">
      <?php foreach ($flashList as $message): ?>
        <div class="alert alert--<?= e($message['type'] === 'error' ? 'error' : ($message['type'] === 'warning' ? 'warning' : 'success')) ?>">
          <?= icon($message['type'] === 'error' ? 'alert' : 'check-circle') ?>
          <span><?= e($message['message']) ?></span>
        </div>
      <?php endforeach; ?>

      <?= $content ?? '' ?>
    </div>
  </div>
</div>

<script>
  window.BMM_ASSET_BASE = <?= json_encode(base_url('assets/')) ?>;
  window.BMM_UPLOAD_BASE = <?= json_encode(base_url('uploads/')) ?>;
</script>
<script src="<?= asset('js/admin.js') ?>" defer></script>
</body>
</html>
