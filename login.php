<?php
$pageTitle = 'Guest Login — Affinity Villa Dickoya';
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    header('Location: ' . url('booking.php'));
    exit;
}

$redirect = $_GET['redirect'] ?? ($_POST['redirect'] ?? '');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Security token expired. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $pdo = getDB();
        if (!$pdo) {
            $error = 'Database service is offline. Please start MySQL in XAMPP Control Panel.';
        } else {
            $stmt = $pdo->prepare("SELECT id, full_name, email, password_hash, role FROM users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $userRow = $stmt->fetch();

            if ($userRow && password_verify($password, $userRow['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$userRow['id'];
                $_SESSION['user_name'] = $userRow['full_name'];
                $_SESSION['user_email'] = $userRow['email'];
                $_SESSION['user_role'] = $userRow['role'];

                setFlash('success', 'Welcome back, ' . $userRow['full_name'] . '!');
                if ($redirect && str_starts_with($redirect, '/')) {
                    header('Location: ' . $redirect);
                } elseif ($userRow['role'] === 'admin') {
                    header('Location: ' . url('admin/index.php'));
                } else {
                    header('Location: ' . url('booking.php'));
                }
                exit;
            } else {
                $error = 'Invalid email address or password.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-section">
  <div class="container">
    <div class="auth-card">
      <div class="auth-visual" style="background-image:url('<?= e(url('assets/images/hero-villa.jpg')) ?>');">
        <div>
          <img src="<?= e(url('assets/images/logo.jpg')) ?>" alt="Affinity Villa Logo" style="width:68px;height:68px;border-radius:50%;margin-bottom:18px;border:2px solid rgba(255,255,255,0.4);">
          <span class="eyebrow" style="color:#8ce67c;">Member &amp; Guest Access</span>
          <h2 style="color:#fff;font-size:2rem;margin-bottom:12px;">Welcome Back to Dickoya</h2>
          <p style="color:rgba(255,255,255,0.85);font-size:0.95rem;">Sign in to confirm your villa reservation, manage upcoming stays, and access your Affinity Villa guest profile.</p>
        </div>
        <div style="background:rgba(255,255,255,0.12);backdrop-filter:blur(8px);padding:14px 16px;border-radius:12px;font-size:0.82rem;color:#e6f4ea;">
          <strong>Demo Credentials:</strong><br>
          Guest: <code>guest@affinityvilla.com</code> / <code>Guest@123</code><br>
          Admin: <code>admin@affinityvilla.com</code> / <code>Admin@123</code>
        </div>
      </div>

      <div class="auth-form-pane">
        <h2 style="font-size:1.85rem;margin-bottom:6px;">Sign In</h2>
        <p style="font-size:0.92rem;margin-bottom:24px;">New to Affinity Villa? <a href="<?= e(url('register.php' . ($redirect ? '?redirect=' . urlencode($redirect) : ''))) ?>" style="color:var(--green);font-weight:700;">Create an account</a></p>

        <?php if ($error): ?>
          <div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i><span><?= e($error) ?></span></div>
        <?php endif; ?>

        <form method="POST" action="">
          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
          <input type="hidden" name="redirect" value="<?= e($redirect) ?>">

          <div class="form-group">
            <label class="form-label" for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" required>
          </div>

          <div class="form-group">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:7px;">
              <label class="form-label" for="password" style="margin-bottom:0;">Password</label>
              <a href="<?= e(url('forgot-password.php')) ?>" style="font-size:0.82rem;color:var(--green);font-weight:600;">Forgot Password?</a>
            </div>
            <div style="position:relative;">
              <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
              <button type="button" onclick="const p=document.getElementById('password');p.type=p.type==='password'?'text':'password';" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-light);cursor:pointer;">
                <i class="fa-regular fa-eye"></i>
              </button>
            </div>
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%;margin-top:6px;">
            Sign In <i class="fa-solid fa-arrow-right"></i>
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
