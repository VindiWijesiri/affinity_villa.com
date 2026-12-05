<?php
$pageTitle = 'Reset Password — Affinity Villa Dickoya';
require_once __DIR__ . '/includes/functions.php';

$token = trim($_GET['token'] ?? ($_POST['token'] ?? ''));
$error = '';
$validRow = null;

$pdo = getDB();
if ($pdo && $token !== '') {
    $stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token = :tok AND used = 0 AND expires_at > NOW() LIMIT 1");
    $stmt->execute([':tok' => $token]);
    $validRow = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $validRow) {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token.';
    } else {
        $pw = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        if (strlen($pw) < 6) {
            $error = 'Password must be at least 6 characters.';
        } elseif ($pw !== $confirm) {
            $error = 'Passwords do not match.';
        } else {
            $hash = password_hash($pw, PASSWORD_BCRYPT);
            $pdo->prepare("UPDATE users SET password_hash = :h WHERE email = :e")->execute([':h' => $hash, ':e' => $validRow['email']]);
            $pdo->prepare("UPDATE password_resets SET used = 1 WHERE id = :id")->execute([':id' => $validRow['id']]);
            setFlash('success', 'Your password has been updated! You can now sign in.');
            header('Location: ' . url('login.php'));
            exit;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-section">
  <div class="container">
    <div class="card" style="max-width:500px;margin:0 auto;padding:38px;">
      <h2 style="font-size:1.8rem;margin-bottom:10px;text-align:center;">Set New Password</h2>

      <?php if (!$validRow): ?>
        <div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i><span>This password reset link is invalid or has expired.</span></div>
        <a href="<?= e(url('forgot-password.php')) ?>" class="btn btn-primary" style="width:100%;">Request New Link</a>
      <?php else: ?>
        <?php if ($error): ?>
          <div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i><span><?= e($error) ?></span></div>
        <?php endif; ?>
        <form method="POST" action="">
          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
          <input type="hidden" name="token" value="<?= e($token) ?>">
          <div class="form-group">
            <label class="form-label" for="password">New Password</label>
            <input type="password" id="password" name="password" class="form-control" required minlength="6">
          </div>
          <div class="form-group">
            <label class="form-label" for="confirm_password">Confirm New Password</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="6">
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;">Update Password</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
