<?php
$pageTitle = 'Messages — Affinity Villa Admin';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$pdo = getDB();
$messages = $pdo ? $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll() : [];

$adminPage = 'messages';
$adminTitle = 'Messages';
$adminSubtitle = 'Contact form inquiries from the website';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="admin-panel">
  <div class="admin-panel-head">
    <div>
      <h2>Contact Inquiries</h2>
      <p><?= count($messages) ?> message<?= count($messages) === 1 ? '' : 's' ?> received</p>
    </div>
  </div>
  <div class="admin-panel-body">
    <?php if (empty($messages)): ?>
      <div class="admin-empty">
        <i class="fa-regular fa-envelope"></i>
        <p>No contact messages yet.</p>
      </div>
    <?php else: ?>
      <div class="admin-list">
        <?php foreach ($messages as $m): ?>
          <div class="admin-list-item">
            <div style="flex:1;min-width:240px;">
              <div class="item-title"><?= e($m['subject']) ?></div>
              <div class="item-meta">
                <?= e($m['name']) ?> · <?= e($m['email']) ?>
                <?= $m['phone'] ? ' · ' . e($m['phone']) : '' ?>
                · <?= e($m['created_at']) ?>
              </div>
              <p class="item-body"><?= e($m['message']) ?></p>
            </div>
            <a href="mailto:<?= e($m['email']) ?>?subject=Re:%20<?= e(rawurlencode($m['subject'])) ?>" class="btn btn-outline-green btn-sm">
              <i class="fa-solid fa-reply"></i> Reply
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
