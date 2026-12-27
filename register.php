<?php
$pageTitle = 'Create Account — Affinity Villa Dickoya';
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    header('Location: ' . url('booking.php'));
    exit;
}

$redirect = $_GET['redirect'] ?? ($_POST['redirect'] ?? '');
$error = '';
$infoMsg = '';
$otpTtlSeconds = 600; // 10 minutes
$otpCooldownSeconds = 60;
$maxOtpAttempts = 5;

$formValues = [
    'full_name' => '',
    'email'     => '',
    'phone'     => '',
];

$pending = $_SESSION['pending_registration'] ?? null;
if (is_array($pending)) {
    if ($redirect === '' && !empty($pending['redirect'])) {
        $redirect = (string)$pending['redirect'];
    }
    $formValues['full_name'] = (string)($pending['full_name'] ?? '');
    $formValues['email']     = (string)($pending['email'] ?? '');
    $formValues['phone']     = (string)($pending['phone'] ?? '');
}

$step = is_array($pending) ? 'verify' : 'details';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? 'send_otp');

    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Security token expired. Please refresh and try again.';
    } elseif ($action === 'change_details') {
        if (is_array($pending)) {
            $formValues['full_name'] = (string)($pending['full_name'] ?? '');
            $formValues['email']     = (string)($pending['email'] ?? '');
            $formValues['phone']     = (string)($pending['phone'] ?? '');
            $redirect = (string)($pending['redirect'] ?? $redirect);
        }
        unset($_SESSION['pending_registration']);
        $pending = null;
        $step = 'details';
    } elseif ($action === 'resend_otp') {
        if (!is_array($pending)) {
            $error = 'Your verification session has expired. Please fill in your details again.';
            $step = 'details';
        } else {
            $elapsed = time() - (int)($pending['sent_at'] ?? 0);
            if ($elapsed < $otpCooldownSeconds) {
                $wait = $otpCooldownSeconds - $elapsed;
                $error = "Please wait {$wait} seconds before requesting a new OTP.";
                $step = 'verify';
            } else {
                $otp = (string)random_int(100000, 999999);
                $mailResult = sendRegistrationOtpEmail((string)$pending['email'], (string)$pending['full_name'], $otp, (int)($otpTtlSeconds / 60));
                if (!$mailResult['ok']) {
                    error_log('Affinity Villa registration OTP resend failed: ' . ($mailResult['error'] ?? 'unknown'));
                    $error = 'We could not send a new verification code right now. Please try again shortly.';
                } else {
                    $_SESSION['pending_registration']['otp_hash']   = password_hash($otp, PASSWORD_DEFAULT);
                    $_SESSION['pending_registration']['expires_at'] = time() + $otpTtlSeconds;
                    $_SESSION['pending_registration']['sent_at']    = time();
                    $_SESSION['pending_registration']['attempts']   = 0;
                    $pending = $_SESSION['pending_registration'];
                    $infoMsg = 'A new 6-digit verification code has been sent to ' . (string)$pending['email'] . '.';
                }
                $step = 'verify';
            }
        }
    } elseif ($action === 'verify_otp') {
        if (!is_array($pending)) {
            $error = 'Your verification session has expired. Please register again.';
            $step = 'details';
        } else {
            $step = 'verify';
            $otpInput = preg_replace('/\D+/', '', (string)($_POST['otp'] ?? ''));
            $expiresAt = (int)($pending['expires_at'] ?? 0);
            $attempts  = (int)($pending['attempts'] ?? 0);
            $otpHash   = (string)($pending['otp_hash'] ?? '');

            if ($otpHash === '' || $attempts >= $maxOtpAttempts) {
                $error = 'Too many invalid attempts. Please click "Resend OTP" to get a new code.';
            } elseif (time() > $expiresAt) {
                $error = 'This verification code has expired. Please click "Resend OTP" for a new code.';
            } elseif (strlen($otpInput) !== 6) {
                $error = 'Please enter the 6-digit verification code sent to your email.';
            } elseif (!password_verify($otpInput, $otpHash)) {
                $attempts++;
                $_SESSION['pending_registration']['attempts'] = $attempts;
                if ($attempts >= $maxOtpAttempts) {
                    $_SESSION['pending_registration']['otp_hash'] = '';
                    $error = 'Too many invalid attempts. Please click "Resend OTP" to get a new code.';
                } else {
                    $left = $maxOtpAttempts - $attempts;
                    $error = "Invalid verification code. You have {$left} attempt" . ($left === 1 ? '' : 's') . ' remaining.';
                }
                $pending = $_SESSION['pending_registration'];
            } else {
                $pdo = getDB();
                if (!$pdo) {
                    $error = 'Database service is offline. Please start MySQL in XAMPP Control Panel.';
                } else {
                    $check = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
                    $check->execute([':email' => (string)$pending['email']]);
                    if ($check->fetch()) {
                        unset($_SESSION['pending_registration']);
                        $pending = null;
                        $step = 'details';
                        $error = 'An account with this email already exists. Please sign in instead.';
                    } else {
                        $ins = $pdo->prepare("INSERT INTO users (full_name, email, phone, password_hash, role) VALUES (:name, :email, :phone, :hash, 'guest')");
                        $ins->execute([
                            ':name'  => (string)$pending['full_name'],
                            ':email' => (string)$pending['email'],
                            ':phone' => (string)$pending['phone'],
                            ':hash'  => (string)$pending['password_hash'],
                        ]);

                        $newUserId   = (int)$pdo->lastInsertId();
                        $newFullName = (string)$pending['full_name'];
                        $newEmail    = (string)$pending['email'];
                        $targetRedirect = (string)($pending['redirect'] ?? $redirect);

                        unset($_SESSION['pending_registration']);

                        $welcomeMail = sendAccountCreatedEmail($newEmail, $newFullName);
                        if (!$welcomeMail['ok']) {
                            error_log('Affinity Villa welcome mail failed [' . $newEmail . ']: ' . ($welcomeMail['error'] ?? 'unknown'));
                        }

                        session_regenerate_id(true);
                        $_SESSION['user_id']    = $newUserId;
                        $_SESSION['user_name']  = $newFullName;
                        $_SESSION['user_email'] = $newEmail;
                        $_SESSION['user_role']  = 'guest';

                        $flashMsg = 'Welcome to Affinity Villa, ' . $newFullName . '! Your account has been created successfully.';
                        if ($welcomeMail['ok']) {
                            $flashMsg .= ' A confirmation email has been sent to ' . $newEmail . '.';
                        }
                        setFlash('success', $flashMsg);

                        if ($targetRedirect && str_starts_with($targetRedirect, '/') && !str_starts_with($targetRedirect, '//')) {
                            header('Location: ' . $targetRedirect);
                        } else {
                            header('Location: ' . url('booking.php'));
                        }
                        exit;
                    }
                }
            }
        }
    } else {
        // Step 1: Validate details & send OTP
        $fullName = trim($_POST['full_name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $phone    = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        $formValues = [
            'full_name' => $fullName,
            'email'     => $email,
            'phone'     => $phone,
        ];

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
                    $otp = (string)random_int(100000, 999999);
                    $mailResult = sendRegistrationOtpEmail($email, $fullName, $otp, (int)($otpTtlSeconds / 60));
                    if (!$mailResult['ok']) {
                        error_log('Affinity Villa registration OTP send failed [' . $email . ']: ' . ($mailResult['error'] ?? 'unknown'));
                        $error = 'We could not send the verification OTP to your email right now. Please check your email address and try again.';
                    } else {
                        $_SESSION['pending_registration'] = [
                            'full_name'     => $fullName,
                            'email'         => $email,
                            'phone'         => $phone,
                            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
                            'otp_hash'      => password_hash($otp, PASSWORD_DEFAULT),
                            'expires_at'    => time() + $otpTtlSeconds,
                            'sent_at'       => time(),
                            'attempts'      => 0,
                            'redirect'      => $redirect,
                        ];
                        $pending = $_SESSION['pending_registration'];
                        $step = 'verify';
                        $infoMsg = 'We sent a 6-digit verification code to ' . $email . '. Please enter it below to complete your registration.';
                    }
                }
            }
        }
    }
}

