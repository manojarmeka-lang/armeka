<?php
$pageTitle = 'Industries We Serve';
$pageDesc  = 'Armeka delivers technology-enabled services for BFSI, banks and NBFCs, fintech, insurance, retail and e-commerce, telecom and media, travel and hospitality, and the public sector.';
$pageSlug  = 'industries';
require __DIR__ . '/partials/header.php';

$INDUSTRIES = [
    [
        'id' => 'bfsi',
        'icon' => 'bank',
        'title' => 'Banking, Financial Services &amp; Insurance',
        'desc' => 'Comprehensive platform and service solutions for banks, NBFCs, microfinance institutions, lenders and fintechs — where compliance, security and customer trust are essential.',
        'points' => ['Customer onboarding and KYC support', 'Loan processing and disbursement support', 'Debt resolution and recovery engagement', 'Insurance servicing and claims support', 'Regulatory and compliance reporting'],
        'services' => ['Debt Resolution', 'B2B &amp; B2C Sales', 'Legal Solutions', 'Contact Centre'],
    ],
    [
        'id' => 'fintech',
        'icon' => 'cash-stack',
        'title' => 'Fintech &amp; Digital Lending',
        'desc' => 'Agile engagement and servicing operations for digital lenders and fintech platforms that need to scale customer communication quickly and stay compliant.',
        'points' => ['Customer acquisition and onboarding calls', 'Servicing and resolution engagement', 'Digital-first omnichannel support', 'AI-assisted quality and analytics'],
        'services' => ['B2C Sales', 'Debt Resolution', 'Omnichannel', 'AI QA'],
    ],
    [
        'id' => 'insurance',
        'icon' => 'shield-check',
        'title' => 'Insurance',
        'desc' => 'Customer engagement, servicing and back-office support across policy lifecycle operations.',
        'points' => ['Policy servicing support', 'Renewal and retention outreach', 'Claims documentation support', 'Customer query resolution'],
        'services' => ['Contact Centre', 'B2C Sales', 'Transcription &amp; Data'],
    ],
    [
        'id' => 'retail',
        'icon' => 'bag-check',
        'title' => 'Retail &amp; E-commerce',
        'desc' => 'Omnichannel customer support and back-office solutions for retail brands and e-commerce platforms.',
        'points' => ['Order management support', 'Customer query resolution', 'Returns and refund processing', 'Product data and loyalty support'],
        'services' => ['Contact Centre', 'Omnichannel', 'Transcription &amp; Data'],
    ],
    [
        'id' => 'telecom',
        'icon' => 'broadcast',
        'title' => 'Telecom &amp; Media',
        'desc' => 'Scalable customer interaction and support services for telecom operators and media companies.',
        'points' => ['Subscriber management support', 'Technical support', 'Billing and payment support', 'Retention and churn engagement'],
        'services' => ['Contact Centre', 'B2B &amp; B2C Sales', 'AI Bots'],
    ],
    [
        'id' => 'travel',
        'icon' => 'geo-alt',
        'title' => 'Travel &amp; Hospitality',
        'desc' => 'Reservation, customer support and back-office solutions for travel and hospitality businesses.',
        'points' => ['Reservation management support', 'Customer support', 'Feedback management', 'Loyalty and rewards support'],
        'services' => ['Contact Centre', 'Omnichannel', 'Transcription &amp; Data'],
    ],
    [
        'id' => 'government',
        'icon' => 'building',
        'title' => 'Government &amp; Public Sector',
        'desc' => 'Secure, compliant process management and citizen-service support for agencies and public sector undertakings.',
        'points' => ['Citizen service management', 'Data processing and digitisation', 'Document management', 'Helpline management'],
        'services' => ['Transcription &amp; Data', 'Contact Centre', 'Technology Solutions'],
    ],
    [
        'id' => 'enterprise',
        'icon' => 'grid-3x3-gap',
        'title' => 'Enterprise &amp; Shared Services',
        'desc' => 'Technology-enabled business process and operational support for organisations that need to scale service delivery.',
        'points' => ['Customer engagement operations', 'Back-office processing', 'Platform-led quality assurance', 'Analytics and reporting'],
        'services' => ['AI Platforms', 'Contact Centre', 'Technology Solutions'],
    ],
];
?>

