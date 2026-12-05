<?php
require_once __DIR__ . '/functions.php';
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$user = currentUser();
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Affinity Villa — Your Perfect Retreat in Dickoya, Sri Lanka') ?></title>
  <meta name="description" content="Affinity Villa in Dickoya, Sri Lanka. A luxurious hill country retreat offering four-bedroom villas, breathtaking mountain views, in-house chef, and warm hospitality.">
  <link rel="icon" type="image/jpeg" href="<?= e(url('assets/images/logo.jpg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>

<header class="site-header">
  <div class="container nav-inner">
    <a href="<?= e(url('index.php')) ?>" class="brand-logo">
      <img src="<?= e(url('assets/images/logo.jpg')) ?>" alt="Affinity Villa Logo">
      <div class="brand-text">
        <span class="brand-name">Affinity <span>Villa</span></span>
        <span class="brand-sub">Dickoya • Sri Lanka</span>
      </div>
    </a>

    <ul class="nav-links" id="navLinks">
      <li><a href="<?= e(url('index.php')) ?>" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a></li>
      <li><a href="<?= e(url('villa.php')) ?>" class="<?= $currentPage === 'villa.php' ? 'active' : '' ?>">The Villa</a></li>
      <li><a href="<?= e(url('attractions.php')) ?>" class="<?= $currentPage === 'attractions.php' ? 'active' : '' ?>">Attractions</a></li>
      <li><a href="<?= e(url('about.php')) ?>" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">About Us</a></li>
      <li><a href="<?= e(url('contact.php')) ?>" class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>">Contact Us</a></li>
      <?php if (!$user): ?>
        <li class="mobile-only-nav" style="display:none;"><a href="<?= e(url('login.php')) ?>">Login / Register</a></li>
      <?php endif; ?>
    </ul>

    <div class="nav-actions">
      <?php if ($user): ?>
        <div class="user-dropdown" id="userDropdown">
          <button type="button" class="user-pill" onclick="document.getElementById('userDropdown').classList.toggle('open')">
            <i class="fa-solid fa-circle-user" style="color:var(--green);font-size:1.1rem;"></i>
            <span><?= e(explode(' ', $user['full_name'])[0]) ?></span>
            <i class="fa-solid fa-chevron-down" style="font-size:0.7rem;"></i>
          </button>
          <div class="user-menu">
            <a href="<?= e(url('my-bookings.php')) ?>"><i class="fa-solid fa-calendar-check"></i> My Bookings</a>
            <a href="<?= e(url('feedback.php')) ?>"><i class="fa-solid fa-star"></i> Leave Feedback</a>
            <?php if (isAdmin()): ?>
              <a href="<?= e(url('admin/index.php')) ?>"><i class="fa-solid fa-shield-halved"></i> Admin Panel</a>
            <?php endif; ?>
            <a href="<?= e(url('logout.php')) ?>" style="color:var(--danger);"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
          </div>
        </div>
      <?php else: ?>
        <a href="<?= e(url('login.php')) ?>" class="btn btn-outline-green btn-sm">Login</a>
      <?php endif; ?>
      <a href="<?= e(url('booking.php')) ?>" class="btn btn-primary btn-sm">
        <i class="fa-regular fa-calendar-check"></i> Book Now
      </a>
      <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle Navigation">
        <i class="fa-solid fa-bars"></i>
      </button>
    </div>
  </div>
</header>

<?php if ($flash): ?>
  <div class="container" style="padding-top:16px;">
    <div class="alert alert-<?= e($flash['type']) ?>">
      <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : ($flash['type'] === 'warning' ? 'fa-triangle-exclamation' : 'fa-circle-xmark') ?>"></i>
      <span><?= e($flash['message']) ?></span>
    </div>
  </div>
<?php endif; ?>
