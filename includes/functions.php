<?php
require_once __DIR__ . '/../config/db.php';

/**
 * Escape HTML output safely.
 */
function e(?string $str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Compute base path dynamically so links work in both /affinity_villa.com/ and virtual hosts.
 */
function basePath(): string {
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    // If inside /admin, step up one level
    if (str_ends_with($scriptDir, '/admin')) {
        $scriptDir = dirname($scriptDir);
    }
    $base = rtrim($scriptDir, '/');
    return $base;
}

function url(string $path = ''): string {
    $path = ltrim($path, '/');
    $base = basePath();
    return ($base === '' ? '' : $base) . '/' . $path;
}

/**
 * Brand logo URL with cache-busting so logo updates show immediately.
 */
function logoUrl(): string {
    $file = dirname(__DIR__) . '/assets/images/logo.jpg';
    $v = is_file($file) ? (string)filemtime($file) : (string)time();
    return url('assets/images/logo.jpg') . '?v=' . rawurlencode($v);
}

/**
 * CSRF Token helpers.
 */
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(?string $token): bool {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Flash message helpers.
 */
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Auth helpers.
 */
function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'admin';
}

function currentUser(): ?array {
    if (!isLoggedIn()) {
        return null;
    }
    return [
        'id'        => (int)$_SESSION['user_id'],
        'full_name' => $_SESSION['user_name'] ?? 'Guest',
        'email'     => $_SESSION['user_email'] ?? '',
        'role'      => $_SESSION['user_role'] ?? 'guest',
    ];
}

function requireLogin(string $redirectBack = ''): void {
    if (!isLoggedIn()) {
        $target = $redirectBack ?: ($_SERVER['REQUEST_URI'] ?? 'booking.php');
        setFlash('warning', 'Please login or register to complete your villa reservation.');
        header('Location: ' . url('login.php?redirect=' . urlencode($target)));
        exit;
    }
}

function requireAdmin(): void {
    if (!isAdmin()) {
        setFlash('error', 'Administrator access required.');
        header('Location: ' . url('login.php'));
        exit;
    }
}

/**
 * Fallback villa row when MySQL is offline.
 */
function defaultVillaRow(): array {
    return [
        'id' => 1,
        'name' => 'Affinity Villa Dikoya',
        'slug' => 'affinity-villa-dikoya',
        'tagline' => 'Mountain-View Villa Retreat in Dickoya, Sri Lanka',
        'description' => 'Nestled in Dickoya\'s mystic hill country at Mandakini Lands, 53, Ottery Road, Affinity Villa Dikoya is a single exclusive sanctuary with mountain-view rooms, furnished balconies, a shared kitchen, garden terraces, free Wi-Fi, free private parking, and chef service on request.',
        'bedrooms' => 4,
        'bathrooms' => 4,
        'max_guests' => 10,
        'price_per_night' => 45000.00,
        'image_path' => 'assets/images/villa/gallery-07.jpg',
        'is_active' => 1,
    ];
}

/**
 * Fetch all active villas.
 */
function getAllVillas(): array {
    $pdo = getDB();
    if ($pdo) {
        $stmt = $pdo->query("SELECT * FROM villas WHERE is_active = 1 ORDER BY id ASC");
        $rows = $stmt->fetchAll();
        if (!empty($rows)) {
            return $rows;
        }
    }
    return [defaultVillaRow()];
}

/**
 * Fetch the primary (single) Affinity Villa record.
 */
function getPrimaryVilla(): array {
    $villas = getAllVillas();
    return $villas[0] ?? defaultVillaRow();
}

/**
 * Format an LKR amount for display.
 */
function formatLkr(float|int|string $amount): string {
    return 'LKR ' . number_format((float)$amount, 0);
}

/**
 * Update villa nightly price (used by admin). Updates all active villas so site price stays consistent.
 */
function updateVillaPrice(float $pricePerNight): bool {
    $pdo = getDB();
    if (!$pdo || $pricePerNight < 1) {
        return false;
    }
    $stmt = $pdo->prepare("UPDATE villas SET price_per_night = :price WHERE is_active = 1");
    return $stmt->execute([':price' => round($pricePerNight, 2)]);
}

/**
 * Check villa availability for given dates and guest count.
 * Available to both unregistered visitors and logged-in users.
 */
function checkVillaAvailability(string $checkIn, string $checkOut, int $guests = 2): array {
    $villas = getAllVillas();
    $pdo = getDB();
    $bookedIds = [];
    $guests = max(1, (int)$guests);

    if ($pdo && $checkIn && $checkOut) {
        $sql = "SELECT DISTINCT villa_id FROM bookings
                WHERE status IN ('pending', 'confirmed')
                  AND check_in < :check_out
                  AND check_out > :check_in";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':check_in'  => $checkIn,
            ':check_out' => $checkOut,
        ]);
        $bookedIds = array_map('intval', array_column($stmt->fetchAll(), 'villa_id'));
    }

    $results = [];
    foreach ($villas as $v) {
        $isBooked = in_array((int)$v['id'], $bookedIds, true);
        $fitsGuests = $guests <= (int)$v['max_guests'];
        $v['is_booked'] = $isBooked;
        $v['fits_guests'] = $fitsGuests;
        $v['is_available'] = !$isBooked && $fitsGuests;
        if ($isBooked) {
            $v['unavailable_reason'] = 'Booked for selected dates';
        } elseif (!$fitsGuests) {
            $v['unavailable_reason'] = 'Exceeds max ' . (int)$v['max_guests'] . ' guests';
        } else {
            $v['unavailable_reason'] = '';
        }
        $results[] = $v;
    }
    return $results;
}

