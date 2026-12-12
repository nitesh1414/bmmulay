<div class="page-actions">
  <h1>Media library</h1>
  <span class="spacer"></span>
  <form class="flex" method="get" action="<?= url('admin/media') ?>">
    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search filenames"
           style="border:1px solid var(--line);border-radius:8px;padding:.4rem .6rem;font-size:.82rem">
    <button class="btn btn--ghost btn--sm" type="submit"><?= icon('search') ?> Search</button>
  </form>
</div>

<form method="post" action="<?= url('admin/media/upload') ?>" enctype="multipart/form-data" class="panel">
  <?= csrf_field() ?>
  <div class="panel__body">
    <label class="dropzone" for="files" style="display:block;cursor:pointer">
      <strong><?= icon('upload') ?> Choose images to upload</strong><br>
      <span class="small">JPG, PNG or WebP · up to <?= round((int) config('app.upload_max_bytes', 4194304) / 1048576, 1) ?> MB each · multiple files supported</span>
      <input id="files" type="file" name="files[]" accept="image/png,image/jpeg,image/webp" multiple
             style="display:block;margin:12px auto 0;max-width:320px">
    </label>
    <div class="form-actions">
      <button class="btn" type="submit"><?= icon('upload') ?> Upload</button>
      <span class="small muted">Uploads are re-encoded and stored in <code>/uploads/<?= date('Y/m') ?></code>.</span>
    </div>
  </div>
</form>

<div class="panel">
  <div class="panel__head">
    <h2><?= (int) $result['total'] ?> images</h2>
    <span class="spacer"></span>
    <span class="small muted">Click a path to copy it into a post.</span>
  </div>
  <div class="panel__body">
    <?php if (!$result['items']): ?>
      <div class="empty"><?= icon('image') ?><p>No media yet. Upload your first image above.</p></div>
    <?php else: ?>
      <div class="media-grid">
        <?php foreach ($result['items'] as $item): ?>
          <div class="media-item">
            <a href="<?= e(upload_url($item['path'])) ?>" target="_blank" rel="noopener">
              <img src="<?= e(upload_url($item['path'])) ?>" alt="<?= e($item['alt_text'] ?? '') ?>" loading="lazy">
            </a>
            <div class="media-item__meta">
              <span><?= e(str_limit($item['filename'], 26)) ?></span>
              <span class="mono"><?= round((int) $item['size_bytes'] / 1024) ?> KB</span>
              <div class="row">
                <button type="button" data-copy="<?= e($item['path']) ?>">Copy path</button>
                <a href="<?= url('admin/media/delete/' . $item['id']) ?>" data-confirm-link="1">Delete</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php require BMM_ROOT . '/views/partials/admin_pagination.php'; ?>
    <?php endif; ?>
  </div>
</div>
