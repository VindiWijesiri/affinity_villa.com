<?php
$pageTitle = 'My Bookings — Affinity Villa Dickoya';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$pdo = getDB();

// Allow guest to cancel their own pending/confirmed booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    if (verifyCsrf($_POST['csrf_token'] ?? '') && $pdo) {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = :id AND user_id = :uid AND status IN ('pending','confirmed')");
        $stmt->execute([':id' => (int)$_POST['cancel_id'], ':uid' => (int)$_SESSION['user_id']]);
        setFlash('success', 'Booking has been cancelled.');
        header('Location: ' . url('my-bookings.php'));
        exit;
    }
}

$bookings = [];
if ($pdo) {
    $stmt = $pdo->prepare("
        SELECT b.*, v.name AS villa_name, v.image_path
        FROM bookings b
        JOIN villas v ON v.id = b.villa_id
        WHERE b.user_id = :uid
        ORDER BY b.created_at DESC
    ");
    $stmt->execute([':uid' => (int)$_SESSION['user_id']]);
    $bookings = $stmt->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner" style="background-image:url('<?= e(url('assets/images/villa-aerial.jpg')) ?>');padding:56px 0;">
  <div class="container">
    <h1>My Reservations</h1>
    <p>View and manage your stays at Affinity Villa, Dickoya.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;margin-bottom:26px;">
      <h2 style="font-size:1.6rem;">Your Booking History</h2>
      <a href="<?= e(url('booking.php')) ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> New Reservation</a>
    </div>

    <?php if (empty($bookings)): ?>
      <div class="card" style="text-align:center;padding:48px;">
        <i class="fa-regular fa-calendar-xmark" style="font-size:2.6rem;color:var(--text-light);margin-bottom:14px;"></i>
        <h3 style="margin-bottom:8px;">No Reservations Yet</h3>
        <p style="margin-bottom:22px;">Ready for a misty mountain escape in Dickoya? Check our availability and reserve your villa.</p>
        <a href="<?= e(url('booking.php')) ?>" class="btn btn-primary">Explore Availability</a>
      </div>
    <?php else: ?>
      <div style="display:grid;gap:18px;">
        <?php foreach ($bookings as $b): ?>
          <div class="card" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:20px;">
            <div style="display:flex;align-items:center;gap:18px;flex-wrap:wrap;">
              <img src="<?= e(url($b['image_path'])) ?>" alt="<?= e($b['villa_name']) ?>" style="width:110px;height:84px;object-fit:cover;border-radius:12px;" onerror="this.src='<?= e(url('assets/images/hero-villa.jpg')) ?>'">
              <div>
                <span style="font-size:0.78rem;font-weight:700;color:var(--green-dark);letter-spacing:0.06em;">REF: <?= e($b['booking_ref']) ?></span>
                <h3 style="font-size:1.2rem;margin-bottom:4px;"><?= e($b['villa_name']) ?></h3>
                <div style="font-size:0.88rem;color:var(--text-body);">
                  <i class="fa-regular fa-calendar"></i> <?= e($b['check_in']) ?> &rarr; <?= e($b['check_out']) ?>
                  (<?= (int)$b['total_nights'] ?> nights, <?= (int)$b['guests'] ?> guests)
                </div>
              </div>
            </div>

            <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
              <div style="text-align:right;">
                <div style="font-weight:800;font-size:1.15rem;color:var(--navy);">LKR <?= number_format((float)$b['total_price']) ?></div>
                <span style="display:inline-block;padding:3px 10px;border-radius:999px;font-size:0.76rem;font-weight:700;text-transform:uppercase;background:<?= $b['status'] === 'confirmed' ? '#e6f6ec' : ($b['status'] === 'cancelled' ? '#fef2f2' : '#fffbeb') ?>;color:<?= $b['status'] === 'confirmed' ? '#166534' : ($b['status'] === 'cancelled' ? '#991b1b' : '#92400e') ?>;">
                  <?= e($b['status']) ?>
                </span>
              </div>

              <?php if (in_array($b['status'], ['pending', 'confirmed'], true)): ?>
                <form method="POST" action="" onsubmit="return confirm('Cancel this reservation?');">
                  <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                  <input type="hidden" name="cancel_id" value="<?= (int)$b['id'] ?>">
                  <button type="submit" class="btn btn-sm" style="background:#fef2f2;color:#991b1b;border:1px solid #fecaca;">Cancel</button>
                </form>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