/**
 * Default homepage hero banners (used when DB is offline or empty).
 */
function defaultHeroBanners(): array {
    return [
        [
            'id' => 1,
            'slot' => 1,
            'title' => 'Affinity Villa Dikoya',
            'image_path' => 'assets/images/villa/gallery-07.jpg',
            'is_active' => 1,
        ],
        [
            'id' => 2,
            'slot' => 2,
            'title' => 'Twilight Terraces',
            'image_path' => 'assets/images/villa/gallery-04.jpg',
            'is_active' => 1,
        ],
        [
            'id' => 3,
            'slot' => 3,
            'title' => 'Mountain-View Bedroom',
            'image_path' => 'assets/images/villa/gallery-01.jpg',
            'is_active' => 1,
        ],
    ];
}

/**
 * Ensure banners table exists and has 3 slots (safe for existing databases).
 */
function ensureBannersTable(?PDO $pdo = null): void {
    $pdo = $pdo ?: getDB();
    if (!$pdo) {
        return;
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS `banners` (
      `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
      `slot` TINYINT UNSIGNED NOT NULL,
      `title` VARCHAR(120) NOT NULL DEFAULT '',
      `image_path` VARCHAR(255) NOT NULL,
      `is_active` TINYINT(1) NOT NULL DEFAULT 1,
      `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `uniq_banner_slot` (`slot`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $count = (int)$pdo->query("SELECT COUNT(*) FROM banners")->fetchColumn();
    if ($count < 3) {
        $defaults = defaultHeroBanners();
        $stmt = $pdo->prepare("INSERT INTO banners (slot, title, image_path, is_active)
            VALUES (:slot, :title, :image_path, 1)
            ON DUPLICATE KEY UPDATE slot = slot");
        foreach ($defaults as $banner) {
            $stmt->execute([
                ':slot' => $banner['slot'],
                ':title' => $banner['title'],
                ':image_path' => $banner['image_path'],
            ]);
        }
    }
}

/**
 * Fetch active homepage hero banners (up to 3 slides).
 */
function getHeroBanners(): array {
    $pdo = getDB();
    if ($pdo) {
        ensureBannersTable($pdo);
        $stmt = $pdo->query("SELECT * FROM banners WHERE is_active = 1 ORDER BY slot ASC LIMIT 3");
        $rows = $stmt->fetchAll();
        if (!empty($rows)) {
            return $rows;
        }
    }
    return defaultHeroBanners();
}

/**
 * Upload a banner image and return relative path, or null on failure.
 */
function uploadBannerImage(array $file, int $slot): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }

    $maxBytes = 5 * 1024 * 1024; // 5MB
    if (($file['size'] ?? 0) <= 0 || $file['size'] > $maxBytes) {
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($allowed[$mime])) {
        return null;
    }

    $uploadDir = dirname(__DIR__) . '/assets/uploads/banners';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        return null;
    }

    $filename = sprintf('banner-%d-%s.%s', $slot, bin2hex(random_bytes(6)), $allowed[$mime]);
    $dest = $uploadDir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return null;
    }

    return 'assets/uploads/banners/' . $filename;
}

/**
 * Fetch approved testimonials for Home Page.
 */
