<?php
$pageTitle = 'Contact Us';
$pageDesc  = 'Contact Armeka Group to discuss AI platforms, AIKYAM CRM, VAAK AI, contact centre solutions, sales, debt resolution, legal, transcription and data services. Pune, India.';
$pageSlug  = 'contact';
require __DIR__ . '/partials/config.php';

$errors = [];
$success = null;
$reference = null;
$old = ['name' => '', 'email' => '', 'phone' => '', 'company' => '', 'interest' => '', 'message' => ''];

$INTERESTS = [
    'Request a platform demo (AIKYAM CRM / VAAK AI)',
    'AI Platforms & technology',
    'Complete contact centre solutions',
    'B2B sales solutions',
    'B2C sales solutions',
    'Debt resolution solutions',
    'Legal solutions for financial services',
    'Transcription & data services',
    'Partnership opportunities',
    'Careers',
    'General enquiry',
];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $old['name']    = trim($_POST['name'] ?? '');
    $old['email']   = trim($_POST['email'] ?? '');
    $old['phone']   = trim($_POST['phone'] ?? '');
    $old['company'] = trim($_POST['company'] ?? '');
    $old['interest'] = trim($_POST['interest'] ?? '');
    $old['message'] = trim($_POST['message'] ?? '');
    $honeypot = trim($_POST['website'] ?? '');

    if ($honeypot !== '') {
        $errors['form'] = 'Your submission could not be processed.';
    }
    if ($old['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (mb_strlen($old['name']) > 120) {
        $errors['name'] = 'Please keep your name under 120 characters.';
    }
    if ($old['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if ($old['phone'] !== '' && !preg_match('/^[0-9+()\-\s]{7,20}$/', $old['phone'])) {
        $errors['phone'] = 'Please enter a valid phone number.';
    }
    if ($old['interest'] === '') {
        $errors['interest'] = 'Please select how we can help.';
    } elseif (!in_array($old['interest'], $INTERESTS, true)) {
        $errors['interest'] = 'Please choose a valid option.';
    }
    if ($old['message'] === '') {
        $errors['message'] = 'Please tell us a little about your requirements.';
    } elseif (mb_strlen($old['message']) > 4000) {
        $errors['message'] = 'Please keep your message under 4000 characters.';
    }

    if (!$errors) {
        $reference = 'ARM-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $record = [
            'reference' => $reference,
            'received_at' => date('c'),
            'name' => $old['name'],
            'email' => $old['email'],
            'phone' => $old['phone'],
            'company' => $old['company'],
            'interest' => $old['interest'],
            'message' => $old['message'],
            'source' => 'website-contact-form',
        ];
        $dir = __DIR__ . '/data';
        if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
        $line = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
        $stored = @file_put_contents($dir . '/enquiries.jsonl', $line, FILE_APPEND | LOCK_EX);

        if ($stored === false) {
            $errors['form'] = 'We could not record your enquiry right now. Please email us directly at ' . $SITE['email'] . '.';
            $reference = null;
        } else {
            $success = true;
            $old = ['name' => '', 'email' => '', 'phone' => '', 'company' => '', 'interest' => '', 'message' => ''];
        }
    }
}

require __DIR__ . '/partials/header.php';
?>

