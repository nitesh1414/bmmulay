<div class="page-actions"><h1>Announcements</h1></div>
<div class="two-col">
  <form method="post" action="<?= url('admin/announcements/store') ?>" class="panel">
    <?= csrf_field() ?>
    <div class="panel__head"><h2>Add an announcement</h2></div>
    <div class="panel__body form-grid">
      <div class="field"><label for="title">Title</label><input id="title" type="text" name="title" required></div>
      <div class="field"><label for="body">Body</label><textarea id="body" name="body" style="min-height:90px"></textarea></div>
      <div class="form-grid form-grid--2">
        <div class="field"><label for="link_url">Link (optional)</label><input id="link_url" type="text" name="link_url" placeholder="services/income-tax-return-filing"></div>
        <div class="field"><label for="sort_order">Sort order</label><input id="sort_order" type="number" name="sort_order" value="0"></div>
      </div>
      <label class="check"><input type="checkbox" name="is_active" value="1" checked> Show in the ticker</label>
      <div class="form-actions"><button class="btn" type="submit"><?= icon('plus') ?> Add announcement</button></div>
    </div>
  </form>

  <div class="panel">
    <div class="panel__head"><h2>Current announcements</h2></div>
    <div class="panel__body">
      <?php foreach ($announcements as $announcement): ?>
        <form method="post" action="<?= url('admin/announcements/store') ?>" class="form-grid" style="padding-bottom:1rem;border-bottom:1px solid #efe9dc;margin-bottom:1rem">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int) $announcement['id'] ?>">
          <div class="flex">
            <strong style="color:var(--navy)"><?= e($announcement['title']) ?></strong>
            <span class="spacer" style="flex:1"></span>
            <span class="pill pill--<?= (int) $announcement['is_active'] ? 'on' : 'off' ?>"><?= (int) $announcement['is_active'] ? 'Live' : 'Hidden' ?></span>
          </div>
          <div class="field"><label>Title</label><input type="text" name="title" value="<?= e($announcement['title']) ?>"></div>
          <div class="field"><label>Body</label><textarea name="body" style="min-height:60px"><?= e($announcement['body']) ?></textarea></div>
          <div class="form-grid form-grid--2">
            <div class="field"><label>Link</label><input type="text" name="link_url" value="<?= e($announcement['link_url']) ?>"></div>
            <div class="field"><label>Sort order</label><input type="number" name="sort_order" value="<?= (int) $announcement['sort_order'] ?>"></div>
            <label class="check"><input type="checkbox" name="is_active" value="1" <?= (int) $announcement['is_active'] ? 'checked' : '' ?>> Live</label>
          </div>
          <div class="form-actions"><button class="btn btn--sm" type="submit"><?= icon('check') ?> Save</button></div>
        </form>
      <?php endforeach; ?>
    </div>
  </div>
</div>
