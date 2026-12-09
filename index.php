<?php
$pageTitle = 'Responsible Operations, Powered by AI';
$pageDesc  = 'Armeka Group combines proprietary AI platforms with trained teams to run credit management, contact centre, sales, debt resolution, legal and data operations for regulated businesses across India, the UAE and the USA.';
$pageSlug  = 'index';
require __DIR__ . '/partials/header.php';
?>

<section class="hero">
  <img class="hero-img" src="<?= e(asset('images/Armeka_bpo.jpg')) ?>" alt="Armeka Group operations floor in Pune with enterprise teams" fetchpriority="high">
  <div class="container">
    <div class="hero-content">
      <p class="hero-kicker">Armeka Group &middot; India &middot; UAE &middot; USA</p>
      <h1>Intelligent platforms.<br>Responsible operations.<br>Measurable outcomes.</h1>
      <p class="hero-sub">Armeka combines proprietary AI platforms with trained, governed teams to run credit management, contact centre, sales, legal and data operations for regulated businesses.</p>
      <div class="hero-actions">
        <a class="btn btn-white btn-lg" href="<?= e(url('/contact')) ?>">Talk to our team <i class="bi bi-arrow-right"></i></a>
        <a class="btn btn-ghost btn-lg" href="<?= e(url('/platforms')) ?>">Explore our AI platforms <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>

<section class="audiences">
  <div class="container">
    <div class="audience-grid">
      <a class="audience" href="<?= e(url('/services#debt')) ?>">
        <div class="audience-body">
          <span class="audience-label">For lenders</span>
          <h3>Debt resolution, done responsibly</h3>
          <p>Pre-due and post-due engagement for banks, NBFCs and lenders — documented, compliant, empathetic and measured by outcomes.</p>
          <span class="audience-link">Explore debt resolution <i class="bi bi-arrow-right"></i></span>
        </div>
      </a>
      <a class="audience" href="<?= e(url('/services#contact-centre')) ?>">
        <div class="audience-body">
          <span class="audience-label">For enterprises</span>
          <h3>Customer operations at scale</h3>
          <p>Omnichannel inbound and outbound contact centre, sales enablement and back-office operations delivered by trained, quality-driven teams.</p>
          <span class="audience-link">Explore customer operations <i class="bi bi-arrow-right"></i></span>
        </div>
      </a>
      <a class="audience" href="<?= e(url('/platforms')) ?>">
        <div class="audience-body">
          <span class="audience-label">For technology leaders</span>
          <h3>AI platforms you can deploy and own</h3>
          <p>AIKYAM CRM and VAAK AI unify interactions, automate workflows, enforce governance and turn every conversation into actionable insight.</p>
          <span class="audience-link">Explore AI platforms <i class="bi bi-arrow-right"></i></span>
        </div>
      </a>
    </div>
  </div>
</section>

<section class="impact">
  <div class="container">
    <div class="impact-head">
      <div>
        <span class="eyebrow">Our scale</span>
        <h2>Built for enterprise delivery</h2>
      </div>
      <p>Delivery capacity, footprint and standards operating under one group.</p>
    </div>
    <div class="impact-grid">
      <div class="impact-item"><b>2,500+</b><span>Pune operational capacity</span></div>
      <div class="impact-item"><b>36,000</b><span>Sq. ft. operations floor</span></div>
      <div class="impact-item"><b>03</b><span>Countries served</span></div>
      <div class="impact-item"><b>05</b><span>Standards aligned</span></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="split">
      <div class="reveal">
        <span class="eyebrow">Who we are</span>
        <h2>Three companies. One operating model.</h2>
        <p>Armeka Group brings together Armeka Financial Consultants, Armeka Infotech Solutions and Cygnus E Solutions — domestic BPO, technology and cross-border operations under one governance model.</p>
        <p>You work with one team across the platform, the people and the process, rather than coordinating a chain of vendors.</p>
        <a class="link-arrow" href="<?= e(url('/about')) ?>">About Armeka Group <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="split-media reveal d1">
        <img src="<?= e(asset('images/partner.jpg')) ?>" alt="Armeka client and partner engagement" loading="lazy">
      </div>
    </div>
  </div>