<section class="page-hero page-hero-media">
  <img class="page-hero-bg" src="<?= e(asset('images/armeka.jpg')) ?>" alt="" aria-hidden="true">
  <div class="container">
    <div class="page-hero-inner">
      <div class="breadcrumb"><a href="<?= e(url('/')) ?>">Home</a><i class="bi bi-chevron-right"></i><span>Contact</span></div>
      <span class="eyebrow">Contact Us</span>
      <h1>Let&rsquo;s talk about your requirements</h1>
      <p>Reach out to discuss AI platforms, AIKYAM CRM, VAAK AI or any of our business solutions. Our solutions team typically responds within one business day.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-grid">
      <div class="reveal">
        <span class="eyebrow">Get in touch</span>
        <h2>How to reach us</h2>
        <p class="lead">Prefer to call or email? Use the details below, or send us a message and we will come back to you.</p>

        <div class="contact-cards">
          <div class="contact-card">
            <i class="bi bi-geo-alt-fill"></i>
            <b>Visit us</b>
            <p><?= e($SITE['address']) ?></p>
          </div>
          <div class="contact-card">
            <i class="bi bi-telephone-fill"></i>
            <b>Call us</b>
            <p><a href="tel:<?= e($SITE['phone_href']) ?>"><?= e($SITE['phone']) ?></a></p>
          </div>
          <div class="contact-card">
            <i class="bi bi-envelope-fill"></i>
            <b>Email us</b>
            <p><a href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a></p>
          </div>
          <div class="contact-card">
            <i class="bi bi-clock-fill"></i>
            <b>Business hours</b>
            <p><?= e($SITE['hours']) ?></p>
          </div>
        </div>

        <p class="mono-label" style="margin:26px 0 10px;">Find us</p>
        <div style="border:1px solid var(--line);overflow:hidden;">
          <iframe
            title="Armeka Group location map"
            src="https://www.google.com/maps?q=Vedriti%20Building%20Kharadi%20Pune%20411014&output=embed"
            width="100%" height="260" style="border:0;display:block;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>

      <div class="reveal d1" id="demo">
        <div class="form-card">
          <span class="eyebrow">Send us a message</span>
          <h2 style="margin-bottom:6px;">Book a platform demo or enquire</h2>
          <p style="margin-bottom:22px;">Fill in the form and our team will get back to you promptly.</p>

          <?php if ($success): ?>
            <div class="alert alert-success">
              <i class="bi bi-check-circle-fill"></i>
              <span><b>Thank you &mdash; your enquiry has been received.</b> Your reference is <strong><?= e($reference) ?></strong>. A member of our solutions team will respond within one business day. For urgent matters, call <a href="tel:<?= e($SITE['phone_href']) ?>"><?= e($SITE['phone']) ?></a> or email <a href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a>.</span>
            </div>
          <?php endif; ?>

          <?php if (!empty($errors['form'])): ?>
            <div class="alert alert-error"><i class="bi bi-exclamation-triangle-fill"></i><span><?= e($errors['form']) ?></span></div>
          <?php elseif ($errors): ?>
            <div class="alert alert-error"><i class="bi bi-exclamation-triangle-fill"></i><span>Please review the highlighted fields and try again.</span></div>
          <?php endif; ?>

          <?php if (!$success): ?>
          <form id="enquiryForm" method="post" action="<?= e(url('/contact')) ?>#demo" novalidate>
            <div class="form-row">
              <div class="field<?= isset($errors['name']) ? ' error' : '' ?>">
                <label for="name">Full name <span class="req">*</span></label>
                <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" placeholder="Your full name" required autocomplete="name">
                <span class="err"><?= e($errors['name'] ?? '') ?></span>
              </div>
              <div class="field<?= isset($errors['email']) ? ' error' : '' ?>">
                <label for="email">Email <span class="req">*</span></label>
                <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" placeholder="your@email.com" required autocomplete="email">
                <span class="err"><?= e($errors['email'] ?? '') ?></span>
              </div>
            </div>

            <div class="form-row">
              <div class="field<?= isset($errors['phone']) ? ' error' : '' ?>">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" value="<?= e($old['phone']) ?>" placeholder="+91 XXXXX XXXXX" autocomplete="tel">
                <span class="err"><?= e($errors['phone'] ?? '') ?></span>
              </div>
              <div class="field">
                <label for="company">Company</label>
                <input type="text" id="company" name="company" value="<?= e($old['company']) ?>" placeholder="Your company" autocomplete="organization">
              </div>
            </div>

            <div class="field<?= isset($errors['interest']) ? ' error' : '' ?>">
              <label for="interest">How can we help? <span class="req">*</span></label>
              <select id="interest" name="interest" required>
                <option value="">Please select an option</option>
                <?php foreach ($INTERESTS as $opt): ?>
                  <option value="<?= e($opt) ?>"<?= $old['interest'] === $opt ? ' selected' : '' ?>><?= e($opt) ?></option>
                <?php endforeach; ?>
              </select>
              <span class="err"><?= e($errors['interest'] ?? '') ?></span>
            </div>

            <div class="field<?= isset($errors['message']) ? ' error' : '' ?>">
              <label for="message">Message <span class="req">*</span></label>
              <textarea id="message" name="message" placeholder="Tell us about your requirements, team size, timelines or the platform modules you are interested in..." required><?= e($old['message']) ?></textarea>
              <span class="err"><?= e($errors['message'] ?? '') ?></span>
            </div>

            <div style="position:absolute;left:-9999px;" aria-hidden="true">
              <label for="website">Website</label>
              <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <button class="btn btn-primary btn-lg btn-block" type="submit">Send Message <i class="bi bi-arrow-right btn-arrow"></i></button>
            <p class="form-note"><i class="bi bi-info-circle"></i> This form records your enquiry securely on the Armeka website. It is not connected to an external marketing or CRM system &mdash; our team monitors submissions and will respond directly. By submitting, you consent to us contacting you about your enquiry.</p>
          </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="grid g-3">
      <article class="card reveal">
        <div class="card-icon"><i class="bi bi-cpu"></i></div>
        <h3>Platform demos</h3>
        <p>See AIKYAM CRM and VAAK AI in a tailored walkthrough for your industry and use case.</p>
      </article>
      <article class="card reveal d1">
        <div class="card-icon"><i class="bi bi-headset"></i></div>
        <h3>Service enquiries</h3>
        <p>Discuss contact centre, sales, debt resolution, legal or transcription requirements with our team.</p>
      </article>
      <article class="card reveal d2">
        <div class="card-icon"><i class="bi bi-people"></i></div>
        <h3>Partnerships &amp; careers</h3>
        <p>Explore partnership opportunities or join a growing, technology-led team in Pune.</p>
      </article>
    </div>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
