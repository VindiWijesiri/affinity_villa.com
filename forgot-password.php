<?php
$pageTitle = 'Forgot Password — Affinity Villa Dickoya';
require_once __DIR__ . '/includes/functions.php';

$infoMsg = '';
$demoResetUrl = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Security token expired. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            $pdo = getDB();
            if (!$pdo) {
                $error = 'Database service is offline.';
            } else {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
                $stmt->execute([':email' => $email]);
                if ($stmt->fetch()) {
                    $token = bin2hex(random_bytes(24));
                    $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
                    $ins = $pdo->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (:email, :token, :exp)");
                    $ins->execute([':email' => $email, ':token' => $token, ':exp' => $expires]);
                    $demoResetUrl = url('reset-password.php?token=' . urlencode($token));
                }
                $infoMsg = 'If an account matches that email address, a secure password reset link has been generated (valid for 1 hour).';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-section">
  <div class="container">
    <div class="card" style="max-width:520px;margin:0 auto;padding:38px;">
      <div style="text-align:center;margin-bottom:24px;">
        <img src="<?= e(logoUrl()) ?>" alt="Affinity Villa Dickoya Logo" style="width:96px;height:96px;border-radius:50%;object-fit:contain;background:#fff;margin:0 auto 14px;display:block;">
        <h2 style="font-size:1.8rem;margin-bottom:6px;">Forgot Your Password?</h2>
        <p style="font-size:0.92rem;">Enter your registered email address and we'll generate a secure reset link.</p>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i><span><?= e($error) ?></span></div>
      <?php endif; ?>

      <?php if ($infoMsg): ?>
        <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i><span><?= e($infoMsg) ?></span></div>
      <?php endif; ?>

      <?php if ($demoResetUrl): ?>
        <div class="alert alert-warning" style="flex-direction:column;align-items:flex-start;">
          <strong>Local XAMPP Demo Reset Link:</strong>
          <a href="<?= e($demoResetUrl) ?>" style="color:var(--green-dark);word-break:break-all;text-decoration:underline;"><?= e($demoResetUrl) ?></a>
        </div>
      <?php endif; ?>

      <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="form-group">
          <label class="form-label" for="email">Registered Email Address</label>
          <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">
          Generate Reset Link <i class="fa-solid fa-key"></i>
        </button>
      </form>

      <div style="text-align:center;margin-top:20px;font-size:0.9rem;">
        <a href="<?= e(url('login.php')) ?>" style="color:var(--green);font-weight:700;"><i class="fa-solid fa-arrow-left"></i> Back to Sign In</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
