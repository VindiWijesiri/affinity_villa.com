<?php
$pageTitle = 'Check Availability & Book — Affinity Villa Dickoya';
require_once __DIR__ . '/includes/functions.php';

$today = date('Y-m-d');
$checkIn  = $_GET['check_in']  ?? ($_POST['check_in']  ?? date('Y-m-d', strtotime('+1 day')));
$checkOut = $_GET['check_out'] ?? ($_POST['check_out'] ?? date('Y-m-d', strtotime('+3 days')));
$guests   = max(1, min(30, (int)($_GET['guests'] ?? ($_POST['guests'] ?? 2))));
$selectedVillaId = (int)($_GET['villa_id'] ?? ($_POST['villa_id'] ?? 0));

$error = '';

// Calculate nights safely
$inDate  = DateTime::createFromFormat('Y-m-d', $checkIn);
$outDate = DateTime::createFromFormat('Y-m-d', $checkOut);
$nights = 1;
if ($inDate && $outDate && $outDate > $inDate) {
    $nights = (int)$inDate->diff($outDate)->days;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['check_in'])) {
    $error = 'Check-out date must be after Check-in date.';
}

// Handle Reservation Submission (Requires Login!)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_booking'])) {
    $redirectBack = url('booking.php?check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut) . '&guests=' . $guests . '&villa_id=' . $selectedVillaId);
    requireLogin($redirectBack);

    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token. Please try again.';
    } elseif (!$inDate || !$outDate || $outDate <= $inDate || $checkIn < $today) {
        $error = 'Please choose valid future Check-in and Check-out dates.';
    } else {
        $pdo = getDB();
        if (!$pdo) {
            $error = 'Database is currently offline. Please start MySQL in XAMPP or contact us on WhatsApp +94 77 755 4542.';
        } else {
            // Re-verify availability atomically
            $availList = checkVillaAvailability($checkIn, $checkOut, $guests);
            $chosen = null;
            foreach ($availList as $v) {
                if ((int)$v['id'] === $selectedVillaId) {
                    $chosen = $v;
                    break;
                }
            }
            if (!$chosen) {
                $error = 'Selected villa was not found.';
            } elseif (!empty($chosen['is_booked'])) {
                $error = 'Sorry, that villa was just booked for those dates. Please pick another villa or date range.';
            } elseif (empty($chosen['fits_guests'])) {
                $error = 'Guest count exceeds the maximum capacity for that villa. Please reduce guests or choose another villa.';
            } elseif (!$chosen['is_available']) {
                $error = 'Sorry, that villa is no longer available for your selection.';
            } else {
                $totalPrice = (float)$chosen['price_per_night'] * $nights;
                $bookingRef = 'AFV-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
                $specialReq = trim($_POST['special_requests'] ?? '');

                $stmt = $pdo->prepare("
                    INSERT INTO bookings (booking_ref, user_id, villa_id, check_in, check_out, guests, total_nights, total_price, special_requests, status)
                    VALUES (:ref, :uid, :vid, :cin, :cout, :guests, :nights, :price, :req, 'confirmed')
                ");
                $stmt->execute([
                    ':ref'    => $bookingRef,
                    ':uid'    => (int)$_SESSION['user_id'],
                    ':vid'    => $selectedVillaId,
                    ':cin'    => $checkIn,
                    ':cout'   => $checkOut,
                    ':guests' => $guests,
                    ':nights' => $nights,
                    ':price'  => $totalPrice,
                    ':req'    => $specialReq,
                ]);

                // Notify villa inbox and send confirmation email to the guest
                $guestStmt = $pdo->prepare('SELECT full_name, email, phone FROM users WHERE id = :id LIMIT 1');
                $guestStmt->execute([':id' => (int)$_SESSION['user_id']]);
                $guest = $guestStmt->fetch() ?: [];

                $bookingMailData = [
                    'booking_ref'      => $bookingRef,
                    'villa_name'       => (string)($chosen['name'] ?? 'Affinity Villa Dikoya'),
                    'check_in'         => $checkIn,
                    'check_out'        => $checkOut,
                    'guests'           => $guests,
                    'nights'           => $nights,
                    'total_price'      => $totalPrice,
                    'special_requests' => $specialReq,
                    'guest_name'       => (string)($guest['full_name'] ?? ($_SESSION['user_name'] ?? 'Guest')),
                    'guest_email'      => (string)($guest['email'] ?? ($_SESSION['user_email'] ?? '')),
                    'guest_phone'      => (string)($guest['phone'] ?? ''),
                ];

                $ownerMailResult = sendBookingNotificationEmail($bookingMailData);
                if (!$ownerMailResult['ok']) {
                    error_log('Affinity Villa booking owner mail failed [' . $bookingRef . ']: ' . ($ownerMailResult['error'] ?? 'unknown'));
                }

                $guestMailResult = sendBookingConfirmationEmail($bookingMailData);
                if (!$guestMailResult['ok']) {
                    error_log('Affinity Villa booking guest mail failed [' . $bookingRef . ']: ' . ($guestMailResult['error'] ?? 'unknown'));
                }

                $flashMsg = "Booking Confirmed! Your reference is {$bookingRef}.";
                if ($guestMailResult['ok']) {
                    $flashMsg .= " A confirmation email has been sent to {$bookingMailData['guest_email']}.";
                }
                $flashMsg .= " We look forward to welcoming you to Dickoya.";
                setFlash('success', $flashMsg);
                header('Location: ' . url('my-bookings.php'));
                exit;
            }
        }
    }
}

