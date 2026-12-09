<?php
$pageTitle = 'Services';
$pageDesc  = 'Armeka services: B2B sales, B2C sales, debt resolution solutions, legal solutions for financial services, transcription and data services, and complete contact centre solutions.';
$pageSlug  = 'services';
require __DIR__ . '/partials/header.php';

$SERVICES = [
    [
        'id' => 'b2b',
        'icon' => 'graph-up-arrow',
        'tag' => 'Sales Solution',
        'title' => 'B2B Sales Solutions',
        'desc' => 'Build qualified pipelines and support your sales organisation with structured, measurable B2B outreach — run on AIKYAM CRM so every prospect and follow-up is tracked.',
        'capabilities' => [
            'Lead generation and qualification',
            'Prospect outreach',
            'Appointment setting',
            'Inside sales support',
            'Sales follow-up',
            'CRM-supported sales workflows',
        ],
        'outcome' => 'A predictable, CRM-tracked pipeline with clear accountability from first contact to hand-off.',
        'image' => 'images/visuals/visual-crm.svg',
        'image_alt' => 'Illustration of the AIKYAM CRM dashboard used for B2B pipeline tracking',
        'caption' => 'Illustrative AIKYAM CRM view',
        'visual' => true,
    ],
    [
        'id' => 'b2c',
        'icon' => 'people',
        'tag' => 'Sales Solution',
        'title' => 'B2C Sales Solutions',
        'desc' => 'Reach consumers with respectful, well-timed outbound campaigns and onboarding journeys that support acquisition and improve conversion.',
        'capabilities' => [
            'Consumer outreach',
            'Outbound sales campaigns',
            'Customer acquisition support',
            'Customer onboarding and welcome calls',
            'Lead follow-up and conversion support',
            'Campaign reporting and optimisation',
        ],
        'outcome' => 'Higher-quality conversations across the customer lifecycle, measured campaign by campaign.',
        'image' => 'images/Armeka_bpo.jpg',
        'image_alt' => 'B2C outbound sales and customer engagement team',
        'caption' => 'Outbound engagement floor, Pune',
    ],
    [
        'id' => 'debt',
        'icon' => 'cash-coin',
        'tag' => 'Financial Services',
        'title' => 'Debt Resolution Solutions',
        'desc' => 'Responsible, compliant customer engagement for banks, NBFCs and lenders across the pre-due and post-due lifecycle — designed around professional, customer-centric resolution rather than aggressive recovery.',
        'capabilities' => [
            'Pre-due and post-due customer engagement',
            'Inbound and outbound resolution support',
            'Payment reminders',
            'Promise-to-pay tracking',
            'Case follow-up and reporting',
            'Customer-centric resolution workflows',
        ],
        'outcome' => 'Resolution that protects the customer relationship and your brand while keeping outreach compliant and documented.',
        'image' => 'images/visuals/visual-collections.svg',
        'image_alt' => 'Illustration of a collections pipeline board with promise-to-pay and field visit stages',
        'caption' => 'Illustrative collections pipeline',
        'visual' => true,
        'note' => 'All engagement follows responsible, compliant and professional customer practices, and applicable regulatory requirements.',
    ],
    [
        'id' => 'legal',
        'icon' => 'briefcase',
        'tag' => 'Financial Services',
        'title' => 'Legal Solutions for Financial Services',
        'desc' => 'Documented, process-driven support for the legal workflows that sit around financial services — prepared and tracked with the same discipline as the rest of your operations.',
        'capabilities' => [
            'Legal notice preparation and dispatch support',
            'Digital legal intimations',
            'Documentation and case tracking',
            'Litigation process coordination',
            'Financial-services legal workflow support',
        ],
        'outcome' => 'Well-documented, auditable legal processes with clear case visibility.',
        'image' => 'images/partner.jpg',
        'image_alt' => 'Armeka legal process and documentation support team',
        'caption' => 'Documentation and case coordination',
        'note' => 'Armeka provides process, documentation and coordination support. We do not provide legal advice on behalf of clients and do not act as their legal representatives.',
    ],
    [
        'id' => 'transcription',
        'icon' => 'file-earmark-text',
        'tag' => 'Data Services',
        'title' => 'Transcription &amp; Data Services',
        'desc' => 'Turn audio, calls and documents into structured, searchable, analytics-ready records — with AI assistance and human quality control where accuracy matters most.',
        'capabilities' => [
            'Audio transcription',
            'Business transcription',
            'Call transcription and summaries',
            'Data enrichment and validation',
            'Document digitisation',
            'Back-office data processing',
        ],
        'outcome' => 'Clean, usable data that feeds reporting, analytics and the AI platform.',
        'image' => 'images/visuals/visual-transcription.svg',
        'image_alt' => 'Illustration of a transcription workspace with audio player, transcript and redacted payment data',
        'caption' => 'Illustrative transcription workspace',
        'visual' => true,
    ],
    [
        'id' => 'contact-centre',
        'icon' => 'headset',
        'tag' => 'Complementary Offering',
        'title' => 'Complete Contact Centre Solutions',
        'desc' => 'The operation that brings it all together: skilled teams running inbound and outbound engagement on the Armeka platform, so you combine technology with human-led service rather than choosing between them.',
        'capabilities' => [
            'Inbound and outbound calling',
            'Customer service and enquiry handling',
            'Customer support operations',
            'Voice and digital engagement',
            'IVR and routing solutions',
            'AI-assisted quality assurance',
            'Training and performance monitoring',
            'Operational reporting',
        ],
        'outcome' => 'A contact centre that is measured end to end by the platform, with quality, training and reporting built in.',
        'image' => 'images/armeka.jpg',
        'image_alt' => 'Armeka contact centre operations floor in Pune',
        'caption' => 'Armeka operations floor, Pune',
    ],
];
?>