</section>

<section class="section section-rule">
  <div class="container">
    <div class="services-layout">
      <div class="services-intro reveal">
        <span class="eyebrow">What we do</span>
        <h2>Services that run on our own technology.</h2>
        <p>Six service lines, each delivered by trained teams and measured through the Armeka platform — so quality, compliance and performance stay visible.</p>
        <a class="btn btn-outline" href="<?= e(url('/services')) ?>">View all services <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="services-list reveal d1">
        <a class="service-item" href="<?= e(url('/services#debt')) ?>">
          <span class="s-num">01</span>
          <div><h3>Debt Resolution</h3><p>Responsible pre-due and post-due engagement for banks, NBFCs and lenders.</p></div>
          <i class="bi bi-arrow-right"></i>
        </a>
        <a class="service-item" href="<?= e(url('/services#contact-centre')) ?>">
          <span class="s-num">02</span>
          <div><h3>Contact Centre</h3><p>Inbound and outbound voice and digital operations, measured end to end.</p></div>
          <i class="bi bi-arrow-right"></i>
        </a>
        <a class="service-item" href="<?= e(url('/services#b2b')) ?>">
          <span class="s-num">03</span>
          <div><h3>B2B &amp; B2C Sales</h3><p>Lead generation, outreach, onboarding and conversion support.</p></div>
          <i class="bi bi-arrow-right"></i>
        </a>
        <a class="service-item" href="<?= e(url('/services#legal')) ?>">
          <span class="s-num">04</span>
          <div><h3>Legal Solutions</h3><p>Documentation, notices, digital intimations and case coordination.</p></div>
          <i class="bi bi-arrow-right"></i>
        </a>
        <a class="service-item" href="<?= e(url('/services#transcription')) ?>">
          <span class="s-num">05</span>
          <div><h3>Transcription &amp; Data</h3><p>Audio, call and document processing with human quality control.</p></div>
          <i class="bi bi-arrow-right"></i>
        </a>
        <a class="service-item" href="<?= e(url('/technology')) ?>">
          <span class="s-num">06</span>
          <div><h3>AI &amp; Automation</h3><p>Bots, workflow automation and AI quality analysis built on our platform.</p></div>
          <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>
</section>