$villas = checkVillaAvailability($checkIn, $checkOut, $guests);
$availableCount = count(array_filter($villas, static fn($v) => !empty($v['is_available'])));
$datesValid = $inDate && $outDate && $outDate > $inDate;
$checkoutMin = $inDate ? (clone $inDate)->modify('+1 day')->format('Y-m-d') : $today;
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner" style="background-image:url('<?= e(url('assets/images/hero-villa.jpg')) ?>');">
  <div class="container">
    <span class="eyebrow" style="color:#8ce67c;">Real-Time Availability</span>
    <h1>Book Your Stay at Affinity Villa</h1>
    <p>Anyone can check availability freely. Sign in or register when you're ready to lock in your reservation.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <!-- Search Bar -->
    <form method="GET" action="<?= e(url('booking.php')) ?>" class="availability-bar" style="margin-bottom:24px;border:1px solid var(--border);">
      <div class="avail-intro">
        <div class="avail-icon"><i class="fa-regular fa-calendar-check"></i></div>
        <div>
          <h3>Check Dates</h3>
          <p>Affinity Villa Dikoya</p>
        </div>
      </div>

      <div class="avail-field">
        <label for="check_in">Check-in</label>
        <div class="avail-input-wrap">
          <i class="fa-regular fa-calendar"></i>
          <input type="date" id="check_in" name="check_in" min="<?= e($today) ?>" value="<?= e($checkIn) ?>" required>
        </div>
      </div>

      <div class="avail-field">
        <label for="check_out">Check-out</label>
        <div class="avail-input-wrap">
          <i class="fa-regular fa-calendar"></i>
          <input type="date" id="check_out" name="check_out" min="<?= e($checkoutMin) ?>" value="<?= e($checkOut) ?>" required>
        </div>
      </div>

      <div class="avail-field">
        <label for="guests">Guests</label>
        <div class="avail-input-wrap">
          <i class="fa-solid fa-user-group"></i>
          <select id="guests" name="guests">
            <?php for ($g = 1; $g <= 12; $g++): ?>
              <option value="<?= $g ?>" <?= $guests === $g ? 'selected' : '' ?>><?= $g ?> <?= $g === 1 ? 'Guest' : 'Guests' ?></option>
            <?php endfor; ?>
          </select>
        </div>
      </div>

      <button type="submit" class="btn btn-primary" style="height:50px;">
        <i class="fa-solid fa-magnifying-glass"></i> Check Availability
      </button>
    </form>

    <?php if ($datesValid): ?>
      <div class="alert alert-success" style="margin-bottom:22px;">
        <i class="fa-solid fa-circle-check"></i>
        <span>
          Showing results for <strong><?= e($checkIn) ?></strong> → <strong><?= e($checkOut) ?></strong>
          (<?= (int)$nights ?> <?= $nights === 1 ? 'night' : 'nights' ?>, <?= (int)$guests ?> <?= $guests === 1 ? 'guest' : 'guests' ?>):
          <strong><?= (int)$availableCount ?></strong> of <?= count($villas) ?> villa<?= count($villas) === 1 ? '' : 's' ?> available.
        </span>
      </div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i><span><?= e($error) ?></span></div>
    <?php endif; ?>

    <?php if (!isLoggedIn()): ?>
      <div class="alert alert-warning" style="justify-content:space-between;flex-wrap:wrap;">
        <div style="display:flex;align-items:center;gap:10px;">
          <i class="fa-solid fa-lock"></i>
          <span>You are browsing as a guest. <strong>Login or Register</strong> to confirm a reservation for your selected dates.</span>
        </div>
        <div style="display:flex;gap:10px;">
          <a href="<?= e(url('login.php?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? 'booking.php'))) ?>" class="btn btn-navy btn-sm">Sign In</a>
          <a href="<?= e(url('register.php?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? 'booking.php'))) ?>" class="btn btn-primary btn-sm">Register</a>
        </div>
      </div>
    <?php endif; ?>

    <?php if (empty($villas)): ?>
      <div class="card" style="padding:36px;text-align:center;">
        <i class="fa-solid fa-house-circle-xmark" style="font-size:2rem;color:var(--text-light);margin-bottom:10px;"></i>
        <h3 style="font-size:1.25rem;margin-bottom:6px;">No villas found</h3>
        <p>Please try different dates or contact us on WhatsApp +94 77 755 4542.</p>
      </div>
    <?php endif; ?>

    <div style="display:grid;gap:24px;">
      <?php foreach ($villas as $v): ?>
        <?php $estTotal = (float)$v['price_per_night'] * $nights; ?>
        <div class="card" style="padding:0;overflow:hidden;display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));">
          <div style="position:relative;min-height:240px;">
            <img src="<?= e(url($v['image_path'])) ?>" alt="<?= e($v['name']) ?>" style="width:100%;height:100%;object-fit:cover;" onerror="this.src='<?= e(url('assets/images/hero-villa.jpg')) ?>'">
            <span style="position:absolute;top:14px;left:14px;padding:6px 14px;border-radius:999px;font-size:0.78rem;font-weight:700;background:<?= $v['is_available'] ? 'var(--green)' : '#dc3545' ?>;color:#fff;">
              <?= $v['is_available'] ? 'Available for Selected Dates' : e($v['unavailable_reason'] ?: 'Unavailable') ?>
            </span>
          </div>

          <div style="padding:28px;display:flex;flex-direction:column;justify-content:space-between;">
            <div>
              <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:8px;">
                <div>
                  <h3 style="font-size:1.45rem;margin-bottom:4px;"><?= e($v['name']) ?></h3>
                  <p style="font-size:0.86rem;color:var(--green-dark);font-weight:700;"><?= e($v['tagline']) ?></p>
                </div>
                <div style="text-align:right;">
                  <div style="font-size:1.3rem;font-weight:800;color:var(--navy);">LKR <?= number_format($estTotal) ?></div>
                  <div style="font-size:0.8rem;color:var(--text-light);">for <?= $nights ?> <?= $nights === 1 ? 'night' : 'nights' ?> (LKR <?= number_format((float)$v['price_per_night']) ?>/night)</div>
                </div>
              </div>

              <p style="font-size:0.92rem;margin-bottom:16px;"><?= e($v['description']) ?></p>

              <div style="display:flex;gap:16px;flex-wrap:wrap;font-size:0.85rem;font-weight:600;color:var(--navy);margin-bottom:18px;">
                <span><i class="fa-solid fa-bed" style="color:var(--green);"></i> <?= (int)$v['bedrooms'] ?> Bedrooms</span>
                <span><i class="fa-solid fa-bath" style="color:var(--green);"></i> <?= (int)$v['bathrooms'] ?> Bathrooms</span>
                <span><i class="fa-solid fa-users" style="color:var(--green);"></i> Max <?= (int)$v['max_guests'] ?> Guests</span>
                <span><i class="fa-solid fa-wifi" style="color:var(--green);"></i> Wi-Fi &amp; Netflix</span>
              </div>
            </div>

            <?php if (!$v['is_available']): ?>
              <button type="button" class="btn btn-outline-green" disabled style="opacity:0.55;cursor:not-allowed;">
                <?= e($v['unavailable_reason'] ?: ('Unavailable for ' . $checkIn . ' to ' . $checkOut)) ?>
              </button>
            <?php elseif (!isLoggedIn()): ?>
              <?php $loginRedirect = url('booking.php?check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut) . '&guests=' . $guests . '&villa_id=' . (int)$v['id']); ?>
              <a href="<?= e(url('login.php?redirect=' . urlencode($loginRedirect))) ?>" class="btn btn-primary">
                <i class="fa-solid fa-right-to-bracket"></i> Login or Register to Book
              </a>
            <?php else: ?>
              <form method="POST" action="" style="display:grid;gap:12px;">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="confirm_booking" value="1">
                <input type="hidden" name="villa_id" value="<?= (int)$v['id'] ?>">
                <input type="hidden" name="check_in" value="<?= e($checkIn) ?>">
                <input type="hidden" name="check_out" value="<?= e($checkOut) ?>">
                <input type="hidden" name="guests" value="<?= (int)$guests ?>">
                <input type="text" name="special_requests" class="form-control" placeholder="Optional: In-house chef request, BBQ setup, arrival time...">
                <button type="submit" class="btn btn-primary">
                  <i class="fa-regular fa-calendar-check"></i> Confirm Reservation (LKR <?= number_format($estTotal) ?>)
                </button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