<section class="page-hero page-hero-media">
  <img class="page-hero-bg" src="<?= e(asset('images/Armeka_about.jpg')) ?>" alt="" aria-hidden="true">
  <div class="container">
    <div class="page-hero-inner">
      <div class="breadcrumb"><a href="<?= e(url('/')) ?>">Home</a><i class="bi bi-chevron-right"></i><span>Services</span></div>
      <span class="eyebrow">Our Services</span>
      <h1>Comprehensive business &amp; service portfolios</h1>
      <p>Full-spectrum support across communication channels and back-office operations — each service line delivered by trained teams and measured through the Armeka platform.</p>
    </div>
  </div>
</section>

<?php foreach ($SERVICES as $i => $s): $rev = ($i % 2 === 1); ?>
<section class="section<?= $i % 2 === 0 ? '' : ' section-alt' ?>" id="<?= e($s['id']) ?>">
  <div class="container">
    <div class="showcase<?= $rev ? ' reverse' : '' ?>">
      <div class="showcase-media reveal">
        <figure class="media-figure<?= !empty($s['visual']) ? ' is-visual' : '' ?>">
          <img src="<?= e(asset($s['image'])) ?>" alt="<?= e($s['image_alt']) ?>" loading="lazy">
          <figcaption class="media-caption"><b><?= e($s['title']) ?></b><span><?= e($s['caption']) ?></span></figcaption>
        </figure>
      </div>
      <div class="reveal d1">
        <span class="eyebrow"><?= e($s['tag']) ?></span>
        <h2><?= $s['title'] ?></h2>
        <p class="lead"><?= e($s['desc']) ?></p>
        <p class="mono-label" style="margin:18px 0 12px;">Key capabilities</p>
        <ul class="tick-list" style="margin-top:0;">
          <?php foreach ($s['capabilities'] as $c): ?>
            <li><i class="bi bi-check-circle-fill"></i><?= e($c) ?></li>
          <?php endforeach; ?>
        </ul>
        <p style="margin:6px 0 22px;font-size:.95rem;"><strong>What you get:</strong> <?= e($s['outcome']) ?></p>
        <?php if (!empty($s['note'])): ?>
          <p class="cert-note" style="margin-bottom:22px;"><i class="bi bi-info-circle"></i> <?= e($s['note']) ?></p>
        <?php endif; ?>
        <a class="btn btn-primary" href="<?= e(url('/contact')) ?>">Discuss Your Requirements <i class="bi bi-arrow-right btn-arrow"></i></a>
      </div>
    </div>
  </div>
