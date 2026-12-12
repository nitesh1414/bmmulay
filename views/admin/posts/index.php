<?php $counts = $counts ?? []; ?>
<div class="page-actions">
  <h1>Blog posts</h1>
  <span class="spacer"></span>
  <a class="btn" href="<?= url('admin/posts/create') ?>"><?= icon('plus') ?> New post</a>
</div>

<div class="tabs">
  <a href="<?= url('admin/posts') ?>" class="<?= empty($activeStatus) ? 'is-active' : '' ?>">All (<?= (int) ($counts['all'] ?? 0) ?>)</a>
  <a href="<?= url('admin/posts?status=published') ?>" class="<?= $activeStatus === 'published' ? 'is-active' : '' ?>">Published (<?= (int) ($counts['published'] ?? 0) ?>)</a>
  <a href="<?= url('admin/posts?status=draft') ?>" class="<?= $activeStatus === 'draft' ? 'is-active' : '' ?>">Drafts (<?= (int) ($counts['draft'] ?? 0) ?>)</a>
  <a href="<?= url('admin/posts?status=scheduled') ?>" class="<?= $activeStatus === 'scheduled' ? 'is-active' : '' ?>">Scheduled (<?= (int) ($counts['scheduled'] ?? 0) ?>)</a>
</div>

<div class="panel">
  <div class="panel__head">
    <form class="flex" method="get" action="<?= url('admin/posts') ?>" style="gap:.45rem">
      <?php if ($activeStatus): ?><input type="hidden" name="status" value="<?= e($activeStatus) ?>"><?php endif; ?>
      <input type="search" name="q" value="<?= e($search ?? '') ?>" placeholder="Search title or slug"
             style="border:1px solid var(--line);border-radius:8px;padding:.4rem .6rem;font-size:.82rem;min-width:200px">
      <button class="btn btn--ghost btn--sm" type="submit"><?= icon('search') ?> Search</button>
    </form>
    <span class="spacer"></span>
    <span class="small muted"><?= (int) $result['total'] ?> total</span>
  </div>
  <div class="panel__body panel__body--flush">
    <?php if (!$result['items']): ?>
      <div class="empty">
        <?= icon('pen') ?>
        <h3>No posts match this view</h3>
        <p class="small">Write a note about a deadline change, a notice type, or a deduction people forget.</p>
        <a class="btn" href="<?= url('admin/posts/create') ?>">Create the first post</a>
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data">
          <thead>
            <tr><th>Post</th><th>Category</th><th>Status</th><th>Published</th><th>Views</th><th></th></tr>
          </thead>
          <tbody>
            <?php foreach ($result['items'] as $post): ?>
              <tr>
                <td>
                  <div class="title-cell">
                    <img class="thumb" src="<?= e(\App\Core\Upload::url($post['cover_image'], 'img/blog/placeholder.webp')) ?>" alt="" loading="lazy">
                    <div>
                      <strong><?= e(str_limit($post['title'], 66)) ?></strong>
                      <span>/blog/<?= e($post['slug']) ?><?= (int) $post['is_featured'] ? ' · featured' : '' ?></span>
                    </div>
                  </div>
                </td>
                <td class="small"><?= e($post['category_name'] ?? '—') ?></td>
                <td><span class="pill pill--<?= e($post['status']) ?>"><?= e($post['status']) ?></span></td>
                <td class="small muted"><?= e(format_date($post['published_at'], 'd M Y')) ?: '—' ?></td>
                <td class="small"><?= number_format((int) $post['views']) ?></td>
                <td class="actions">
                  <?php if ($post['status'] === 'published'): ?>
                    <a class="btn btn--ghost btn--sm" href="<?= url('blog/' . $post['slug']) ?>" target="_blank" rel="noopener">View</a>
                  <?php endif; ?>
                  <a class="btn btn--ghost btn--sm" href="<?= url('admin/posts/' . $post['id'] . '/edit') ?>">Edit</a>
                  <form method="post" action="<?= url('admin/posts/' . $post['id'] . '/delete') ?>" style="display:inline">
                    <?= csrf_field() ?>
                    <button class="btn btn--danger btn--sm" type="submit" data-confirm="Delete this post permanently?">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php require BMM_ROOT . '/views/partials/admin_pagination.php'; ?>
    <?php endif; ?>
  </div>
</div>