function getApprovedTestimonials(int $limit = 12): array {
    $pdo = getDB();
    if ($pdo) {
        $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE is_approved = 1 ORDER BY created_at DESC LIMIT :lim");
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    return [
        [
            'id' => 1,
            'guest_name' => 'Nadeesha & Family',
            'guest_location' => 'Colombo, Sri Lanka',
            'rating' => 5,
            'stay_type' => 'Family Getaway',
            'message' => 'An unforgettable retreat in Dickoya! The misty mountain views from the veranda every morning were magical, and the in-house chef prepared the most delicious Sri Lankan breakfast.',
            'created_at' => date('Y-m-d H:i:s'),
        ],
        [
            'id' => 2,
            'guest_name' => 'Oliver Bennett',
            'guest_location' => 'London, UK',
            'rating' => 5,
            'stay_type' => 'Group Retreat',
            'message' => 'We booked two villas for our group of 14 before hiking Adam\'s Peak. Four attached bathrooms per villa made it effortless, and the BBQ night was the highlight of our trip!',
            'created_at' => date('Y-m-d H:i:s'),
        ],
    ];
}

/**
 * Load mail configuration.
 */
function mailConfig(): array {
    static $config = null;
    if ($config === null) {
        $path = __DIR__ . '/../config/mail.php';
        $config = file_exists($path) ? require $path : [];
    }
    return $config;
}

/**
 * Send an HTML email via optional SMTP or PHP mail().
 *
 * @return array{ok:bool,error:?string}
 */
function sendMail(string $to, string $subject, string $htmlBody, string $replyTo = '', string $replyName = ''): array {
    $cfg = mailConfig();
    $fromEmail = $cfg['from_email'] ?? 'info@affinityvilla.com';
    $fromName  = $cfg['from_name'] ?? 'Affinity Villa Website';
    $smtp      = $cfg['smtp'] ?? [];

    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . encodeMailAddress($fromName, $fromEmail),
        'X-Mailer: AffinityVilla-PHP/' . PHP_VERSION,
    ];
    if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'Reply-To: ' . encodeMailAddress($replyName !== '' ? $replyName : $replyTo, $replyTo);
    }

    $headerStr = implode("\r\n", $headers);
    $host = trim((string)($smtp['host'] ?? ''));

    if ($host !== '') {
        return sendMailSmtp(
            $to,
            $subject,
            $htmlBody,
            $headerStr,
            $fromEmail,
            $smtp
        );
    }

    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $ok = @mail($to, $encodedSubject, $htmlBody, $headerStr, '-f' . $fromEmail);
    return [
        'ok'    => (bool)$ok,
        'error' => $ok ? null : 'The mail server rejected the message. Please try WhatsApp or configure SMTP in config/mail.php.',
    ];
}

function encodeMailAddress(string $name, string $email): string {
    $safeName = trim(str_replace(["\r", "\n"], '', $name));
    if ($safeName === '') {
        return $email;
    }
    return '=?UTF-8?B?' . base64_encode($safeName) . '?= <' . $email . '>';
}

/**
 * Minimal SMTP client (AUTH LOGIN) for hosts / XAMPP that need SMTP.
 *
 * @return array{ok:bool,error:?string}
 */
