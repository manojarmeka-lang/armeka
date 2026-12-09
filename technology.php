<?php
$pageTitle = 'Technology Solutions';
$pageDesc  = 'How Armeka connects proprietary AI platforms, automation and integration services with operational delivery — CRM, speech analytics, QA, bots, omnichannel, CCaaS and UCaaS.';
$pageSlug  = 'technology';
require __DIR__ . '/partials/header.php';

$STACK = [
    ['icon' => 'grid-1x2', 'type' => 'Proprietary platform', 'title' => 'CRM &amp; workflow technology', 'desc' => 'AIKYAM CRM is our proprietary customer and operations platform, underpinning calling, campaigns, workflows and reporting.'],
    ['icon' => 'soundwave', 'type' => 'Proprietary platform', 'title' => 'AI &amp; conversational intelligence', 'desc' => 'VAAK AI delivers speech analytics, summaries and sentiment insight that feed directly into quality and coaching.'],
    ['icon' => 'file-earmark-text', 'type' => 'Proprietary + services', 'title' => 'Speech analytics &amp; transcription', 'desc' => 'Call transcription with AI summarisation, plus human-verified transcription where accuracy and context matter.'],
    ['icon' => 'clipboard-check', 'type' => 'Proprietary platform', 'title' => 'Quality monitoring &amp; training', 'desc' => 'Automated QA scoring and an AI training system that turn quality data into structured coaching.'],
    ['icon' => 'robot', 'type' => 'Configured &amp; integrated', 'title' => 'AI-powered bots', 'desc' => 'Voice and conversational bots configured, integrated and tuned to your journeys and escalation rules.'],
    ['icon' => 'broadcast', 'type' => 'Integrated channels', 'title' => 'Omnichannel engagement', 'desc' => 'Voice, IVR, WhatsApp Business, SMS, email and live chat connected into one orchestrated experience.'],
    ['icon' => 'headset', 'type' => 'Contact centre technology', 'title' => 'Contact centre platforms', 'desc' => 'Dialling, routing and interaction management across inbound and outbound operations.'],
    ['icon' => 'cloud', 'type' => 'Service model', 'title' => 'CCaaS &amp; UCaaS', 'desc' => 'Contact Centre as a Service and Unified Communications as a Service delivered and managed for you.'],
];
?>

<section class="page-hero page-hero-media">
  <img class="page-hero-bg" src="<?= e(asset('images/Armeka_bpo.jpg')) ?>" alt="" aria-hidden="true">
  <div class="container">
    <div class="page-hero-inner">
      <div class="breadcrumb"><a href="<?= e(url('/')) ?>">Home</a><i class="bi bi-chevron-right"></i><span>Technology</span></div>
      <span class="eyebrow">Technology &amp; Digital Solutions</span>
      <h1>Technology that carries the operation</h1>
      <p>Armeka connects proprietary AI platforms, automation and integration services with human-led delivery. Here is what we build, what we integrate, and how the two come together.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="split">
      <div class="reveal">
        <span class="eyebrow">The Relationship</span>
        <h2>Platforms, automation and operations — connected</h2>
        <p class="lead">Our technology strategy is simple: own the intelligence layer, integrate the rest, and deliver it all through teams who are trained on it.</p>
        <p>AIKYAM CRM and VAAK AI form the proprietary core. Around them, AI-powered automation and configured integrations extend capability across channels, while our delivery teams operate the whole system with quality and accountability.</p>
        <ul class="tick-list">
          <li><i class="bi bi-cpu"></i> <span><strong>Proprietary platforms</strong> — built and owned by Armeka (AIKYAM CRM, VAAK AI).</span></li>
          <li><i class="bi bi-gear"></i> <span><strong>Implementation &amp; integration services</strong> — we configure, integrate and manage the wider stack.</span></li>
          <li><i class="bi bi-diagram-3"></i> <span><strong>Third-party technology</strong> — certain channels and cloud services depend on partner platforms, confirmed per deployment.</span></li>
        </ul>
        <a class="btn btn-primary" href="<?= e(url('/platforms')) ?>">See the AI Platforms <i class="bi bi-arrow-right btn-arrow"></i></a>
      </div>
      <div class="showcase-media reveal d1">
        <figure class="media-figure is-visual">
          <img src="<?= e(asset('images/visuals/visual-architecture.svg')) ?>" alt="Diagram showing channels feeding AIKYAM CRM, which powers intelligence modules and operational teams" loading="lazy">
          <figcaption class="media-caption"><b>Platform architecture</b><span>Channels · CRM · intelligence · operations</span></figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head center mb reveal">
      <span class="eyebrow">Technology Stack</span>
      <h2>Capabilities across the stack</h2>
      <p>Each capability is clearly labelled so you know what is proprietary, what we implement, and what depends on partner technology.</p>
    </div>
    <div class="services-grid">
      <?php foreach ($STACK as $i => $s): ?>
        <article class="service-card reveal d<?= $i % 3 ?>">
          <div class="card-icon"><i class="bi bi-<?= $s['icon'] ?>"></i></div>
          <span class="platform-tag" style="display:inline-block;margin-bottom:12px;"><?= $s['type'] ?></span>
          <h3><?= $s['title'] ?></h3>
          <p><?= $s['desc'] ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head center mb reveal">
      <span class="eyebrow">Cloud &amp; Managed Services</span>
      <h2>CCaaS and UCaaS, delivered for you</h2>
      <p>Where cloud models fit better than on-premise, we deliver and manage them as services.</p>
    </div>
    <div class="grid g-2">
      <article class="card reveal">
        <div class="card-icon"><i class="bi bi-cloud"></i></div>
        <h3>CCaaS — Contact Centre as a Service</h3>
        <p>Cloud-based customer interaction management that enables scalable, flexible contact centre operations with advanced analytics.</p>
        <ul class="tick-list">
          <li><i class="bi bi-check-circle-fill"></i> Scalable infrastructure</li>
          <li><i class="bi bi-check-circle-fill"></i> Omnichannel routing</li>
          <li><i class="bi bi-check-circle-fill"></i> Real-time monitoring</li>
          <li><i class="bi bi-check-circle-fill"></i> Advanced analytics</li>
        </ul>
      </article>
      <article class="card reveal d1">
        <div class="card-icon"><i class="bi bi-broadcast"></i></div>
        <h3>UCaaS — Unified Communications as a Service</h3>
        <p>A unified communications platform for distributed teams, integrating voice, video, messaging and collaboration tools.</p>
        <ul class="tick-list">
          <li><i class="bi bi-check-circle-fill"></i> Voice and video calling</li>
          <li><i class="bi bi-check-circle-fill"></i> Team messaging and presence</li>
          <li><i class="bi bi-check-circle-fill"></i> File sharing and collaboration</li>
          <li><i class="bi bi-check-circle-fill"></i> Integration APIs</li>
        </ul>
      </article>
    </div>
  </div>
