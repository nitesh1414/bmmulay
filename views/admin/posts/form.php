<?php
$isEdit = !empty($post);
$action = $isEdit ? url('admin/posts/' . $post['id'] . '/update') : url('admin/posts/store');
$value = static function (string $key, string $default = '') use ($post, $isEdit): string {
    if ($isEdit && array_key_exists($key, $post) && $post[$key] !== null) {
        return (string) $post[$key];
    }
    return $default;
};
$publishedValue = $isEdit && $post['published_at'] ? date('Y-m-d\TH:i', strtotime((string) $post['published_at'])) : '';
$coverPath = $isEdit ? $post['cover_image'] : '';
$tagString = $tagString ?? '';
?>
<div class="page-actions">
  <h1><?= $isEdit ? 'Edit post' : 'New post' ?></h1>
  <span class="spacer"></span>
  <a class="btn btn--ghost" href="<?= url('admin/posts') ?>"><?= icon('arrow-left') ?> All posts</a>
  <?php if ($isEdit && $post['status'] === 'published'): ?>
    <a class="btn btn--ghost" href="<?= url('blog/' . $post['slug']) ?>" target="_blank" rel="noopener"><?= icon('external') ?> View live</a>
  <?php endif; ?>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert--error"><?= icon('alert') ?><span>Please correct the highlighted fields.</span></div>
<?php endif; ?>

