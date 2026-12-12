<div class="page-actions">
  <h1>Services</h1>
  <span class="spacer"></span>
  <a class="btn" href="<?= url('admin/services/create') ?>"><?= icon('plus') ?> New service</a>
</div>

<div class="panel">
  <div class="panel__body panel__body--flush">
    <div class="table-wrap">
      <table class="data">
        <thead><tr><th>Service</th><th>Category</th><th>Fee guide</th><th>Featured</th><th>Status</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($services as $service): ?>
            <tr>
              <td>
                <div class="title-cell">
                  <span class="stat__icon" style="width:34px;height:34px"><?= icon($service['icon']) ?></span>
                  <div>
                    <strong><?= e($service['title']) ?></strong>
                    <span>/services/<?= e($service['slug']) ?></span>
                  </div>
                </div>
              </td>
              <td class="small"><?= e($categories[$service['category']] ?? $service['category']) ?></td>
              <td class="small muted"><?= e($service['price_note'] ?? '—') ?></td>
              <td><?= (int) $service['is_featured'] ? '<span class="pill pill--on">Yes</span>' : '<span class="pill">No</span>' ?></td>
              <td><span class="pill pill--<?= (int) $service['is_active'] ? 'on' : 'off' ?>"><?= (int) $service['is_active'] ? 'Live' : 'Hidden' ?></span></td>
              <td class="actions">
                <a class="btn btn--ghost btn--sm" href="<?= url('services/' . $service['slug']) ?>" target="_blank" rel="noopener">View</a>
                <a class="btn btn--ghost btn--sm" href="<?= url('admin/services/' . $service['id'] . '/edit') ?>">Edit</a>
                <form method="post" action="<?= url('admin/services/' . $service['id'] . '/delete') ?>" style="display:inline">
                  <?= csrf_field() ?>
                  <button class="btn btn--danger btn--sm" type="submit" data-confirm="Delete this service?">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
