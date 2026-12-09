<?php
$pageTitle = 'AI Platforms';
$pageDesc  = 'Explore Armeka AI platforms — AIKYAM CRM, VAAK AI, AI-powered bots, QA analysis, training systems and omnichannel engagement for enterprise customer operations.';
$pageSlug  = 'platforms';
require __DIR__ . '/partials/header.php';

$PLATFORMS = [
    [
        'id' => 'aikyam',
        'tag' => 'Flagship CRM',
        'title' => 'AIKYAM CRM',
        'subtitle' => 'AI-powered, PCI DSS secure customer and operations platform',
        'desc' => 'AIKYAM CRM is Armeka\'s proprietary customer and operations platform. It unifies calling, digital and field operations into one intelligent customer record, with live dashboards, real-time analytics and automated workflows that give teams complete operational visibility.',
        'features' => [
            'Customer and operations platform',
            'Unified customer 360&deg; record',
            'Calling and campaign operations',
            'Workflow and task management',
            'Live dashboards and reporting',
            'Reporting and operational visibility',
        ],
        'benefits' => [
            'One connected view of every customer interaction',
            'Automated workflows reduce manual effort',
            'Real-time dashboards for operational visibility',
            'Secure handling of sensitive customer data',
        ],
        'usecases' => 'Ideal for bank, NBFC, fintech and enterprise teams running calling, servicing and outbound operations at scale.',
        'image' => 'images/visuals/visual-crm.svg',
        'image_alt' => 'Illustration of the AIKYAM CRM dashboard with live KPIs, channel mix and customer activity',
        'caption' => 'Illustrative AIKYAM CRM workspace',
        'cta' => 'Discover AIKYAM CRM',
        'feature' => true,
    ],
    [
        'id' => 'vaak',
        'tag' => 'Speech Intelligence',
        'title' => 'VAAK AI',
        'subtitle' => 'AI speech and conversation intelligence platform',
        'desc' => 'VAAK AI turns every conversation into structured insight. It analyses speech to deliver call summaries, sentiment insights, quality analysis and behavioural analytics, helping teams improve customer interactions and agent performance.',
        'features' => [
            'Speech analytics',
            'Interaction summaries',
            'Sentiment and emotion insights',
            'Quality analysis signals',
            'Behavioural and performance insights',
            'Searchable, analytics-ready conversations',
        ],
        'benefits' => [
            'Understand what customers actually say',
            'Surface sentiment and risk earlier',
            'Give coaches evidence, not guesswork',
            'Feed quality and training loops automatically',
        ],
        'usecases' => 'Best suited to contact centres and financial-services teams that need visibility into conversation quality and customer sentiment.',
        'image' => 'images/visuals/visual-vaak.svg',
        'image_alt' => 'Illustration of VAAK AI speech analytics with call waveform, summary, sentiment and detected topics',
        'caption' => 'Illustrative VAAK AI analysis view',
        'cta' => 'Explore VAAK AI',
        'feature' => true,
    ],
    [
        'id' => 'bots',
        'tag' => 'Automation',
        'title' => 'AI-Powered Bots',
        'subtitle' => 'Voice and conversational automation for routine interactions',
        'desc' => 'AI-powered bots handle routine enquiries and repetitive interactions end-to-end across voice, chat and messaging, resolve common requests instantly and escalate to a human agent with full context when it matters.',
        'features' => [
            'Voice bots for inbound and outbound',
            'Conversational chat and messaging bots',
            'Routine enquiry handling',
            'Intelligent routing to the right team',
            'Context-aware human hand-off',
            'Always-on customer assistance',
        ],
        'benefits' => [
            'Handle routine interactions without queues',
            'Free skilled agents for complex work',
            'Consistent responses around the clock',
            'Lower cost to serve high volumes',
        ],
        'usecases' => 'Suited to high-volume enquiry handling, verification, reminders and first-line support across channels.',
        'cta' => 'Discuss Bot Automation',
        'feature' => false,
    ],
    [
        'id' => 'qa',
        'tag' => 'Quality',
        'title' => 'AI-Powered QA Analysis',
        'subtitle' => 'AI-assisted quality analysis and interaction monitoring',
        'desc' => 'AI-powered QA analysis evaluates interactions against your scorecard automatically, extending coverage beyond manual sampling and surfacing compliance, quality and risk signals so teams can act on them quickly.',
        'features' => [
            'Automated interaction scoring',
            'Evaluation workflows and audits',
            'Compliance and risk flagging',
            'Interaction monitoring at scale',
            'Dispute and review support',
            'Quality improvement insights',
        ],
        'benefits' => [
            'Broader coverage than manual sampling',
            'Consistent, objective evaluation',
            'Earlier visibility of compliance risk',
            'Clear feedback loops for agents',
        ],
        'usecases' => 'Built for regulated contact centres that need dependable, auditable quality assurance across teams.',
        'cta' => 'Request a QA Demo',
        'feature' => false,
    ],
    [
        'id' => 'training',
        'tag' => 'Enablement',
        'title' => 'AI-Powered Training System',
        'subtitle' => 'Training, coaching and learning insights for agent development',
        'desc' => 'The AI-powered training system supports onboarding and continuous development with simulated practice, auto-generated feedback and skill-gap tracking, so agents become productive faster and keep improving.',
        'features' => [
            'Structured onboarding journeys',
            'Simulated practice and role-play',
            'Automated coaching feedback',
            'Skill-gap and certification tracking',
            'Learning insights and reporting',
            'Continuous performance development',
        ],
        'benefits' => [
            'Shorter ramp-up for new agents',
            'Coaching targeted to real gaps',
            'Consistent training at every scale',
            'A measurable link from learning to quality',
        ],
        'usecases' => 'Useful for growing contact centres and sales floors where readiness and consistency drive results.',
        'image' => 'images/partner.jpg',
        'image_alt' => 'Armeka training and enablement workspace visual',
        'cta' => 'Explore the Training System',
        'feature' => false,
    ],
    [
        'id' => 'omnichannel',
        'tag' => 'Engagement',
        'title' => 'AI-Powered Omnichannel Solutions',
        'subtitle' => 'Connected customer engagement across channels',
        'desc' => 'AI-powered omnichannel brings customer conversations together across voice, IVR, WhatsApp Business, SMS, email and live chat, with intent-based routing and orchestrated journeys so customers move between channels without losing context.',
        'features' => [
            'Voice and IVR engagement',
            'WhatsApp Business messaging',
            'SMS and email communications',
            'Live chat with AI assistance',
            'Unified routing and context',
            'Journey and campaign orchestration',
        ],
        'benefits' => [
            'Meet customers on their preferred channel',
            'Continuous context across hand-offs',
            'Co-ordinated, proactive outreach',
            'A single view of the customer journey',
        ],
        'usecases' => 'Designed for enterprises that engage customers across many channels and need one connected experience. Available integrations and channel availability are confirmed per deployment.',
        'image' => 'images/Armeka_bpo.jpg',
        'image_alt' => 'Armeka omnichannel customer engagement team',
        'cta' => 'Discuss Omnichannel',
        'feature' => false,
    ],
];
?>

