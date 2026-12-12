<div class="page-actions">
  <?php
    $firstName = strtok((string) ($user['name'] ?? 'administrator'), ' ');
    if (strlen((string) $firstName) <= 2 && !empty($user['email'])) {
        $firstName = ucfirst(strtok((string) $user['email'], '@'));
    }
  ?>
  <h1>Good to see you, <?= e((string) $firstName) ?>.</h1>
  <span class="spacer"></span>
  <a class="btn btn--ghost" href="<?= url('admin/media') ?>"><?= icon('upload') ?> Upload media</a>
  <a class="btn" href="<?= url('admin/posts/create') ?>"><?= icon('plus') ?> New post</a>
</div>

<div class="stat-grid">
  <div class="stat">
    <span class="stat__icon"><?= icon('pen') ?></span>
    <div><strong><?= (int) $stats['posts']['published'] ?></strong><span>Published posts</span></div>
  </div>
  <div class="stat">
    <span class="stat__icon"><?= icon('inbox') ?></span>
    <div><strong><?= (int) $stats['new_enquiries'] ?></strong><span>New enquiries</span></div>
  </div>
  <div class="stat">
    <span class="stat__icon"><?= icon('briefcase') ?></span>
    <div><strong><?= (int) $stats['services'] ?></strong><span>Active services</span></div>
  </div>
  <div class="stat">
    <span class="stat__icon"><?= icon('eye') ?></span>
    <div><strong><?= number_format((int) $stats['views']) ?></strong><span>Article views</span></div>
  </div>
</div>

<div class="two-col">
  <div>
    <div class="panel">
      <div class="panel__head">
        <h2>Recently edited</h2>
        <span class="spacer"></span>
        <a class="btn btn--ghost btn--sm" href="<?= url('admin/posts') ?>">All posts</a>
      </div>
      <div class="panel__body panel__body--flush">
        <?php if (!$recentPosts): ?>
          <div class="empty"><?= icon('pen') ?><p>No posts yet. Create your first article.</p></div>
        <?php else: ?>
          <div class="table-wrap">
            <table class="data">
              <thead><tr><th>Title</th><th>Status</th><th>Updated</th><th></th></tr></thead>
              <tbody>
                <?php foreach ($recentPosts as $post): ?>
                  <tr>
                    <td>
                      <div class="title-cell"><div>
                        <strong><?= e(str_limit($post['title'], 62)) ?></strong>
                        <span><?= e($post['category_name'] ?? 'Uncategorised') ?></span>
                      </div></div>
                    </td>
                    <td><span class="pill pill--<?= e($post['status']) ?>"><?= e($post['status']) ?></span></td>
                    <td class="small muted"><?= e(format_date($post['updated_at'], 'd M Y')) ?></td>
                    <td class="actions">
                      <a class="btn btn--ghost btn--sm" href="<?= url('admin/posts/' . $post['id'] . '/edit') ?>">Edit</a>
                      <?php if ($post['status'] === 'published'): ?>
                        <a class="btn btn--ghost btn--sm" href="<?= url('blog/' . $post['slug']) ?>" target="_blank" rel="noopener">View</a>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel">
      <div class="panel__head">
        <h2>Latest enquiries</h2>
        <span class="spacer"></span>
        <a class="btn btn--ghost btn--sm" href="<?= url('admin/enquiries') ?>">Open inbox</a>
      </div>
      <div class="panel__body">
        <?php if (!$latestEnquiries): ?>
          <div class="empty"><?= icon('inbox') ?><p>No enquiries yet. The contact form stores them here.</p></div>
        <?php else: ?>
          <ul class="list-plain">
            <?php foreach ($latestEnquiries as $enquiry): ?>
              <li>
                <span class="grow">
                  <strong><?= e($enquiry['name']) ?> — <?= e(str_limit($enquiry['subject'], 46)) ?></strong>
                  <span><?= e($enquiry['service'] ?: 'General') ?> · <?= e(format_date($enquiry['created_at'], 'd M Y, H:i')) ?></span>
                </span>
                <span class="pill pill--<?= e($enquiry['status']) ?>"><?= e(\App\Models\Enquiry::STATUSES[$enquiry['status']] ?? $enquiry['status']) ?></span>
                <a class="btn btn--ghost btn--sm" href="<?= url('admin/enquiries/' . $enquiry['id']) ?>">Read</a>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div>
    <div class="panel">
      <div class="panel__head"><h2>Quick actions</h2></div>
      <div class="panel__body" style="display:grid;gap:.5rem">
        <a class="btn btn--ghost" href="<?= url('admin/posts/create') ?>"><?= icon('plus') ?> Write a post</a>
        <a class="btn btn--ghost" href="<?= url('admin/pages/create') ?>"><?= icon('file-text') ?> Add a page</a>
        <a class="btn btn--ghost" href="<?= url('admin/services/create') ?>"><?= icon('briefcase') ?> Add a service</a>
        <a class="btn btn--ghost" href="<?= url('admin/settings') ?>"><?= icon('settings') ?> Edit site details</a>
      </div>
    </div>

    <div class="panel">
      <div class="panel__head"><h2>Content health</h2></div>
      <div class="panel__body">
        <ul class="list-plain">
          <li><span class="grow"><strong><?= (int) $stats['posts']['draft'] ?> drafts</strong><span>Waiting to be published</span></span></li>
          <li><span class="grow"><strong><?= (int) $stats['pages'] ?> pages</strong><span><?= (int) $stats['published_pages'] ?> published</span></span></li>
          <li><span class="grow"><strong><?= (int) $stats['enquiries'] ?> enquiries</strong><span>All time</span></span></li>
        </ul>
      </div>
    </div>

    <div class="panel">
      <div class="panel__head"><h2>Publishing activity</h2></div>
      <div class="panel__body">
        <?php if (!$activity): ?>
          <p class="small muted">No posts published in the last six months.</p>
        <?php else: ?>
          <ul class="list-plain">
            <?php foreach ($activity as $row): ?>
              <li><span class="grow"><strong><?= e($row['label']) ?></strong></span><span class="pill"><?= (int) $row['total'] ?></span></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
