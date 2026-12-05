<?php
$pageTitle = 'Share Your Feedback — Affinity Villa Dickoya';
require_once __DIR__ . '/includes/functions.php';

$user = currentUser();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token. Please refresh and try again.';
    } else {
        $guestName = trim($_POST['guest_name'] ?? '');
        $location  = trim($_POST['guest_location'] ?? 'Sri Lanka');
        $rating    = max(1, min(5, (int)($_POST['rating'] ?? 5)));
        $stayType  = trim($_POST['stay_type'] ?? 'Family Getaway');
        $message   = trim($_POST['message'] ?? '');

        if ($guestName === '' || strlen($message) < 10) {
            $error = 'Please enter your name and a feedback message (at least 10 characters).';
        } else {
            $pdo = getDB();
            if ($pdo) {
                $stmt = $pdo->prepare("
                    INSERT INTO testimonials (user_id, guest_name, guest_location, rating, stay_type, message, is_approved)
                    VALUES (:uid, :name, :loc, :rating, :stay, :msg, 1)
                ");
                $stmt->execute([
                    ':uid'    => $user ? $user['id'] : null,
                    ':name'   => $guestName,
                    ':loc'    => $location ?: 'Sri Lanka',
                    ':rating' => $rating,
                    ':stay'   => $stayType,
                    ':msg'    => $message,
                ]);
                $success = 'Thank you for your feedback! Your testimonial is now live on the Affinity Villa home page.';
            } else {
                $error = 'Database service is offline. Please start MySQL in XAMPP.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner" style="background-image:url('<?= e(url('assets/images/attraction-castlereigh.jpg')) ?>');padding:64px 0;">
  <div class="container">
    <span class="eyebrow" style="color:#8ce67c;">Guest Feedback</span>
    <h1>Share Your Affinity Villa Story</h1>
    <p>Your experience helps future travelers discover the warmth of Dickoya.</p>
  </div>
</section>

<section class="section section-mint">
  <div class="container">
    <div class="card" style="max-width:680px;margin:0 auto;padding:38px;">
      <?php if ($success): ?>
        <div class="alert alert-success">
          <i class="fa-solid fa-circle-check"></i>
          <span><?= e($success) ?> <a href="<?= e(url('index.php#testimonials')) ?>" style="text-decoration:underline;font-weight:700;">View on Home Page</a></span>
        </div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i><span><?= e($error) ?></span></div>
      <?php endif; ?>

      <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
          <div class="form-group">
            <label class="form-label" for="guest_name">Your Name *</label>
            <input type="text" id="guest_name" name="guest_name" class="form-control" value="<?= e($user['full_name'] ?? '') ?>" placeholder="e.g. Dilshan & Family" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="guest_location">City / Country</label>
            <input type="text" id="guest_location" name="guest_location" class="form-control" placeholder="e.g. Colombo, Sri Lanka">
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
          <div class="form-group">
            <label class="form-label" for="rating">Rating *</label>
            <select id="rating" name="rating" class="form-control">
              <option value="5" selected>★★★★★ (5/5 — Exceptional)</option>
              <option value="4">★★★★☆ (4/5 — Great)</option>
              <option value="3">★★★☆☆ (3/5 — Good)</option>
              <option value="2">★★☆☆☆ (2/5 — Fair)</option>
              <option value="1">★☆☆☆☆ (1/5 — Poor)</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="stay_type">Stay Type</label>
            <select id="stay_type" name="stay_type" class="form-control">
              <option value="Family Getaway">Family Getaway</option>
              <option value="Group Retreat">Group Retreat</option>
              <option value="Friends Reunion">Friends Reunion</option>
              <option value="Weekend Escape">Weekend Escape</option>
              <option value="Adam's Peak Base">Adam's Peak Base</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="message">Your Review *</label>
          <textarea id="message" name="message" rows="5" class="form-control" placeholder="Tell us what you loved about the villa, mountain views, in-house chef, or nearby Hatton attractions..." required></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">
          <i class="fa-regular fa-paper-plane"></i> Submit Feedback
        </button>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
