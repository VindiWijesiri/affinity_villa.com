<?php
$pageTitle = 'Admin Dashboard — Affinity Villa Dickoya';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$pdo = getDB();

// Handle Admin Actions (Delete unwanted feedback, update booking status)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid security token.');
    } else {
        if (isset($_POST['delete_testimonial_id'])) {
            $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = :id");
            $stmt->execute([':id' => (int)$_POST['delete_testimonial_id']]);
            setFlash('success', 'Unwanted feedback deleted permanently.');
        } elseif (isset($_POST['booking_id'], $_POST['new_status'])) {
            $allowed = ['pending', 'confirmed', 'completed', 'cancelled'];
            if (in_array($_POST['new_status'], $allowed, true)) {
                $stmt = $pdo->prepare("UPDATE bookings SET status = :st WHERE id = :id");
                $stmt->execute([':st' => $_POST['new_status'], ':id' => (int)$_POST['booking_id']]);
                setFlash('success', 'Booking status updated.');
            }
        }
    }
    header('Location: ' . url('admin/index.php'));
    exit;
}

$testimonials = $pdo ? $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC")->fetchAll() : [];
$bookings = $pdo ? $pdo->query("
    SELECT b.*, u.full_name, u.email, v.name AS villa_name
    FROM bookings b
    JOIN users u ON u.id = b.user_id
    JOIN villas v ON v.id = b.villa_id
    ORDER BY b.created_at DESC
")->fetchAll() : [];
$messages = $pdo ? $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll() : [];

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-banner" style="padding:48px 0;">
  <div class="container">
    <span class="eyebrow" style="color:#8ce67c;">Management Console</span>
    <h1>Affinity Villa Admin Panel</h1>
    <p>Manage guest bookings, moderate or delete unwanted feedbacks, and review inquiries.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <!-- Quick Stats -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:18px;margin-bottom:36px;">
      <div class="card" style="padding:20px;">
        <span style="font-size:0.82rem;color:var(--text-light);font-weight:700;">TOTAL BOOKINGS</span>
        <div style="font-size:2rem;font-weight:800;color:var(--navy);"><?= count($bookings) ?></div>
      </div>
      <div class="card" style="padding:20px;">
        <span style="font-size:0.82rem;color:var(--text-light);font-weight:700;">GUEST FEEDBACKS</span>
        <div style="font-size:2rem;font-weight:800;color:var(--green);"><?= count($testimonials) ?></div>
      </div>
      <div class="card" style="padding:20px;">
        <span style="font-size:0.82rem;color:var(--text-light);font-weight:700;">CONTACT INQUIRIES</span>
        <div style="font-size:2rem;font-weight:800;color:var(--navy);"><?= count($messages) ?></div>
      </div>
    </div>

    <!-- Testimonials Moderation (Delete unwanted feedbacks) -->
    <div class="card" style="margin-bottom:34px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:10px;">
        <h2 style="font-size:1.45rem;">Guest Testimonials &amp; Feedbacks</h2>
        <span style="font-size:0.85rem;color:var(--text-light);">Delete any unwanted or spam feedback below</span>
      </div>

      <?php if (empty($testimonials)): ?>
        <p>No testimonials found.</p>
      <?php else: ?>
        <div style="display:grid;gap:12px;">
          <?php foreach ($testimonials as $t): ?>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;padding:16px;border:1px solid var(--border);border-radius:12px;background:var(--mint-bg);flex-wrap:wrap;">
              <div style="flex:1;min-width:240px;">
                <div style="font-weight:700;color:var(--navy);">
                  <?= e($t['guest_name']) ?>
                  <span style="color:var(--amber);margin-left:8px;"><?= str_repeat('★', (int)$t['rating']) ?></span>
                  <span style="font-size:0.8rem;color:var(--text-light);font-weight:500;margin-left:8px;">(<?= e($t['guest_location']) ?>)</span>
                </div>
                <p style="font-size:0.9rem;margin-top:4px;"><?= e($t['message']) ?></p>
              </div>
              <form method="POST" action="" onsubmit="return confirm('Permanently delete this feedback?');">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="delete_testimonial_id" value="<?= (int)$t['id'] ?>">
                <button type="submit" class="btn btn-sm" style="background:#dc3545;color:#fff;">
                  <i class="fa-solid fa-trash"></i> Delete
                </button>
              </form>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Bookings Management -->
    <div class="card" style="margin-bottom:34px;overflow-x:auto;">
      <h2 style="font-size:1.45rem;margin-bottom:18px;">Recent Bookings</h2>
      <?php if (empty($bookings)): ?>
        <p>No bookings recorded yet.</p>
      <?php else: ?>
        <table style="width:100%;border-collapse:collapse;font-size:0.9rem;min-width:680px;">
          <thead>
            <tr style="text-align:left;border-bottom:2px solid var(--border);color:var(--navy);">
              <th style="padding:10px;">Ref</th>
              <th style="padding:10px;">Guest</th>
              <th style="padding:10px;">Villa</th>
              <th style="padding:10px;">Dates</th>
              <th style="padding:10px;">Total (LKR)</th>
              <th style="padding:10px;">Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($bookings as $b): ?>
              <tr style="border-bottom:1px solid var(--border);">
                <td style="padding:12px 10px;font-weight:700;"><?= e($b['booking_ref']) ?></td>
                <td style="padding:12px 10px;"><?= e($b['full_name']) ?><br><small style="color:var(--text-light);"><?= e($b['email']) ?></small></td>
                <td style="padding:12px 10px;"><?= e($b['villa_name']) ?></td>
                <td style="padding:12px 10px;"><?= e($b['check_in']) ?> &rarr; <?= e($b['check_out']) ?></td>
                <td style="padding:12px 10px;font-weight:700;"><?= number_format((float)$b['total_price']) ?></td>
                <td style="padding:12px 10px;">
                  <form method="POST" action="" style="display:flex;gap:6px;">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
                    <select name="new_status" class="form-control" style="padding:6px 10px;font-size:0.82rem;" onchange="this.form.submit()">
                      <?php foreach (['pending','confirmed','completed','cancelled'] as $st): ?>
                        <option value="<?= $st ?>" <?= $b['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>

    <!-- Contact Messages -->
    <div class="card">
      <h2 style="font-size:1.45rem;margin-bottom:18px;">Contact Inquiries</h2>
      <?php if (empty($messages)): ?>
        <p>No contact messages yet.</p>
      <?php else: ?>
        <div style="display:grid;gap:12px;">
          <?php foreach ($messages as $m): ?>
            <div style="padding:16px;border:1px solid var(--border);border-radius:12px;">
              <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:6px;">
                <strong><?= e($m['subject']) ?></strong>
                <span style="font-size:0.8rem;color:var(--text-light);"><?= e($m['created_at']) ?></span>
              </div>
              <div style="font-size:0.85rem;color:var(--green-dark);margin-bottom:6px;"><?= e($m['name']) ?> &bull; <?= e($m['email']) ?> <?= $m['phone'] ? '&bull; ' . e($m['phone']) : '' ?></div>
              <p style="font-size:0.9rem;"><?= e($m['message']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
