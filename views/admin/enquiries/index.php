<div class="page-actions">
  <h1>Enquiries</h1>
  <span class="spacer"></span>
  <span class="small muted"><?= (int) $result['total'] ?> total</span>
</div>

<div class="tabs">
  <a href="<?= url('admin/enquiries') ?>" class="<?= empty($status) ? 'is-active' : '' ?>">All</a>
  <?php foreach ($statuses as $key => $label): ?>
    <a href="<?= url('admin/enquiries?status=' . $key) ?>" class="<?= $status === $key ? 'is-active' : '' ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
</div>

<div class="panel">
  <div class="panel__body panel__body--flush">
    <?php if (!$result['items']): ?>
      <div class="empty"><?= icon('inbox') ?><p>Nothing here. New website enquiries land in this inbox.</p></div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data">
          <thead><tr><th>From</th><th>Subject</th><th>Service</th><th>Received</th><th>Status</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($result['items'] as $enquiry): ?>
              <tr>
                <td>
                  <strong><?= e($enquiry['name']) ?></strong>
                  <div class="small muted"><?= e($enquiry['email']) ?><br><?= e($enquiry['phone']) ?></div>
                </td>
                <td class="small"><?= e(str_limit($enquiry['subject'], 52)) ?></td>
                <td class="small"><?= e($enquiry['service'] ?: '—') ?></td>
                <td class="small muted"><?= e(format_date($enquiry['created_at'], 'd M Y, H:i')) ?></td>
                <td><span class="pill pill--<?= e($enquiry['status']) ?>"><?= e($statuses[$enquiry['status']] ?? $enquiry['status']) ?></span></td>
                <td class="actions"><a class="btn btn--ghost btn--sm" href="<?= url('admin/enquiries/' . $enquiry['id']) ?>">Open</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php require BMM_ROOT . '/views/partials/admin_pagination.php'; ?>
    <?php endif; ?>
  </div>
</div>
