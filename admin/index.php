<?php
$pageTitle = 'Dashboard — Affinity Villa Admin';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$pdo = getDB();
ensureBannersTable($pdo);

$bookings = $pdo ? $pdo->query("
    SELECT b.*, u.full_name, u.email, v.name AS villa_name
    FROM bookings b
    JOIN users u ON u.id = b.user_id
    JOIN villas v ON v.id = b.villa_id
    ORDER BY b.created_at DESC
    LIMIT 6
")->fetchAll() : [];

$testimonialsCount = $pdo ? (int)$pdo->query("SELECT COUNT(*) FROM testimonials")->fetchColumn() : 0;
$messagesCount = $pdo ? (int)$pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn() : 0;
$bookingsCount = $pdo ? (int)$pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn() : 0;
$pendingBookings = $pdo ? (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn() : 0;
$banners = getHeroBanners();
$villa = getPrimaryVilla();

$adminPage = 'dashboard';
$adminTitle = 'Dashboard';
$adminSubtitle = 'Overview of villa operations and content';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="admin-stats">
  <div class="admin-stat-card">
    <div>
      <div class="stat-label">Total Bookings</div>
      <div class="stat-value"><?= $bookingsCount ?></div>
      <div class="stat-meta"><?= $pendingBookings ?> pending review</div>
    </div>
    <div class="admin-stat-icon navy"><i class="fa-solid fa-calendar-check"></i></div>
  </div>
  <div class="admin-stat-card">
    <div>
      <div class="stat-label">Nightly Price</div>
      <div class="stat-value" style="font-size:1.35rem;"><?= e(formatLkr($villa['price_per_night'])) ?></div>
      <div class="stat-meta"><a href="<?= e(url('admin/pricing.php')) ?>" style="color:var(--green);font-weight:700;">Edit pricing →</a></div>
    </div>
    <div class="admin-stat-icon green"><i class="fa-solid fa-tags"></i></div>
  </div>
  <div class="admin-stat-card">
    <div>
      <div class="stat-label">Testimonials</div>
      <div class="stat-value"><?= $testimonialsCount ?></div>
      <div class="stat-meta">Guest feedback entries</div>
    </div>
    <div class="admin-stat-icon amber"><i class="fa-solid fa-star"></i></div>
  </div>
  <div class="admin-stat-card">
    <div>
      <div class="stat-label">Messages</div>
      <div class="stat-value"><?= $messagesCount ?></div>
      <div class="stat-meta">Contact inquiries</div>
    </div>
    <div class="admin-stat-icon teal"><i class="fa-solid fa-envelope"></i></div>
  </div>
</div>

<div class="admin-panel">
  <div class="admin-panel-head">
    <div>
      <h2>Quick Actions</h2>
      <p>Jump to the most common management tasks</p>
    </div>
  </div>
  <div class="admin-panel-body">
    <div class="admin-quick-grid">
      <a href="<?= e(url('admin/pricing.php')) ?>" class="admin-quick-link">
        <span class="ql-icon"><i class="fa-solid fa-tags"></i></span>
        <span>
          <strong>Update Villa Price</strong>
          <span>Change the nightly rate site-wide (currently <?= e(formatLkr($villa['price_per_night'])) ?>)</span>
        </span>
      </a>
      <a href="<?= e(url('admin/banners.php')) ?>" class="admin-quick-link">
        <span class="ql-icon"><i class="fa-solid fa-images"></i></span>
        <span>
          <strong>Manage Hero Banners</strong>
          <span>Upload or replace the 3 homepage slides</span>
        </span>
      </a>
      <a href="<?= e(url('admin/bookings.php')) ?>" class="admin-quick-link">
        <span class="ql-icon"><i class="fa-solid fa-calendar-check"></i></span>
        <span>
          <strong>Update Bookings</strong>
          <span>Confirm, complete, or cancel guest stays</span>
        </span>
      </a>
      <a href="<?= e(url('admin/invoices.php')) ?>" class="admin-quick-link">
        <span class="ql-icon"><i class="fa-solid fa-file-invoice-dollar"></i></span>
        <span>
          <strong>Send PDF Invoices</strong>
          <span>Create &amp; email 24-hour advance payment bills</span>
        </span>
      </a>
      <a href="<?= e(url('admin/bank-accounts.php')) ?>" class="admin-quick-link">
        <span class="ql-icon"><i class="fa-solid fa-building-columns"></i></span>
        <span>
          <strong>Bank Accounts</strong>
          <span>Add or edit bank transfer details for invoices</span>
        </span>
      </a>
      <a href="<?= e(url('admin/testimonials.php')) ?>" class="admin-quick-link">
        <span class="ql-icon"><i class="fa-solid fa-star"></i></span>
        <span>
          <strong>Moderate Feedback</strong>
          <span>Review and remove unwanted testimonials</span>
        </span>
      </a>
      <a href="<?= e(url('admin/messages.php')) ?>" class="admin-quick-link">
        <span class="ql-icon"><i class="fa-solid fa-envelope"></i></span>
        <span>
          <strong>Read Messages</strong>
          <span>Respond to guest contact inquiries</span>
        </span>
      </a>
    </div>
  </div>
</div>

<div class="admin-panel">
  <div class="admin-panel-head">
    <div>
      <h2>Recent Bookings</h2>
      <p>Latest reservation activity</p>
    </div>
    <a href="<?= e(url('admin/bookings.php')) ?>" class="btn btn-outline-green btn-sm">View All</a>
  </div>
  <div class="admin-panel-body">
    <?php if (empty($bookings)): ?>
      <div class="admin-empty">
        <i class="fa-regular fa-calendar"></i>
        <p>No bookings recorded yet.</p>
      </div>
    <?php else: ?>
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Ref</th>
              <th>Guest</th>
              <th>Villa</th>
              <th>Dates</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($bookings as $b): ?>
              <tr>
                <td><strong><?= e($b['booking_ref']) ?></strong></td>
                <td><?= e($b['full_name']) ?></td>
                <td><?= e($b['villa_name']) ?></td>
                <td><?= e($b['check_in']) ?> → <?= e($b['check_out']) ?></td>
                <td><?= e(ucfirst($b['status'])) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
