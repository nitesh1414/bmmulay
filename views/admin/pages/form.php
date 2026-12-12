<?php
$isEdit = !empty($page);
$action = $isEdit ? url('admin/pages/' . $page['id'] . '/update') : url('admin/pages/store');
$value = static fn (string $key, string $default = ''): string => $isEdit && isset($page[$key]) && $page[$key] !== null ? (string) $page[$key] : $default;
?>
<div class="page-actions">
  <h1><?= $isEdit ? 'Edit page' : 'New page' ?></h1>
  <span class="spacer"></span>
  <a class="btn btn--ghost" href="<?= url('admin/pages') ?>"><?= icon('arrow-left') ?> All pages</a>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert--error"><?= icon('alert') ?><span>Please correct the highlighted fields.</span></div>
<?php endif; ?>

<form method="post" action="<?= $action ?>" class="two-col">
  <?= csrf_field() ?>
  <div>
    <div class="panel">
      <div class="panel__head"><h2>Page content</h2></div>
      <div class="panel__body form-grid">
        <div class="field <?= isset($errors['title']) ? 'has-error' : '' ?>">
          <label for="title">Title</label>
          <input id="title" type="text" name="title" value="<?= e($value('title')) ?>" required data-slug-source>
        </div>
        <div class="field">
          <label for="slug">URL slug</label>
          <input id="slug" type="text" name="slug" value="<?= e($value('slug')) ?>" data-slug-target placeholder="auto">
          <span class="hint">/p/<span style="color:var(--navy)"><?= e($value('slug') ?: 'your-page') ?></span></span>
        </div>
        <div class="field <?= isset($errors['content']) ? 'has-error' : '' ?>">
          <label for="content">Content</label>
          <textarea id="content" name="content" required data-editor style="min-height:420px"><?= e($value('content')) ?></textarea>
          <span class="hint">HTML or Markdown. The class names <code>page-hero</code>, <code>prose-grid</code> and <code>prose</code> are styled on the site.</span>
        </div>
        <div class="panel__head" style="margin:0 -16px;border-top:1px solid var(--line)"><h2>Preview</h2></div>
        <div class="editor-preview" data-preview></div>
      </div>
    </div>
  </div>
  <div>
    <div class="panel">
      <div class="panel__head"><h2>Publishing</h2></div>
      <div class="panel__body form-grid">
        <div class="field">
          <label for="status">Status</label>
          <select id="status" name="status">
            <option value="draft" <?= $value('status', 'draft') === 'draft' ? 'selected' : '' ?>>Draft</option>
            <option value="published" <?= $value('status') === 'published' ? 'selected' : '' ?>>Published</option>
          </select>
        </div>
        <label class="check"><input type="checkbox" name="show_in_footer" value="1" <?= $value('show_in_footer') === '1' ? 'checked' : '' ?>> Link in the footer</label>
        <div class="field">
          <label for="sort_order">Sort order</label>
          <input id="sort_order" type="number" name="sort_order" value="<?= e($value('sort_order', '0')) ?>">
        </div>
        <div class="form-actions">
          <button class="btn" type="submit"><?= icon('check') ?> <?= $isEdit ? 'Save page' : 'Create page' ?></button>
        </div>
      </div>
    </div>
    <div class="panel">
      <div class="panel__head"><h2>SEO</h2></div>
      <div class="panel__body form-grid">
        <div class="field">
          <label for="meta_title">Meta title</label>
          <input id="meta_title" type="text" name="meta_title" value="<?= e($value('meta_title')) ?>" maxlength="190">
        </div>
        <div class="field">
          <label for="meta_description">Meta description</label>
          <textarea id="meta_description" name="meta_description" maxlength="320" style="min-height:70px"><?= e($value('meta_description')) ?></textarea>
        </div>
      </div>
    </div>
  </div>
</form>
