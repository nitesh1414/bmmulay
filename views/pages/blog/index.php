<?php
$activeCat = $activeCategory['slug'] ?? null;
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb" style="padding-top:0">
      <a href="<?= url('') ?>">Home</a><span class="sep">/</span><span>Insights</span>
      <?php if ($activeCategory): ?><span class="sep">/</span><span><?= e($activeCategory['name']) ?></span><?php endif; ?>
    </nav>
    <p class="eyebrow" style="margin-top:.8rem">Insights &amp; updates</p>
    <h1 style="max-width:24ch"><?= e($title) ?></h1>
    <p class="lead">Practical notes on income tax, GST, audits and notices — written by the team that files them.</p>
  </div>
</section>

<section class="section--tight">
  <div class="container">
    <div class="blog-toolbar">
      <div class="chips">
        <a class="chip-link <?= $activeCat === null ? 'is-active' : '' ?>" href="<?= url('blog') ?>">All</a>
        <?php foreach ($categories as $category): ?>
          <a class="chip-link <?= $activeCat === $category['slug'] ? 'is-active' : '' ?>"
             href="<?= url('blog?category=' . urlencode($category['slug'])) ?>">
            <?= e($category['name']) ?><?= $category['post_count'] ? ' (' . (int) $category['post_count'] . ')' : '' ?>
          </a>
        <?php endforeach; ?>
      </div>
      <form class="search-form" method="get" action="<?= url('blog') ?>" role="search">
        <?php if ($activeCat): ?><input type="hidden" name="category" value="<?= e($activeCat) ?>"><?php endif; ?>
        <label class="sr-only" for="blog-search">Search articles</label>
        <input id="blog-search" type="search" name="q" value="<?= e($activeSearch ?? '') ?>" placeholder="Search articles…">
        <button type="submit" aria-label="Search"><?= icon('search') ?></button>
      </form>
    </div>

    <?php if ($activeSearch): ?>
      <p class="small muted">Showing results for “<strong><?= e($activeSearch) ?></strong>” — <?= (int) $pagination['total'] ?> found.
        <a href="<?= url('blog') ?>">Clear</a></p>
    <?php endif; ?>

    <?php if (!empty($featured)): ?>
      <?php $lead = $featured[0]; ?>
      <article class="featured-post" data-reveal>
        <div class="featured-post__media">
          <img src="<?= e(\App\Core\Upload::url($lead['cover_image'], 'img/blog/placeholder.webp')) ?>"
               alt="<?= e($lead['cover_alt'] ?: $lead['title']) ?>" width="1200" height="675">
        </div>
        <div class="featured-post__body">
          <p class="eyebrow">Featured · <?= e($lead['category_name'] ?? 'Insights') ?></p>
          <a class="post-link" href="<?= url('blog/' . $lead['slug']) ?>"><h2><?= e($lead['title']) ?></h2></a>
          <p><?= e(str_limit($lead['excerpt'], 190)) ?></p>
          <div class="btn-row" style="margin-top:.4rem">
            <a class="btn btn--gold" href="<?= url('blog/' . $lead['slug']) ?>">Read the article <?= icon('arrow-right') ?></a>
          </div>
          <span class="small" style="color:rgba(255,255,255,.5)"><?= e(format_date($lead['published_at'], 'j F Y')) ?> · <?= (int) $lead['read_minutes'] ?> min read</span>
        </div>
      </article>
    <?php endif; ?>

    <?php if (!$posts): ?>
      <div class="form-card center" style="padding:3rem 1.5rem">
        <h2 style="font-size:1.3rem">Nothing here yet</h2>
        <p class="muted">No articles match that filter. Try a different category, or read everything.</p>
        <a class="btn" href="<?= url('blog') ?>">View all articles</a>
      </div>
    <?php else: ?>
      <div class="post-grid post-grid--2">
        <?php $leadId = !empty($featured) ? (int) $featured[0]['id'] : 0; ?>
        <?php foreach ($posts as $index => $post): ?>
          <?php if ((int) $post['id'] === $leadId) { continue; } // already shown as the featured story ?>
          <a class="post-card" href="<?= url('blog/' . $post['slug']) ?>" data-reveal data-reveal-delay="<?= ($index % 3) * 60 ?>">
            <div class="post-card__media">
              <img src="<?= e(\App\Core\Upload::url($post['cover_image'], 'img/blog/placeholder.webp')) ?>"
                   alt="<?= e($post['cover_alt'] ?: $post['title']) ?>" loading="lazy" width="640" height="360">
              <?php if ($post['category_name']): ?>
                <span class="post-card__tag"><?= e($post['category_name']) ?></span>
              <?php endif; ?>
            </div>
            <div class="post-card__body">
              <h3><?= e($post['title']) ?></h3>
              <p><?= e(str_limit($post['excerpt'], 140)) ?></p>
              <span class="post-card__meta">
                <?= e(format_date($post['published_at'], 'j M Y')) ?>
                <span class="dot"></span>
                <?= (int) $post['read_minutes'] ?> min read
              </span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>

      <?php require BMM_ROOT . '/views/partials/pagination.php'; ?>
    <?php endif; ?>
  </div>
</section>
