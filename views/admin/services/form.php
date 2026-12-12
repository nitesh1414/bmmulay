<?php
$isEdit = !empty($service);
$action = $isEdit ? url('admin/services/' . $service['id'] . '/update') : url('admin/services/store');
$value = static fn (string $key, string $default = ''): string => $isEdit && isset($service[$key]) && $service[$key] !== null ? (string) $service[$key] : $default;
?>
<div class="page-actions">
  <h1><?= $isEdit ? 'Edit service' : 'New service' ?></h1>
  <span class="spacer"></span>
  <a class="btn btn--ghost" href="<?= url('admin/services') ?>"><?= icon('arrow-left') ?> All services</a>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert--error"><?= icon('alert') ?><span>Please correct the highlighted fields.</span></div>
<?php endif; ?>

<form method="post" action="<?= $action ?>" class="two-col">
  <?= csrf_field() ?>
  <div>
    <div class="panel">
      <div class="panel__head"><h2>Service details</h2></div>
      <div class="panel__body form-grid">
        <div class="field <?= isset($errors['title']) ? 'has-error' : '' ?>">
          <label for="title">Title</label>
          <input id="title" type="text" name="title" value="<?= e($value('title')) ?>" required data-slug-source>
          <?php if (isset($errors['title'])): ?><span class="error"><?= e($errors['title']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label for="slug">URL slug</label>
          <input id="slug" type="text" name="slug" value="<?= e($value('slug')) ?>" data-slug-target placeholder="auto">
        </div>
        <div class="field <?= isset($errors['short_desc']) ? 'has-error' : '' ?>">
          <label for="short_desc">Short description</label>
          <textarea id="short_desc" name="short_desc" style="min-height:74px" required maxlength="320"><?= e($value('short_desc')) ?></textarea>
          <?php if (isset($errors['short_desc'])): ?><span class="error"><?= e($errors['short_desc']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label for="description">Full description</label>
          <textarea id="description" name="description" data-editor style="min-height:320px"><?= e($value('description')) ?></textarea>
          <span class="hint">HTML or Markdown shown on the service page.</span>
        </div>
        <div class="panel__head" style="margin:0 -16px;border-top:1px solid var(--line)"><h2>Live preview</h2></div>
        <div class="editor-preview" data-preview></div>
      </div>
    </div>
  </div>

  <div>
    <div class="panel">
      <div class="panel__head"><h2>Settings</h2></div>
      <div class="panel__body form-grid">
        <div class="field">
          <label for="category">Category</label>
          <select id="category" name="category">
            <?php foreach ($categories as $key => $label): ?>
              <option value="<?= e($key) ?>" <?= $value('category', 'income-tax') === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="icon">Icon</label>
          <select id="icon" name="icon">
            <?php foreach ($icons as $key => $label): ?>
              <option value="<?= e($key) ?>" <?= $value('icon', 'document') === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="price_note">Fee guide</label>
          <input id="price_note" type="text" name="price_note" value="<?= e($value('price_note')) ?>" placeholder="Fixed fee from ₹1,500">
        </div>
        <div class="field">
          <label for="bullet_points">Included items</label>
          <input id="bullet_points" type="text" name="bullet_points" value="<?= e($value('bullet_points')) ?>" placeholder="ITR-1 to ITR-7|Capital gains|NRI cases">
          <span class="hint">Separate each point with a pipe ( | ).</span>
        </div>
        <div class="field">
          <label for="sort_order">Sort order</label>
          <input id="sort_order" type="number" name="sort_order" value="<?= e($value('sort_order', '0')) ?>">
        </div>
        <label class="check"><input type="checkbox" name="is_featured" value="1" <?= $value('is_featured') === '1' ? 'checked' : '' ?>> Show on the home page</label>
        <label class="check"><input type="checkbox" name="is_active" value="1" <?= $value('is_active', '1') === '1' ? 'checked' : '' ?>> Live on the website</label>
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
        <div class="form-actions">
          <button class="btn" type="submit"><?= icon('check') ?> <?= $isEdit ? 'Save changes' : 'Create service' ?></button>
        </div>
      </div>
    </div>
  </div>
</form>
