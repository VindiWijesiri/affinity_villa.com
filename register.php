<?php
$pageTitle = 'Create Account — Affinity Villa Dickoya';
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    header('Location: ' . url('booking.php'));
    exit;
}

$redirect = $_GET['redirect'] ?? ($_POST['redirect'] ?? '');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Security token expired. Please refresh and try again.';
    } else {
        $fullName = trim($_POST['full_name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $phone    = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter your full name and a valid email address.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match.';
        } else {
            $pdo = getDB();
            if (!$pdo) {
                $error = 'Database service is offline. Please start MySQL in XAMPP Control Panel.';
            } else {
                $check = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
                $check->execute([':email' => $email]);
                if ($check->fetch()) {
                    $error = 'An account with this email already exists. Please sign in instead.';
                } else {
                    $hash = password_hash($password, PASSWORD_BCRYPT);
                    $ins = $pdo->prepare("INSERT INTO users (full_name, email, phone, password_hash, role) VALUES (:name, :email, :phone, :hash, 'guest')");
                    $ins->execute([
                        ':name'  => $fullName,
                        ':email' => $email,
                        ':phone' => $phone,
                        ':hash'  => $hash,
                    ]);

                    session_regenerate_id(true);
                    $_SESSION['user_id']    = (int)$pdo->lastInsertId();
                    $_SESSION['user_name']  = $fullName;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_role']  = 'guest';

                    setFlash('success', 'Welcome to Affinity Villa, ' . $fullName . '! Your account is ready.');
                    if ($redirect && str_starts_with($redirect, '/')) {
                        header('Location: ' . $redirect);
                    } else {
                        header('Location: ' . url('booking.php'));
                    }
                    exit;
                }
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-section">
  <div class="container">
    <div class="auth-card">
      <div class="auth-visual" style="background-image:url('<?= e(url('assets/images/villa-aerial.jpg')) ?>');">
        <div>
          <img src="<?= e(logoUrl()) ?>" alt="Affinity Villa Dickoya Logo" style="width:96px;height:96px;border-radius:50%;object-fit:contain;background:#fff;margin-bottom:18px;border:2px solid rgba(255,255,255,0.4);">
          <span class="eyebrow" style="color:#8ce67c;">Guest Registration</span>
          <h2 style="color:#fff;font-size:2rem;margin-bottom:12px;">Join Affinity Villa</h2>
          <p style="color:rgba(255,255,255,0.85);font-size:0.95rem;">Create your guest account in seconds to reserve Affinity Villa Dikoya — our exclusive 4-bedroom hill-country retreat.</p>
        </div>
        <ul style="list-style:none;display:grid;gap:10px;font-size:0.88rem;color:#e4f2e8;">
          <li><i class="fa-solid fa-circle-check" style="color:var(--green-bright);margin-right:8px;"></i> Instant booking confirmation</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green-bright);margin-right:8px;"></i> Manage &amp; view your reservations</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green-bright);margin-right:8px;"></i> Priority in-house chef &amp; BBQ requests</li>
        </ul>
      </div>

      <div class="auth-form-pane">
        <h2 style="font-size:1.85rem;margin-bottom:6px;">Create Account</h2>
        <p style="font-size:0.92rem;margin-bottom:22px;">Already registered? <a href="<?= e(url('login.php' . ($redirect ? '?redirect=' . urlencode($redirect) : ''))) ?>" style="color:var(--green);font-weight:700;">Sign in here</a></p>

        <?php if ($error): ?>
          <div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i><span><?= e($error) ?></span></div>
        <?php endif; ?>

        <form method="POST" action="">
          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
          <input type="hidden" name="redirect" value="<?= e($redirect) ?>">

          <div class="form-group">
            <label class="form-label" for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" class="form-control" placeholder="e.g. Nadeesha Silva" required>
          </div>

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div class="form-group">
              <label class="form-label" for="email">Email Address</label>
              <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="phone">Phone / WhatsApp</label>
              <input type="text" id="phone" name="phone" class="form-control" placeholder="+94 77 ...">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="reg_password">Password (min 6 characters)</label>
            <input type="password" id="reg_password" name="password" class="form-control" placeholder="Create a strong password" required minlength="6">
            <div id="strengthBar" style="height:4px;border-radius:4px;background:var(--border);margin-top:8px;overflow:hidden;">
              <div id="strengthFill" style="height:100%;width:0;background:var(--green);transition:width 0.3s;"></div>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%;">
            Create Guest Account <i class="fa-solid fa-arrow-right"></i>
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<script>
const pwInput = document.getElementById('reg_password');
const fill = document.getElementById('strengthFill');
if (pwInput && fill) {
  pwInput.addEventListener('input', () => {
    const val = pwInput.value;
    let score = 0;
    if (val.length >= 6) score += 35;
    if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score += 30;
    if (/[0-9]/.test(val) || /[^A-Za-z0-9]/.test(val)) score += 35;
    fill.style.width = score + '%';
    fill.style.background = score < 50 ? '#ef4444' : (score < 80 ? '#f59e0b' : '#359b24');
  });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
