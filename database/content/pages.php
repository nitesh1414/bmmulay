<?php
/**
 * Demo CMS pages. Managed from /admin/pages after installation.
 */

return [
    'about' => [
        'title'          => 'About the firm',
        'show_in_footer' => 1,
        'sort_order'     => 1,
        'meta_title'     => 'About B M Mulay & Co. — Chartered Accountants in Nagpur',
        'meta_description' => 'A Nagpur-based chartered accountancy practice since 1998, advising families, professionals and growing businesses on tax, GST, audit and appeals.',
        'content'        => <<<'HTML'
<section class="page-hero">
  <p class="eyebrow">Since 1998 · Nagpur</p>
  <h1>A practice built on follow-through.</h1>
  <p class="lead">Most tax problems are not complicated. They are simply left unattended. Our work is to keep every filing, notice and appeal moving until the matter is closed — in writing.</p>
</section>

<div class="prose-grid">
  <div class="prose">
    <h2>How we began</h2>
    <p>B M Mulay &amp; Co. started in 1998 in a single room on Kingsway Road, Sitabuldi, with a practice built almost entirely on referrals from traders and textile families in Nagpur's old market. Twenty-seven years later the office is larger, the work is largely digital, and the referral rate has not changed much.</p>
    <p>What has changed is the scope. Alongside individual returns and audits, we now handle faceless assessments, GST appellate work and the compliance burden of growing private companies. We also advise a handful of clients in Pune, Mumbai and Bengaluru, and a number of non-resident Indians.</p>

    <h2>What we believe about tax work</h2>
    <p>Three principles run through every engagement:</p>
    <ul class="tick-list">
      <li><strong>Position before filing.</strong> We decide the tax position with the client, in writing, before the return is uploaded. If it is ever questioned, the reasoning is already documented.</li>
      <li><strong>Every deadline is ours.</strong> If a return, notice reply or audit report is due, it is our calendar that carries the reminder — not yours.</li>
      <li><strong>Plain language.</strong> You should be able to read the computation sheet and understand what changed and why. Jargon is not expertise.</li>
    </ul>

    <h2>Who we work with</h2>
    <p>Our client base falls into four broad groups:</p>
    <ul>
      <li><strong>Salaried professionals and families</strong> — returns, capital gains, house property, notices and refunds.</li>
      <li><strong>Traders, manufacturers and dealers</strong> — GST compliance, tax audits, working capital documentation and assessments.</li>
      <li><strong>Private companies and LLPs</strong> — statutory audit, ROC compliance, payroll and monthly MIS.</li>
      <li><strong>Doctors, educators and consultants</strong> — professional income, presumptive taxation and advisory.</li>
    </ul>

    <h2>How an engagement works</h2>
    <ol>
      <li><strong>A short discovery call.</strong> We understand the year's transactions and the issues that need attention. No charge, no obligation.</li>
      <li><strong>A written scope and fee.</strong> Fixed fee wherever the work is predictable, an estimate with a ceiling where it is not.</li>
      <li><strong>A document checklist.</strong> Tailored to your income pattern, shared on WhatsApp or email with a secure upload link.</li>
      <li><strong>Review and filing.</strong> Work is prepared by the engagement team and reviewed by a partner before anything is filed.</li>
      <li><strong>A record pack.</strong> Computation sheet, acknowledgement, and a note of everything filed — filed in your digital vault and available any time.</li>
    </ol>

    <h2>The firm today</h2>
    <p>Four professionals, a compliance desk of six, and a document system that means you rarely need to visit the office. We file close to 4,800 returns a year and represent clients in assessment and appellate proceedings across Nagpur, Pune and Mumbai.</p>
    <p>If you are looking for an advisor who will answer the phone in June, that is precisely the busy season we plan for.</p>
  </div>

  <aside class="prose-aside">
    <figure class="aside-figure">
      <img src="{{asset:img/team-900.webp}}" alt="The B M Mulay & Co. team in discussion at the Nagpur office" loading="lazy">
      <figcaption>The engagement team at our Kingsway Road office.</figcaption>
    </figure>
    <div class="aside-card">
      <h3>At a glance</h3>
      <dl class="fact-list">
        <dt>Established</dt><dd>1998</dd>
        <dt>Office</dt><dd>Kingsway Road, Sitabuldi, Nagpur</dd>
        <dt>Firm registration</dt><dd>FRN 104782W</dd>
        <dt>Team</dt><dd>4 partners &amp; consultants, 6 compliance staff</dd>
        <dt>Returns filed</dt><dd>~4,800 per year</dd>
        <dt>Languages</dt><dd>English, Marathi, Hindi</dd>
      </dl>
    </div>
    <div class="aside-card aside-card--gold">
      <h3>Speak to a partner</h3>
      <p>For assessments, appeals or a second opinion on a tax position, ask for a direct call.</p>
      <a class="btn btn--dark" href="{{url:contact}}">Book a consultation</a>
    </div>
  </aside>
</div>
HTML,
    ],

    'privacy-policy' => [
        'title'          => 'Privacy policy',
        'show_in_footer' => 1,
        'sort_order'     => 5,
        'meta_description' => 'How B M Mulay & Co. collects, uses and protects the personal and financial information you share with us.',
        'content'        => <<<'HTML'
<p class="lead">This policy explains what information we collect through this website and in the course of an engagement, how we use it, and the choices you have. It applies to bmmulay.com and to documents shared with us by email, WhatsApp or our upload link.</p>

<h2>Information we collect</h2>
<ul>
  <li><strong>Enquiry details</strong> you submit through the contact form: name, email, phone number, the service you are interested in and your message.</li>
  <li><strong>Engagement documents</strong> you share for tax, GST, audit or advisory work — PAN, Aadhaar (where legally required), financial statements, bank statements, returns and notices.</li>
  <li><strong>Technical data</strong> such as browser type, device type and pages visited, used only in aggregate to keep the site working well.</li>
</ul>

<h2>How we use it</h2>
<ul>
  <li>To respond to your enquiry and provide the services you ask for.</li>
  <li>To prepare and file returns, reports and submissions on your behalf.</li>
  <li>To meet our obligations under the Chartered Accountants Act, the Income-tax Act, the GST law and applicable anti-money-laundering rules.</li>
  <li>To send you statutory reminders and, if you opt in, occasional updates about deadlines that affect you.</li>
</ul>

<h2>Legal basis and consent</h2>
<p>We process personal data because it is necessary to perform the engagement you have asked for, to comply with legal obligations, and — for reminders and updates — on the basis of your consent, which you can withdraw at any time.</p>

<h2>Sharing</h2>
<p>We do not sell personal data. Information is shared only with the tax and GST departments where a filing or representation requires it, with statutory auditors or banks where you have asked us to, and with our own service providers who are bound by confidentiality. Everyone in the firm is bound by the ICAI code of ethics, which includes a strict duty of client confidentiality.</p>

<h2>Retention</h2>
<p>Engagement records are retained for at least eight years from the end of the relevant financial year, as required for tax and professional purposes. Enquiry messages that do not become engagements are deleted within twenty-four months.</p>

<h2>Security</h2>
<p>Documents are stored on access-controlled systems, transmitted over encrypted connections, and available only to the team members working on your matter. We do not ask for your e-filing portal password by email or message; if you share portal credentials for a filing, change them once the filing is complete.</p>

<h2>Your rights</h2>
<p>You can ask for a copy of the personal data we hold about you, request correction of inaccurate information, or ask us to delete data we are not required to keep. Write to <a href="mailto:contact@bmmulay.com">contact@bmmulay.com</a> and we will respond within thirty days.</p>

<h2>Cookies</h2>
<p>This site uses a single session cookie to operate the administrator login and, where applicable, to remember that you dismissed a notice. We do not use advertising cookies or third-party trackers.</p>

<h2>Changes</h2>
<p>If this policy changes, the revised version will appear on this page with an updated date. Material changes affecting existing clients will be communicated directly.</p>

<p class="muted">Last updated: 1 December 2026</p>
HTML,
    ],

    'terms' => [
        'title'          => 'Terms of engagement',
        'show_in_footer' => 1,
        'sort_order'     => 6,
        'meta_description' => 'Standard terms for using this website and for professional engagements with B M Mulay & Co., Chartered Accountants.',
        'content'        => <<<'HTML'
<p class="lead">These terms cover use of this website and the general basis on which we accept professional engagements. The specific scope, fee and deliverables for your work are set out in the engagement letter we issue.</p>

<h2>Website content</h2>
<p>The material on this site is general information about tax, GST and compliance. It is not professional advice on your facts, and it may not reflect the latest amendments or judicial decisions. Please do not act on an article without speaking to us or another qualified professional about your specific circumstances.</p>

<h2>Engagement letters</h2>
<p>No professional relationship arises until we issue a written engagement letter and you accept it. The letter sets out the scope, the information you will provide, the fee, and the deadlines. Work outside that scope is quoted separately.</p>

<h2>Your responsibilities</h2>
<ul>
  <li>Provide complete and accurate information and documents within the agreed timelines.</li>
  <li>Disclose all sources of income, assets and liabilities relevant to the engagement.</li>
  <li>Review computations and drafts sent to you and confirm them in writing before filing.</li>
  <li>Meet statutory payments — tax, interest, fees and penalties — directly unless we have agreed otherwise.</li>
</ul>
<p>Returns and submissions are prepared on the basis of the information you provide. If information is withheld or incorrect, the responsibility for the resulting demand, penalty or interest rests with the taxpayer.</p>

<h2>Fees and payment</h2>
<p>Fees are quoted in writing before work begins. Invoices are payable within seven days unless the engagement letter says otherwise. Government fees, portal charges and out-of-pocket expenses are billed at actuals. Work on a new year or a new matter may be paused where earlier invoices remain unpaid.</p>

<h2>Deadlines</h2>
<p>Statutory due dates are set by law. Where documents reach us close to a due date, we will make reasonable efforts to file in time but cannot guarantee it. Extensions announced by the government apply automatically and we will inform you when they do.</p>

<h2>Confidentiality</h2>
<p>We keep client information confidential in accordance with the ICAI Code of Ethics. Information may be disclosed where required by law, by a court, by a regulator, or with your consent.</p>

<h2>Professional standards and liability</h2>
<p>Our work is performed in accordance with the standards issued by the Institute of Chartered Accountants of India. Our liability in respect of an engagement is limited to the fee for that engagement, except where law provides otherwise. We are not liable for consequences arising from incomplete or inaccurate information supplied to us, or from a change in law after a filing is made.</p>

<h2>Governing law</h2>
<p>These terms are governed by the laws of India. Courts at Nagpur, Maharashtra have exclusive jurisdiction.</p>

<p class="muted">Last updated: 1 December 2026</p>
HTML,
    ],
];
