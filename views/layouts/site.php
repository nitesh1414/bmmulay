<?php
/** Public site layout. */
$siteName = setting('site_name', 'B M Mulay & Co.');
$phone = (string) setting('phone', '');
$phoneDigits = preg_replace('/[^0-9+]/', '', $phone);
$whatsapp = preg_replace('/[^0-9]/', '', (string) setting('whatsapp', ''));
$announcement = trim((string) setting('announcement_bar', ''));
$navItems = [
    ['label' => 'Home', 'url' => '', 'icon' => 'home'],
    ['label' => 'Services', 'url' => 'services', 'icon' => 'grid'],
    ['label' => 'About', 'url' => 'about', 'icon' => 'briefcase'],
    ['label' => 'Insights', 'url' => 'blog', 'icon' => 'file-text'],
    ['label' => 'Contact', 'url' => 'contact', 'icon' => 'send'],
];
$currentPath = current_path();
$isArticle = ($bodyClass ?? '') === 'article';
?>
<!doctype html>
<html lang="en-IN">
<head>
<?php require BMM_ROOT . '/views/partials/icons.php'; ?>
<?php \App\Core\View::partial('partials/head', get_defined_vars()); ?>
</head>
<body class="<?= e($bodyClass ?? '') ?> has-tabbar">
<a class="skip-link" href="#main">Skip to content</a>
<div data-offline-banner hidden class="offline-strip" role="status">
  <?= icon('wifi-off') ?> <span>You are offline — showing the saved copy of this page.</span>
</div>

<?php if (!empty($flashMessages)): ?>
<div class="sr-only" role="status"><?= e(implode('. ', array_column($flashMessages, 'message'))) ?></div>
<?php endif; ?>

<header class="site-header" data-header>
  <?php if ($announcement !== ''): ?>
  <div class="announce-bar">
    <div class="container">
      <span class="dot" aria-hidden="true"></span>
      <span class="announce-bar__text"><?= e(str_limit($announcement, 110)) ?></span>
      <a class="announce-bar__cta" href="<?= url('contact') ?>">Book a slot →</a>
      <a href="tel:<?= e($phoneDigits) ?>" class="hide-sm"><?= e($phone) ?></a>
    </div>
  </div>
  <?php endif; ?>

  <div class="container nav-wrap">
    <a class="brand" href="<?= url('') ?>" aria-label="<?= e($siteName) ?> — home">
      <img src="<?= asset('brand/logo-mark.svg') ?>" alt="" width="44" height="44">
      <span class="brand-text">
        <span class="brand-name">B M MULAY <span>&amp; CO.</span></span>
        <span class="brand-sub">Chartered Accountants</span>
      </span>
    </a>

    <nav class="nav" aria-label="Primary">
      <?php foreach ($navItems as $item): ?>
        <a href="<?= url($item['url']) ?>" class="<?= active_path($item['url']) ?>"><?= e($item['label']) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="header-actions">
      <a class="header-phone" href="tel:<?= e($phoneDigits) ?>"><?= icon('phone') ?> <?= e($phone) ?></a>
      <a class="btn btn--sm" href="<?= url('contact') ?>">Book a consultation</a>
    </div>

    <button class="nav-toggle" type="button" data-menu-open aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu">
      <?= icon('menu') ?>
    </button>
  </div>
</header>

<!-- Mobile menu sheet -->
<div class="mobile-menu" id="mobile-menu" data-mobile-menu aria-hidden="true">
  <div class="mobile-menu__panel" role="dialog" aria-modal="true" aria-label="Menu">
    <div class="mobile-menu__head">
      <span class="brand">
        <img src="<?= asset('brand/logo-mark.svg') ?>" alt="" width="36" height="36">
        <span class="brand-text">
          <span class="brand-name" style="font-size:.9rem">B M MULAY <span>&amp; CO.</span></span>
          <span class="brand-sub">Chartered Accountants</span>
        </span>
      </span>
      <button class="mobile-menu__close" type="button" data-menu-close aria-label="Close menu"><?= icon('close') ?></button>
    </div>
    <nav class="mobile-menu__links" aria-label="Mobile">
      <?php foreach ($navItems as $item): ?>
        <a href="<?= url($item['url']) ?>"><?= e($item['label']) ?><?= icon('chevron-right') ?></a>
      <?php endforeach; ?>
      <a href="<?= url('faq') ?>">FAQs<?= icon('chevron-right') ?></a>
      <a href="<?= url('services') ?>">All services<?= icon('chevron-right') ?></a>
    </nav>
    <div class="mobile-menu__foot">
      <a class="btn btn--block" href="tel:<?= e($phoneDigits) ?>"><?= icon('phone') ?> Call <?= e($phone) ?></a>
      <a class="btn btn--ghost btn--block" href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp us</a>
    </div>
  </div>
