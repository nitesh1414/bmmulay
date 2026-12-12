<?php
$categoryLabels = \App\Models\Service::CATEGORIES;
$whatsapp = preg_replace('/[^0-9]/', '', (string) setting('whatsapp', ''));
$phoneDigits = preg_replace('/[^0-9+]/', '', (string) setting('phone', ''));
?>
<section class="page-hero page-hero--navy">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb" style="padding-top:0;color:rgba(255,255,255,.5)">
      <a href="<?= url('') ?>" style="color:rgba(255,255,255,.7)">Home</a><span class="sep">/</span>
      <a href="<?= url('services') ?>" style="color:rgba(255,255,255,.7)">Services</a><span class="sep">/</span>
      <span><?= e($categoryLabels[$service['category']] ?? '') ?></span>
    </nav>
    <div style="display:grid;gap:1.5rem;align-items:end" class="service-hero-grid">
      <div>
        <p class="eyebrow"><?= e($categoryLabels[$service['category']] ?? 'Service') ?></p>
        <h1><?= e($service['title']) ?></h1>
        <p class="lead"><?= e($service['short_desc']) ?></p>
        <div class="btn-row" style="margin-top:1.2rem">
          <a class="btn btn--gold" href="<?= url('contact?service=' . urlencode($service['title'])) ?>"><?= icon('calendar') ?> Book this service</a>
          <a class="btn btn--outline-light" href="https://wa.me/<?= e($whatsapp) ?>?text=<?= urlencode('Hello, I would like to know more about ' . $service['title']) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Ask on WhatsApp</a>
        </div>
      </div>
      <?php if ($service['price_note']): ?>
        <div class="hero__card" style="position:static;justify-self:start">
          <span>Fee guide</span>
          <strong style="font-size:1.15rem"><?= e($service['price_note']) ?></strong>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container prose-grid">
    <div class="prose">
      <?= $content ?>
    </div>

    <aside class="prose-aside">
      <?php if ($bullets): ?>
        <div class="aside-card">
          <h3>What is covered</h3>
          <ul class="tick-list" style="margin-bottom:0">
            <?php foreach ($bullets as $bullet): ?>
              <li><?= e($bullet) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div class="aside-card aside-card--gold">
        <h3>Start this engagement</h3>
        <p>Send your documents or ask for the checklist. We confirm scope and fee in writing before work begins.</p>
        <a class="btn btn--gold btn--block" href="<?= url('contact?service=' . urlencode($service['title'])) ?>">Enquire now</a>
        <a class="btn btn--outline-light btn--block" href="tel:<?= e($phoneDigits) ?>" style="margin-top:.5rem"><?= icon('phone') ?> <?= e(setting('phone')) ?></a>
      </div>

      <?php if ($others): ?>
        <div class="aside-card">
          <h3>Other services</h3>
          <div style="display:grid;gap:.5rem">
            <?php foreach ($others as $other): ?>
              <a class="link-arrow" href="<?= url('services/' . $other['slug']) ?>"><?= e(str_limit($other['title'], 34)) ?> <?= icon('arrow-right') ?></a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </aside>
  </div>
</section>

<?php if ($faqs): ?>
<section class="section section--cream">
  <div class="container narrow">
    <div class="section-head section-head--center">
      <p class="eyebrow eyebrow--center">Good to know</p>
      <h2>Questions about this service</h2>
    </div>
    <div class="faq" data-faq-group>
      <?php foreach ($faqs as $faq): ?>
        <details>
          <summary><?= e($faq['question']) ?></summary>
          <div class="faq__answer"><p><?= e($faq['answer']) ?></p></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<style>
  @media (min-width: 860px) { .service-hero-grid { grid-template-columns: 1fr auto; } }
</style>
