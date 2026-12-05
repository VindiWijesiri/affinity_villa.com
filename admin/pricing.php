<?php
$pageTitle = 'Villa Pricing — Affinity Villa Admin';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$pdo = getDB();
$villa = getPrimaryVilla();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid security token.');
    } else {
        $raw = str_replace([',', ' '], '', trim($_POST['price_per_night'] ?? ''));
        $price = (float)$raw;

        if ($price < 1000) {
            setFlash('error', 'Please enter a valid nightly price (minimum LKR 1,000).');
        } elseif ($price > 10000000) {
            setFlash('error', 'Price looks too high. Please check the amount.');
        } elseif (updateVillaPrice($price)) {
            setFlash('success', 'Villa price updated to ' . formatLkr($price) . ' / night. This rate now shows across the whole website.');
        } else {
            setFlash('error', 'Could not update price. Please try again.');
        }
    }
    header('Location: ' . url('admin/pricing.php'));
    exit;
}

$villa = getPrimaryVilla(); // refresh after possible update redirect path

$adminPage = 'pricing';
$adminTitle = 'Villa Pricing';
$adminSubtitle = 'Set the nightly rate used across the entire website';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="admin-stats" style="grid-template-columns:repeat(2,1fr);">
  <div class="admin-stat-card">
    <div>
      <div class="stat-label">Current Nightly Rate</div>
      <div class="stat-value" style="font-size:1.55rem;"><?= e(formatLkr($villa['price_per_night'])) ?></div>
      <div class="stat-meta">Shown on villa page, booking &amp; totals</div>
    </div>
    <div class="admin-stat-icon green"><i class="fa-solid fa-tags"></i></div>
  </div>
  <div class="admin-stat-card">
    <div>
      <div class="stat-label">Property</div>
      <div class="stat-value" style="font-size:1.2rem;"><?= e($villa['name']) ?></div>
      <div class="stat-meta">Single exclusive villa · up to <?= (int)$villa['max_guests'] ?> guests</div>
    </div>
    <div class="admin-stat-icon navy"><i class="fa-solid fa-house"></i></div>
  </div>
</div>

<div class="admin-panel">
  <div class="admin-panel-head">
    <div>
      <h2>Update Nightly Price</h2>
      <p>Changing this amount updates the price everywhere guests see it — villa page, availability search, and booking totals.</p>
    </div>
    <a href="<?= e(url('villa.php')) ?>" target="_blank" class="btn btn-outline-green btn-sm">
      <i class="fa-solid fa-eye"></i> Preview Villa Page
    </a>
  </div>
  <div class="admin-panel-body">
    <form method="POST" action="" style="max-width:520px;display:grid;gap:16px;">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

      <div>
        <label class="form-label" for="price_per_night">Price per night (LKR)</label>
        <div style="position:relative;">
          <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-weight:800;color:var(--navy);font-size:0.9rem;">LKR</span>
          <input type="number"
                 id="price_per_night"
                 name="price_per_night"
                 class="form-control"
                 style="padding-left:52px;font-size:1.15rem;font-weight:700;"
                 min="1000"
                 max="10000000"
                 step="100"
                 required
                 value="<?= e((string)(int)$villa['price_per_night']) ?>">
        </div>
        <small style="color:var(--text-light);display:block;margin-top:8px;">
          Example: enter <strong>45000</strong> for LKR 45,000 per night.
        </small>
      </div>

      <div class="card" style="padding:14px 16px;background:var(--mint-bg);margin:0;">
        <strong style="color:var(--navy);display:block;margin-bottom:6px;">Where this price appears</strong>
        <ul style="margin:0;padding-left:18px;font-size:0.88rem;color:var(--text-body);display:grid;gap:4px;">
          <li>Villa page (“From LKR … / night”)</li>
          <li>Booking / Check Availability totals</li>
          <li>Confirm reservation amount for new bookings</li>
        </ul>
      </div>

      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <button type="submit" class="btn btn-primary">
          <i class="fa-solid fa-floppy-disk"></i> Save Price
        </button>
        <a href="<?= e(url('booking.php')) ?>" target="_blank" class="btn btn-outline-green">
          <i class="fa-solid fa-calendar-check"></i> Test on Booking Page
        </a>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
