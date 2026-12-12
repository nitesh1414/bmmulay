<?php
/**
 * Demo content (services, pages, team, testimonials, FAQs, settings).
 * Used by database/install.php when config 'seed_demo_content' is true.
 */

return [
    'settings' => [
        'site_name'        => 'B M Mulay & Co.',
        'tagline'          => 'Chartered Accountants · Nagpur',
        'hero_kicker'      => 'Chartered Accountants · Est. 1998 · Nagpur',
        'hero_title'       => 'Tax, GST and appeals, handled with care.',
        'hero_subtitle'    => 'Income tax returns, GST filings, audits and appellate representation for businesses, professionals and families across Maharashtra — accurate, on time, and explained in plain language.',
        'hero_image'       => 'assets/img/hero-1400.webp',
        'stat_1_value'     => '27+',
        'stat_1_label'     => 'Years advising clients',
        'stat_2_value'     => '4,800+',
        'stat_2_label'     => 'Returns filed each year',
        'stat_3_value'     => '₹120 Cr+',
        'stat_3_label'     => 'Assessments represented',
        'stat_4_value'     => '98%',
        'stat_4_label'     => 'Filings before due date',
        'phone'            => '+91 98220 11223',
        'phone_alt'        => '+91 712 244 5566',
        'whatsapp'         => '919822011223',
        'email'            => 'contact@bmmulay.com',
        'address_line'     => '2nd Floor, Shreeji Chambers, Kingsway Road',
        'city'             => 'Nagpur',
        'state'            => 'Maharashtra',
        'pincode'          => '440001',
        'hours'            => 'Mon – Sat · 10:00 am – 7:00 pm',
        'map_query'        => 'Kingsway Road, Sitabuldi, Nagpur, Maharashtra 440001',
        'about_short'      => 'B M Mulay & Co. is a Nagpur-based chartered accountancy firm advising families, professionals and growing businesses on income tax, GST, audit and appellate matters since 1998.',
        'footer_note'      => 'We file, we follow up, and we explain. One team for every tax year.',
        'linkedin'         => 'https://www.linkedin.com/',
        'facebook'         => 'https://www.facebook.com/',
        'instagram'        => 'https://www.instagram.com/',
        'registration_no'  => 'FRN 104782W',
        'announcement_bar' => 'ITR filing for AY 2026-27 is open · GST annual return GSTR-9 due 31 December',
    ],

    'home_blocks' => [
        [
            'block_key' => 'about',
            'label'     => 'About the firm',
            'title'     => 'A practice built on follow-through.',
            'subtitle'  => 'Most tax problems are not complicated — they are simply left unattended. We keep every filing, notice and appeal moving until it is closed.',
            'body'      => '<p>Founded in 1998 on Kingsway Road, Nagpur, B M Mulay &amp; Co. serves salaried professionals, traders, manufacturers, doctors, educators and technology companies. Our work sits at the intersection of compliance and commercial judgement.</p><p>We prepare every return in-house, review it twice before filing, and keep a written record of the position taken. If the department asks a question, the answer is already on file.</p><ul class="tick-list"><li>Dedicated engagement partner for every client</li><li>Digital document vault — no repeat paperwork</li><li>WhatsApp updates when a filing or order lands</li><li>Transparent, fixed-fee quotes before we start</li></ul>',
            'image'     => 'assets/img/office-1200.webp',
            'cta_label' => 'Talk to an advisor',
            'cta_url'   => 'contact',
            'sort_order'=> 1,
        ],
        [
            'block_key' => 'gst',
            'label'     => 'GST desk',
            'title'     => 'Monthly GST, without the month-end scramble.',
            'subtitle'  => 'Reconciliation, e-invoicing and refunds handled by a team that files over 300 GST returns a month.',
            'body'      => '<p>We reconcile your sales register against GSTR-2B before filing, flag mismatches while they are still fixable, and manage replies to departmental notices.</p>',
            'image'     => 'assets/img/blog/gst2-1200.webp',
            'cta_label' => 'See GST services',
            'cta_url'   => 'services',
            'sort_order'=> 2,
        ],
    ],

    'services' => [
        [
            'title' => 'Income Tax Return Filing',
            'slug'  => 'income-tax-return-filing',
            'category' => 'income-tax',
            'icon'  => 'document',
            'short_desc' => 'Accurate ITR preparation and filing for salaried individuals, businesses, and NRIs — with capital gains, house property and foreign income handled properly.',
            'description' => '<p>We prepare and file income tax returns for every taxpayer category — salaried employees, consultants, proprietors, partners, LLPs, private limited companies, charitable trusts and non-resident Indians.</p>
<h3>What the engagement covers</h3>
<ul><li>Review of Form 16, 26AS, AIS/TIS and bank interest certificates</li><li>Capital gains computation for shares, mutual funds, property and crypto assets</li><li>Old regime versus new regime comparison, year by year</li><li>Advance tax and self-assessment tax computation</li><li>E-verification and refund tracking until credit</li><li>Carry-forward of losses recorded correctly</li></ul>
<h3>Who this is for</h3>
<p>Salaried professionals with more than one income source, business owners with books to close, NRIs with Indian property or investments, and anyone who has previously received a defective-return notice.</p>
<blockquote>Every return is reviewed by a partner before upload. You receive a signed computation sheet and a copy of the acknowledgement for your records.</blockquote>',
            'bullet_points' => 'ITR-1 to ITR-7|Capital gains & crypto reporting|Old vs new regime comparison|NRI and foreign income|Refund follow-up',
            'price_note' => 'Fixed fee from ₹1,500',
            'is_featured' => 1,
            'sort_order' => 1,
        ],
        [
            'title' => 'GST Registration & Returns',
            'slug'  => 'gst-registration-returns',
            'category' => 'gst',
            'icon'  => 'receipt',
            'short_desc' => 'Registration, monthly and quarterly GST returns, GSTR-9/9C annual filing, e-invoicing and refund claims under one roof.',
            'description' => '<p>Our GST desk handles the full compliance cycle: applying for registration, setting up invoice series, filing GSTR-1 and GSTR-3B, reconciling GSTR-2B, and closing the year with GSTR-9 and 9C.</p>
<h3>Every month, we</h3>
<ul><li>Reconcile your purchase register with GSTR-2B and flag mismatches before they age</li><li>Verify HSN/SAC summaries and tax rates</li><li>File GSTR-1, GSTR-3B (or QRMP/IFF) within the due date</li><li>Track input credit that is blocked or ineligible</li><li>Maintain a notice register so nothing goes unanswered</li></ul>
<h3>Refunds and audits</h3>
<p>We prepare refund applications for inverted duty structure, exports and excess cash ledger balances, and represent clients during departmental audits and investigations.</p>',
            'bullet_points' => 'New registration & amendments|GSTR-1 / 3B / QRMP|GSTR-9 & 9C annual return|E-invoicing setup|Refund applications',
            'price_note' => 'Monthly plans from ₹2,000',
            'is_featured' => 1,
            'sort_order' => 2,
        ],
        [
            'title' => 'Appeals & Departmental Representation',
            'slug'  => 'appeals-representation',
            'category' => 'appeals',
            'icon'  => 'scales',
            'short_desc' => 'Replies to notices, rectification, CIT(A) and ITAT appeals, GST appeals and show-cause hearings — argued with the paperwork to back it up.',
            'description' => '<p>A notice is not a demand until it is answered badly. We draft fact-based replies, assemble the supporting evidence, and appear before assessing officers, the Commissioner (Appeals) and the Income Tax Appellate Tribunal.</p>
<h3>Matters we handle</h3>
<ul><li>Section 139(9) defective returns and 143(1) adjustments</li><li>Scrutiny assessments under 143(2) and 143(3)</li><li>Reassessment notices under 148 and faceless assessment proceedings</li><li>Penalty proceedings under 270A and 271(1)(c)</li><li>CIT(A) appeals, ITAT appeals and rectification under 154</li><li>GST show-cause notices, appeals and revocation of cancellation</li></ul>
<h3>How we prepare</h3>
<p>Before a hearing we prepare a written submission with a chronological factsheet, a legal matrix of the provisions relied on, and an evidence index. Clients receive a copy of every submission filed.</p>',
            'bullet_points' => 'Notice replies|Faceless assessments|CIT(A) & ITAT appeals|GST SCN & appeals|Penalty defence',
            'price_note' => 'Case-based fee, quoted upfront',
            'is_featured' => 1,
            'sort_order' => 3,
        ],
        [
            'title' => 'Statutory & Tax Audit',
            'slug'  => 'statutory-tax-audit',
            'category' => 'audit',
            'icon'  => 'shield',
            'short_desc' => 'Statutory audits under the Companies Act, tax audits under 44AB and internal reviews that stand up to scrutiny.',
            'description' => '<p>We conduct statutory audits, tax audits, GST audits and internal control reviews for private limited companies, LLPs, trusts and larger proprietorships.</p>
<h3>Audit approach</h3>
<ul><li>Planning meeting with the promoter and finance team before fieldwork</li><li>Risk-based sampling of revenue, purchases, related-party transactions and statutory dues</li><li>Independent confirmation of bank balances, loans and receivables</li><li>Management letter highlighting control gaps, not just compliance exceptions</li><li>Board-ready financial statements with complete schedules and notes</li></ul>
<h3>Deliverables</h3>
<p>Signed audit report and financial statements, Form 3CD tax audit report, reconciliation of books with GST returns, and a written list of observations with suggested actions.</p>',
            'bullet_points' => 'Companies Act statutory audit|Tax audit 44AB & Form 3CD|GST audit & reconciliation|Internal control review|Trust & society audit',
            'price_note' => 'Scoped after a short review call',
            'is_featured' => 1,
            'sort_order' => 4,
        ],
        [
            'title' => 'Bookkeeping & Accounting',
            'slug'  => 'bookkeeping-accounting',
            'category' => 'accounting',
            'icon'  => 'ledger',
            'short_desc' => 'Day-to-day books, bank reconciliation, payables and receivables tracking, and monthly management reports you can actually read.',
            'description' => '<p>Clean books make every other compliance task cheaper. We maintain your ledgers in Tally or Zoho Books, reconcile every bank account monthly, and produce a one-page MIS that shows where the business actually stands.</p>
<h3>Monthly deliverables</h3>
<ul><li>Sales, purchase and journal entries with supporting vouchers</li><li>Bank and credit card reconciliation</li><li>Creditor and debtor ageing</li><li>GST liability working and TDS payable summary</li><li>Profit &amp; loss, balance sheet and cash-flow statement</li><li>Variance commentary against the previous month and budget</li></ul>',
            'bullet_points' => 'Tally & Zoho Books|Bank reconciliation|Monthly MIS|Receivables follow-up|Year-end closing',
            'price_note' => 'From ₹4,000 per month',
            'is_featured' => 0,
            'sort_order' => 5,
        ],
        [
            'title' => 'Business Registration & Compliance',
            'slug'  => 'business-registration-compliance',
            'category' => 'compliance',
            'icon'  => 'building',
            'short_desc' => 'Company and LLP incorporation, partnership deeds, MSME and professional tax registration, and the annual filings that follow.',
            'description' => '<p>Starting up should not mean standing in queues. We handle incorporation and the first full year of statutory filings so the entity is compliant from day one.</p>
<h3>Registrations</h3>
<ul><li>Private limited company and LLP incorporation (SPICe+ / FiLLiP)</li><li>Partnership firm deed drafting and registration</li><li>MSME (Udyam), Shop &amp; Establishment, Professional Tax</li><li>PAN, TAN, GST and IEC applications</li><li>12A / 80G registration for charitable trusts</li></ul>
<h3>Annual compliance</h3>
<p>ROC annual returns (AOC-4, MGT-7), DIR-3 KYC for directors, LLP Form 8 and Form 11, and event-based filings such as share transfers and director changes.</p>',
            'bullet_points' => 'Pvt Ltd & LLP incorporation|MSME / Udyam|Shops & Establishment|ROC annual filings|Trust registration 12A / 80G',
            'price_note' => 'Incorporation from ₹7,500 + government fees',
            'is_featured' => 0,
            'sort_order' => 6,
        ],
        [
            'title' => 'TDS Returns & Payroll Compliance',
            'slug'  => 'tds-returns-payroll-compliance',
            'category' => 'compliance',
            'icon'  => 'users',
            'short_desc' => 'Quarterly TDS returns, Form 16 and 16A issue, salary structuring and provident fund compliance for growing teams.',
            'description' => '<p>Employment taxes are the most commonly mis-filed area for small companies. We set up the salary structure, compute TDS on salary, file quarterly statements and issue Form 16 on time.</p>
<h3>Scope</h3>
<ul><li>Salary structuring within the new and old regime</li><li>Monthly TDS computation and challan payment support</li><li>Quarterly 24Q, 26Q, 27Q and 27EQ statements</li><li>Form 16 / 16A generation and correction statements</li><li>Lower deduction certificates and 15G/15H handling</li><li>PF, ESI and professional tax registration and returns</li></ul>',
            'bullet_points' => '24Q / 26Q / 27Q returns|Form 16 & 16A|Salary structuring|PF & ESI compliance|Lower deduction certificates',
            'price_note' => 'From ₹1,200 per quarter',
            'is_featured' => 0,
            'sort_order' => 7,
        ],
        [
            'title' => 'Virtual CFO & Advisory',
            'slug'  => 'virtual-cfo-advisory',
            'category' => 'accounting',
            'icon'  => 'chart',
            'short_desc' => 'Monthly financial review, cash-flow forecasting, budgeting and fundraising support for founders who need a finance head without the full-time cost.',
            'description' => '<p>A virtual CFO engagement gives the promoter a finance partner for pricing, hiring, borrowing and expansion decisions — backed by numbers that reconcile.</p>
<h3>What we do each month</h3>
<ul><li>Review of P&amp;L, balance sheet and cash-flow against budget</li><li>Unit economics and contribution margin analysis</li><li>13-week rolling cash-flow forecast</li><li>Working capital and receivable cycle improvement</li><li>Project reports and CMA data for bank loans</li><li>Vendor, payroll and statutory cost control review</li></ul>',
            'bullet_points' => 'Monthly financial review|Cash-flow forecasting|Project reports & CMA|Loan documentation support|Pricing & margin analysis',
            'price_note' => 'Retainer based on scope',
            'is_featured' => 0,
            'sort_order' => 8,
        ],
    ],

    'team' => [
        [
            'name' => 'CA Bhalchandra M. Mulay',
            'designation' => 'Founder & Managing Partner',
            'qualifications' => 'FCA, B.Com, DISA (ICAI)',
            'bio' => 'Practising since 1998 with a focus on direct tax assessments, appellate work and family business restructuring. He has represented clients before assessing officers, the Commissioner (Appeals) and the ITAT.',
            'photo' => 'assets/img/team/avatar-bm.webp',
            'email' => 'bm@bmmulay.com',
            'sort_order' => 1,
        ],
        [
            'name' => 'CA Shweta Mulay',
            'designation' => 'Partner — Indirect Tax',
            'qualifications' => 'ACA, B.Com, GST Certification (ICAI)',
            'bio' => 'Leads the GST practice — registrations, monthly compliance, refunds, departmental audits and appeals. She has handled transition and legacy-credit matters for manufacturers and exporters.',
            'photo' => 'assets/img/team/avatar-sm.webp',
            'email' => 'shweta@bmmulay.com',
            'sort_order' => 2,
        ],
        [
            'name' => 'CA Rohan Kulkarni',
            'designation' => 'Partner — Audit & Assurance',
            'qualifications' => 'ACA, M.Com, CISA (pursuing)',
            'bio' => 'Handles statutory and tax audits with an emphasis on internal controls, revenue recognition and related-party disclosures for private companies and LLP groups.',
            'photo' => 'assets/img/team/avatar-rk.webp',
            'email' => 'rohan@bmmulay.com',
            'sort_order' => 3,
        ],
        [
            'name' => 'Adv. Anjali Patil',
            'designation' => 'Consultant — Litigation & Representation',
            'qualifications' => 'LL.B, Diploma in Taxation Law',
            'bio' => 'Drafts written submissions and appears in appellate matters, working alongside the CA team on evidence and legal grounds for income tax and GST disputes.',
            'photo' => 'assets/img/team/avatar-ap.webp',
            'email' => 'anjali@bmmulay.com',
            'sort_order' => 4,
        ],
    ],

    'testimonials' => [
        [
            'name' => 'Devendra Pande',
            'role' => 'Director, Pande Engineering Works, Nagpur',
            'quote' => 'We moved our GST and tax audit work here after a difficult year of mismatched returns. The reconciliation alone recovered credit we had written off, and we have not received a single mismatch notice since.',
            'rating' => 5,
            'sort_order' => 1,
        ],
        [
            'name' => 'Dr. Vaishnavi Tambe',
            'role' => 'Consultant Radiologist',
            'quote' => 'I send my documents on WhatsApp and get a signed computation back with the reasoning. For a doctor with two clinics and a house loan, that clarity is worth more than the fee.',
            'rating' => 5,
            'sort_order' => 2,
        ],
        [
            'name' => 'Nikhil Agrawal',
            'role' => 'Co-founder, Saanvi Retail Pvt Ltd',
            'quote' => 'They handled our incorporation, first GST registration and both statutory audits. When our bank asked for a project report, it was ready in four days. Rare responsiveness.',
            'rating' => 5,
            'sort_order' => 3,
        ],
        [
            'name' => 'Sunita Deshmukh',
            'role' => 'Salaried professional, Pune',
            'quote' => 'A 143(1) notice landed in March and I panicked. The team replied, followed up and got the adjustment reversed in six weeks — without my having to visit the office once.',
            'rating' => 5,
            'sort_order' => 4,
        ],
    ],

    'faqs' => [
        ['question' => 'What documents do I need for income tax return filing?', 'answer' => 'For salaried clients: PAN, Aadhaar, Form 16, bank interest certificates, rent receipts or loan interest certificate, and details of any capital gains or other income. For business clients we also need the previous year\'s audited accounts, trial balance, GST returns and bank statements. We share a tailored checklist after the first call.', 'category' => 'income-tax', 'sort_order' => 1],
        ['question' => 'Do I have to pay tax if my income is below the basic exemption limit?', 'answer' => 'Under the new regime for AY 2026-27, a resident individual generally does not pay tax up to ₹12,00,000 of total income because of the section 87A rebate. However, filing may still be required or advisable if you have foreign assets, deposited more than ₹1 crore in bank accounts, spent over ₹2 lakh on foreign travel, or need a tax return for a loan application.', 'category' => 'income-tax', 'sort_order' => 2],
        ['question' => 'What happens if I miss the ITR filing due date?', 'answer' => 'A belated return may be filed until 31 December of the assessment year, with a late fee under section 234F (₹5,000, or ₹1,000 if total income is within the basic exemption limit) and interest under section 234A. Losses other than house property cannot be carried forward, and you cannot switch between the old and new regimes.', 'category' => 'income-tax', 'sort_order' => 3],
        ['question' => 'Is GST registration compulsory for small businesses?', 'answer' => 'It is compulsory if turnover exceeds ₹40 lakh for goods or ₹20 lakh for services (₹20 lakh / ₹10 lakh in special category states), or if you make inter-state supplies, sell through an e-commerce operator, or are liable under the reverse charge mechanism. Voluntary registration can make sense for B2B suppliers who need to pass on input credit.', 'category' => 'gst', 'sort_order' => 4],
        ['question' => 'My GST return shows a notice. What should I do?', 'answer' => 'Do not ignore it. Most GST notices have a short reply window. Send us the notice reference number, return period and login credentials, and we will pull the relevant filings, prepare a reconciliation and file the reply through the portal before the due date.', 'category' => 'gst', 'sort_order' => 5],
        ['question' => 'How do you charge for appeals and assessments?', 'answer' => 'Appellate work is quoted case by case after we review the notice or order, the amount involved, and the nature of the disputed issue. The written quote is fixed before work begins, with a staged payment plan for matters that extend to the Tribunal.', 'category' => 'appeals', 'sort_order' => 6],
        ['question' => 'Can you work with clients outside Nagpur?', 'answer' => 'Yes. Roughly a third of our clients are in Mumbai, Pune, Bengaluru and Hyderabad, as well as NRIs in the Gulf and North America. Documents are exchanged through our secure upload link or WhatsApp, and hearings are largely faceless or video-based now.', 'category' => 'general', 'sort_order' => 7],
        ['question' => 'How quickly will I get an acknowledgement after filing?', 'answer' => 'Individual returns are typically filed within two working days of receiving complete documents. GST returns are filed at least three days before the statutory due date. Every filing is confirmed with the acknowledgement number, and e-verification is completed with you on the call.', 'category' => 'general', 'sort_order' => 8],
    ],

    'announcements' => [
        ['title' => 'ITR filing for AY 2026-27 is open', 'body' => 'Start early — capital gains and multiple Form 16 cases take longer. Send your documents and we will schedule a review slot.', 'link_url' => 'services/income-tax-return-filing', 'sort_order' => 1],
        ['title' => 'GSTR-9 / 9C due 31 December', 'body' => 'Annual GST return and reconciliation statement due date is approaching. Book a reconciliation review this month.', 'link_url' => 'services/gst-registration-returns', 'sort_order' => 2],
        ['title' => 'Tax audit reports due 30 September', 'body' => 'Companies and firms under 44AB should share trial balances by the first week of August for a stress-free audit.', 'link_url' => 'services/statutory-tax-audit', 'sort_order' => 3],
        ['title' => 'Advance tax instalment — 15 December', 'body' => 'Third instalment of advance tax for FY 2025-26 falls due on 15 December. Have your projected income ready.', 'link_url' => 'services/income-tax-return-filing', 'sort_order' => 4],
    ],

    'categories' => [
        ['name' => 'Income Tax', 'slug' => 'income-tax', 'description' => 'Returns, notices, deductions and planning under the Income-tax Act.', 'color' => '#12504E'],
        ['name' => 'GST', 'slug' => 'gst', 'description' => 'Registration, monthly returns, e-invoicing and departmental matters.', 'color' => '#1F6F8B'],
        ['name' => 'Appeals & Litigation', 'slug' => 'appeals-litigation', 'description' => 'Notice replies, assessments and appellate representation.', 'color' => '#8A6A2B'],
        ['name' => 'Audit & Assurance', 'slug' => 'audit-assurance', 'description' => 'Statutory, tax and internal audits that hold up.', 'color' => '#2C4A6B'],
        ['name' => 'Business Compliance', 'slug' => 'business-compliance', 'description' => 'Incorporation, ROC, payroll and year-round statutory work.', 'color' => '#5B4B8A'],
    ],
];
