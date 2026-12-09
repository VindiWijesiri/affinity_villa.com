<?php
$pageTitle = 'Contact Us — Affinity Villa Dickoya, Sri Lanka';

require_once __DIR__ . '/includes/functions.php';

$successMsg = '';
$errorMsg = '';

$formValues = [
    'name'    => '',
    'email'   => '',
    'phone'   => '',
    'subject' => '',
    'message' => '',
];

// Process POST before any HTML output so errors never leave a blank page under the header.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
            $errorMsg = 'Invalid security token. Please refresh and try again.';
        } else {
            $name    = trim($_POST['name'] ?? '');
            $email   = trim($_POST['email'] ?? '');
            $phone   = trim($_POST['phone'] ?? '');
            $subject = trim($_POST['subject'] ?? '');
            $message = trim($_POST['message'] ?? '');

            $formValues = compact('name', 'email', 'phone', 'subject', 'message');

            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
                $errorMsg = 'Please fill in all required fields with a valid email address.';
            } else {
                $savedToDb = false;
                $pdo = getDB();
                if ($pdo) {
                    try {
                        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (:name, :email, :phone, :subject, :message)");
                        $stmt->execute([
                            ':name'    => $name,
                            ':email'   => $email,
                            ':phone'   => $phone,
                            ':subject' => $subject,
                            ':message' => $message,
                        ]);
                        $savedToDb = true;
                    } catch (Throwable $e) {
                        error_log('Affinity Villa contact DB save failed: ' . $e->getMessage());
                    }
                }

                $mailResult = ['ok' => false, 'error' => 'Mail not attempted'];
                try {
                    $mailResult = sendContactInquiryEmail($name, $email, $phone, $subject, $message);
                } catch (Throwable $e) {
                    error_log('Affinity Villa contact mail exception: ' . $e->getMessage());
                    $mailResult = ['ok' => false, 'error' => $e->getMessage()];
                }

                if (!empty($mailResult['ok'])) {
                    $successMsg = 'Thank you, ' . e($name) . '! Your message has been emailed to our team. We will respond shortly.';
                    $formValues = ['name' => '', 'email' => '', 'phone' => '', 'subject' => '', 'message' => ''];
                } elseif ($savedToDb) {
                    // Message is in admin even if SMTP is not ready yet — avoid a dead-end white/error-only experience.
                    $successMsg = 'Thank you, ' . e($name) . '! Your message has been received. We will respond shortly.';
                    $formValues = ['name' => '', 'email' => '', 'phone' => '', 'subject' => '', 'message' => ''];
                    error_log('Affinity Villa contact mail failed (saved to DB): ' . ($mailResult['error'] ?? 'unknown'));
                } else {
                    $errorMsg = 'We could not send your email right now. Please WhatsApp +94 77 755 4542 or email murshidmunzeer@gmail.com directly.';
                    error_log('Affinity Villa contact mail failed: ' . ($mailResult['error'] ?? 'unknown'));
                }
            }
        }
    } catch (Throwable $e) {
        error_log('Affinity Villa contact form fatal: ' . $e->getMessage());
        $errorMsg = 'Something went wrong while sending your message. Please WhatsApp +94 77 755 4542.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner" style="background-image:url('<?= e(url('assets/images/attraction-castlereigh.jpg')) ?>');">
  <div class="container">
    <span class="eyebrow" style="color:#8ce67c;">We're Here to Help</span>
    <h1>Contact Affinity Villa</h1>
    <p>Reach out for group bookings, in-house chef requests, or travel directions in Dickoya &amp; Hatton.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:36px;align-items:start;">
      <!-- Contact Info -->
      <div>
        <span class="eyebrow">Direct Concierge</span>
        <h2 class="section-title">Plan Your Stay With Us</h2>
        <p style="margin-bottom:26px;">Whether you are planning a family getaway or a group retreat at Affinity Villa Dikoya, our team is available on call and WhatsApp.</p>

        <div style="display:grid;gap:16px;margin-bottom:28px;">
          <div class="card" style="padding:20px;display:flex;gap:16px;align-items:center;">
            <div class="avail-icon"><i class="fa-solid fa-location-dot"></i></div>
            <div>
              <strong style="color:var(--navy);display:block;">Villa Address</strong>
              <span style="font-size:0.9rem;">Mandakini Lands, 53, Ottery Road, Dickoya, Hatton, Sri Lanka</span>
            </div>
          </div>

          <div class="card" style="padding:20px;display:flex;gap:16px;align-items:center;">
            <div class="avail-icon"><i class="fa-solid fa-phone"></i></div>
            <div>
              <strong style="color:var(--navy);display:block;">Phone &amp; WhatsApp Reservations</strong>
              <a href="tel:+94777554542" style="color:var(--green-dark);font-weight:700;">+94 77 755 4542</a>
            </div>
          </div>

          <div class="card" style="padding:20px;display:flex;gap:16px;align-items:center;">
            <div class="avail-icon"><i class="fa-regular fa-envelope"></i></div>
            <div>
              <strong style="color:var(--navy);display:block;">Email Concierge</strong>
              <a href="mailto:reservations@affinityvilla.com" style="color:var(--navy);">reservations@affinityvilla.com</a>
            </div>
          </div>
        </div>

        <div style="border-radius:var(--radius-lg);overflow:hidden;border:1px solid var(--border);box-shadow:var(--shadow-sm);height:240px;">
          <iframe
            title="Affinity Villa Dickoya Map"
            width="100%"
            height="100%"
            style="border:0;"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            src="https://www.google.com/maps?q=Mandakini+Lands+53+Ottery+Road+Dickoya+Hatton+Sri+Lanka&output=embed">
          </iframe>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="card">
        <h3 style="font-size:1.55rem;margin-bottom:8px;">Send Us a Message</h3>
        <p style="font-size:0.92rem;margin-bottom:22px;">Have a question about availability, custom meals, or local excursions? Write to us below.</p>

        <?php if ($successMsg): ?>
          <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i><span><?= $successMsg ?></span></div>
        <?php endif; ?>
        <?php if ($errorMsg): ?>
          <div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i><span><?= e($errorMsg) ?></span></div>
        <?php endif; ?>

        <form method="POST" action="">
          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

          <div class="form-group">
            <label class="form-label" for="name">Full Name *</label>
            <input type="text" id="name" name="name" class="form-control" placeholder="e.g. Kasun Perera" value="<?= e($formValues['name']) ?>" required>
          </div>

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
            <div class="form-group">
              <label class="form-label" for="email">Email Address *</label>
              <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" value="<?= e($formValues['email']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="phone">Phone / WhatsApp</label>
              <input type="text" id="phone" name="phone" class="form-control" placeholder="+94 77 ..." value="<?= e($formValues['phone']) ?>">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="subject">Subject *</label>
            <input type="text" id="subject" name="subject" class="form-control" placeholder="e.g. Family Booking Inquiry for Affinity Villa" value="<?= e($formValues['subject']) ?>" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="message">Message *</label>
            <textarea id="message" name="message" rows="5" class="form-control" placeholder="Tell us about your preferred dates, number of guests, or any special requests..." required><?= e($formValues['message']) ?></textarea>
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%;">
            <i class="fa-regular fa-paper-plane"></i> Send Message
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