</div>

<main id="main">
  <?= $content ?? '' ?>
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-main">
      <div class="footer-brand">
        <span class="brand">
          <img src="<?= asset('brand/logo-mark.svg') ?>" alt="" width="40" height="40">
          <span class="brand-text">
            <span class="brand-name">B M MULAY <span>&amp; CO.</span></span>
            <span class="brand-sub">Chartered Accountants</span>
          </span>
        </span>
        <p><?= e(setting('footer_note', 'We file, we follow up, and we explain.')) ?></p>
        <div class="socials">
          <?php foreach (['linkedin' => 'linkedin', 'facebook' => 'facebook', 'instagram' => 'instagram'] as $key => $ic):
              $link = setting($key);
              if (!$link) continue; ?>
            <a href="<?= e($link) ?>" target="_blank" rel="noopener" aria-label="<?= ucfirst($key) ?>"><?= icon($ic) ?></a>
          <?php endforeach; ?>
          <a href="<?= url('feed.xml') ?>" aria-label="RSS feed"><?= icon('external') ?></a>
        </div>
      </div>

      <div class="footer-col">
        <h4>Services</h4>
        <ul>
          <?php foreach (\App\Models\Service::featured(5) as $svc): ?>
            <li><a href="<?= url('services/' . $svc['slug']) ?>"><?= e($svc['title']) ?></a></li>
          <?php endforeach; ?>
          <li><a href="<?= url('services') ?>">All services →</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Firm</h4>
        <ul>
          <li><a href="<?= url('about') ?>">About us</a></li>
          <li><a href="<?= url('blog') ?>">Insights</a></li>
          <li><a href="<?= url('faq') ?>">FAQs</a></li>
          <li><a href="<?= url('contact') ?>">Contact</a></li>
          <li><a href="<?= url('admin/login') ?>">Client / admin login</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Visit or call</h4>
        <div class="footer-contact">
          <div><?= icon('map-pin') ?><span><?= e(setting('address_line')) ?><br><?= e(setting('city')) ?>, <?= e(setting('state')) ?> <?= e(setting('pincode')) ?></span></div>
          <div><?= icon('phone') ?><a href="tel:<?= e($phoneDigits) ?>"><?= e($phone) ?></a></div>
          <div><?= icon('mail') ?><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></div>
          <div><?= icon('clock') ?><span><?= e(setting('hours')) ?></span></div>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <span>© <span data-year>2026</span> <?= e($siteName) ?>. <?= e(setting('registration_no', '')) ?>.
        Website by <a href="https://arena.ai" target="_blank" rel="noopener">Arena</a>.</span>
      <span class="legal">
        <?php foreach (\App\Models\Page::footerLinks() as $link): ?>
          <a href="<?= url('p/' . $link['slug']) ?>"><?= e($link['title']) ?></a>
        <?php endforeach; ?>
      </span>
    </div>
  </div>
</footer>

<!-- App bottom tab bar (mobile) -->
<nav class="tabbar" aria-label="Quick links">
  <?php foreach ($navItems as $i => $item): ?>
    <?php if ($i === 2): ?>
      <a class="tab-fab" href="<?= url('contact') ?>" aria-label="Book a consultation">
        <span class="tabbar__fab"><?= icon('calendar') ?></span>
        <span class="tabbar__fab-label">Book</span>
      </a>
    <?php endif; ?>
    <?php if ($i === 2) { continue; } ?>
    <a href="<?= url($item['url']) ?>" class="<?= active_path($item['url']) ?>"<?= $item['url'] === '' ? ' data-home-tab' : '' ?>>
      <?= icon($item['icon']) ?>
      <span><?= e($item['label']) ?></span>
    </a>
  <?php endforeach; ?>
</nav>

<?php if ($isArticle): ?>
<div class="mobile-cta">
  <a class="btn btn--ghost btn--sm" href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Ask a question</a>
  <a class="btn btn--sm" href="<?= url('contact') ?>"><?= icon('calendar') ?> Book a call</a>
</div>
<?php endif; ?>

<!-- PWA install prompt -->
<div class="install-prompt" data-install-prompt role="region" aria-label="Install app">
  <img src="<?= asset('brand/icon-192.png') ?>" alt="" width="40" height="40">
  <div>
    <strong>Install the B M Mulay app</strong>
    <span>Deadline reminders, offline reading, one tap to call.</span>
  </div>
  <button class="btn btn--sm btn--gold" type="button" data-install-action>Install</button>
  <button class="install-prompt__close" type="button" data-install-dismiss aria-label="Dismiss">✕</button>
</div>

<div data-toast-host class="toast-host" aria-live="polite"></div>

<script src="<?= asset('js/app.js') ?>" defer></script>
</body>
</html>