</section>

<section class="band-navy section">
  <div class="container">
    <div class="section-head center mb reveal">
      <span class="eyebrow">Deployment</span>
      <h2>Choose how you want to run it</h2>
      <p>Licence the platform, have us run the operation, or split it — the same AI stack underneath.</p>
    </div>
    <div class="grid g-3">
      <article class="card reveal" style="background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.16);">
        <div class="card-icon" style="background:rgba(255,255,255,.10);color:#6fe6d6;"><i class="bi bi-cloud"></i></div>
        <h3 style="color:#fff;">Platform licence</h3>
        <p style="color:rgba(255,255,255,.8);">Deploy AIKYAM CRM and VAAK AI on our cloud, your cloud or a hybrid model, and run engagement with your own teams.</p>
      </article>
      <article class="card reveal d1" style="background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.16);">
        <div class="card-icon" style="background:rgba(255,255,255,.10);color:#6fe6d6;"><i class="bi bi-headset"></i></div>
        <h3 style="color:#fff;">Managed services</h3>
        <p style="color:rgba(255,255,255,.8);">Our Pune delivery centre operates the platform for you — calling, sales, debt resolution, legal, transcription and data.</p>
      </article>
      <article class="card reveal d2" style="background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.16);">
        <div class="card-icon" style="background:rgba(255,255,255,.10);color:#6fe6d6;"><i class="bi bi-intersect"></i></div>
        <h3 style="color:#fff;">Hybrid</h3>
        <p style="color:rgba(255,255,255,.8);">You own the platform and the data; we run the operations, the AI engines and the continuous improvement cycle.</p>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="split">
      <div class="reveal">
        <span class="eyebrow">Trust &amp; Governance</span>
        <h2>Security and responsible AI by design</h2>
        <p class="lead">The platform is built for regulated industries, where data protection, auditability and responsible AI are non-negotiable.</p>
        <ul class="tick-list">
          <li><i class="bi bi-lock"></i> Encryption in transit and at rest, with role-based access</li>
          <li><i class="bi bi-shield-check"></i> PCI DSS aligned handling of payment and customer data</li>
          <li><i class="bi bi-cpu"></i> AI practices aligned to ISO/IEC 42001:2023 (AIMS)</li>
          <li><i class="bi bi-diagram-3"></i> Human-in-the-loop controls and reviewable decisions</li>
        </ul>
      </div>
      <div class="reveal d1">
        <div class="chip-row">
          <span class="chip"><i class="bi bi-shield-check"></i> PCI DSS</span>
          <span class="chip"><i class="bi bi-award"></i> ISO 9001</span>
          <span class="chip"><i class="bi bi-shield-lock"></i> ISO 27001</span>
          <span class="chip"><i class="bi bi-emoji-smile"></i> ISO 10002</span>
          <span class="chip teal"><i class="bi bi-cpu"></i> ISO/IEC 42001:2023</span>
        </div>
        <p class="cert-note" style="margin-top:20px;"><i class="bi bi-info-circle"></i> Certification status, applicable legal entity, scope and validity should be confirmed against current certificates. <a href="<?= e(url('/about#certifications')) ?>">View compliance details</a>.</p>
      </div>
    </div>
  </div>
</section>

<?php
$cta_eyebrow = 'Architecture review';
$cta_title = 'Discuss your technology requirements';
$cta_text = 'Tell us how your operations run today. We will recommend the right mix of proprietary platform, integrations and managed delivery.';
$cta_primary_label = 'Talk to Our Solutions Team';
$cta_primary_href = url('/contact');
$cta_secondary_label = 'Request a Platform Demo';
$cta_secondary_href = url('/contact#demo');
include __DIR__ . '/partials/cta.php';
?>
<?php require __DIR__ . '/partials/footer.php'; ?>