$resendWait = 0;
if ($step === 'verify' && is_array($pending)) {
    $resendWait = max(0, $otpCooldownSeconds - (time() - (int)($pending['sent_at'] ?? 0)));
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
          <p style="color:rgba(255,255,255,0.85);font-size:0.95rem;">Create your guest account with email verification to reserve Affinity Villa Dikoya — our exclusive 4-bedroom hill-country retreat for up to 12 guests.</p>
        </div>
        <ul style="list-style:none;display:grid;gap:10px;font-size:0.88rem;color:#e4f2e8;">
          <li><i class="fa-solid fa-circle-check" style="color:var(--green-bright);margin-right:8px;"></i> Secure OTP email verification</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green-bright);margin-right:8px;"></i> Instant booking confirmation emails</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green-bright);margin-right:8px;"></i> Manage &amp; view your reservations</li>
        </ul>
      </div>

      <div class="auth-form-pane">
        <?php if ($step === 'verify' && is_array($pending)): ?>
          <h2 style="font-size:1.85rem;margin-bottom:6px;">Verify Your Email</h2>
          <p style="font-size:0.92rem;margin-bottom:22px;">
            Enter the 6-digit OTP sent to <strong><?= e((string)$pending['email']) ?></strong>.
          </p>

          <?php if ($infoMsg): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i><span><?= e($infoMsg) ?></span></div>
          <?php endif; ?>
          <?php if ($error): ?>
            <div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i><span><?= e($error) ?></span></div>
          <?php endif; ?>

          <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="redirect" value="<?= e($redirect) ?>">
            <input type="hidden" name="action" value="verify_otp">

            <div class="form-group">
              <label class="form-label" for="otp">6-Digit Verification Code</label>
              <input
                type="text"
                id="otp"
                name="otp"
                class="form-control otp-input"
                inputmode="numeric"
                autocomplete="one-time-code"
                pattern="[0-9]{6}"
                maxlength="6"
                placeholder="000000"
                required
                autofocus>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;">
              Verify &amp; Create Account <i class="fa-solid fa-shield-halved"></i>
            </button>
          </form>

          <div class="otp-actions">
            <form method="POST" action="">
              <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
              <input type="hidden" name="redirect" value="<?= e($redirect) ?>">
              <input type="hidden" name="action" value="resend_otp">
              <button
                type="submit"
                id="resendOtpBtn"
                class="btn btn-outline-green btn-sm"
                data-wait="<?= (int)$resendWait ?>"
                <?= $resendWait > 0 ? 'disabled' : '' ?>>
                <?= $resendWait > 0 ? 'Resend OTP (' . (int)$resendWait . 's)' : 'Resend OTP' ?>
              </button>
            </form>

            <form method="POST" action="">
              <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
              <input type="hidden" name="redirect" value="<?= e($redirect) ?>">
              <input type="hidden" name="action" value="change_details">
              <button type="submit" class="otp-link-btn">
                <i class="fa-solid fa-arrow-left"></i> Change email or details
              </button>
            </form>
          </div>
        <?php else: ?>
          <h2 style="font-size:1.85rem;margin-bottom:6px;">Create Account</h2>
          <p style="font-size:0.92rem;margin-bottom:22px;">Already registered? <a href="<?= e(url('login.php' . ($redirect ? '?redirect=' . urlencode($redirect) : ''))) ?>" style="color:var(--green);font-weight:700;">Sign in here</a></p>

          <?php if ($infoMsg): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i><span><?= e($infoMsg) ?></span></div>
          <?php endif; ?>
          <?php if ($error): ?>
            <div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i><span><?= e($error) ?></span></div>
          <?php endif; ?>

          <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="redirect" value="<?= e($redirect) ?>">
            <input type="hidden" name="action" value="send_otp">

            <div class="form-group">
              <label class="form-label" for="full_name">Full Name</label>
              <input type="text" id="full_name" name="full_name" class="form-control" placeholder="e.g. Nadeesha Silva" value="<?= e($formValues['full_name']) ?>" required>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
              <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" value="<?= e($formValues['email']) ?>" required>
              </div>
              <div class="form-group">
                <label class="form-label" for="phone">Phone / WhatsApp</label>
                <input type="text" id="phone" name="phone" class="form-control" placeholder="+94 77 ..." value="<?= e($formValues['phone']) ?>">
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
              Send Verification OTP <i class="fa-solid fa-paper-plane"></i>
            </button>
          </form>
        <?php endif; ?>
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

const otpInput = document.getElementById('otp');
if (otpInput) {
  otpInput.addEventListener('input', () => {
    otpInput.value = otpInput.value.replace(/\D+/g, '').slice(0, 6);
  });
}

const resendBtn = document.getElementById('resendOtpBtn');
if (resendBtn) {
  let remaining = parseInt(resendBtn.dataset.wait || '0', 10);
  if (remaining > 0) {
    const timer = setInterval(() => {
      remaining -= 1;
      if (remaining <= 0) {
        clearInterval(timer);
        resendBtn.disabled = false;
        resendBtn.textContent = 'Resend OTP';
      } else {
        resendBtn.textContent = `Resend OTP (${remaining}s)`;
      }
    }, 1000);
  }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