<section class="page-hero page-hero-media">
  <img class="page-hero-bg" src="<?= e(asset('images/crm.jpg')) ?>" alt="" aria-hidden="true">
  <div class="container">
    <div class="page-hero-inner">
      <div class="breadcrumb"><a href="<?= e(url('/')) ?>">Home</a><i class="bi bi-chevron-right"></i><span>AI Platforms</span></div>
      <span class="eyebrow">AI Platforms</span>
      <h1>The AI engine behind every customer conversation</h1>
      <p>AIKYAM CRM and VAAK AI are the products Armeka builds and sells. Around them sit AI-powered bots, QA analysis, training and omnichannel engagement — one connected platform for enterprise customer operations.</p>
    </div>
  </div>
</section>

<?php foreach (array_slice($PLATFORMS, 0, 2) as $i => $p): $rev = ($i % 2 === 1); ?>
<section class="section<?= $i % 2 === 0 ? '' : ' section-alt' ?>" id="<?= e($p['id']) ?>">
  <div class="container">
    <div class="showcase<?= $rev ? ' reverse' : '' ?>">
      <div class="reveal">
        <span class="eyebrow"><?= e($p['tag']) ?></span>
        <h2><?= e($p['title']) ?></h2>
        <p class="mono-label" style="margin-bottom:14px;"><?= e($p['subtitle']) ?></p>
        <p class="lead"><?= e($p['desc']) ?></p>

        <div class="feature-list">
          <?php foreach ($p['features'] as $f): ?>
            <div class="feature-chip"><i class="bi bi-check-lg"></i><span><?= $f ?></span></div>
          <?php endforeach; ?>
        </div>

        <div class="grid g-2" style="gap:20px;align-items:start;">
          <div>
            <p class="mono-label" style="margin-bottom:10px;">Business benefits</p>
            <ul class="tick-list" style="margin:0;">
              <?php foreach ($p['benefits'] as $b): ?><li><i class="bi bi-check-circle-fill"></i><?= e($b) ?></li><?php endforeach; ?>
            </ul>
          </div>
          <div>
            <p class="mono-label" style="margin-bottom:10px;">Use cases</p>
            <p style="font-size:.94rem;margin-bottom:20px;"><?= e($p['usecases']) ?></p>
            <a class="btn btn-primary" href="<?= e(url('/contact#demo')) ?>"><?= e($p['cta']) ?> <i class="bi bi-arrow-right btn-arrow"></i></a>
          </div>
        </div>
      </div>
      <div class="showcase-media reveal d1">
        <figure class="media-figure is-visual">
          <img src="<?= e(asset($p['image'])) ?>" alt="<?= e($p['image_alt']) ?>" loading="lazy">
          <figcaption class="media-caption"><b><?= e($p['title']) ?></b><span><?= e($p['caption']) ?></span></figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>
