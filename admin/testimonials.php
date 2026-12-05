<?php
$pageTitle = 'Testimonials — Affinity Villa Admin';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid security token.');
    } elseif (isset($_POST['delete_testimonial_id'])) {
        $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = :id");
        $stmt->execute([':id' => (int)$_POST['delete_testimonial_id']]);
        setFlash('success', 'Unwanted feedback deleted permanently.');
    }
    header('Location: ' . url('admin/testimonials.php'));
    exit;
}

$testimonials = $pdo ? $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC")->fetchAll() : [];

$adminPage = 'testimonials';
$adminTitle = 'Testimonials';
$adminSubtitle = 'Moderate guest feedback shown on the website';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="admin-panel">
  <div class="admin-panel-head">
    <div>
      <h2>Guest Testimonials &amp; Feedback</h2>
      <p>Delete spam or unwanted reviews permanently</p>
    </div>
  </div>
  <div class="admin-panel-body">
    <?php if (empty($testimonials)): ?>
      <div class="admin-empty">
        <i class="fa-regular fa-star"></i>
        <p>No testimonials found.</p>
      </div>
    <?php else: ?>
      <div class="admin-list">
        <?php foreach ($testimonials as $t): ?>
          <div class="admin-list-item">
            <div style="flex:1;min-width:240px;">
              <div class="item-title">
                <?= e($t['guest_name']) ?>
                <span style="color:var(--amber);margin-left:8px;"><?= str_repeat('★', (int)$t['rating']) ?></span>
              </div>
              <div class="item-meta">
                <?= e($t['guest_location']) ?> · <?= e($t['stay_type']) ?> · <?= e($t['created_at']) ?>
              </div>
              <p class="item-body"><?= e($t['message']) ?></p>
            </div>
            <form method="POST" action="" onsubmit="return confirm('Permanently delete this feedback?');">
              <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
              <input type="hidden" name="delete_testimonial_id" value="<?= (int)$t['id'] ?>">
              <button type="submit" class="btn btn-sm btn-danger">
                <i class="fa-solid fa-trash"></i> Delete
              </button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
