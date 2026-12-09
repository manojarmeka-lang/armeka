<?php
$pageTitle = 'About Armeka Group';
$pageDesc  = 'Armeka Group is a technology-led business group combining AI platforms, intelligent customer engagement and contact centre operations across India, the UAE and the USA.';
$pageSlug  = 'about';
require __DIR__ . '/partials/header.php';
?>

<section class="page-hero page-hero-media">
  <img class="page-hero-bg" src="<?= e(asset('images/armeka.jpg')) ?>" alt="" aria-hidden="true">
  <div class="container">
    <div class="page-hero-inner">
      <div class="breadcrumb"><a href="<?= e(url('/')) ?>">Home</a><i class="bi bi-chevron-right"></i><span>About</span></div>
      <span class="eyebrow">About Us</span>
      <h1>A technology-led group, built for better business outcomes</h1>
      <p>Armeka Group combines AI-powered platforms, intelligent customer engagement and complete contact centre solutions to help businesses improve customer experiences, streamline operations and scale with confidence.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="split">
      <div class="reveal">
        <span class="eyebrow">Our Story</span>
        <h2>From business services to an AI platform company</h2>
        <p class="lead">Armeka Group is a diversified business group with deep roots in business process services and a clear, technology-first direction.</p>
        <p>Our teams build and operate proprietary platforms — AIKYAM CRM and VAAK AI — and deliver the calling, sales, debt resolution, legal, transcription and data operations that run on top of them. That combination of technology, people and domain knowledge is what allows us to serve regulated, high-volume industries with confidence.</p>
        <p>With a 2,500+ Pune operational capacity across 36,000 sq. ft. and a footprint that spans PAN India, the UAE and the USA, we support domestic and international clients with scalable, measurable delivery.</p>
        <ul class="tick-list">
          <li><i class="bi bi-patch-check-fill"></i> PAN India, UAE and USA operations</li>
          <li><i class="bi bi-patch-check-fill"></i> AI-powered platform and delivery model</li>
          <li><i class="bi bi-patch-check-fill"></i> PCI DSS and ISO aligned, incl. ISO/IEC 42001:2023</li>
          <li><i class="bi bi-patch-check-fill"></i> Multilingual, cross-border capabilities</li>
        </ul>
      </div>
      <div class="showcase-media reveal d1">
        <figure class="media-figure">
          <img src="<?= e(asset('images/armeka.jpg')) ?>" alt="Armeka teams and operations" loading="lazy">
          <figcaption class="media-caption"><b>Pune delivery centre</b><span>2,500+ operational capacity</span></figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head center mb reveal">
      <span class="eyebrow">What Drives Us</span>
      <h2>Our values</h2>
      <p>The principles behind every engagement and every line of platform code.</p>
    </div>
    <div class="grid g-4">
      <article class="card reveal"><div class="card-icon"><i class="bi bi-gem"></i></div><h3>Operational Excellence</h3><p>We hold every process and service to the highest standard, measured and improved continuously.</p></article>
      <article class="card reveal d1"><div class="card-icon"><i class="bi bi-cpu"></i></div><h3>Innovation First</h3><p>We invest in AI and automation to keep our clients ahead of changing customer expectations.</p></article>
      <article class="card reveal d2"><div class="card-icon"><i class="bi bi-heart"></i></div><h3>Customer Centricity</h3><p>We place clients and their customers at the centre of everything we design and deliver.</p></article>
      <article class="card reveal d3"><div class="card-icon"><i class="bi bi-people"></i></div><h3>People First</h3><p>We invest in our people through training, coaching and the AI-powered enablement platform.</p></article>
    </div>
  </div>
</section>

