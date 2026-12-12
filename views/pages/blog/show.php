<?php
$cover = \App\Core\Upload::url($post['cover_image'], 'img/blog/placeholder.webp');
$whatsapp = preg_replace('/[^0-9]/', '', (string) setting('whatsapp', ''));
?>
<article>
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= url('') ?>">Home</a><span class="sep">/</span>
      <a href="<?= url('blog') ?>">Insights</a><span class="sep">/</span>
      <?php if ($post['category_slug']): ?>
        <a href="<?= url('blog?category=' . urlencode($post['category_slug'])) ?>"><?= e($post['category_name']) ?></a><span class="sep">/</span>
      <?php endif; ?>
      <span><?= e(str_limit($post['title'], 42)) ?></span>
    </nav>

    <header class="article-header">
      <?php if ($post['category_name']): ?>
        <p class="eyebrow"><?= e($post['category_name']) ?></p>
      <?php endif; ?>
      <h1><?= e($post['title']) ?></h1>
      <p class="lead" style="max-width:70ch"><?= e($post['excerpt']) ?></p>
      <div class="article-meta" style="margin-top:1rem">
        <span class="avatar" style="width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:linear-gradient(150deg,var(--teal-500),var(--navy-700));color:#fff;font-size:.72rem;font-weight:800"><?= e(initials($post['author_name'] ?? 'BM')) ?></span>
        <span><strong style="color:var(--navy-800)"><?= e($post['author_name'] ?? 'B M Mulay & Co.') ?></strong></span>
        <span class="dot" aria-hidden="true">·</span>
        <time datetime="<?= date('Y-m-d', strtotime((string) $post['published_at'])) ?>"><?= e(format_date($post['published_at'], 'j F Y')) ?></time>
        <span aria-hidden="true">·</span>
        <span><?= (int) $post['read_minutes'] ?> min read</span>
        <button class="btn btn--ghost btn--sm" type="button" data-share style="margin-left:auto"><?= icon('share') ?> Share</button>
      </div>
    </header>

    <figure class="article-hero">
      <img src="<?= e($cover) ?>" alt="<?= e($post['cover_alt'] ?: $post['title']) ?>"
           width="1200" height="600" fetchpriority="high" decoding="async">
    </figure>

    <div class="article-layout">
      <div class="prose">
        <?= $content ?>

        <?php if ($tags): ?>
          <div class="tag-list">
            <?php foreach ($tags as $tag): ?>
              <span><?= icon('tag') ?> <?= e($tag['name']) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="author-box">
          <img src="<?= asset('brand/logo-mark-192.png') ?>" alt="" width="48" height="48">
          <div>
            <strong><?= e(setting('site_name', 'B M Mulay & Co.')) ?></strong>
            <p>Chartered accountants in Nagpur since 1998. This article is general information, not advice on your facts —
              <a href="<?= url('contact') ?>">talk to us</a> before acting on it.</p>
          </div>
        </div>

        <div class="cta-band" style="margin-top:2rem">
          <div>
            <h2 style="font-size:1.45rem">Want this checked against your numbers?</h2>
            <p>Send your documents or book a fifteen-minute call. We will tell you what applies to your case.</p>
          </div>
          <div class="cta-band__actions">
            <a class="btn btn--gold" href="<?= url('contact') ?>"><?= icon('send') ?> Get in touch</a>
          </div>
        </div>
      </div>

      <aside class="article-aside">
        <div class="aside-card">
          <h3>In this article</h3>
          <div id="toc" class="small" style="display:grid;gap:.4rem"></div>
          <noscript><p class="small muted">Enable JavaScript for the table of contents.</p></noscript>
        </div>

        <div class="aside-card aside-card--gold">
          <h3>Deadline check</h3>
          <p>Not sure what is due this quarter? Send us your PAN and we will reply with a calendar for the year.</p>
          <a class="btn btn--light btn--block btn--sm" href="<?= url('contact') ?>">Request a calendar</a>
        </div>

        <div class="aside-card">
          <h3>Talk to the team</h3>
          <div style="display:grid;gap:.55rem">
            <a class="link-arrow" href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string) setting('phone', ''))) ?>"><?= icon('phone') ?> <?= e(setting('phone')) ?></a>
            <a class="link-arrow" href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
            <a class="link-arrow" href="mailto:<?= e(setting('email')) ?>"><?= icon('mail') ?> Email</a>
          </div>
        </div>
      </aside>
    </div>
  </div>
</article>

<?php if ($related): ?>
<section class="section section--cream">
  <div class="container">
    <div class="section-head" style="display:flex;justify-content:space-between;align-items:flex-end;gap:1rem;max-width:none;flex-wrap:wrap">
      <div>
        <p class="eyebrow">Keep reading</p>
        <h2 style="margin:0">Related notes</h2>
      </div>
      <a class="link-arrow" href="<?= url('blog') ?>">All articles <?= icon('arrow-right') ?></a>
    </div>
    <div class="post-grid">
      <?php foreach ($related as $item): ?>
        <a class="post-card" href="<?= url('blog/' . $item['slug']) ?>">
          <div class="post-card__media">
            <img src="<?= e(\App\Core\Upload::url($item['cover_image'], 'img/blog/placeholder.webp')) ?>"
                 alt="<?= e($item['cover_alt'] ?: $item['title']) ?>" loading="lazy" width="640" height="360">
          </div>
          <div class="post-card__body">
            <h3><?= e($item['title']) ?></h3>
            <span class="post-card__meta"><?= e(format_date($item['published_at'], 'j M Y')) ?><span class="dot"></span><?= (int) $item['read_minutes'] ?> min read</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<script>
  // Build a small table of contents from the article headings
  document.addEventListener('DOMContentLoaded', function () {
    var host = document.getElementById('toc');
    var prose = document.querySelector('.prose');
    if (!host || !prose) return;
    var headings = prose.querySelectorAll('h2, h3');
    if (!headings.length) {
      host.closest('.aside-card').hidden = true;
      return;
    }
    Array.prototype.forEach.call(headings, function (h, i) {
      h.id = h.id || 'section-' + (i + 1);
      var a = document.createElement('a');
      a.href = '#' + h.id;
      a.textContent = h.textContent;
      a.style.color = h.tagName === 'H3' ? 'var(--ink-500)' : 'var(--ink-700)';
      a.style.paddingLeft = h.tagName === 'H3' ? '10px' : '0';
      a.style.textDecoration = 'none';
      a.style.display = 'block';
      a.style.fontWeight = h.tagName === 'H3' ? '500' : '600';
      a.style.fontSize = '.82rem';
      host.appendChild(a);
    });
  });
</script>
