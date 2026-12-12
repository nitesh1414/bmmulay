<?php
$phone = (string) setting('phone', '');
$phoneAlt = (string) setting('phone_alt', '');
$phoneDigits = preg_replace('/[^0-9+]/', '', $phone);
$whatsapp = preg_replace('/[^0-9]/', '', (string) setting('whatsapp', ''));
$email = (string) setting('email', '');
$mapQuery = urlencode((string) setting('map_query', 'Nagpur'));
$prefillService = isset($_GET['service']) ? (string) $_GET['service'] : old('service');
if (!$prefillService && !empty($_SESSION['_contact_ctx'])) {
    $prefillService = (string) $_SESSION['_contact_ctx'];
}
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb" style="padding-top:0">
      <a href="<?= url('') ?>">Home</a><span class="sep">/</span><span>Contact</span>
    </nav>
    <p class="eyebrow" style="margin-top:.8rem">Get in touch</p>
    <h1 style="max-width:24ch">Tell us what is due, and when.</h1>
    <p class="lead">Send a message, WhatsApp us, or call the office. We reply to every enquiry within one working day — sooner if a statutory deadline is close.</p>
  </div>
</section>

<section class="section--tight">
  <div class="container contact-grid">
    <div>
      <div class="contact-cards">
        <a class="contact-card" href="tel:<?= e($phoneDigits) ?>">
          <span class="contact-card__icon"><?= icon('phone') ?></span>
          <span><strong>Call the office</strong><span><?= e($phone) ?><?= $phoneAlt ? ' · ' . e($phoneAlt) : '' ?></span></span>
        </a>
        <a class="contact-card" href="https://wa.me/<?= e($whatsapp) ?>?text=<?= urlencode('Hello B M Mulay & Co., I would like help with') ?>" target="_blank" rel="noopener">
          <span class="contact-card__icon"><?= icon('whatsapp') ?></span>
          <span><strong>WhatsApp</strong><span>Quickest for documents and follow-ups</span></span>
        </a>
        <a class="contact-card" href="mailto:<?= e($email) ?>">
          <span class="contact-card__icon"><?= icon('mail') ?></span>
          <span><strong>Email</strong><span><?= e($email) ?></span></span>
        </a>
        <div class="contact-card">
          <span class="contact-card__icon"><?= icon('map-pin') ?></span>
          <span>
            <strong>Office</strong>
            <span><?= e(setting('address_line')) ?><br><?= e(setting('city')) ?>, <?= e(setting('state')) ?> <?= e(setting('pincode')) ?></span>
          </span>
        </div>
        <div class="contact-card">
          <span class="contact-card__icon"><?= icon('clock') ?></span>
          <span><strong>Hours</strong><span><?= e(setting('hours')) ?></span></span>
        </div>
      </div>

      <div class="map-embed" style="margin-top:.9rem">
        <iframe title="Map showing the B M Mulay &amp; Co. office"
                src="https://www.google.com/maps?q=<?= e($mapQuery) ?>&output=embed"
                loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
      </div>
      <a class="link-arrow map-link" href="https://www.google.com/maps/search/?api=1&amp;query=<?= e($mapQuery) ?>"
         target="_blank" rel="noopener">
        <?= icon('map-pin') ?> Open the office in Google Maps <?= icon('arrow-right') ?>
      </a>
    </div>

    <div class="form-card" id="enquiry-form">
      <h2 style="font-size:1.35rem;margin-bottom:.35rem">Send an enquiry</h2>
      <p class="small muted" style="margin-bottom:1.2rem">Fields marked * are required. We never share your details.</p>

      <?php if (!empty($success)): ?>
        <div class="alert alert--success"><?= icon('check-circle') ?> <span><?= e($success) ?></span></div>
      <?php endif; ?>
      <?php if (!empty($errors['form'])): ?>
        <div class="alert alert--error"><?= icon('alert') ?> <span><?= e($errors['form']) ?></span></div>
      <?php endif; ?>

      <form method="post" action="<?= url('contact') ?>" data-guard novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="form_started_at" value="">
        <div class="honeypot" aria-hidden="true">
          <label for="website_url">Website</label>
          <input id="website_url" type="text" name="website_url" tabindex="-1" autocomplete="off">
        </div>

        <div class="field-row">
          <div class="field <?= isset($errors['name']) ? 'has-error' : '' ?>">
            <label for="name">Your name *</label>
            <input id="name" type="text" name="name" value="<?= e(old('name')) ?>" required autocomplete="name" placeholder="e.g. Sunita Deshmukh">
            <?php if (isset($errors['name'])): ?><span class="error"><?= e($errors['name']) ?></span><?php endif; ?>
          </div>
          <div class="field <?= isset($errors['phone']) ? 'has-error' : '' ?>">
            <label for="phone">Phone / WhatsApp *</label>
            <input id="phone" type="tel" name="phone" value="<?= e(old('phone')) ?>" required autocomplete="tel" placeholder="+91 …" inputmode="tel">
            <?php if (isset($errors['phone'])): ?><span class="error"><?= e($errors['phone']) ?></span><?php endif; ?>
          </div>
        </div>

        <div class="field-row">
          <div class="field <?= isset($errors['email']) ? 'has-error' : '' ?>">
            <label for="email">Email *</label>
            <input id="email" type="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email" placeholder="you@example.com">
            <?php if (isset($errors['email'])): ?><span class="error"><?= e($errors['email']) ?></span><?php endif; ?>
          </div>
          <div class="field">
            <label for="service">Service</label>
            <select id="service" name="service">
              <option value="">Not sure yet</option>
              <?php foreach ($services as $service): ?>
                <option value="<?= e($service['title']) ?>" <?= $prefillService === $service['title'] ? 'selected' : '' ?>><?= e($service['title']) ?></option>
              <?php endforeach; ?>
              <option value="Other" <?= $prefillService === 'Other' ? 'selected' : '' ?>>Something else</option>
            </select>
          </div>
        </div>

        <div class="field <?= isset($errors['subject']) ? 'has-error' : '' ?>">
          <label for="subject">Subject *</label>
          <input id="subject" type="text" name="subject" value="<?= e(old('subject')) ?>" required placeholder="e.g. Notice under section 143(1) for AY 2024-25">
          <?php if (isset($errors['subject'])): ?><span class="error"><?= e($errors['subject']) ?></span><?php endif; ?>
        </div>

        <div class="field <?= isset($errors['message']) ? 'has-error' : '' ?>">
          <label for="message">How can we help? *</label>
          <textarea id="message" name="message" required placeholder="A few lines about your situation, the financial year, and any deadline."><?= e(old('message')) ?></textarea>
          <?php if (isset($errors['message'])): ?><span class="error"><?= e($errors['message']) ?></span><?php endif; ?>
        </div>

        <label class="check consent" style="margin-bottom:1rem">
          <input type="checkbox" name="consent" required checked>
          <span>I agree to be contacted about this enquiry. Please do not send PAN, Aadhaar or bank details through this form —
            we will share a secure upload link.</span>
        </label>

        <button class="btn btn--block btn--lg" type="submit"><?= icon('send') ?> Send enquiry</button>
        <p class="small muted center" style="margin:.9rem 0 0">Prefer to talk? <a href="tel:<?= e($phoneDigits) ?>">Call <?= e($phone) ?></a></p>
      </form>
    </div>
  </div>
</section>