function sendMailSmtp(string $to, string $subject, string $htmlBody, string $headers, string $fromEmail, array $smtp): array {
    $host = $smtp['host'] ?? '';
    $port = (int)($smtp['port'] ?? 587);
    $enc  = strtolower((string)($smtp['encryption'] ?? 'tls'));
    $user = (string)($smtp['username'] ?? '');
    $pass = (string)($smtp['password'] ?? '');

    $remote = ($enc === 'ssl' ? 'ssl://' : '') . $host;
    $errno = 0;
    $errstr = '';
    $fp = @fsockopen($remote, $port, $errno, $errstr, 20);
    if (!$fp) {
        return ['ok' => false, 'error' => "SMTP connection failed ({$errno}): {$errstr}"];
    }
    stream_set_timeout($fp, 20);

    $read = function () use ($fp): string {
        $data = '';
        while ($line = fgets($fp, 515)) {
            $data .= $line;
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }
        return $data;
    };
    $expect = function (string $code) use ($read): ?string {
        $resp = $read();
        if (!str_starts_with($resp, $code)) {
            return trim($resp) ?: 'Unexpected SMTP response';
        }
        return null;
    };
    $write = function (string $cmd) use ($fp): void {
        fwrite($fp, $cmd . "\r\n");
    };

    if ($err = $expect('220')) {
        fclose($fp);
        return ['ok' => false, 'error' => $err];
    }

    $write('EHLO affinityvilla.local');
    if ($err = $expect('250')) {
        fclose($fp);
        return ['ok' => false, 'error' => $err];
    }

    if ($enc === 'tls') {
        $write('STARTTLS');
        if ($err = $expect('220')) {
            fclose($fp);
            return ['ok' => false, 'error' => $err];
        }
        if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            fclose($fp);
            return ['ok' => false, 'error' => 'TLS negotiation failed'];
        }
        $write('EHLO affinityvilla.local');
        if ($err = $expect('250')) {
            fclose($fp);
            return ['ok' => false, 'error' => $err];
        }
    }

    if ($user !== '') {
        $write('AUTH LOGIN');
        if ($err = $expect('334')) {
            fclose($fp);
            return ['ok' => false, 'error' => $err];
        }
        $write(base64_encode($user));
        if ($err = $expect('334')) {
            fclose($fp);
            return ['ok' => false, 'error' => $err];
        }
        $write(base64_encode($pass));
        if ($err = $expect('235')) {
            fclose($fp);
            return ['ok' => false, 'error' => 'SMTP authentication failed: ' . $err];
        }
    }

    $write('MAIL FROM:<' . $fromEmail . '>');
    if ($err = $expect('250')) {
        fclose($fp);
        return ['ok' => false, 'error' => $err];
    }
    $write('RCPT TO:<' . $to . '>');
    if ($err = $expect('250')) {
        fclose($fp);
        return ['ok' => false, 'error' => $err];
    }
    $write('DATA');
    if ($err = $expect('354')) {
        fclose($fp);
        return ['ok' => false, 'error' => $err];
    }

    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $message = 'Subject: ' . $encodedSubject . "\r\n" . $headers . "\r\n\r\n" . $htmlBody . "\r\n.";
    $write($message);
    if ($err = $expect('250')) {
        fclose($fp);
        return ['ok' => false, 'error' => $err];
    }

    $write('QUIT');
    fclose($fp);
    return ['ok' => true, 'error' => null];
}

/**
 * Email a contact-form inquiry to the villa inbox.
 *
 * @return array{ok:bool,error:?string}
 */
function sendContactInquiryEmail(string $name, string $email, string $phone, string $subject, string $message): array {
    $cfg = mailConfig();
    $to = $cfg['to_email'] ?? 'murshidmunzeer@gmail.com';

    $safeName    = e($name);
    $safeEmail   = e($email);
    $safePhone   = e($phone !== '' ? $phone : 'Not provided');
    $safeSubject = e($subject);
    $safeMessage = nl2br(e($message));
    $when        = e(date('Y-m-d H:i:s'));

    $html = <<<HTML
<!DOCTYPE html>
<html>
<body style="font-family:Arial,Helvetica,sans-serif;color:#1a1a1a;line-height:1.5;">
  <h2 style="color:#0b2a3d;">New Affinity Villa inquiry</h2>
  <p style="margin:0 0 16px;">A guest submitted the contact form on the website.</p>
  <table cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%;max-width:640px;">
    <tr style="background:#f4f7f5;"><td style="width:140px;"><strong>Name</strong></td><td>{$safeName}</td></tr>
    <tr><td><strong>Email</strong></td><td><a href="mailto:{$safeEmail}">{$safeEmail}</a></td></tr>
    <tr style="background:#f4f7f5;"><td><strong>Phone / WhatsApp</strong></td><td>{$safePhone}</td></tr>
    <tr><td><strong>Subject</strong></td><td>{$safeSubject}</td></tr>
    <tr style="background:#f4f7f5;"><td><strong>Submitted</strong></td><td>{$when}</td></tr>
  </table>
  <div style="margin-top:20px;padding:16px;background:#f8faf9;border-left:4px solid #359b24;">
    <strong>Message</strong>
    <p style="margin:10px 0 0;">{$safeMessage}</p>
  </div>
  <p style="margin-top:24px;font-size:12px;color:#666;">Reply directly to this email to respond to the guest.</p>
</body>
</html>
HTML;

    $mailSubject = 'Affinity Villa Inquiry: ' . $subject;
    return sendMail($to, $mailSubject, $html, $email, $name);
}
