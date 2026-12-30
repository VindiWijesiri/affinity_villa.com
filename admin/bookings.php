<?php
$pageTitle = 'Bookings — Affinity Villa Admin';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$pdo = getDB();
if ($pdo) {
    ensureInvoiceTables($pdo);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid security token.');
    } elseif (isset($_POST['booking_id'], $_POST['new_status'])) {
        $allowed = ['pending', 'confirmed', 'completed', 'cancelled'];
        if (in_array($_POST['new_status'], $allowed, true)) {
            $stmt = $pdo->prepare("UPDATE bookings SET status = :st WHERE id = :id");
            $stmt->execute([':st' => $_POST['new_status'], ':id' => (int)$_POST['booking_id']]);
            setFlash('success', 'Booking status updated.');
        }
    }
    header('Location: ' . url('admin/bookings.php'));
    exit;
}

$bookings = $pdo ? $pdo->query("
    SELECT b.*, u.full_name, u.email, v.name AS villa_name,
           (SELECT i.id FROM invoices i WHERE i.booking_id = b.id ORDER BY i.id DESC LIMIT 1) AS invoice_id,
           (SELECT i.sent_at FROM invoices i WHERE i.booking_id = b.id ORDER BY i.id DESC LIMIT 1) AS invoice_sent_at
    FROM bookings b
    JOIN users u ON u.id = b.user_id
    JOIN villas v ON v.id = b.villa_id
    ORDER BY b.created_at DESC
")->fetchAll() : [];

$adminPage = 'bookings';
$adminTitle = 'Bookings';
$adminSubtitle = 'Review and update guest reservation statuses';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="admin-panel">
  <div class="admin-panel-head">
    <div>
      <h2>All Reservations</h2>
      <p><?= count($bookings) ?> booking<?= count($bookings) === 1 ? '' : 's' ?> total</p>
    </div>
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
              <th>Total (LKR)</th>
              <th>Status</th>
              <th>Invoice</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($bookings as $b): ?>
              <tr>
                <td><strong><?= e($b['booking_ref']) ?></strong></td>
                <td>
                  <?= e($b['full_name']) ?><br>
                  <small style="color:var(--text-light);"><?= e($b['email']) ?></small>
                  <?php if (!empty($b['guest_identity_no'])): ?>
                    <br><small style="color:var(--navy);font-weight:600;">ID: <?= e($b['guest_identity_no']) ?></small>
                  <?php endif; ?>
                </td>
                <td><?= e($b['villa_name']) ?></td>
                <td><?= e($b['check_in']) ?> → <?= e($b['check_out']) ?></td>
                <td><strong><?= number_format((float)$b['total_price']) ?></strong></td>
                <td>
                  <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
                    <select name="new_status" class="form-control status-select" onchange="this.form.submit()">
                      <?php foreach (['pending', 'confirmed', 'completed', 'cancelled'] as $st): ?>
                        <option value="<?= $st ?>" <?= $b['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </form>
                </td>
                <td>
                  <a href="<?= e(url('admin/invoices.php?booking_id=' . (int)$b['id'])) ?>" class="btn <?= !empty($b['invoice_sent_at']) ? 'btn-outline-green' : 'btn-primary' ?> btn-sm" style="white-space:nowrap;">
                    <i class="fa-solid fa-file-invoice-dollar"></i> <?= !empty($b['invoice_sent_at']) ? 'Resend / PDF' : 'Send Invoice' ?>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
