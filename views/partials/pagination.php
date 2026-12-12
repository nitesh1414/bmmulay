<?php
/**
 * Pagination links. Expects $pagination = ['page'=>int, 'pages'=>int, ...].
 * Preserves existing query parameters (category, q, status …).
 */
$current = (int) ($pagination['page'] ?? 1);
$pages = (int) ($pagination['pages'] ?? 1);
$query = $_GET;
unset($query['page']);

$link = static function (int $page) use ($query): string {
    $query['page'] = $page;
    $qs = http_build_query($query);
    $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    return url($path . ($qs !== '' ? '?' . $qs : ''));
};

if ($pages <= 1) {
    return;
}

$window = 2;
$start = max(1, $current - $window);
$end = min($pages, $current + $window);
?>
<nav class="pagination" aria-label="Pagination">
  <a class="<?= $current <= 1 ? 'is-disabled' : '' ?>" href="<?= e($link(max(1, $current - 1))) ?>" aria-label="Previous page"><?= icon('arrow-left') ?></a>

  <?php if ($start > 1): ?>
    <a href="<?= e($link(1)) ?>">1</a>
    <?php if ($start > 2): ?><span class="is-disabled">…</span><?php endif; ?>
  <?php endif; ?>

  <?php for ($page = $start; $page <= $end; $page++): ?>
    <?php if ($page === $current): ?>
      <span class="is-current" aria-current="page"><?= $page ?></span>
    <?php else: ?>
      <a href="<?= e($link($page)) ?>"><?= $page ?></a>
    <?php endif; ?>
  <?php endfor; ?>

  <?php if ($end < $pages): ?>
    <?php if ($end < $pages - 1): ?><span class="is-disabled">…</span><?php endif; ?>
    <a href="<?= e($link($pages)) ?>"><?= $pages ?></a>
  <?php endif; ?>

  <a class="<?= $current >= $pages ? 'is-disabled' : '' ?>" href="<?= e($link(min($pages, $current + 1))) ?>" aria-label="Next page"><?= icon('arrow-right') ?></a>
</nav>
