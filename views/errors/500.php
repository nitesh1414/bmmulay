<section class="offline-wrap">
  <div>
    <p class="eyebrow eyebrow--center">Error 500</p>
    <h1 style="font-size:clamp(1.7rem,4.6vw,2.4rem)">Something went wrong on our side.</h1>
    <p class="lead" style="max-width:48ch;margin-inline:auto">The page could not be loaded. We have logged the problem. Please try again, or call the office if it is urgent.</p>
    <div class="btn-row" style="justify-content:center;margin-top:1.4rem">
      <a class="btn" href="<?= url('') ?>">Home</a>
      <a class="btn btn--ghost" href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string) setting('phone', ''))) ?>"><?= icon('phone') ?> Call us</a>
    </div>
  </div>
</section>
