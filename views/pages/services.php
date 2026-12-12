<?php
$categoryLabels = \App\Models\Service::CATEGORIES;
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb" style="padding-top:0">
      <a href="<?= url('') ?>">Home</a><span class="sep">/</span><span>Services</span>
    </nav>
    <p class="eyebrow" style="margin-top:.8rem">What we do</p>
    <h1 style="max-width:26ch">Every filing, notice and audit — handled end to end.</h1>
    <p class="lead">Choose a service to see exactly what is covered, what it costs, and which documents we need from you. If your matter spans several services, it is quoted as one engagement.</p>
  </div>
</section>

<section class="section--tight">
  <div class="container">
    <div class="card-grid">
      <?php foreach ($services as $index => $service): ?>
        <a class="service-card" href="<?= url('services/' . $service['slug']) ?>" data-reveal data-reveal-delay="<?= ($index % 3) * 50 ?>">
          <span class="service-card__icon"><?= icon($service['icon']) ?></span>
          <span class="small" style="font-size:.68rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:var(--teal-600)">
            <?= e($categoryLabels[$service['category']] ?? '') ?>
          </span>
          <h3><?= e($service['title']) ?></h3>
          <p><?= e(str_limit($service['short_desc'], 150)) ?></p>
          <span class="service-card__foot">
            <span class="service-card__price"><?= e($service['price_note'] ?? '') ?></span>
            <span class="service-card__more">Details <?= icon('arrow-right') ?></span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php foreach ($grouped as $category => $items): ?>
  <section class="section section--cream">
    <div class="container">
      <div class="section-head">
        <p class="eyebrow"><?= e($categoryLabels[$category] ?? $category) ?></p>
        <h2><?= e($items[0]['title']) ?> and related work</h2>
      </div>
      <div class="split">
        <div class="prose" style="max-width:none">
          <?= \App\Core\Html::render($items[0]['description']) ?>
          <div class="btn-row">
            <a class="btn" href="<?= url('services/' . $items[0]['slug']) ?>">Read the full scope <?= icon('arrow-right') ?></a>
          </div>
        </div>
        <div class="aside-card">
          <h3>Included</h3>
          <ul class="tick-list">
            <?php foreach (\App\Models\Service::bullets($items[0]) as $bullet): ?>
              <li><?= e($bullet) ?></li>
            <?php endforeach; ?>
          </ul>
          <?php if (count($items) > 1): ?>
            <h3 style="margin-top:1.2rem">Also under this head</h3>
            <div style="display:grid;gap:.5rem">
              <?php foreach (array_slice($items, 1) as $related): ?>
                <a class="link-arrow" href="<?= url('services/' . $related['slug']) ?>"><?= e($related['title']) ?> <?= icon('arrow-right') ?></a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
<?php endforeach; ?>

<section class="section">
  <div class="container narrow">
    <div class="section-head section-head--center">
      <p class="eyebrow eyebrow--center">Before you book</p>
      <h2>Common questions</h2>
    </div>
    <div class="faq" data-faq-group>
      <?php foreach (array_slice($faqs, 0, 8) as $faq): ?>
        <details>
          <summary><?= e($faq['question']) ?></summary>
          <div class="faq__answer"><p><?= e($faq['answer']) ?></p></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Not sure which service you need?</h2>
        <p>Describe the situation in a sentence — we will point you to the right one, or tell you it is not needed.</p>
      </div>
      <div class="cta-band__actions">
        <a class="btn btn--gold" href="<?= url('contact') ?>"><?= icon('send') ?> Ask us</a>
      </div>
    </div>
  </div>
</section>