<section class="section" id="group-companies">
  <div class="container">
    <div class="section-head center mb reveal">
      <span class="eyebrow">Group Companies</span>
      <h2>Three specialised companies working in synergy</h2>
      <p>Each company brings a distinct strength; together they deliver end-to-end, platform-led solutions worldwide.</p>
    </div>
    <div class="group-grid">
      <?php foreach ($GROUPS as $i => $g): ?>
        <article class="group-card reveal d<?= $i ?>">
          <div class="card-icon"><i class="bi bi-<?= e($g['icon']) ?>"></i></div>
          <h3><?= e($g['name']) ?></h3>
          <p><?= e($g['desc']) ?></p>
          <div class="group-tags"><?php foreach ($g['tags'] as $t): ?><span><?= e($t) ?></span><?php endforeach; ?></div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head center mb reveal">
      <span class="eyebrow">Our Presence</span>
      <h2>Headquartered in Pune, delivering globally</h2>
      <p>Headquartered in Pune with regional offices across India and international operations.</p>
    </div>
    <div class="presence">
      <div class="reveal">
        <figure class="media-figure is-visual">
          <img src="<?= e(asset('images/visuals/visual-delivery.svg')) ?>" alt="Diagram of Armeka's delivery network centred on Pune, with presence in the UAE, USA, Europe and Asia Pacific" loading="lazy">
          <figcaption class="media-caption"><b>Delivery network</b><span>India · UAE · USA</span></figcaption>
        </figure>
      </div>
      <div class="reveal d1">
        <ul class="location-list">
          <li><div><b>Pune</b><small>Headquarters and primary delivery centre — 2,500+ operational capacity across 36,000 sq. ft.</small></div><em>HQ</em></li>

          <li><div><b>Kolkata</b><small>Regional office supporting domestic delivery.</small></div><em>India</em></li>
          <li><div><b>Cochin</b><small>Regional office supporting domestic delivery.</small></div><em>India</em></li>
          <li><div><b>UAE &amp; Middle East</b><small>Customer engagement and back-office operations, including multilingual and cross-border support.</small></div><em>International</em></li>
          <li><div><b>USA &amp; Europe</b><small>Financial services, digital process outsourcing and technology-driven analytics.</small></div><em>International</em></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section" id="certifications">
  <div class="container">
    <div class="section-head center mb reveal">
      <span class="eyebrow">Certifications, Accreditations &amp; Compliance</span>
      <h2>Compliance we build on, not around</h2>
      <p>Our operations and platforms are aligned to recognised standards for security, quality, customer satisfaction and responsible AI management.</p>
    </div>

    <div class="cert-grid">
      <?php foreach ($CERTIFICATIONS as $i => $c): ?>
        <article class="cert-card reveal d<?= $i % 4 ?><?= !empty($c['highlight']) ? ' highlight' : '' ?>">
          <i class="bi bi-<?= e($c['icon']) ?>"></i>
          <h4><?= e($c['code']) ?></h4>
          <p><?= e($c['name']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="grid g-2 mt-5" style="align-items:start;">
      <div class="reveal">
        <h3>What each standard covers</h3>
        <ul class="tick-list" style="margin-top:16px;">
          <li><i class="bi bi-shield-check"></i> <span><strong>PCI DSS</strong> — Payment Card Industry Data Security Standard for secure handling of payment card data.</span></li>
          <li><i class="bi bi-award"></i> <span><strong>ISO 9001</strong> — Quality Management Systems governing consistent service delivery.</span></li>
          <li><i class="bi bi-shield-lock"></i> <span><strong>ISO 27001</strong> — Information Security Management for systems, networks and data.</span></li>
          <li><i class="bi bi-emoji-smile"></i> <span><strong>ISO 10002</strong> — Customer satisfaction and complaints handling.</span></li>
          <li><i class="bi bi-cpu"></i> <span><strong>ISO/IEC 42001:2023</strong> — the international standard for an <strong>Artificial Intelligence Management System (AIMS)</strong>. It is distinct from ISO 27001 and governs how AI systems are responsibly developed, deployed and monitored.</span></li>
        </ul>
      </div>
      <div class="reveal d1">
        <div class="cert-note" style="margin-top:0;">
          <i class="bi bi-info-circle"></i> <strong>Certification accuracy:</strong> certification status, the applicable legal entity, the certification scope and the validity of each certificate should be confirmed against current certificates before publication. A standard and a certification are not the same thing; where a standard is referenced, it reflects the framework we align to. Certificate details are available on request.
          <div style="margin-top:12px;">Contact: <a href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a></div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$cta_eyebrow = 'Partner with Armeka';
$cta_title = 'Let’s build your next capability together';
$cta_text = 'Discover how our platforms and people across BPO, technology and consulting can drive your business forward.';
$cta_primary_label = 'Talk to Our Solutions Team';
$cta_primary_href = url('/contact');
$cta_secondary_label = 'Explore Our AI Platforms';
$cta_secondary_href = url('/platforms');
include __DIR__ . '/partials/cta.php';
?>
<?php require __DIR__ . '/partials/footer.php'; ?>
