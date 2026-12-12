<?php
require_once BMM_ROOT . '/views/partials/icons.php';
$flashList = $flashMessages ?? [];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Sign in') ?> · CMS — <?= e(setting('site_name')) ?></title>
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#0A2540">
<link rel="icon" href="<?= asset('brand/favicon-32.png') ?>">
<link rel="preload" href="<?= asset('fonts/manrope-latin-400-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= asset('fonts/manrope-latin-700-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-card__brand">
      <img src="<?= asset('brand/logo-mark.svg') ?>" alt="" width="42" height="42">
      <div>
        <strong style="display:block;font-size:.86rem;letter-spacing:.04em;color:var(--navy)">B M MULAY &amp; CO.</strong>
        <span style="font-size:.6rem;letter-spacing:.16em;text-transform:uppercase;color:var(--ink-soft)">Content studio</span>
      </div>
    </div>

    <?php foreach ($flashList as $message): ?>
      <div class="alert alert--<?= e($message['type'] === 'error' ? 'error' : 'success') ?>">
        <?= icon($message['type'] === 'error' ? 'alert' : 'check-circle') ?><span><?= e($message['message']) ?></span>
      </div>
    <?php endforeach; ?>

    <?= $content ?? '' ?>
  </div>
</div>
</body>
</html>