<?php endforeach; ?>

<section class="section">
  <div class="container">
    <div class="section-head mb reveal">
      <span class="eyebrow">Wider AI Suite</span>
      <h2>Modules that extend the platform</h2>
      <p>Activate the engines you need alongside AIKYAM CRM and VAAK AI. Each one shares the same data layer, so insight and action stay connected.</p>
    </div>
    <div class="grid g-2">
      <?php foreach (array_slice($PLATFORMS, 2) as $i => $p): ?>
        <article class="card reveal d<?= $i % 2 ?>" id="<?= e($p['id']) ?>">
          <div class="card-icon"><i class="bi bi-<?= $p['id'] === 'bots' ? 'stars' : ($p['id'] === 'qa' ? 'clipboard-check' : ($p['id'] === 'training' ? 'mortarboard' : 'chat-dots')) ?>"></i></div>
          <span class="explore-tag"><?= e($p['tag']) ?></span>
          <h3><?= e($p['title']) ?></h3>
          <p><?= e($p['subtitle']) ?></p>
          <p style="font-size:.9rem;"><?= e($p['desc']) ?></p>
          <div class="service-meta" style="margin:18px 0 0;">
            <?php foreach (array_slice($p['features'], 0, 4) as $f): ?><span><?= $f ?></span><?php endforeach; ?>
          </div>
          <a class="card-link" href="<?= e(url('/contact#demo')) ?>"><?= e($p['cta']) ?> <i class="bi bi-arrow-right"></i></a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head center mb reveal">
      <span class="eyebrow">How it fits together</span>
      <h2>One data layer, many AI engines</h2>
      <p>Because the engines share the same data layer, quality, coaching and engagement improve together — whether you adopt the full stack or activate individual modules.</p>
    </div>
    <div class="steps">
      <div class="step reveal"><div class="step-num">01</div><h4>Capture</h4><p>Interactions land in AIKYAM CRM across voice and digital channels.</p></div>
      <div class="step reveal d1"><div class="step-num">02</div><h4>Understand</h4><p>VAAK AI and the bots analyse intent, sentiment and quality signals.</p></div>
      <div class="step reveal d2"><div class="step-num">03</div><h4>Improve</h4><p>QA and training loops turn insight into coaching and better interactions.</p></div>
      <div class="step reveal d3"><div class="step-num">04</div><h4>Engage</h4><p>Omnichannel orchestration keeps every journey connected and proactive.</p></div>
    </div>
  </div>
</section>

<?php
$cta_eyebrow = 'See it live';
$cta_title = 'Request a platform demo';
$cta_text = 'See how AIKYAM CRM, VAAK AI and the wider AI suite can transform your customer engagement and operations. We will tailor the walkthrough to your industry.';
$cta_primary_label = 'Request a Platform Demo';
$cta_primary_href = url('/contact#demo');
$cta_secondary_label = 'Explore the Technology';
$cta_secondary_href = url('/technology');
include __DIR__ . '/partials/cta.php';
?>
<?php require __DIR__ . '/partials/footer.php'; ?>

