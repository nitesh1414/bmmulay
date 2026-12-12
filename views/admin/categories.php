<div class="page-actions">
  <h1>Categories</h1>
</div>

<form method="post" action="<?= url('admin/categories/store') ?>" class="panel">
  <?= csrf_field() ?>
  <div class="panel__head"><h2>Add a category</h2></div>
  <div class="panel__body form-grid form-grid--2">
    <div class="field"><label for="name">Name</label><input id="name" type="text" name="name" required placeholder="Income Tax"></div>
    <div class="field"><label for="slug">Slug</label><input id="slug" type="text" name="slug" placeholder="income-tax"></div>
    <div class="field"><label for="description">Description</label><input id="description" type="text" name="description" placeholder="Short line shown on the blog page"></div>
    <div class="field"><label for="color">Accent colour</label><input id="color" type="text" name="color" value="#12504E"></div>
    <div class="form-actions"><button class="btn" type="submit"><?= icon('plus') ?> Add category</button></div>
  </div>
</form>

<div class="panel">
  <div class="panel__head"><h2><?= count($categories) ?> categories</h2></div>
  <div class="panel__body panel__body--flush">
    <div class="table-wrap">
      <table class="data">
        <thead><tr><th>Name</th><th>Slug</th><th>Posts</th><th>Colour</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($categories as $category): ?>
            <tr>
              <td>
                <strong><?= e($category['name']) ?></strong>
                <?php if ($category['description']): ?><div class="small muted"><?= e($category['description']) ?></div><?php endif; ?>
              </td>
              <td class="small mono"><?= e($category['slug']) ?></td>
              <td><?= (int) $category['post_count'] ?></td>
              <td><span style="display:inline-block;width:14px;height:14px;border-radius:4px;background:<?= e($category['color']) ?>;vertical-align:-2px"></span></td>
              <td class="actions">
                <form method="post" action="<?= url('admin/categories/' . $category['id'] . '/delete') ?>" style="display:inline">
                  <?= csrf_field() ?>
                  <button class="btn btn--danger btn--sm" type="submit" data-confirm="Delete this category? Posts will become uncategorised.">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