</section>
<?php endforeach; ?>

<section class="section">
  <div class="container">
    <div class="section-head center mb reveal">
      <span class="eyebrow">How We Deliver</span>
      <h2>Our approach</h2>
      <p>A repeatable path from understanding your goals to continuously improving the outcome.</p>
    </div>
    <div class="steps">
      <div class="step reveal"><div class="step-num">01</div><h4>Understand</h4><p>We dive into your business challenges, objectives and compliance requirements.</p></div>
      <div class="step reveal d1"><div class="step-num">02</div><h4>Design</h4><p>We craft a tailored solution using our platforms, integrations and domain expertise.</p></div>
      <div class="step reveal d2"><div class="step-num">03</div><h4>Deploy</h4><p>We implement with trained teams and configure the platform to your workflows.</p></div>
      <div class="step reveal d3"><div class="step-num">04</div><h4>Optimise</h4><p>We improve continuously using analytics, AI insights and QA feedback loops.</p></div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head center mb reveal">
      <span class="eyebrow">Questions</span>
      <h2>Frequently asked</h2>
    </div>
    <div class="faq">
      <div class="faq-item reveal">
        <button class="faq-q" type="button" aria-expanded="false">Can Armeka combine the platform with our existing teams? <i class="bi bi-chevron-down"></i></button>
        <div class="faq-a"><p>Yes. You can licence AIKYAM CRM and VAAK AI and run them with your own teams, have Armeka operate the service for you, or adopt a hybrid model where you own the platform and we run the operations.</p></div>
      </div>
      <div class="faq-item reveal d1">
        <button class="faq-q" type="button" aria-expanded="false">How do you handle data security in regulated operations? <i class="bi bi-chevron-down"></i></button>
        <div class="faq-a"><p>Our practices are aligned to PCI DSS, ISO information-security and quality standards, and to ISO/IEC 42001:2023 for AI management. Security controls, access management and auditability are designed into the platform and the operation.</p></div>
      </div>
      <div class="faq-item reveal d2">
        <button class="faq-q" type="button" aria-expanded="false">Is AI used for quality and training as well as calls? <i class="bi bi-chevron-down"></i></button>
        <div class="faq-a"><p>Yes. VAAK AI supports speech analytics, summaries and sentiment insight, AI-powered QA analyses interactions against your scorecard, and the AI training system turns those insights into structured coaching and skill tracking.</p></div>
      </div>
      <div class="faq-item reveal d3">
        <button class="faq-q" type="button" aria-expanded="false">Which industries do you serve? <i class="bi bi-chevron-down"></i></button>
        <div class="faq-a"><p>Our strongest domain depth is in BFSI — banks, NBFCs, fintech and insurance — alongside lending, retail and e-commerce, telecom and media, travel and hospitality, and other sectors. See the <a href="<?= e(url('/industries')) ?>">industries</a> page for detail.</p></div>
      </div>
    </div>
  </div>
</section>

<?php
$cta_eyebrow = 'Custom solutions';
$cta_title = 'Need a solution tailored to you?';
$cta_text = 'Our team will work with you to create a service package that meets your unique business needs — combining the right platform modules with the right people.';
$cta_primary_label = 'Talk to Our Solutions Team';
$cta_primary_href = url('/contact');
$cta_secondary_label = 'Explore Our AI Platforms';
$cta_secondary_href = url('/platforms');
include __DIR__ . '/partials/cta.php';
?>
<?php require __DIR__ . '/partials/footer.php'; ?>
