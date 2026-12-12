<div class="page-actions">
  <h1>Enquiry from <?= e($enquiry['name']) ?></h1>
  <span class="spacer"></span>
  <a class="btn btn--ghost" href="<?= url('admin/enquiries') ?>"><?= icon('arrow-left') ?> Inbox</a>
  <a class="btn" href="mailto:<?= e($enquiry['email']) ?>?subject=<?= rawurlencode('Re: ' . $enquiry['subject']) ?>"><?= icon('mail') ?> Reply by email</a>
</div>

<div class="two-col">
  <div class="panel">
    <div class="panel__head">
      <h2><?= e($enquiry['subject']) ?></h2>
      <span class="spacer"></span>
      <span class="pill pill--<?= e($enquiry['status']) ?>"><?= e(\App\Models\Enquiry::STATUSES[$enquiry['status']] ?? $enquiry['status']) ?></span>
    </div>
    <div class="panel__body">
      <div style="white-space:pre-wrap;line-height:1.7"><?= e($enquiry['message']) ?></div>
      <hr style="border:0;border-top:1px solid var(--line);margin:1.2rem 0">
      <dl class="small muted" style="display:grid;grid-template-columns:auto 1fr;gap:.4rem .9rem;margin:0">
        <dt>Name</dt><dd style="margin:0;color:var(--navy)"><?= e($enquiry['name']) ?></dd>
        <dt>Email</dt><dd style="margin:0"><a href="mailto:<?= e($enquiry['email']) ?>"><?= e($enquiry['email']) ?></a></dd>
        <dt>Phone</dt><dd style="margin:0"><a href="tel:<?= e($enquiry['phone']) ?>"><?= e($enquiry['phone']) ?></a></dd>
        <dt>Service</dt><dd style="margin:0"><?= e($enquiry['service'] ?: 'Not specified') ?></dd>
        <dt>Received</dt><dd style="margin:0"><?= e(format_date($enquiry['created_at'], 'd M Y, H:i')) ?></dd>
        <dt>Channel</dt><dd style="margin:0"><?= e(str_limit((string) $enquiry['user_agent'], 70)) ?></dd>
        <dt>IP</dt><dd style="margin:0"><?= e($enquiry['ip']) ?></dd>
      </dl>
    </div>
  </div>

  <div class="panel">
    <div class="panel__head"><h2>Workflow</h2></div>
    <div class="panel__body form-grid">
      <form method="post" action="<?= url('admin/enquiries/' . $enquiry['id'] . '/update') ?>" class="form-grid">
        <?= csrf_field() ?>
        <div class="field">
          <label for="status">Status</label>
          <select id="status" name="status">
            <?php foreach ($statuses as $key => $label): ?>
              <option value="<?= $key ?>" <?= $enquiry['status'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label for="admin_note">Internal note</label>
          <textarea id="admin_note" name="admin_note" style="min-height:120px" placeholder="Who is handling it, what was agreed, next follow-up date…"><?= e($enquiry['admin_note'] ?? '') ?></textarea>
        </div>
        <div class="form-actions">
          <button class="btn" type="submit"><?= icon('check') ?> Save</button>
        </div>
      </form>
      <form method="post" action="<?= url('admin/enquiries/' . $enquiry['id'] . '/delete') ?>">
        <?= csrf_field() ?>
        <button class="btn btn--danger btn--block" type="submit" data-confirm="Delete this enquiry permanently?"><?= icon('trash') ?> Delete enquiry</button>
      </form>
    </div>
  </div>
</div>
