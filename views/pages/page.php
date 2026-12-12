<?php /** CMS page. */ ?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb" style="padding-top:0">
      <a href="<?= url('') ?>">Home</a><span class="sep">/</span><span><?= e($page['title']) ?></span>
    </nav>
  </div>
</section>
<div class="container">
  <div class="page-body" style="padding-bottom:clamp(2.4rem,6vw,4rem)">
    <?= $content ?>
  </div>
</div>
