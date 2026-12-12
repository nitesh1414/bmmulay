<?php
$querystring = $_GET;
unset($querystring['page']);
if (($pagination['pages'] ?? 1) > 1):
    $current = (int) $pagination['page'];
    $pages = (int) $pagination['pages'];
    $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $make = static function (int $page) use ($querystring, $path): string {
        $querystring['page'] = $page;
        return url($path . '?' . http_build_query($querystring));
    };
?>
<nav class="pagination" aria-label="Pagination">
  <a class="<?= $current <= 1 ? 'is-disabled' : '' ?>" href="<?= e($make(max(1, $current - 1))) ?>"><?= icon('arrow-left') ?></a>
  <?php for ($i = max(1, $current - 2); $i <= min($pages, $current + 2); $i++): ?>
    <?php if ($i === $current): ?>
      <span class="is-current"><?= $i ?></span>
    <?php else: ?>
      <a href="<?= e($make($i)) ?>"><?= $i ?></a>
    <?php endif; ?>
  <?php endfor; ?>
  <a class="<?= $current >= $pages ? 'is-disabled' : '' ?>" href="<?= e($make(min($pages, $current + 1))) ?>"><?= icon('arrow-right') ?></a>
</nav>
<?php endif; ?>