<section class="section band-navy">
  <div class="container">
    <div class="split">
      <div class="reveal">
        <span class="eyebrow on-dark">Our platforms</span>
        <h2>Technology we build and own.</h2>
        <p>AIKYAM CRM unifies every customer interaction. VAAK AI turns every conversation into structured insight. Together they carry the data, automate the workflow and measure the outcome.</p>
        <ul class="tick-list">
          <li><i class="bi bi-check-circle-fill"></i><span><b>AIKYAM CRM</b> — customer and operations platform</span></li>
          <li><i class="bi bi-check-circle-fill"></i><span><b>VAAK AI</b> — speech and conversation intelligence</span></li>
          <li><i class="bi bi-check-circle-fill"></i><span><b>AI modules</b> — bots, quality analysis, training and omnichannel</span></li>
        </ul>
        <a class="btn btn-white" href="<?= e(url('/platforms')) ?>">Explore AI platforms <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="split-media reveal d1">
        <img src="<?= e(asset('images/crm.jpg')) ?>" alt="AIKYAM CRM operations dashboard" loading="lazy">
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="split reverse">
      <div class="reveal">
        <span class="eyebrow">Responsibility</span>
        <h2>Compliance and customer respect, by design.</h2>
        <p class="lead">Credit management and customer engagement are held to a higher standard. Our practices follow responsible, compliant and professional customer treatment across every interaction.</p>
        <ul class="tick-list">
          <li><i class="bi bi-check-circle-fill"></i> Responsible, customer-centric collection practices</li>
          <li><i class="bi bi-check-circle-fill"></i> Documented, auditable processes</li>
          <li><i class="bi bi-check-circle-fill"></i> Data security, access control and confidentiality</li>
          <li><i class="bi bi-check-circle-fill"></i> Measurable quality assurance across teams</li>
        </ul>
        <a class="link-arrow" href="<?= e(url('/about#certifications')) ?>">Our standards and compliance <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="split-media standards-panel reveal d1">
        <div class="standards-head">
          <span class="mono-label">Standards we align to</span>
          <b>Compliance framework</b>
        </div>
        <ul class="standards-list">
          <li><i class="bi bi-shield-check"></i><div><b>PCI DSS</b><span>Payment card data security</span></div></li>
          <li><i class="bi bi-award"></i><div><b>ISO 9001</b><span>Quality management</span></div></li>
          <li><i class="bi bi-shield-lock"></i><div><b>ISO 27001</b><span>Information security</span></div></li>
          <li><i class="bi bi-emoji-smile"></i><div><b>ISO 10002</b><span>Customer satisfaction &amp; complaints</span></div></li>
          <li><i class="bi bi-cpu"></i><div><b>ISO/IEC 42001:2023</b><span>Artificial intelligence management</span></div></li>
        </ul>
        <p class="standards-note"><i class="bi bi-info-circle"></i><span>Standards referenced, not a claim of certification. Scope and validity vary by entity; details are available on request.</span></p>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Explore</span>
      <h2>Go deeper</h2>
      <p>The platform, the operation and the sectors we serve.</p>
    </div>
    <div class="explore-grid">
      <a class="explore-card" href="<?= e(url('/platforms')) ?>">
        <div class="explore-media"><img src="<?= e(asset('images/crm.jpg')) ?>" alt="AIKYAM CRM operations dashboard" loading="lazy"></div>
        <div class="explore-body">
          <span class="explore-tag">Platforms</span>
          <h3>AIKYAM CRM &amp; VAAK AI</h3>
          <p>The customer platform, conversation intelligence and the modules that connect them into one stack.</p>
          <span class="explore-link">Explore platforms <i class="bi bi-arrow-right"></i></span>
        </div>
      </a>
      <a class="explore-card" href="<?= e(url('/technology')) ?>">
        <div class="explore-media"><img src="<?= e(asset('images/Armeka_bpo.jpg')) ?>" alt="Armeka platform architecture and operations" loading="lazy"></div>
        <div class="explore-body">
          <span class="explore-tag">Technology</span>
          <h3>Architecture and controls</h3>
          <p>Integrations, automation, AI governance and security built into the operation from day one.</p>
          <span class="explore-link">Explore technology <i class="bi bi-arrow-right"></i></span>
        </div>
      </a>
      <a class="explore-card" href="<?= e(url('/industries')) ?>">
        <div class="explore-media"><img src="<?= e(asset('images/partner.jpg')) ?>" alt="Armeka global delivery network" loading="lazy"></div>
        <div class="explore-body">
          <span class="explore-tag">Industries</span>
          <h3>Sectors we know</h3>
          <p>BFSI, lending and fintech, insurance, retail, telecom, travel, hospitality and the public sector.</p>
          <span class="explore-link">Explore industries <i class="bi bi-arrow-right"></i></span>
        </div>
      </a>
    </div>
  </div>
</section>

<?php
$cta_title = "Let's talk about your operation";
$cta_text = 'Speak with our team about AIKYAM CRM, VAAK AI and the services that run on them. We will map your requirements to the right combination of platform and people.';
$cta_primary_label = 'Talk to our team';
$cta_primary_href = url('/contact');
$cta_secondary_label = 'Explore AI platforms';
$cta_secondary_href = url('/platforms');
include __DIR__ . '/partials/cta.php';
?>

<?php require __DIR__ . '/partials/footer.php'; ?>
