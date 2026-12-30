<?php
if (!isset($adminPage)) {
    $adminPage = 'dashboard';
}
if (!isset($adminTitle)) {
    $adminTitle = 'Dashboard';
}
if (!isset($adminSubtitle)) {
    $adminSubtitle = 'Manage Affinity Villa';
}

$user = currentUser();
$flash = getFlash();
$pdo = $pdo ?? getDB();

$navCounts = [
    'bookings' => 0,
    'invoices' => 0,
    'testimonials' => 0,
    'messages' => 0,
];
if ($pdo) {
    try {
        ensureInvoiceTables($pdo);
        $navCounts['bookings'] = (int)$pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
        $navCounts['invoices'] = (int)$pdo->query("SELECT COUNT(*) FROM invoices")->fetchColumn();
        $navCounts['testimonials'] = (int)$pdo->query("SELECT COUNT(*) FROM testimonials")->fetchColumn();
        $navCounts['messages'] = (int)$pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
    } catch (Throwable $e) {
        // Keep zeros if tables missing
    }
}

$navItems = [
    [
        'id' => 'dashboard',
        'label' => 'Dashboard',
        'icon' => 'fa-gauge-high',
        'href' => url('admin/index.php'),
        'group' => 'Overview',
    ],
    [
        'id' => 'banners',
        'label' => 'Hero Banners',
        'icon' => 'fa-images',
        'href' => url('admin/banners.php'),
        'group' => 'Content',
    ],
    [
        'id' => 'pricing',
        'label' => 'Villa Pricing',
        'icon' => 'fa-tags',
        'href' => url('admin/pricing.php'),
        'group' => 'Content',
    ],
    [
        'id' => 'bookings',
        'label' => 'Bookings',
        'icon' => 'fa-calendar-check',
        'href' => url('admin/bookings.php'),
        'badge' => $navCounts['bookings'],
        'group' => 'Operations',
    ],
    [
        'id' => 'invoices',
        'label' => 'Invoices',
        'icon' => 'fa-file-invoice-dollar',
        'href' => url('admin/invoices.php'),
        'badge' => $navCounts['invoices'],
        'group' => 'Operations',
    ],
    [
        'id' => 'bank-accounts',
        'label' => 'Bank Accounts',
        'icon' => 'fa-building-columns',
        'href' => url('admin/bank-accounts.php'),
        'group' => 'Operations',
    ],
    [
        'id' => 'testimonials',
        'label' => 'Testimonials',
        'icon' => 'fa-star',
        'href' => url('admin/testimonials.php'),
        'badge' => $navCounts['testimonials'],
        'group' => 'Operations',
    ],
    [
        'id' => 'messages',
        'label' => 'Messages',
        'icon' => 'fa-envelope',
        'href' => url('admin/messages.php'),
        'badge' => $navCounts['messages'],
        'group' => 'Operations',
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Admin — Affinity Villa') ?></title>
  <link rel="icon" type="image/jpeg" href="<?= e(logoUrl()) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
  <link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body class="admin-body">
<div class="admin-shell" id="adminShell">
  <div class="admin-overlay" id="adminOverlay" onclick="closeAdminSidebar()"></div>

  <aside class="admin-sidebar" id="adminSidebar">
    <a href="<?= e(url('admin/index.php')) ?>" class="admin-brand">
      <img src="<?= e(logoUrl()) ?>" alt="Affinity Villa Dickoya">
      <div class="admin-brand-text">
        <strong>Affinity Villa</strong>
        <span>Admin Console</span>
      </div>
    </a>

    <nav class="admin-nav">
      <?php
      $lastGroup = null;
      foreach ($navItems as $item):
          if ($lastGroup !== $item['group']):
              $lastGroup = $item['group'];
      ?>
        <div class="admin-nav-label"><?= e($item['group']) ?></div>
      <?php endif; ?>
        <a href="<?= e($item['href']) ?>" class="<?= $adminPage === $item['id'] ? 'active' : '' ?>">
          <i class="fa-solid <?= e($item['icon']) ?>"></i>
          <span><?= e($item['label']) ?></span>
          <?php if (!empty($item['badge'])): ?>
            <span class="nav-badge"><?= (int)$item['badge'] ?></span>
          <?php endif; ?>
        </a>
      <?php endforeach; ?>

      <div class="admin-nav-label" style="margin-top:14px;">Website</div>
      <a href="<?= e(url('index.php')) ?>" target="_blank" rel="noopener">
        <i class="fa-solid fa-arrow-up-right-from-square"></i>
        <span>View Live Site</span>
      </a>
    </nav>

    <div class="admin-sidebar-foot">
      <div class="admin-user-chip">
        <i class="fa-solid fa-circle-user"></i>
        <div>
          <strong><?= e($user['full_name'] ?? 'Admin') ?></strong>
          <span><?= e($user['email'] ?? '') ?></span>
        </div>
      </div>
      <a href="<?= e(url('logout.php')) ?>" class="btn btn-outline-green btn-sm">
        <i class="fa-solid fa-right-from-bracket"></i> Sign Out
      </a>
    </div>
  </aside>

  <div class="admin-main">
    <header class="admin-topbar">
      <div class="admin-topbar-left">
        <button type="button" class="admin-menu-toggle" onclick="toggleAdminSidebar()" aria-label="Toggle menu">
          <i class="fa-solid fa-bars"></i>
        </button>
        <div class="admin-page-heading">
          <h1><?= e($adminTitle) ?></h1>
          <p><?= e($adminSubtitle) ?></p>
        </div>
      </div>
      <div class="admin-topbar-actions">
        <a href="<?= e(url('index.php')) ?>" target="_blank" class="btn btn-outline-green btn-sm">
          <i class="fa-solid fa-eye"></i> Preview Site
        </a>
        <a href="<?= e(url('booking.php')) ?>" target="_blank" class="btn btn-primary btn-sm">
          <i class="fa-regular fa-calendar-check"></i> Bookings Page
        </a>
      </div>
    </header>

    <main class="admin-content">
      <?php if ($flash): ?>
        <div class="admin-flash">
          <div class="alert alert-<?= e($flash['type']) ?>">
            <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : ($flash['type'] === 'warning' ? 'fa-triangle-exclamation' : 'fa-circle-xmark') ?>"></i>
            <span><?= e($flash['message']) ?></span>
          </div>
        </div>
      <?php endif; ?>
