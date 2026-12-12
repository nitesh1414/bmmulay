<div class="page-actions">
  <h1>Home page sections</h1>
  <span class="spacer"></span>
  <a class="btn btn--ghost" href="<?= url('') ?>" target="_blank" rel="noopener"><?= icon('external') ?> View home</a>
</div>

<?php foreach ($blocks as $block): ?>
  <form method="post" action="<?= url('admin/home-sections/store') ?>" enctype="multipart/form-data" class="panel">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $block['id'] ?>">
    <div class="panel__head">
      <h2><?= e($block['block_key'] === 'about' ? 'About section' : ($block['block_key'] === 'gst' ? 'GST feature section' : $block['block_key'])) ?></h2>
      <span class="spacer"></span>
      <span class="pill pill--<?= (int) $block['is_active'] ? 'on' : 'off' ?>"><?= (int) $block['is_active'] ? 'Live' : 'Hidden' ?></span>
    </div>
    <div class="panel__body form-grid form-grid--2">
      <div class="field"><label>Eyebrow label</label><input type="text" name="label" value="<?= e($block['label']) ?>"></div>
      <div class="field"><label>Heading</label><input type="text" name="title" value="<?= e($block['title']) ?>"></div>
      <div class="field field--wide"><label>Lead paragraph</label><textarea name="subtitle" style="min-height:70px"><?= e($block['subtitle']) ?></textarea></div>
      <div class="field field--wide"><label>Body (HTML / Markdown)</label><textarea name="body" data-editor style="min-height:160px"><?= e($block['body']) ?></textarea></div>
      <div class="field"><label>Button label</label><input type="text" name="cta_label" value="<?= e($block['cta_label']) ?>"></div>
      <div class="field"><label>Button link</label><input type="text" name="cta_url" value="<?= e($block['cta_url']) ?>"></div>
      <div class="field"><label>Replace image</label><input type="file" name="image_file" accept="image/*"></div>
      <div class="field">
        <label>Current image</label>
        <div class="small mono"><?= e($block['image']) ?></div>
      </div>
      <div class="field"><label>Sort order</label><input type="number" name="sort_order" value="<?= (int) $block['sort_order'] ?>"></div>
      <label class="check field--wide"><input type="checkbox" name="is_active" value="1" <?= (int) $block['is_active'] ? 'checked' : '' ?>> Show this section</label>
      <div class="form-actions"><button class="btn" type="submit"><?= icon('check') ?> Save section</button></div>
    </div>
  </form>
<?php endforeach; ?>
