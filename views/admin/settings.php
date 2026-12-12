<div class="page-actions">
  <h1>Site settings</h1>
  <span class="spacer"></span>
  <a class="btn btn--ghost" href="<?= url('') ?>" target="_blank" rel="noopener"><?= icon('external') ?> View site</a>
</div>

<?php if (!empty($errors['form'])): ?>
  <div class="alert alert--error"><?= icon('alert') ?><span><?= e($errors['form']) ?></span></div>
<?php endif; ?>

<form method="post" action="<?= url('admin/settings') ?>" enctype="multipart/form-data" class="two-col">
  <?= csrf_field() ?>
  <div>
    <?php foreach ($groups as $groupLabel => $fields): ?>
      <div class="panel">
        <div class="panel__head"><h2><?= e($groupLabel) ?></h2></div>
        <div class="panel__body form-grid form-grid--2">
          <?php foreach ($fields as $key => $label): ?>
            <?php $isLong = in_array($key, ['hero_subtitle', 'announcement_bar', 'about_short', 'footer_note'], true); ?>
            <div class="field <?= $isLong ? 'field--wide' : '' ?>">
              <label for="<?= e($key) ?>"><?= e($label) ?></label>
              <?php if ($isLong): ?>
                <textarea id="<?= e($key) ?>" name="<?= e($key) ?>" style="min-height:70px"><?= e($values[$key] ?? '') ?></textarea>
              <?php else: ?>
                <input id="<?= e($key) ?>" type="text" name="<?= e($key) ?>" value="<?= e($values[$key] ?? '') ?>">
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div>
    <div class="panel">
      <div class="panel__head"><h2>Actions</h2></div>
      <div class="panel__body">
        <button class="btn btn--block" type="submit"><?= icon('check') ?> Save all settings</button>
        <p class="small muted mt-1">Changes to the site name, hero copy and contact details appear immediately on the website.</p>
      </div>
    </div>
    <div class="panel">
      <div class="panel__head"><h2>Hero image</h2></div>
      <div class="panel__body">
        <div class="small mono"><?= e((string) \App\Core\Settings::get('hero_image', 'assets/img/hero-1400.webp')) ?></div>
        <div class="field mt-2"><label for="hero_image_file">Replace hero image</label><input id="hero_image_file" type="file" name="hero_image_file" accept="image/*"></div>
      </div>
    </div>
    <div class="panel">
      <div class="panel__head"><h2>PWA &amp; SEO</h2></div>
      <div class="panel__body small muted">
        <p>Manifest: <a href="<?= url('manifest.webmanifest') ?>" target="_blank">manifest.webmanifest</a><br>
           Sitemap: <a href="<?= url('sitemap.xml') ?>" target="_blank">sitemap.xml</a><br>
           RSS feed: <a href="<?= url('feed.xml') ?>" target="_blank">feed.xml</a><br>
           Robots: <a href="<?= url('robots.txt') ?>" target="_blank">robots.txt</a></p>
      </div>
    </div>
  </div>
</form>
