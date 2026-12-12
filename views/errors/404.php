<section class="offline-wrap">
  <div>
    <img src="<?= asset('brand/logo-mark-192.png') ?>" alt="" width="88" height="88" style="border-radius:22px">
    <p class="eyebrow eyebrow--center">Error 404</p>
    <h1 style="font-size:clamp(1.8rem,5vw,2.8rem)">That page has moved on.</h1>
    <p class="lead" style="max-width:46ch;margin-inline:auto">The link may be old, or the page may have been renamed. Here are the places people usually want.</p>
    <div class="btn-row" style="justify-content:center;margin-top:1.4rem">
      <a class="btn" href="<?= url('') ?>"><?= icon('home') ?> Home</a>
      <a class="btn btn--ghost" href="<?= url('services') ?>">Services</a>
      <a class="btn btn--ghost" href="<?= url('blog') ?>">Insights</a>
      <a class="btn btn--ghost" href="<?= url('contact') ?>">Contact</a>
    </div>
  </div>
</section>