<section class="page-hero page-hero-media">
  <img class="page-hero-bg" src="<?= e(asset('images/partner.jpg')) ?>" alt="" aria-hidden="true">
  <div class="container">
    <div class="page-hero-inner">
      <div class="breadcrumb"><a href="<?= e(url('/')) ?>">Home</a><i class="bi bi-chevron-right"></i><span>Industries</span></div>
      <span class="eyebrow">Industries &amp; Global Reach</span>
      <h1>Domain depth where it matters</h1>
      <p>We provide technology-enabled services across diverse sectors, serving clients in India, the UAE, Europe and the USA, with the deepest experience in financial services.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head center mb reveal">
      <span class="eyebrow">Sectors We Serve</span>
      <h2>Specialised solutions for each industry</h2>
      <p>Deep domain expertise lets us tailor platforms, workflows and teams to each sector's unique requirements.</p>
    </div>
    <div class="grid g-2">
      <?php foreach ($INDUSTRIES as $i => $ind): ?>
        <article class="card reveal d<?= $i % 2 ?>" id="<?= e($ind['id']) ?>">
          <div class="card-icon"><i class="bi bi-<?= $ind['icon'] ?>"></i></div>
          <h3><?= $ind['title'] ?></h3>
          <p><?= e($ind['desc']) ?></p>
          <ul class="tick-list" style="margin:16px 0;">
            <?php foreach ($ind['points'] as $pt): ?><li><i class="bi bi-check-circle-fill"></i><?= e($pt) ?></li><?php endforeach; ?>
          </ul>
          <div class="service-meta" style="margin-bottom:0;">
            <?php foreach ($ind['services'] as $sv): ?><span><?= $sv ?></span><?php endforeach; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head center mb reveal">
      <span class="eyebrow">Global Footprint</span>
      <h2>Localised expertise across geographies</h2>
      <p>Serving clients in multiple regions with the right language, compliance and operational context.</p>
    </div>
    <div class="showcase">
      <div class="reveal">
        <ul class="region-list" style="margin-top:0;">
          <li>
            <b>India</b>
            <p>Delivery for private and public sector banks, NBFCs, microfinance institutions and fintechs, with regional offices in Kolkata and Cochin alongside the Pune headquarters.</p>
          </li>
          <li>
            <b>UAE &amp; Middle East</b>
            <p>Customer engagement and back-office operations for enterprises across the Middle East, including multilingual and cross-border support.</p>
          </li>
          <li>
            <b>Europe &amp; USA</b>
            <p>Financial services, digital process outsourcing and technology-driven analytics for international clients.</p>
          </li>
        </ul>
      </div>
      <div class="showcase-media reveal d1">
        <figure class="media-figure is-visual">
          <img src="<?= e(asset('images/visuals/visual-delivery.svg')) ?>" alt="Diagram of Armeka's delivery network centred on Pune, with presence in the UAE, USA, Europe and Asia Pacific" loading="lazy">
          <figcaption class="media-caption"><b>Global delivery</b><span>Pune hub with regional coverage</span></figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<?php
$cta_eyebrow = 'Your sector';
$cta_title = 'Ready to go further in your industry?';
$cta_text = 'Whether you are in BFSI, fintech, retail, telecom or the public sector, we have the platforms and expertise to support your goals.';
$cta_primary_label = 'Start a Conversation';
$cta_primary_href = url('/contact');
$cta_secondary_label = 'Explore Our Services';
$cta_secondary_href = url('/services');
include __DIR__ . '/partials/cta.php';
?>
<?php require __DIR__ . '/partials/footer.php'; ?>
