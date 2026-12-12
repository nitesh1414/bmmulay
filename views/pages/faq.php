<?php
$labels = [
  'general' => 'General',
  'income-tax' => 'Income tax',
  'gst' => 'GST',
  'appeals' => 'Appeals & notices',
  'audit' => 'Audit',
];
// Render the first section's heading inside the page hero
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb" style="padding-top:0">
      <a href="<?= url('') ?>">Home</a><span class="sep">/</span><span>FAQs</span>
    </nav>
    <p class="eyebrow" style="margin-top:.8rem">Help centre</p>
    <h1 style="max-width:22ch">Questions we are asked every week.</h1>
    <p class="lead">Straight answers on returns, GST, notices and audit. If your situation is unusual, send us a message — we will answer it directly.</p>
  </div>
</section>

<div class="container" style="padding-top:2rem;padding-bottom:3rem">
  <div class="chips" style="margin-bottom:1.6rem">
    <?php $first = true; foreach ($grouped as $category => $items): ?>
      <a class="chip-link <?= $first ? 'is-active' : '' ?>" href="#faq-<?= e($category) ?>" data-faq-chip><?= e($labels[$category] ?? ucfirst($category)) ?></a>
    <?php $first = false; endforeach; ?>
  </div>

  <?php foreach ($grouped as $category => $items): ?>
    <section id="faq-<?= e($category) ?>" style="margin-bottom:2.2rem">
      <h2 style="font-size:1.4rem;margin-bottom:1rem"><?= e($labels[$category] ?? ucfirst($category)) ?></h2>
      <div class="faq" data-faq-group>
        <?php foreach ($items as $faq): ?>
          <details>
            <summary><?= e($faq['question']) ?></summary>
            <div class="faq__answer"><p><?= nl2br(e($faq['answer'])) ?></p></div>
          </details>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endforeach; ?>

  <div class="cta-band">
    <div>
      <h2>Still have a question?</h2>
      <p>Send it over. If it needs more than a short answer, we will set up a call.</p>
    </div>
    <div class="cta-band__actions">
      <a class="btn btn--gold" href="<?= url('contact') ?>"><?= icon('send') ?> Ask the team</a>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var chips = document.querySelectorAll('[data-faq-chip]');
    Array.prototype.forEach.call(chips, function (chip) {
      chip.addEventListener('click', function () {
        Array.prototype.forEach.call(chips, function (c) { c.classList.remove('is-active'); });
        chip.classList.add('is-active');
      });
    });
  });
</script>
