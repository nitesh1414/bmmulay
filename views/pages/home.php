<?php
$siteName = setting('site_name', 'B M Mulay & Co.');
$heroImage = \App\Core\Upload::url(setting('hero_image', 'assets/img/hero-1400.webp'), 'img/hero-1400.webp');
$whatsapp = preg_replace('/[^0-9]/', '', (string) setting('whatsapp', ''));
$phone = (string) setting('phone', '');
$phoneDigits = preg_replace('/[^0-9+]/', '', $phone);
?>
<section class="hero">
  <div class="container hero__grid">
    <div class="hero__copy">
      <p class="eyebrow"><?= e(setting('hero_kicker', 'Chartered Accountants · Nagpur')) ?></p>
      <h1><?= render_hero_title((string) setting('hero_title', 'Tax, GST and appeals, handled with care.')) ?></h1>
      <p class="hero__lede"><?= e(setting('hero_subtitle', '')) ?></p>
      <div class="hero__actions">
        <a class="btn btn--lg" href="<?= url('contact') ?>"><?= icon('calendar') ?> Book a free consultation</a>
        <a class="btn btn--ghost btn--lg" href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp us</a>
      </div>
      <div class="hero__trust">
        <span class="hero__trust-item"><?= icon('shield-check') ?> ICAI registered firm</span>
        <span class="hero__trust-item"><?= icon('clock') ?> Replies in one working day</span>
        <span class="hero__trust-item"><?= icon('globe') ?> Serving clients across India</span>
      </div>
    </div>

    <div class="hero__media">
      <figure class="hero__photo" style="margin:0">
        <img src="<?= e($heroImage) ?>" alt="Advisors at B M Mulay &amp; Co. reviewing a client's tax file"
             width="1400" height="875" fetchpriority="high" decoding="async">
      </figure>
      <?php if (!empty($stats[0])): ?>
      <div class="hero__card">
        <strong><?= e($stats[0]['value']) ?></strong>
        <span><?= e($stats[0]['label']) ?></span>
      </div>
      <?php endif; ?>
      <div class="hero__badge">
        <img src="<?= asset('brand/logo-mark-192.png') ?>" alt="" width="34" height="34">
        <div>
          <strong>Filing before due dates</strong>
          <span><?= e(setting('registration_no', 'FRN 104782W')) ?> · Nagpur</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section--tight">
  <div class="container">
    <div class="stats" data-reveal>
      <?php foreach ($stats as $stat): ?>
        <div>
          <strong><?= e($stat['value']) ?></strong>
          <span><?= e($stat['label']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="services">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">What we do</p>
      <h2>Compliance that closes on time, every time.</h2>
      <p>From a single salaried return to a group audit, the work is planned, reviewed by a partner and documented — so a question two years later has an answer on file.</p>
    </div>

    <div class="card-grid">
      <?php foreach ($services as $service): ?>
        <a class="service-card" href="<?= url('services/' . $service['slug']) ?>" data-reveal>
          <span class="service-card__icon"><?= icon($service['icon']) ?></span>
          <h3><?= e($service['title']) ?></h3>
          <p><?= e(str_limit($service['short_desc'], 132)) ?></p>
          <span class="service-card__foot">
            <span class="service-card__price"><?= e($service['price_note'] ?? '') ?></span>
            <span class="service-card__more">Details <?= icon('arrow-right') ?></span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="btn-row" style="margin-top:1.6rem">
      <a class="btn btn--ghost" href="<?= url('services') ?>">Explore all services <?= icon('arrow-right') ?></a>
    </div>
  </div>
</section>

<?php if ($about): ?>
<section class="section section--cream">
  <div class="container split">
    <div class="split__media split__media--offset" data-reveal>
      <img src="<?= e(\App\Core\Upload::url($about['image'], 'img/office-1200.webp')) ?>"
           alt="Reception of the B M Mulay &amp; Co. office in Nagpur" loading="lazy" width="1200" height="800">
      <div class="split__accent" aria-hidden="true"></div>
    </div>
    <div data-reveal data-reveal-delay="80">
      <p class="eyebrow"><?= e($about['label'] ?? 'About the firm') ?></p>
      <h2><?= e($about['title'] ?? '') ?></h2>
      <p class="lead"><?= e($about['subtitle'] ?? '') ?></p>
      <?= \App\Core\Html::render($about['body'] ?? '') ?>
      <div class="btn-row">
        <a class="btn" href="<?= url('about') ?>">Read our story <?= icon('arrow-right') ?></a>
        <a class="btn btn--ghost" href="<?= url('blog') ?>">Insights &amp; updates</a>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="container">
    <div class="section-head section-head--center">
      <p class="eyebrow eyebrow--center">How it works</p>
      <h2>Four steps, no surprises.</h2>
      <p>A written scope, a document checklist and a partner review — the same sequence for a ₹5 lakh return and a ₹50 crore audit.</p>
    </div>
    <div class="process">
      <?php
      $steps = [
          ['Talk to us', 'A fifteen-minute call to understand your year — income sources, notices, deadlines. No charge.'],
          ['Fixed-fee scope', 'You receive a written scope and fee, usually the same day, with the document checklist.'],
          ['Prepare & review', 'The engagement team prepares the work; a partner reviews the computation before anything is filed.'],
          ['File & follow up', 'Acknowledgements, refunds and notices tracked in one place, with WhatsApp updates as things move.'],
      ];
      foreach ($steps as $index => $step): ?>
        <article class="process__item" data-reveal data-reveal-delay="<?= $index * 60 ?>">
          <h3><?= e($step[0]) ?></h3>
          <p><?= e($step[1]) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($gstBlock): ?>
<section class="section section--navy">
  <div class="container split split--reverse">
    <div class="split__media" data-reveal>
      <img src="<?= e(\App\Core\Upload::url($gstBlock['image'], 'img/blog/gst2-1200.webp')) ?>"
           alt="GST filing folders being reconciled" loading="lazy" width="1200" height="675">
    </div>
    <div data-reveal data-reveal-delay="80">
      <p class="eyebrow eyebrow--light"><?= e($gstBlock['label'] ?? 'GST desk') ?></p>
      <h2><?= e($gstBlock['title'] ?? '') ?></h2>
      <p class="lead" style="color:rgba(255,255,255,.72)"><?= e($gstBlock['subtitle'] ?? '') ?></p>
      <div style="color:rgba(255,255,255,.72)"><?= \App\Core\Html::render($gstBlock['body'] ?? '') ?></div>
      <div class="btn-row" style="margin-top:1.2rem">
        <a class="btn btn--gold" href="<?= url($gstBlock['cta_url'] ?? 'services') ?>"><?= e($gstBlock['cta_label'] ?? 'GST services') ?> <?= icon('arrow-right') ?></a>
        <a class="btn btn--outline-light" href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Ask about this month</a>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($team): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">The team</p>
      <h2>People who answer the phone in June.</h2>
      <p>Every engagement has a named partner. The person who prepares your return is the person who explains it.</p>
    </div>
    <figure class="team-photo" data-reveal>
      <img src="<?= asset('img/team-900.webp') ?>" alt="The B M Mulay &amp; Co. team at their Nagpur office"
           width="900" height="506" loading="lazy">
      <figcaption>Partners and associates at our Kingsway Road office, Nagpur.</figcaption>
    </figure>
    <div class="team-grid">
      <?php foreach ($team as $member): ?>
        <article class="team-card" data-reveal>
          <img src="<?= e(\App\Core\Upload::url($member['photo'], 'img/team/avatar-bm.webp')) ?>"
               alt="<?= e($member['name']) ?>" width="64" height="64" loading="lazy">
          <h3><?= e($member['name']) ?></h3>
          <span class="role"><?= e($member['designation']) ?></span>
          <?php if ($member['qualifications']): ?>
            <div class="quals"><?= e($member['qualifications']) ?></div>
          <?php endif; ?>
          <p><?= e(str_limit((string) $member['bio'], 120)) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($testimonials): ?>
<section class="section section--cream">
  <div class="container">
    <div class="section-head section-head--center">
      <p class="eyebrow eyebrow--center">Client voices</p>
      <h2>Referred by clients, year after year.</h2>
    </div>
    <div class="quotes">
      <?php foreach ($testimonials as $quote): ?>
        <figure class="quote-card" data-reveal>
          <div class="stars" aria-label="<?= (int) $quote['rating'] ?> out of 5">
            <?php for ($i = 0; $i < (int) $quote['rating']; $i++): ?><?= icon('star') ?><?php endfor; ?>
          </div>
          <blockquote><?= e($quote['quote']) ?></blockquote>
          <figcaption>
            <span class="avatar"><?= e(initials($quote['name'])) ?></span>
            <div>
              <strong><?= e($quote['name']) ?></strong>
              <span><?= e($quote['role']) ?></span>
            </div>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($posts): ?>
<section class="section">
  <div class="container">
    <div class="section-head" style="display:flex;justify-content:space-between;align-items:flex-end;gap:1rem;max-width:none;flex-wrap:wrap">
      <div>
        <p class="eyebrow">Insights</p>
        <h2 style="margin-bottom:.4rem">Notes from the desk</h2>
        <p style="margin:0">Deadlines, notices and the small rulings that change what you file — written plainly.</p>
      </div>
      <a class="link-arrow" href="<?= url('blog') ?>">All articles <?= icon('arrow-right') ?></a>
    </div>
    <div class="post-grid">
      <?php foreach ($posts as $post): ?>
        <a class="post-card" href="<?= url('blog/' . $post['slug']) ?>" data-reveal>
          <div class="post-card__media">
            <img src="<?= e(\App\Core\Upload::url($post['cover_image'], 'img/blog/placeholder.webp')) ?>"
                 alt="<?= e($post['cover_alt'] ?: $post['title']) ?>" loading="lazy" width="640" height="360">
            <?php if ($post['category_name']): ?>
              <span class="post-card__tag"><?= e($post['category_name']) ?></span>
            <?php endif; ?>
          </div>
          <div class="post-card__body">
            <h3><?= e($post['title']) ?></h3>
            <p><?= e(str_limit($post['excerpt'], 118)) ?></p>
            <span class="post-card__meta">
              <?= e(format_date($post['published_at'], 'j M Y')) ?>
              <span class="dot"></span>
              <?= (int) $post['read_minutes'] ?> min read
            </span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($faqs): ?>
<section class="section section--cream">
  <div class="container narrow">
    <div class="section-head section-head--center">
      <p class="eyebrow eyebrow--center">Questions</p>
      <h2>Asked before you ask.</h2>
    </div>
    <div class="faq" data-faq-group>
      <?php foreach ($faqs as $faq): ?>
        <details>
          <summary><?= e($faq['question']) ?></summary>
          <div class="faq__answer"><p><?= e($faq['answer']) ?></p></div>
        </details>
      <?php endforeach; ?>
    </div>
    <div class="btn-row" style="justify-content:center;margin-top:1.4rem">
      <a class="btn btn--ghost" href="<?= url('faq') ?>">All FAQs <?= icon('arrow-right') ?></a>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="container">
    <div class="cta-band" data-reveal>
      <div>
        <p class="eyebrow eyebrow--light">Start here</p>
        <h2>Send us your documents. We will tell you what is missing.</h2>
        <p>No obligation, no jargon. If your matter is urgent — a notice, a hearing date, a filing due this week — call directly and mention the deadline.</p>
      </div>
      <div class="cta-band__actions">
        <a class="btn btn--gold btn--lg" href="<?= url('contact') ?>"><?= icon('send') ?> Send an enquiry</a>
        <a class="phone" href="tel:<?= e($phoneDigits) ?>"><?= icon('phone') ?> <?= e($phone) ?></a>
      </div>
    </div>
  </div>
</section>
