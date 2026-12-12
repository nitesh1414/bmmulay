<div class="page-actions">
  <h1>Pages</h1>
  <span class="spacer"></span>
  <a class="btn" href="<?= url('admin/pages/create') ?>"><?= icon('plus') ?> New page</a>
</div>
<div class="panel">
  <div class="panel__body panel__body--flush">
    <div class="table-wrap">
      <table class="data">
        <thead><tr><th>Page</th><th>Status</th><th>In footer</th><th>Updated</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($pages as $page): ?>
            <tr>
              <td>
                <div class="title-cell"><div>
                  <strong><?= e($page['title']) ?></strong>
                  <span>/p/<?= e($page['slug']) ?></span>
                </div></div>
              </td>
              <td><span class="pill pill--<?= e($page['status']) ?>"><?= e($page['status']) ?></span></td>
              <td><?= (int) $page['show_in_footer'] ? '<span class="pill pill--on">Yes</span>' : '<span class="pill">No</span>' ?></td>
              <td class="small muted"><?= e(format_date($page['updated_at'], 'd M Y')) ?></td>
              <td class="actions">
                <?php if ($page['status'] === 'published'): ?>
                  <a class="btn btn--ghost btn--sm" href="<?= url('p/' . $page['slug']) ?>" target="_blank" rel="noopener">View</a>
                <?php endif; ?>
                <a class="btn btn--ghost btn--sm" href="<?= url('admin/pages/' . $page['id'] . '/edit') ?>">Edit</a>
                <form method="post" action="<?= url('admin/pages/' . $page['id'] . '/delete') ?>" style="display:inline">
                  <?= csrf_field() ?>
                  <button class="btn btn--danger btn--sm" type="submit" data-confirm="Delete this page?">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
