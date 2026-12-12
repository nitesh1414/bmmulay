<section class="offline-wrap">
  <div>
    <img src="<?= asset('brand/logo-mark-192.png') ?>" alt="" width="88" height="88" style="border-radius:22px">
    <p class="eyebrow eyebrow--center">Offline</p>
    <h1 style="font-size:clamp(1.7rem,4.6vw,2.6rem)">You are offline — but this page is saved.</h1>
    <p class="lead" style="max-width:52ch;margin-inline:auto">Articles you have opened recently are still available. Anything else will load once your connection returns.</p>
    <div class="btn-row" style="justify-content:center;margin-top:1.4rem">
      <a class="btn" href="<?= url('') ?>">Try the home page</a>
      <a class="btn btn--ghost" href="<?= url('blog') ?>">Saved articles</a>
    </div>
  </div>
</section>
