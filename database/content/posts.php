<?php
/**
 * Demo blog posts. Delete database/content/posts.php and set
 * 'seed_demo_content' => false in config.php for a blank install.
 *
 * Format: slug => [title, category slug, cover, excerpt, published date, featured, body HTML, tags]
 */

return [
    'itr-filing-ay-2026-27-checklist' => [
        'title'     => 'ITR filing for AY 2026-27: a complete document checklist',
        'category'  => 'income-tax',
        'cover'     => 'assets/img/blog/itr-1200.webp',
        'alt'       => 'Income tax return forms on a desk with a calculator and laptop',
        'excerpt'   => 'Form 16, AIS, capital gains, bank interest — here is everything to keep ready before you file, plus the deductions most salaried taxpayers forget.',
        'published' => '2026-06-02 09:30:00',
        'featured'  => 1,
        'tags'      => ['ITR', 'Salaried', 'AY 2026-27', 'Checklist'],
        'body'      => <<<'HTML'
<p>Every June we receive the same message: <em>"I think I have all my documents — can we file today?"</em> Usually we can. But the cases that take three weeks instead of three days are almost always missing one of the documents on this list.</p>

<p>Here is the checklist we send to every salaried and professional client for AY 2026-27, along with the reasons each item matters.</p>

<h2>1. Identity and bank details</h2>
<ul>
  <li>PAN card (name must match Aadhaar exactly — mismatches cause refund failures)</li>
  <li>Aadhaar, linked to PAN for e-verification</li>
  <li>All bank account numbers held during the year, with IFSC, and the one to be pre-validated for refund</li>
</ul>
<p>If you opened or closed an account during FY 2025-26, include both. Interest income on closed accounts is frequently missed.</p>

<h2>2. Income documents</h2>
<h3>Salary</h3>
<ul>
  <li>Form 16 Part A and Part B from every employer in FY 2025-26 — including a previous employer if you switched jobs</li>
  <li>Salary slips for March 2026, to reconcile allowances and perquisites</li>
  <li>Details of any exempt allowances: HRA, LTA, meal cards, telephone reimbursements</li>
</ul>
<p>If you changed jobs, the second employer usually does not consider the income already taxed by the first. The result is a shortfall that surfaces as a demand — this is one of the most common reasons a return needs revision.</p>

<h3>Interest and investments</h3>
<ul>
  <li>Bank interest certificates (savings and fixed deposits) for every account</li>
  <li>Interest from post office schemes, NBFC deposits and co-operative bank deposits</li>
  <li>Dividend received, with the broker or registrar statement</li>
</ul>
<p>Since dividend is now taxed in the recipient's hands with TDS at 10%, the gross figure belongs in the return even where tax was already deducted.</p>

<h3>Capital gains</h3>
<ul>
  <li>Broker capital gains statement for equity, mutual funds and derivatives (FY 2025-26)</li>
  <li>Property sale deed and purchase deed, with improvement and transfer costs</li>
  <li>Crypto and virtual digital asset transaction statements from every exchange</li>
</ul>
<p>For property, remember the indexation rules changed for transfers on or after 23 July 2024. If you sold a plot or flat in the last two years, the computation needs care — a simple subtraction of sale price minus cost price is usually wrong.</p>

<h2>3. Deductions and exemptions</h2>
<ul>
  <li>Life and health insurance premium receipts</li>
  <li>Children's tuition fee receipts (section 80C)</li>
  <li>Home loan interest certificate and principal repayment statement</li>
  <li>Section 80D medical insurance, including premiums paid for parents</li>
  <li>Donation receipts with the institution's PAN and 80G registration number</li>
  <li>Education loan interest certificate (section 80E)</li>
  <li>NPS contribution statement — 80CCD(1B) allows an extra ₹50,000</li>
</ul>

<blockquote>Deductions under 80C to 80U are available only under the old regime. Under the new regime, only the standard deduction, employer NPS contribution and a few specific items survive. We run both computations before recommending a regime, because the answer depends on your numbers, not on a general rule.</blockquote>

<h2>4. The AIS and TIS — read them before you file</h2>
<p>The Annual Information Statement is the department's own record of your financial year: interest, dividends, securities sales, foreign remittances, cash deposits and property purchases. Every year a handful of returns get flagged because the AIS shows a transaction the taxpayer forgot.</p>
<p>Download the AIS and TIS from the e-filing portal, compare it line by line with your documents, and raise a feedback request for anything incorrect. It is far easier to correct an AIS entry now than to explain it in a notice two years later.</p>

<h2>5. What we do with all of it</h2>
<ol>
  <li>Recompute total income independently of the Form 16, including all interest and gains.</li>
  <li>Compare the old and new regimes and show the difference in writing.</li>
  <li>Prepare the computation sheet and share it for your approval.</li>
  <li>File, e-verify with you, and hand over the acknowledgement.</li>
  <li>Track the refund until it lands in the pre-validated account.</li>
</ol>

<h2>Due dates and late filing</h2>
<p>For non-audit taxpayers, the AY 2026-27 return is due on <strong>31 July 2026</strong> (extended dates, if announced, will apply). After that a belated return can be filed up to 31 December 2026 with a late fee of ₹5,000 under section 234F (₹1,000 if income is within the exemption limit) plus interest. Losses other than house property cannot be carried forward from a belated return.</p>

<p>Send your documents in any order — we will tell you what is missing. Most complete files are filed within two working days.</p>
HTML,
    ],

    'gst-annual-return-gstr-9-9c' => [
        'title'     => 'GSTR-9 and 9C: how to close your GST year without a mismatch',
        'category'  => 'gst',
        'cover'     => 'assets/img/blog/gst-1200.webp',
        'alt'       => 'GST invoices and a laptop with charts on a small business desk',
        'excerpt'   => 'The annual return is where a year of small reconciliations shows up. A practical sequence for books-to-return matching, ITC reversal and the 9C certification.',
        'published' => '2026-11-18 10:00:00',
        'featured'  => 1,
        'tags'      => ['GST', 'GSTR-9', 'Reconciliation', 'Year-end'],
        'body'      => <<<'HTML'
<p>The annual GST return is not a form to fill on the last day. It is an audit of everything that was filed through the year, compared against your books. The firms that finish it comfortably in December start in October.</p>

<h2>Who must file GSTR-9</h2>
<ul>
  <li>Regular taxpayers with aggregate annual turnover above <strong>₹2 crore</strong> must file GSTR-9.</li>
  <li>Taxpayers with turnover up to ₹2 crore are exempt — but if you have claimed a refund, made a late registration, or the department has issued a notice, filing is still advisable.</li>
  <li>GSTR-9C (the reconciliation statement) applies above <strong>₹5 crore</strong> and requires a CA or CMA certification.</li>
  <li>Composition dealers file GSTR-9A; TDS deductors file GSTR-9B.</li>
</ul>

<h2>Start with three documents, not the portal</h2>
<ol>
  <li><strong>Audited or finalised books</strong> for the financial year — sales register, purchase register, expense ledgers with GST.</li>
  <li><strong>GSTR-1 and GSTR-3B summaries</strong> for all twelve months (all four quarters for QRMP filers).</li>
  <li><strong>GSTR-2B</strong> downloads for every month, consolidated into one statement.</li>
</ol>
<p>Everything else in this exercise is a comparison between these three.</p>

<h2>The reconciliation sequence that works</h2>
<h3>Step 1 — Outward supplies</h3>
<p>Match book turnover (excluding exempt and non-GST supplies) to GSTR-1 and then to GSTR-3B. Differences usually come from credit notes issued in a later period, amendments not carried through, or invoices raised in March and reported in April. Each difference needs a one-line explanation, not a rounding adjustment.</p>

<h3>Step 2 — Inward supplies and ITC</h3>
<p>Compare input tax credit claimed in GSTR-3B with credit available in GSTR-2B. The gap falls into three buckets:</p>
<ul>
  <li><strong>Timing</strong> — invoice received in March, reported by the supplier in April. Claim it in the next year and disclose the split in the annual return.</li>
  <li><strong>Ineligible credit</strong> — blocked under section 17(5), or credit on goods used for exempt supplies. Reverse it.</li>
  <li><strong>Supplier default</strong> — the invoice exists but the supplier never filed. Chase the supplier; do not silently absorb the credit.</li>
</ul>

<h3>Step 3 — Reverse charge and other liabilities</h3>
<p>Check RCM liabilities on freight, legal fees, director remuneration and imports of services. RCM is the item most often omitted from the annual return and the easiest for a departmental audit to spot.</p>

<h3>Step 4 — The 9C bridge</h3>
<p>GSTR-9C is a bridge between the audited financial statements and the annual return. Every difference in turnover, tax paid or ITC needs a written reconciliation. Auditors look at this statement before they look at anything else, because it shows whether the two sets of records were ever reconciled at all.</p>

<h2>Common mistakes we correct every year</h2>
<ul>
  <li>Reporting turnover gross of credit notes instead of net.</li>
  <li>Claiming ITC that appears in GSTR-2B after the cutoff for the year, without disclosing the timing difference.</li>
  <li>Ignoring interest under section 50 on delayed 3B payments — it is computed automatically on the portal and often differs from the books.</li>
  <li>Treating GSTR-9 as a summary to be copied from 3B, rather than a reconciliation.</li>
  <li>Missing the late fee, which now applies per return and can exceed the tax involved for small defaulters.</li>
</ul>

<blockquote>If your turnover is between ₹2 crore and ₹5 crore, you do not need 9C certification but you do need the reconciliation behind it. Prepare it anyway — it is the document that answers a notice two years later.</blockquote>

<h2>A realistic timeline</h2>
<table>
  <thead><tr><th>When</th><th>What to finish</th></tr></thead>
  <tbody>
    <tr><td>First week of October</td><td>Close books, finalise trial balance, download 2B for all months</td></tr>
    <tr><td>Mid-October</td><td>Outward and ITC reconciliation, list of supplier defaults to chase</td></tr>
    <tr><td>November</td><td>Draft 9 and 9C, review with auditor, reverse ineligible credit</td></tr>
    <tr><td>First half of December</td><td>File with buffer before the 31 December due date</td></tr>
  </tbody>
</table>
<p>Filing early also means that if the portal rejects a table or an HSNSAC summary mismatches, you have time to correct it without a late fee.</p>
HTML,
    ],

    'income-tax-notice-types-and-replies' => [
        'title'     => 'Got an income tax notice? Here is what each section actually means',
        'category'  => 'appeals-litigation',
        'cover'     => 'assets/img/blog/notice-1200.webp',
        'alt'       => 'Official envelope with a seal and reading glasses on a dark desk',
        'excerpt'   => 'From 143(1) intimations to 148 reassessment notices — what the department is asking, how long you have to reply, and what a good response looks like.',
        'published' => '2026-09-09 08:45:00',
        'featured'  => 0,
        'tags'      => ['Notices', 'Assessment', 'Appeals'],
        'body'      => <<<'HTML'
<p>A notice on the e-filing portal is an invitation to explain, not a verdict. The taxpayers who end up with a demand are rarely the ones with the most complicated affairs — they are the ones who did not reply, or replied without documents.</p>

<p>Here is how to read the first page of almost any income tax notice.</p>

<h2>Section 143(1) — intimation</h2>
<p>This is an automated comparison of your return against the department's records. It will show one of three things: <em>no adjustment</em>, a <em>refund</em>, or a <em>demand</em>. A demand at this stage is often arithmetic — a mismatch in TDS credit, interest under 234A/B/C, or a deduction claimed that the system did not expect.</p>
<p><strong>What to do:</strong> compare the intimation line by line with your computation. If the adjustment is wrong, file a rectification under section 154 or a response online within the window shown. Do not pay a disputed demand before checking — paying it can weaken your position later, and not paying it can attract interest.</p>

<h2>Section 139(9) — defective return</h2>
<p>The return was filed but the system found an inconsistency: tax audit details missing, a schedule incomplete, or a mismatch between the ITR form and the income reported. You usually have 15 days to correct it, extendable on request.</p>
<p><strong>What to do:</strong> correct and resubmit the same return. If the time limit lapses, the return is treated as never filed — which brings late fees and loss of carry-forward into play. This is the one notice to never sit on.</p>

<h2>Section 142(1) — enquiry before assessment</h2>
<p>A questionnaire. The officer wants information — bank statements, ledgers, details of a specific transaction, or an explanation of a large cash deposit. There is no demand yet.</p>
<p><strong>What to do:</strong> answer every point, in the same order, with numbered annexures. If a point needs more time, seek an adjournment in writing rather than leaving it unanswered.</p>

<h2>Section 143(2) — scrutiny</h2>
<p>Your case has been selected for detailed scrutiny. The notice is usually accompanied by a list of issues. Faceless assessment means most of this happens online through the National Faceless Assessment Centre.</p>
<p><strong>What to do:</strong> engage a professional early. Scrutiny is a written process with deadlines for submissions, and each submission becomes part of the record that the appellate authority will later read. A well-drafted first submission often closes the matter at the assessment stage.</p>

<h2>Section 148 — income escaping assessment</h2>
<p>The department believes income was not disclosed and proposes to reassess. Since the 2021 amendments there are two paths — 148A(b) show-cause and 148A(d) order — before a 148 notice is validly issued. The objections you raise at the 148A stage are frequently decisive.</p>
<p><strong>What to do:</strong> respond to the show-cause with facts and, where the information relied on is incorrect, evidence. If a 148 notice is issued, you can still file objections and ask for reasons to be disclosed.</p>

<h2>Section 156 — notice of demand</h2>
<p>The formal demand following an order. It carries a 30-day payment window. You can appeal within 30 days to the Commissioner (Appeals) and, in genuine hardship, apply for a stay of recovery.</p>

<h2>Section 271(1)(c) and 270A — penalties</h2>
<p>Penalty proceedings are separate from the assessment. Under 270A, under-reporting attracts 50% of the tax and misreporting 200%. A penalty notice requires a specific reply, and the quality of the assessment reply often determines the outcome.</p>

<h2>What a good reply looks like</h2>
<ol>
  <li><strong>A covering submission</strong> that states the facts, the issue and the legal position in plain language.</li>
  <li><strong>Point-wise responses</strong> numbered exactly as the notice.</li>
  <li><strong>An evidence index</strong> — every annexure labelled and referred to in the submission.</li>
  <li><strong>Case law</strong> only where it directly applies. A long list of unrelated judgments weakens a reply.</li>
  <li><strong>A record copy</strong> of everything filed, dated, kept for at least eight years.</li>
</ol>

<blockquote>Deadlines in notices are real. Most replies are due within 7 to 30 days of issue. If you are travelling or unwell, request an adjournment in writing before the date passes — that request itself protects you.</blockquote>

<p>If a notice has arrived, send us the notice number, the assessment year and a copy of the PDF. We will tell you within a day whether it needs a reply, a rectification, or simply a payment confirmation.</p>
HTML,
    ],

    'old-vs-new-tax-regime-ay-2026-27' => [
        'title'     => 'Old vs new tax regime for AY 2026-27: a worked comparison',
        'category'  => 'income-tax',
        'cover'     => 'assets/img/blog/planning-1200.webp',
        'alt'       => 'Couple reviewing an investment plan on a tablet with an advisor',
        'excerpt'   => 'The new regime is now the default, but it is not always cheaper. We run three real income profiles through both regimes to show where the crossover sits.',
        'published' => '2026-04-14 11:15:00',
        'featured'  => 0,
        'tags'      => ['Tax planning', 'Regime', 'Salaried'],
        'body'      => <<<'HTML'
<p>Since the new regime became the default for AY 2024-25, the question we hear most is a simple one: <em>"Should I switch?"</em> The answer depends on how much of your income currently escapes tax through deductions — and on how much of that you would actually keep up if the deduction disappeared.</p>

<p>Below are three profiles, run through both regimes with the slabs applicable for AY 2026-27. Figures are illustrative and rounded.</p>

<h2>How the regimes differ</h2>
<table>
  <thead><tr><th></th><th>Old regime</th><th>New regime (default)</th></tr></thead>
  <tbody>
    <tr><td>Standard deduction (salary)</td><td>₹50,000</td><td>₹75,000</td></tr>
    <tr><td>Chapter VI-A deductions (80C, 80D, 80G…)</td><td>Available</td><td>Not available</td></tr>
    <tr><td>HRA and LTA</td><td>Available</td><td>Not available</td></tr>
    <tr><td>Home loan interest on self-occupied property</td><td>Up to ₹2,00,000</td><td>Not available</td></tr>
    <tr><td>Rebate under 87A</td><td>Up to ₹12,500 (income ≤ ₹5,00,000)</td><td>Up to ₹60,000 (income ≤ ₹12,00,000)</td></tr>
    <tr><td>Slab structure</td><td>Three rates, exemption at ₹2,50,000</td><td>Seven rates, exemption at ₹4,00,000</td></tr>
  </tbody>
</table>

<h2>Profile 1 — Salaried, ₹9 lakh, modest deductions</h2>
<p>₹1.5 lakh under 80C, ₹25,000 under 80D, no HRA claim (own home, no loan interest).</p>
<ul>
  <li><strong>New regime:</strong> tax after standard deduction of ₹75,000 works out to roughly ₹32,500.</li>
  <li><strong>Old regime:</strong> after ₹50,000 standard deduction and ₹1.75 lakh of deductions, tax is roughly ₹44,200 (before cess).</li>
</ul>
<p><strong>Verdict:</strong> new regime, clearly. The higher standard deduction and wider slabs beat the deductions.</p>

<h2>Profile 2 — Salaried, ₹18 lakh, rent in Mumbai</h2>
<p>HRA of ₹4.8 lakh, 80C of ₹1.5 lakh, 80D of ₹50,000, home loan interest of ₹2 lakh on a second property.</p>
<ul>
  <li><strong>New regime:</strong> tax is roughly ₹1,71,000 (before cess).</li>
  <li><strong>Old regime:</strong> after HRA, 80C, 80D and the interest deduction, taxable income falls to around ₹9.7 lakh and tax is roughly ₹1,12,000.</li>
</ul>
<p><strong>Verdict:</strong> old regime, by a wide margin — the HRA exemption alone is worth more than the new regime's slab benefit at this income level.</p>

<h2>Profile 3 — Business owner, ₹30 lakh profit, no rent</h2>
<p>Books show ₹30 lakh of business income; the owner takes a salary of ₹6 lakh. Deductions under 80C and 80D total ₹2.2 lakh. No HRA.</p>
<ul>
  <li><strong>New regime:</strong> tax is roughly ₹4,60,000.</li>
  <li><strong>Old regime:</strong> after deductions, tax is roughly ₹5,85,000.</li>
</ul>
<p><strong>Verdict:</strong> new regime. At higher incomes the narrower old-regime slabs outweigh deductions unless the taxpayer has a large HRA or home loan interest claim.</p>

<h2>The crossover in one sentence</h2>
<p>Broadly, if your total deductions (including HRA and home loan interest) exceed roughly ₹4 to ₹4.5 lakh, the old regime usually wins. Below that, the new regime's higher exemption and standard deduction tend to win. Between ₹10 and ₹15 lakh of income the answer flips on small changes, so run the numbers.</p>

<h2>Practical notes</h2>
<ul>
  <li>Salaried taxpayers can switch every year in the return. Business owners with business income have a one-time switch back to the old regime and are then locked in.</li>
  <li>The choice is made per person, not per family. A spouse with HRA and a spouse with only 80C can take different regimes.</li>
  <li>Do not buy an insurance policy or a ULIP purely for the deduction. If the product does not otherwise make sense, the tax saved is smaller than the cost.</li>
  <li>Employers ask for a regime declaration at the start of the year. That declaration controls TDS, not your final liability — you can still choose differently in the return.</li>
</ul>

<blockquote>We compute both regimes for every client, every year, and send the comparison with the computation sheet. It takes ten minutes and has saved several clients more than the annual fee.</blockquote>
HTML,
    ],

        'gst-registration-for-startups' => [
        'title'     => 'GST registration for a new business: a step-by-step walkthrough',
        'category'  => 'gst',
        'cover'     => 'assets/img/blog/startup-1200.webp',
        'alt'       => 'Startup workspace with registration paperwork and a laptop',
        'excerpt'   => 'Thresholds, documents, Aadhaar authentication, the physical verification visit, and the mistakes that delay registration by weeks.',
        'published' => '2026-08-05 09:00:00',
        'featured'  => 0,
        'tags'      => ['GST', 'Startups', 'Registration'],
        'body'      => <<<'HTML'
<p>GST registration is one of the first formal steps for a new business, and one of the easiest to get wrong. A rejected application can cost two to three weeks, which is precisely the period in which you cannot raise a compliant invoice.</p>

<h2>First, do you actually need to register?</h2>
<ul>
  <li><strong>Goods:</strong> turnover above ₹40 lakh (₹20 lakh in special category states).</li>
  <li><strong>Services:</strong> turnover above ₹20 lakh (₹10 lakh in special category states).</li>
  <li><strong>Regardless of turnover:</strong> inter-state supplies, e-commerce sales through a platform, reverse charge liability, or a casual taxable person.</li>
  <li><strong>Voluntary:</strong> common for B2B services and exporters, who need input credit and a compliant invoice.</li>
</ul>

<h2>Documents to assemble before you start</h2>
<ul>
  <li>PAN of the business or promoter</li>
  <li>Aadhaar of the authorised signatory (with mobile linked for OTP)</li>
  <li>Proof of business place: electricity bill, rent agreement plus owner's NOC, or a municipal receipt</li>
  <li>Bank account proof: cancelled cheque or statement first page</li>
  <li>For companies: certificate of incorporation, MOA/AOA</li>
  <li>For firms: partnership deed or LLP agreement</li>
  <li>Photograph of the signatory and a digital signature for companies and LLPs</li>
</ul>
<p>The address proof is where most applications fail. The document must show the same address as the application, and the name on the electricity bill must connect to your occupancy — either you are the owner, or you have a rent agreement and NOC.</p>

<h2>The application, step by step</h2>
<ol>
  <li><strong>Part A</strong> on the GST portal: PAN, mobile, email, trade name, state and constitution.</li>
  <li><strong>ARN generated</strong> after OTP verification. Note this number; every follow-up uses it.</li>
  <li><strong>Part B</strong>: business details, principal and additional places of business, goods and services with HSN/SAC codes, bank details, and the authorised signatory.</li>
  <li><strong>Aadhaar authentication</strong> of the signatory. If successful, registration is usually granted quickly without a visit. If not, or if you opt out, physical verification applies.</li>
  <li><strong>Verification</strong>: an officer may visit the premises, or ask for additional documents through a clarification notice (ASMT-03 / REG-03). Reply within seven working days.</li>
  <li><strong>Certificate of registration</strong> arrives with GSTIN, and you can download the REG-06 certificate.</li>
</ol>

<h2>Common reasons applications get rejected</h2>
<ul>
  <li>Address on the rent agreement does not match the electricity bill.</li>
  <li>Photograph of the signatory is a selfie against a plain wall — the portal wants a proper passport-style photo.</li>
  <li>HSN codes inconsistent with the trade name or the nature of business.</li>
  <li>Aadhaar name differs from PAN by a middle name or initial.</li>
  <li>Bank proof is a passbook photo with the number obscured.</li>
  <li>Multiple registrations for the same PAN in the same state.</li>
</ul>

<h2>After registration</h2>
<ul>
  <li>Display the GSTIN on your invoices, signboard and website.</li>
  <li>Set up an invoice series that will not need amendment mid-year.</li>
  <li>Decide QRMP (quarterly return, monthly payment) if turnover is under ₹5 crore.</li>
  <li>Configure e-invoicing if turnover crosses ₹5 crore.</li>
  <li>Keep a monthly filing calendar — the first return is due even if there is no business.</li>
</ul>

<blockquote>A nil return is still a return. Businesses that register and then go quiet for a few months often receive a cancellation notice before their first invoice is ever raised.</blockquote>

<p>We file registrations with a fixed document checklist and a pre-verification review of every attachment, which is why our rejection rate on first submission is close to nil.</p>
HTML,
    ],

    'tax-audit-44ab-preparation' => [
        'title'     => 'Tax audit under section 44AB: preparing before your auditor arrives',
        'category'  => 'audit-assurance',
        'cover'     => 'assets/img/blog/audit-1200.webp',
        'alt'       => 'Chartered accountant reviewing ledgers with a laptop in a wood-panelled office',
        'excerpt'   => 'Who needs a tax audit, the documents that slow every audit down, and a four-week preparation plan that gets the report signed without a scramble.',
        'published' => '2026-07-21 10:30:00',
        'featured'  => 0,
        'tags'      => ['Audit', '44AB', 'Compliance'],
        'body'      => <<<'HTML'
<p>Every year, in the last week of September, a handful of clients call about a tax audit that should have started in July. The audit itself is rarely the problem; the scramble comes from records that were never closed.</p>

<h2>Who needs a tax audit</h2>
<ul>
  <li><strong>Businesses</strong> with turnover above ₹1 crore, or above ₹10 crore where cash receipts and payments are each within 5% of total receipts and payments.</li>
  <li><strong>Professionals</strong> with gross receipts above ₹50 lakh, or above ₹75 lakh where cash receipts are within 5%.</li>
  <li>Businesses declaring profit below the presumptive rate under 44AD/44ADA, subject to the income thresholds.</li>
  <li>Any person covered by the provisions even if turnover is lower, for example where accounts are not maintained as required.</li>
</ul>

<h2>The documents that delay every audit</h2>
<ol>
  <li><strong>Bank statements for all accounts</strong>, including the current account opened in June and forgotten.</li>
  <li><strong>Loan statements</strong> with sanction letters and the year-end balance confirmation.</li>
  <li><strong>Stock statements</strong> at year end, physically counted and valued consistently.</li>
  <li><strong>Fixed asset register</strong> with additions, disposals and depreciation working.</li>
  <li><strong>Related-party transaction list</strong> with the nature and value of each transaction.</li>
  <li><strong>GST returns versus books</strong> reconciliation for the year.</li>
  <li><strong>TDS returns and challans</strong> with the reconciliation to expense ledgers.</li>
  <li><strong>Statutory dues</strong> — PF, ESI, professional tax, GST — with payment proofs.</li>
</ol>
<p>Eight documents, and about eighty percent of audit delay sits in them.</p>

<h2>A four-week preparation plan</h2>
<table>
  <thead><tr><th>Week</th><th>Task</th></tr></thead>
  <tbody>
    <tr><td>Week 1</td><td>Close the books: all bank reconciliations, closing stock, provision for expenses, depreciation working.</td></tr>
    <tr><td>Week 2</td><td>Reconcile GST turnover and TDS with ledger balances; list differences with explanations.</td></tr>
    <tr><td>Week 3</td><td>Prepare the trial balance, P&amp;L and balance sheet; share ledgers with the auditor; fix round-off gaps.</td></tr>
    <tr><td>Week 4</td><td>Answer audit queries, sign the representation letter, review Form 3CD clause by clause before signing.</td></tr>
  </tbody>
</table>

<h2>Form 3CD clauses clients should read</h2>
<ul>
  <li><strong>Clause 21</strong> — amounts disallowable under sections 40, 40A and 43B. Cash payments above ₹10,000 to a single party in a day are a common disallowance.</li>
  <li><strong>Clause 26</strong> — section 43B items: statutory dues paid after the due date, which reverse the deduction.</li>
  <li><strong>Clause 27</strong> — CENVAT/GST credit and expense treatment.</li>
  <li><strong>Clause 31</strong> — loans and deposits in cash above ₹20,000, which are reportable and often trigger scrutiny.</li>
  <li><strong>Clause 44</strong> — expenditure on related persons.</li>
</ul>
<p>Reading these five clauses before signing is the cheapest risk review available to an owner.</p>

<h2>What a good audit report gives you</h2>
<p>Beyond compliance, a well-run audit produces a management letter — control gaps, unreconciled balances, slow-moving stock, receivables that will not recover. We deliver that letter alongside the signed report, because it is usually the more valuable document.</p>

<blockquote>Start the audit in July, not September. The cost is the same; the stress is not.</blockquote>
HTML,
    ],

    'freelancer-tax-guide-india' => [
        'title'     => 'The freelancer\'s tax guide: presumptive income, GST and TDS',
        'category'  => 'business-compliance',
        'cover'     => 'assets/img/blog/freelancer-1200.webp',
        'alt'       => 'Freelance designer working from a sunlit home desk',
        'excerpt'   => 'Section 44ADA, what counts as professional income, when GST applies to a freelancer, and how to handle foreign clients and 194J deductions.',
        'published' => '2026-10-02 09:15:00',
        'featured'  => 0,
        'tags'      => ['Freelancers', '44ADA', 'GST', 'TDS'],
        'body'      => <<<'HTML'
<p>Freelancers in India sit in an odd position: they are treated as professionals for some purposes and as businesses for others. The rules are manageable once you know which four questions matter.</p>

<h2>Question 1 — Which ITR form?</h2>
<p>If you have professional income and declare it on a presumptive basis under section 44ADA, ITR-4 usually applies. If you carry on a business rather than a profession, or have foreign assets, or capital gains beyond the simpler cases, ITR-3 is required. When in doubt, ITR-3 is the safer form.</p>

<h2>Question 2 — Can I use section 44ADA?</h2>
<p>Yes, if you are engaged in a profession listed in section 44AA(1) — legal, medical, engineering, architecture, accountancy, technical consultancy, interior decoration, or a notified profession — and gross receipts are within ₹50 lakh (₹75 lakh where cash receipts are within 5%).</p>
<ul>
  <li>You declare <strong>50% of gross receipts</strong> as income and no further expenses are needed.</li>
  <li>You are not required to maintain detailed books of account.</li>
  <li>You can voluntarily declare a higher proportion if that is actually more favourable, for example when you have a large home-loan interest claim elsewhere.</li>
  <li>Foreign clients count as receipts in the year you receive them, subject to the exchange rate on the date of receipt.</li>
</ul>
<p>Creative work is a grey area. Writers, editors, designers and photographers are often treated as business income (44AD, 8% presumptive, ₹2 crore / ₹3 crore limits) rather than professional income. Both can work; the wrong form cannot.</p>

<h2>Question 3 — Do I need GST?</h2>
<ul>
  <li><strong>Domestic clients:</strong> threshold of ₹20 lakh for services. Below that, registration is optional.</li>
  <li><strong>Exports of services:</strong> threshold applies, but once registered you file a LUT to export without paying IGST and can claim a refund of any unutilised credit.</li>
  <li><strong>Foreign clients paying in convertible foreign exchange:</strong> treated as export of service if the recipient is outside India, the place of supply is outside India, and payment is received in forex (or as permitted by RBI).</li>
  <li><strong>OIDAR / e-commerce operators:</strong> special rules apply, including for a freelancer selling through a foreign platform.</li>
</ul>
<p>Voluntary registration is often worth it when you buy equipment and software with GST — the credit can exceed the compliance cost.</p>

<h2>Question 4 — What about TDS?</h2>
<ul>
  <li>Clients deduct <strong>10% under section 194J</strong> on professional fees, and 2% under 194C on contract work.</li>
  <li>Deduction applies above ₹30,000 per year per payer for 194J. Check Form 26AS and AIS to match what was actually deducted.</li>
  <li>If your total income is below the taxable limit, file Form 15G/15H so the client does not deduct.</li>
  <li>Claim the credit in your return — mismatches between 26AS and your return are the single most common reason freelancers receive a notice.</li>
</ul>

<h2>A simple annual routine</h2>
<ol>
  <li><strong>Monthly:</strong> invoice with a clear description and GST breakup if registered; set aside 30% of each receipt in a separate account.</li>
  <li><strong>Quarterly:</strong> check TDS credits in 26AS, chase any missing certificate; file GST returns if registered.</li>
  <li><strong>Advance tax:</strong> pay on 15 June, 15 September, 15 December and 15 March — freelancers are liable, and interest under 234B/C adds up quickly.</li>
  <li><strong>Year end:</strong> prepare a receipts summary by client, reconcile with bank statements and 26AS, and file by 31 July.</li>
</ol>

<blockquote>Advance tax is the trap for first-year freelancers. A single large payment in March avoids interest under 234B and 234C, which can be a meaningful percentage of the tax itself.</blockquote>

<p>If your income is now consistently above ₹20 lakh, a conversation about a private limited company, a current account and a formal invoicing system usually pays for itself within a year.</p>
HTML,
    ],

    'payroll-tds-common-mistakes' => [
        'title'     => 'Payroll TDS: six mistakes that show up in every small company',
        'category'  => 'business-compliance',
        'cover'     => 'assets/img/blog/payroll-1200.webp',
        'alt'       => 'Salary register and payslips on an accounts desk',
        'excerpt'   => 'From duplicate deductions on job changes to forgotten perquisites, these are the payroll errors we correct most often during year-end reviews.',
        'published' => '2026-12-02 08:30:00',
        'featured'  => 0,
        'tags'      => ['Payroll', 'TDS', 'Form 16'],
        'body'      => <<<'HTML'
<p>Payroll compliance looks simple: deduct tax monthly, deposit it by the seventh, file the quarterly statement. In practice, most small companies make the same six mistakes, and each one shows up later as either a notice to the employee or a demand to the company.</p>

<h2>1. Not carrying forward the previous employer's income</h2>
<p>When an employee joins mid-year, the new employer must collect the Form 12B and consider the salary already paid and tax already deducted. If it does not, the year-end tax is under-deducted and the employee faces a shortfall when filing.</p>
<p><strong>Fix:</strong> make Form 12B part of onboarding, and re-run the annual projections when it arrives.</p>

<h2>2. Forgetting perquisites</h2>
<p>Company-provided accommodation, cars with driver, interest-free loans, ESOPs, club memberships and even a rent-free flat for a director all carry a taxable value. The common assumption is that if it is not in the payslip, it is not taxable. That assumption is wrong.</p>
<p><strong>Fix:</strong> maintain a perquisite register through the year and review it in the last quarter.</p>

<h2>3. Deducting 80C twice</h2>
<p>Employees declare investments in April, the employer gives the benefit, and then the same proof is submitted again as "additional" in January. Without a declaration register, double deductions are easy to miss.</p>
<p><strong>Fix:</strong> one declaration per employee per year, with proof attached, and a single owner for the register.</p>

<h2>4. Ignoring the regime choice</h2>
<p>The new regime is the default for TDS purposes, but an employee can opt for the old regime through the employer. Where the employer does not record the choice, TDS often ends up computed under the wrong regime — high or low.</p>
<p><strong>Fix:</strong> collect a written regime declaration at the start of the year and store it with the payroll file.</p>

<h2>5. Late filing of the quarterly statement</h2>
<p>Form 24Q is due by the last day of the month following the quarter. Late filing attracts ₹200 per day under section 234E, and a penalty under 271H for non-filing. Employees cannot see their TDS credit until the statement is filed and processed.</p>
<p><strong>Fix:</strong> build a calendar with 24Q, 26Q, challan deposits and Form 16 issue dates, and file at least five days early.</p>

<h2>6. Form 16 issued from the wrong data</h2>
<p>At year end, Form 16 must reflect the final quarterly statement. Where a correction statement was filed after Form 16 generation, the employee's 26AS and Form 16 disagree — and the mismatch lands in the employee's tax notice, not the company's.</p>
<p><strong>Fix:</strong> generate Form 16 only after the last 24Q is filed and processed, and re-issue if a correction is filed.</p>

<h2>A five-point year-end checklist</h2>
<ol>
  <li>Reconcile TDS payable in books with challans deposited and returns filed.</li>
  <li>Match 24Q deductee-wise totals to the payroll register.</li>
  <li>Collect and verify pending investment proofs before the January cut-off.</li>
  <li>Review perquisites, ESOPs and any interest-free loans.</li>
  <li>Generate Form 16 by 15 June, after the last statement is processed.</li>
</ol>

<blockquote>Every rupee of payroll TDS error eventually becomes either a notice to an employee or an interest charge to the company. Both are avoidable with a register and a calendar.</blockquote>

<p>We run a payroll compliance review for several small companies each February — it takes half a day and routinely finds issues worth more than the fee.</p>
HTML,
    ],
];