<form data-autosave-draft="post-editor" data-guard-unsaved method="post" action="<?= $action ?>" enctype="multipart/form-data" class="two-col">
  <?= csrf_field() ?>

  <div>
    <div class="panel">
      <div class="panel__head"><h2>Content</h2></div>
      <div class="panel__body form-grid">
        <div class="field <?= isset($errors['title']) ? 'has-error' : '' ?>">
          <label for="title">Title</label>
          <input id="title" type="text" name="title" value="<?= e($value('title')) ?>" required data-slug-source>
          <?php if (isset($errors['title'])): ?><span class="error"><?= e($errors['title']) ?></span><?php endif; ?>
        </div>

        <div class="field">
          <label for="slug">URL slug</label>
          <input id="slug" type="text" name="slug" value="<?= e($value('slug')) ?>" data-slug-target placeholder="auto-generated from the title">
          <span class="hint">Preview: /blog/<span style="color:var(--navy)"><?= e($value('slug') ?: 'your-post') ?></span></span>
        </div>

        <div class="field <?= isset($errors['excerpt']) ? 'has-error' : '' ?>">
          <label for="excerpt">Excerpt</label>
          <textarea id="excerpt" name="excerpt" style="min-height:76px" required placeholder="One or two sentences shown on cards and in search results."><?= e($value('excerpt')) ?></textarea>
          <?php if (isset($errors['excerpt'])): ?><span class="error"><?= e($errors['excerpt']) ?></span><?php endif; ?>
        </div>

        <div class="field <?= isset($errors['content']) ? 'has-error' : '' ?>">
          <label for="content">Body</label>
          <div class="editor-toolbar">
            <button type="button" data-md data-before="&lt;h2&gt;" data-after="&lt;/h2&gt;" data-placeholder="Heading">H2</button>
            <button type="button" data-md data-before="&lt;h3&gt;" data-after="&lt;/h3&gt;" data-placeholder="Sub-heading">H3</button>
            <span class="sep"></span>
            <button type="button" data-md data-before="&lt;p&gt;" data-after="&lt;/p&gt;" data-placeholder="Paragraph text">P</button>
            <button type="button" data-md data-before="&lt;strong&gt;" data-after="&lt;/strong&gt;" data-placeholder="bold">B</button>
            <button type="button" data-md data-before="&lt;em&gt;" data-after="&lt;/em&gt;" data-placeholder="italic">I</button>
            <button type="button" data-md data-before="&lt;a href=&quot;&quot;&gt;" data-after="&lt;/a&gt;" data-placeholder="link text">Link</button>
            <span class="sep"></span>
            <button type="button" data-md data-before="&lt;ul&gt;&lt;li&gt;" data-after="&lt;/li&gt;&lt;/ul&gt;" data-placeholder="List item">UL</button>
            <button type="button" data-md data-before="&lt;ol&gt;&lt;li&gt;" data-after="&lt;/li&gt;&lt;/ol&gt;" data-placeholder="Item">OL</button>
            <button type="button" data-md data-before="&lt;blockquote&gt;&lt;p&gt;" data-after="&lt;/p&gt;&lt;/blockquote&gt;" data-placeholder="Quoted text">Quote</button>
            <button type="button" data-md data-before="&lt;table&gt;&lt;thead&gt;&lt;tr&gt;&lt;th&gt;" data-after="&lt;/th&gt;&lt;/tr&gt;&lt;/thead&gt;&lt;/table&gt;" data-placeholder="Heading">Table</button>
            <span class="sep"></span>
            <button type="button" data-md data-before="&lt;img src=&quot;{{asset:img/blog/itr-1200.webp}}&quot; alt=&quot;" data-after="&quot;&gt;" data-placeholder="alt text">Image</button>
            <button type="button" data-md data-before="&lt;hr&gt;" data-after="" data-placeholder="">Rule</button>
          </div>
          <textarea id="content" name="content" required data-editor spellcheck="true"><?= e($value('content')) ?></textarea>
          <span class="hint">HTML or Markdown. Use <code>{{asset:img/...</code> and <code>{{url:contact}}</code> placeholders for internal links.</span>
          <?php if (isset($errors['content'])): ?><span class="error"><?= e($errors['content']) ?></span><?php endif; ?>
        </div>
      </div>
    </div>

    <div class="panel">
      <div class="panel__head"><h2>Live preview</h2><span class="spacer"></span><span class="small muted">Plain HTML rendering</span></div>
      <div class="panel__body">
        <div class="editor-preview" data-preview></div>
      </div>
    </div>

    <div class="panel">
      <div class="panel__head"><h2>SEO</h2></div>
      <div class="panel__body form-grid form-grid--2">
        <div class="field">
          <label for="meta_title">Meta title</label>
          <input id="meta_title" type="text" name="meta_title" value="<?= e($value('meta_title')) ?>" maxlength="190">
          <span class="hint">Defaults to the post title.</span>
        </div>
        <div class="field">
          <label for="meta_description">Meta description</label>
          <input id="meta_description" type="text" name="meta_description" value="<?= e($value('meta_description')) ?>" maxlength="320">
          <span class="hint">Aim for 150–160 characters.</span>
        </div>
      </div>
    </div>
  </div>

  <div>
    <div class="panel">
      <div class="panel__head"><h2>Publish</h2></div>
      <div class="panel__body form-grid">
        <div class="field">
          <label for="status">Status</label>
          <select id="status" name="status">
            <?php foreach (\App\Models\Post::STATUSES as $status): ?>
              <option value="<?= e($status) ?>" <?= $value('status', 'draft') === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="published_at">Publish date &amp; time</label>
          <input id="published_at" type="datetime-local" name="published_at" value="<?= e($publishedValue) ?>">
          <span class="hint">Leave empty to publish now. Future dates with “Scheduled” hide the post until then.</span>
        </div>
        <div class="field">
          <label for="category_id">Category</label>
          <select id="category_id" name="category_id">
            <option value="">Uncategorised</option>
            <?php foreach ($categories as $category): ?>
              <option value="<?= (int) $category['id'] ?>" <?= (int) $value('category_id') === (int) $category['id'] ? 'selected' : '' ?>>
                <?= e($category['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="tags">Tags</label>
          <input id="tags" type="text" name="tags" value="<?= e($tagString) ?>" placeholder="ITR, Salaried, Checklist">
          <span class="hint">Comma separated.</span>
        </div>
        <label class="check"><input type="checkbox" name="is_featured" value="1" <?= $value('is_featured') === '1' ? 'checked' : '' ?>> Feature on the blog page</label>
        <div class="form-actions">
          <button class="btn" type="submit"><?= icon('check') ?> <?= $isEdit ? 'Save changes' : 'Create post' ?></button>
          <?php if ($isEdit): ?>
            <button class="btn btn--danger btn--sm" type="button"
                    onclick="if(confirm('Delete this post permanently?')){document.getElementById('delete-post').submit();}">
              <?= icon('trash') ?> Delete
            </button>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="panel">
      <div class="panel__head"><h2>Cover image</h2></div>
      <div class="panel__body form-grid">
        <div class="cover-preview" data-cover-preview></div>
        <div class="field">
          <label for="cover_file">Upload a new cover</label>
          <input id="cover_file" type="file" name="cover_file" accept="image/png,image/jpeg,image/webp">
          <span class="hint">JPG, PNG or WebP up to <?= round((int) config('app.upload_max_bytes', 4194304) / 1048576, 1) ?> MB. Images are re-encoded and capped at 2000px.</span>
        </div>
        <div class="field">
          <label for="cover_image">…or a path from the media library</label>
          <input id="cover_image" type="text" name="cover_image" value="<?= e($coverPath) ?>" placeholder="2026/01/photo.webp" data-cover-input>
          <span class="hint">Browse <a href="<?= url('admin/media') ?>" target="_blank">media library</a>.</span>
        </div>
        <div class="field">
          <label for="cover_alt">Image alt text</label>
          <input id="cover_alt" type="text" name="cover_alt" value="<?= e($value('cover_alt')) ?>" placeholder="Describe the image for screen readers">
        </div>
      </div>
    </div>

    <?php if ($isEdit): ?>
      <div class="panel">
        <div class="panel__head"><h2>Details</h2></div>
        <div class="panel__body small muted">
          <div class="flex" style="justify-content:space-between"><span>Created</span><span><?= e(format_date($post['created_at'], 'd M Y, H:i')) ?></span></div>
          <div class="flex" style="justify-content:space-between;margin-top:.4rem"><span>Last updated</span><span><?= e(format_date($post['updated_at'], 'd M Y, H:i')) ?></span></div>
          <div class="flex" style="justify-content:space-between;margin-top:.4rem"><span>Views</span><span><?= number_format((int) $post['views']) ?></span></div>
          <div class="flex" style="justify-content:space-between;margin-top:.4rem"><span>Read time</span><span><?= (int) $post['read_minutes'] ?> min</span></div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</form>

<?php if ($isEdit): ?>
  <form id="delete-post" method="post" action="<?= url('admin/posts/' . $post['id'] . '/delete') ?>" style="display:none">
    <?= csrf_field() ?>
  </form>
<?php endif; ?>
