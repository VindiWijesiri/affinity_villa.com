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
        'max_guests' => 12,
        'price_per_night' => 45000.00,
        'image_path' => 'assets/images/villa/gallery-07.jpg',
        'is_active' => 1,
    ];
}

/**
 * Ensure the single Affinity Villa record uses the updated 12-guest capacity.
 */
function ensureVillaMaxGuests(?PDO $pdo = null): void {
    static $done = false;
    if ($done) {
        return;
    }
    $pdo = $pdo ?: getDB();
    if (!$pdo) {
        return;
    }
    $done = true;
    try {
        $pdo->exec("UPDATE villas SET max_guests = 12 WHERE slug = 'affinity-villa-dikoya' AND max_guests = 10");
    } catch (\Throwable $e) {
        // Ignore if table is not yet initialized
    }
}

/**
 * Fetch all active villas.
 */
function getAllVillas(): array {
    $pdo = getDB();
    if ($pdo) {
        ensureVillaMaxGuests($pdo);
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
 * Load mail configuration (Damaz-style constants in config/mail.php).
 */
function mailConfig(): array {
    static $config = null;
    if ($config !== null) {
        return $config;
    }

    $path = __DIR__ . '/../config/mail.php';
    if (file_exists($path)) {
        require_once $path;
    }

    $config = [
        'to_email'   => defined('MAIL_TO_EMAIL') ? MAIL_TO_EMAIL : 'murshidmunzeer@gmail.com',
        'to_name'    => defined('MAIL_TO_NAME') ? MAIL_TO_NAME : 'Affinity Villa',
        'from_email' => defined('MAIL_FROM_EMAIL') ? MAIL_FROM_EMAIL : 'info@affinityvilla.com',
        'from_name'  => defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : 'Affinity Villa Website',
        'smtp'       => [
            'host'       => defined('MAIL_HOST') ? MAIL_HOST : 'localhost',
            'port'       => defined('MAIL_PORT') ? (int)MAIL_PORT : 587,
            'encryption' => defined('MAIL_ENCRYPTION') ? MAIL_ENCRYPTION : '',
            'username'   => defined('MAIL_USERNAME') ? MAIL_USERNAME : '',
            'password'   => defined('MAIL_PASSWORD') ? MAIL_PASSWORD : '',
        ],
    ];
    return $config;
}

/**
 * Send an HTML email via PHPMailer SMTP (same approach as Damaz Ecommerce).
 *
 * @param array<int,array{content:string,filename:string,type?:string}> $attachments
 * @return array{ok:bool,error:?string}
 */
function sendMail(string $to, string $subject, string $htmlBody, string $replyTo = '', string $replyName = '', string $toName = '', array $attachments = []): array {
    $cfg = mailConfig();
    $fromEmail = $cfg['from_email'];
    $fromName  = $cfg['from_name'];
    $smtp      = $cfg['smtp'];

    $phpMailerBase = __DIR__ . '/../libs/PHPMailer';
    if (!is_file($phpMailerBase . '/PHPMailer.php')) {
        return ['ok' => false, 'error' => 'PHPMailer library is missing.'];
    }

    require_once $phpMailerBase . '/Exception.php';
    require_once $phpMailerBase . '/PHPMailer.php';
    require_once $phpMailerBase . '/SMTP.php';

    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = (string)($smtp['host'] ?: 'localhost');
        $mail->Port       = (int)($smtp['port'] ?: 587);
        $mail->CharSet    = 'UTF-8';
        $mail->Timeout    = 15;
        $mail->SMTPAuth   = ($smtp['username'] ?? '') !== '';

        if ($mail->SMTPAuth) {
            $mail->Username = (string)$smtp['username'];
            $mail->Password = (string)$smtp['password'];
        }

        $enc = strtolower(trim((string)($smtp['encryption'] ?? '')));
        if ($enc === 'tls') {
            $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        } elseif ($enc === 'ssl') {
            $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
        } else {
            $mail->SMTPSecure = false;
            $mail->SMTPAutoTLS = true;
        }

        // Disable SSL verification for localhost / same-server SMTP (cPanel)
        if (in_array($mail->Host, ['localhost', '127.0.0.1'], true)) {
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true,
                ],
            ];
        }

        $mail->setFrom($fromEmail, $fromName);
        if ($toName !== '') {
            $mail->addAddress($to, $toName);
        } else {
            $mail->addAddress($to);
        }

        if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
            $mail->addReplyTo($replyTo, $replyName !== '' ? $replyName : $replyTo);
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;
        $mail->AltBody = trim(strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $htmlBody)));

        foreach ($attachments as $att) {
            if (!empty($att['content']) && !empty($att['filename'])) {
                $mail->addStringAttachment(
                    (string)$att['content'],
                    (string)$att['filename'],
                    'base64',
                    (string)($att['type'] ?? 'application/octet-stream')
                );
            }
        }

        $mail->send();
        return ['ok' => true, 'error' => null];
    } catch (\Throwable $e) {
        $detail = isset($mail) && !empty($mail->ErrorInfo) ? $mail->ErrorInfo : $e->getMessage();
        error_log('Affinity Villa mail error: ' . $detail);
        return ['ok' => false, 'error' => $detail];
    }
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
    return sendMail($to, $mailSubject, $html, $email, $name, (string)($cfg['to_name'] ?? 'Affinity Villa'));
}

/**
 * Email villa staff when a guest confirms a booking.
 *
 * @param array{
 *   booking_ref:string,
 *   villa_name:string,
 *   check_in:string,
 *   check_out:string,
 *   guests:int,
 *   nights:int,
 *   total_price:float,
 *   special_requests?:string,
 *   guest_name:string,
 *   guest_email:string,
 *   guest_phone?:string
 * } $booking
 * @return array{ok:bool,error:?string}
 */
function sendBookingNotificationEmail(array $booking): array {
    $cfg = mailConfig();
    $to = $cfg['to_email'] ?? 'murshidmunzeer@gmail.com';

    $ref      = e($booking['booking_ref'] ?? '');
    $villa    = e($booking['villa_name'] ?? 'Affinity Villa Dikoya');
    $checkIn  = e($booking['check_in'] ?? '');
    $checkOut = e($booking['check_out'] ?? '');
    $guests   = (int)($booking['guests'] ?? 0);
    $nights   = (int)($booking['nights'] ?? 0);
    $total    = number_format((float)($booking['total_price'] ?? 0), 2);
    $requests = trim((string)($booking['special_requests'] ?? ''));
    $safeReq  = $requests !== '' ? nl2br(e($requests)) : 'None';

    $guestName  = e($booking['guest_name'] ?? 'Guest');
    $guestEmail = e($booking['guest_email'] ?? '');
    $guestPhone = e(trim((string)($booking['guest_phone'] ?? '')) !== '' ? $booking['guest_phone'] : 'Not provided');
    $guestIdNo  = e(trim((string)($booking['guest_identity_no'] ?? '')) !== '' ? $booking['guest_identity_no'] : 'Not provided');
    $when       = e(date('Y-m-d H:i:s'));

    $html = <<<HTML
<!DOCTYPE html>
<html>
<body style="font-family:Arial,Helvetica,sans-serif;color:#1a1a1a;line-height:1.5;">
  <h2 style="color:#0b2a3d;">New Affinity Villa booking</h2>
  <p style="margin:0 0 16px;">A guest confirmed a reservation on the website.</p>

  <h3 style="color:#359b24;margin:0 0 8px;font-size:1rem;">Client details</h3>
  <table cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%;max-width:640px;margin-bottom:20px;">
    <tr style="background:#f4f7f5;"><td style="width:160px;"><strong>Name</strong></td><td>{$guestName}</td></tr>
    <tr><td><strong>Email</strong></td><td><a href="mailto:{$guestEmail}">{$guestEmail}</a></td></tr>
    <tr style="background:#f4f7f5;"><td><strong>Phone / WhatsApp</strong></td><td>{$guestPhone}</td></tr>
    <tr><td><strong>NIC / Passport No</strong></td><td>{$guestIdNo}</td></tr>
  </table>

  <h3 style="color:#359b24;margin:0 0 8px;font-size:1rem;">Booking details</h3>
  <table cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%;max-width:640px;">
    <tr style="background:#f4f7f5;"><td style="width:160px;"><strong>Reference</strong></td><td>{$ref}</td></tr>
    <tr><td><strong>Villa</strong></td><td>{$villa}</td></tr>
    <tr style="background:#f4f7f5;"><td><strong>Check-in</strong></td><td>{$checkIn}</td></tr>
    <tr><td><strong>Check-out</strong></td><td>{$checkOut}</td></tr>
    <tr style="background:#f4f7f5;"><td><strong>Nights</strong></td><td>{$nights}</td></tr>
    <tr><td><strong>Guests</strong></td><td>{$guests}</td></tr>
    <tr style="background:#f4f7f5;"><td><strong>Total price</strong></td><td>LKR {$total}</td></tr>
    <tr><td><strong>Booked at</strong></td><td>{$when}</td></tr>
  </table>

  <div style="margin-top:20px;padding:16px;background:#f8faf9;border-left:4px solid #359b24;">
    <strong>Special requests</strong>
    <p style="margin:10px 0 0;">{$safeReq}</p>
  </div>
  <p style="margin-top:24px;font-size:12px;color:#666;">Reply directly to this email to contact the guest.</p>
</body>
</html>
HTML;

    $mailSubject = 'New Affinity Villa Booking: ' . ($booking['booking_ref'] ?? 'Reservation');
    return sendMail($to, $mailSubject, $html, (string)($booking['guest_email'] ?? ''), (string)($booking['guest_name'] ?? ''), (string)($cfg['to_name'] ?? 'Affinity Villa'));
}

/**
 * Email the guest a confirmation with their booking details.
 *
 * @param array{
 *   booking_ref:string,
 *   villa_name:string,
 *   check_in:string,
 *   check_out:string,
 *   guests:int,
 *   nights:int,
 *   total_price:float,
 *   special_requests?:string,
 *   guest_name:string,
 *   guest_email:string,
 *   guest_phone?:string
 * } $booking
 * @return array{ok:bool,error:?string}
 */
function sendBookingConfirmationEmail(array $booking): array {
    $guestEmailRaw = trim((string)($booking['guest_email'] ?? ''));
    if ($guestEmailRaw === '' || !filter_var($guestEmailRaw, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'error' => 'Invalid or missing guest email address.'];
    }

    $cfg = mailConfig();
    $replyTo   = (string)($cfg['to_email'] ?? 'murshidmunzeer@gmail.com');
    $replyName = (string)($cfg['to_name'] ?? 'Affinity Villa');

    $guestNameRaw = trim((string)($booking['guest_name'] ?? 'Guest'));
    $guestName    = e($guestNameRaw !== '' ? $guestNameRaw : 'Guest');
    $ref          = e($booking['booking_ref'] ?? '');
    $villa        = e($booking['villa_name'] ?? 'Affinity Villa Dikoya');
    $checkIn      = e($booking['check_in'] ?? '');
    $checkOut     = e($booking['check_out'] ?? '');
    $guests       = (int)($booking['guests'] ?? 0);
    $nights       = (int)($booking['nights'] ?? 0);
    $total        = number_format((float)($booking['total_price'] ?? 0), 2);
    $requests     = trim((string)($booking['special_requests'] ?? ''));
    $safeReq      = $requests !== '' ? nl2br(e($requests)) : 'None';
    $guestIdNo    = e(trim((string)($booking['guest_identity_no'] ?? '')) !== '' ? $booking['guest_identity_no'] : 'Not provided');
    $when         = e(date('Y-m-d H:i:s'));

    $html = <<<HTML
<!DOCTYPE html>
<html>
<body style="font-family:Arial,Helvetica,sans-serif;color:#1a1a1a;line-height:1.5;">
  <h2 style="color:#0b2a3d;">Your Affinity Villa booking is confirmed!</h2>
  <p style="margin:0 0 12px;">Hi {$guestName},</p>
  <p style="margin:0 0 18px;">Thank you for booking with us. We look forward to welcoming you to {$villa} in Dickoya. Here are your reservation details:</p>

  <h3 style="color:#359b24;margin:0 0 8px;font-size:1rem;">Booking summary</h3>
  <table cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%;max-width:640px;">
    <tr style="background:#f4f7f5;"><td style="width:160px;"><strong>Reference</strong></td><td>{$ref}</td></tr>
    <tr><td><strong>Villa</strong></td><td>{$villa}</td></tr>
    <tr style="background:#f4f7f5;"><td><strong>NIC / Passport No</strong></td><td>{$guestIdNo}</td></tr>
    <tr><td><strong>Check-in</strong></td><td>{$checkIn} (13:00 – 22:00)</td></tr>
    <tr style="background:#f4f7f5;"><td><strong>Check-out</strong></td><td>{$checkOut} (07:00 – 11:00)</td></tr>
    <tr><td><strong>Nights</strong></td><td>{$nights}</td></tr>
    <tr style="background:#f4f7f5;"><td><strong>Guests</strong></td><td>{$guests}</td></tr>
    <tr><td><strong>Total price</strong></td><td>LKR {$total}</td></tr>
    <tr style="background:#f4f7f5;"><td><strong>Status</strong></td><td>Confirmed</td></tr>
    <tr><td><strong>Booked at</strong></td><td>{$when}</td></tr>
  </table>

  <div style="margin-top:20px;padding:16px;background:#f8faf9;border-left:4px solid #359b24;">
    <strong>Special requests</strong>
    <p style="margin:10px 0 0;">{$safeReq}</p>
  </div>

  <div style="margin-top:20px;padding:16px;background:#f4f7f5;border-radius:6px;max-width:640px;">
    <strong>Villa address &amp; contact</strong><br>
    Mandakini Lands, 53, Ottery Road, Dickoya, Hatton, Sri Lanka<br>
    Phone / WhatsApp: <a href="tel:+94777554542">+94 77 755 4542</a>
  </div>

  <p style="margin-top:24px;font-size:12px;color:#666;">If you have any questions or need to update your arrival time, simply reply to this email or contact us on WhatsApp.</p>
</body>
</html>
HTML;

    $mailSubject = 'Booking Confirmed: ' . ($booking['booking_ref'] ?? 'Reservation') . ' — Affinity Villa';
    return sendMail($guestEmailRaw, $mailSubject, $html, $replyTo, $replyName, $guestNameRaw);
}

/**
 * Email a 6-digit OTP code to verify a new guest's email address during registration.
 *
 * @return array{ok:bool,error:?string}
 */
function sendRegistrationOtpEmail(string $email, string $name, string $otp, int $expiresMinutes = 10): array {
    $emailRaw = trim($email);
    if ($emailRaw === '' || !filter_var($emailRaw, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'error' => 'Invalid email address.'];
    }

    $cfg = mailConfig();
    $replyTo   = (string)($cfg['to_email'] ?? 'murshidmunzeer@gmail.com');
    $replyName = (string)($cfg['to_name'] ?? 'Affinity Villa');

    $safeName = e(trim($name) !== '' ? trim($name) : 'Guest');
    $safeOtp  = e($otp);
    $safeMins = (int)$expiresMinutes;

    $html = <<<HTML
<!DOCTYPE html>
<html>
<body style="font-family:Arial,Helvetica,sans-serif;color:#1a1a1a;line-height:1.5;">
  <h2 style="color:#0b2a3d;">Verify your email address</h2>
  <p style="margin:0 0 12px;">Hi {$safeName},</p>
  <p style="margin:0 0 18px;">Use the verification code below to complete your Affinity Villa account registration:</p>

  <div style="margin:20px 0;padding:18px 24px;background:#f2f7f4;border:1px solid #d7e7dc;border-radius:10px;display:inline-block;">
    <span style="font-size:28px;font-weight:bold;letter-spacing:8px;color:#0b2a3d;">{$safeOtp}</span>
  </div>

  <p style="margin:0 0 12px;">This code will expire in <strong>{$safeMins} minutes</strong>.</p>
  <p style="margin-top:24px;font-size:12px;color:#666;">If you did not request this account, you can safely ignore this email.</p>
</body>
</html>
HTML;

    $mailSubject = 'Affinity Villa Email Verification Code: ' . $otp;
    return sendMail($emailRaw, $mailSubject, $html, $replyTo, $replyName, trim($name));
}

/**
 * Email a welcome confirmation after a guest creates an account successfully.
 *
 * @return array{ok:bool,error:?string}
 */
function sendAccountCreatedEmail(string $email, string $name): array {
    $emailRaw = trim($email);
    if ($emailRaw === '' || !filter_var($emailRaw, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'error' => 'Invalid email address.'];
    }

    $cfg = mailConfig();
    $replyTo   = (string)($cfg['to_email'] ?? 'murshidmunzeer@gmail.com');
    $replyName = (string)($cfg['to_name'] ?? 'Affinity Villa');

    $safeName  = e(trim($name) !== '' ? trim($name) : 'Guest');
    $safeEmail = e($emailRaw);
    $when      = e(date('Y-m-d H:i:s'));

    $html = <<<HTML
<!DOCTYPE html>
<html>
<body style="font-family:Arial,Helvetica,sans-serif;color:#1a1a1a;line-height:1.5;">
  <h2 style="color:#0b2a3d;">Welcome to Affinity Villa!</h2>
  <p style="margin:0 0 12px;">Hi {$safeName},</p>
  <p style="margin:0 0 16px;">Your account has been created successfully and your email address has been verified.</p>

  <div style="margin:18px 0;padding:16px;background:#f4f7f5;border-left:4px solid #359b24;max-width:600px;">
    <strong>Account status:</strong> Active &amp; Verified<br>
    <strong>Registered email:</strong> {$safeEmail}<br>
    <strong>Created on:</strong> {$when}
  </div>

  <p style="margin:0 0 12px;">You can now sign in to check live availability, reserve Affinity Villa Dikoya (up to 12 guests), and manage your upcoming stays.</p>

  <div style="margin-top:20px;padding:16px;background:#f4f7f5;border-radius:6px;max-width:600px;">
    <strong>Need help?</strong><br>
    Mandakini Lands, 53, Ottery Road, Dickoya, Hatton, Sri Lanka<br>
    Phone / WhatsApp: <a href="tel:+94777554542">+94 77 755 4542</a>
  </div>

  <p style="margin-top:24px;font-size:12px;color:#666;">We look forward to welcoming you to Dickoya!</p>
</body>
</html>
HTML;

    $mailSubject = 'Welcome to Affinity Villa — Account Created Successfully';
    return sendMail($emailRaw, $mailSubject, $html, $replyTo, $replyName, trim($name));
}

/**
 * Ensure bookings.guest_identity_no column exists (safe for existing databases).
 */
function ensureBookingsIdentityColumn(?PDO $pdo = null): void {
    static $done = false;
    if ($done) {
        return;
    }
    $pdo = $pdo ?: getDB();
    if (!$pdo) {
        return;
    }
    $done = true;
    try {
        $chk = $pdo->query("SHOW COLUMNS FROM `bookings` LIKE 'guest_identity_no'");
        if (!$chk || !$chk->fetch()) {
            $pdo->exec("ALTER TABLE `bookings` ADD COLUMN `guest_identity_no` VARCHAR(60) NOT NULL DEFAULT '' AFTER `guests`");
        }
    } catch (\Throwable $e) {
        // Ignore if bookings table is not yet created
    }
}

/**
 * Ensure bank_accounts and invoices tables exist (safe for existing databases).
 */
function ensureInvoiceTables(?PDO $pdo = null): void {
    static $done = false;
    if ($done) {
        return;
    }
    $pdo = $pdo ?: getDB();
    if (!$pdo) {
        return;
    }
    $done = true;
    ensureBookingsIdentityColumn($pdo);

    $pdo->exec("CREATE TABLE IF NOT EXISTS `bank_accounts` (
      `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
      `bank_name` VARCHAR(120) NOT NULL,
      `branch` VARCHAR(120) NOT NULL DEFAULT '',
      `account_name` VARCHAR(150) NOT NULL,
      `account_number` VARCHAR(60) NOT NULL,
      `swift_code` VARCHAR(40) NOT NULL DEFAULT '',
      `is_active` TINYINT(1) NOT NULL DEFAULT 1,
      `is_default` TINYINT(1) NOT NULL DEFAULT 0,
      `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `invoices` (
      `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
      `invoice_number` VARCHAR(30) NOT NULL,
      `booking_id` INT UNSIGNED NOT NULL,
      `guest_name` VARCHAR(150) NOT NULL,
      `guest_email` VARCHAR(150) NOT NULL,
      `guest_contact` VARCHAR(40) NOT NULL DEFAULT '',
      `guest_identity_no` VARCHAR(60) NOT NULL DEFAULT '',
      `adults` INT UNSIGNED NOT NULL DEFAULT 1,
      `kids` INT UNSIGNED NOT NULL DEFAULT 0,
      `total_amount` DECIMAL(10,2) NOT NULL,
      `advance_amount` DECIMAL(10,2) NOT NULL,
      `balance_amount` DECIMAL(10,2) NOT NULL,
      `payment_due_hours` INT UNSIGNED NOT NULL DEFAULT 24,
      `bank_account_ids` TEXT DEFAULT NULL,
      `notes` TEXT DEFAULT NULL,
      `sent_at` TIMESTAMP NULL DEFAULT NULL,
      `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `uniq_invoice_number` (`invoice_number`),
      KEY `idx_invoices_booking` (`booking_id`),
      CONSTRAINT `fk_invoices_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
}

/**
 * Fetch bank accounts (optionally only active ones).
 *
 * @return array<int,array<string,mixed>>
 */
function getBankAccounts(?PDO $pdo = null, bool $activeOnly = false): array {
    $pdo = $pdo ?: getDB();
    if (!$pdo) {
        return [];
    }
    ensureInvoiceTables($pdo);
    $sql = "SELECT * FROM bank_accounts" . ($activeOnly ? " WHERE is_active = 1" : "") . " ORDER BY is_default DESC, id ASC";
    return $pdo->query($sql)->fetchAll();
}

/**
 * Generate a unique invoice number for a booking.
 */
function generateInvoiceNumber(PDO $pdo, string $bookingRef = ''): string {
    $prefix = 'INV-' . date('Ym') . '-';
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM invoices WHERE invoice_number LIKE :prefix");
    $stmt->execute([':prefix' => $prefix . '%']);
    $seq = (int)$stmt->fetchColumn() + 1;
    do {
        $candidate = $prefix . str_pad((string)$seq, 4, '0', STR_PAD_LEFT);
        $chk = $pdo->prepare("SELECT id FROM invoices WHERE invoice_number = :num LIMIT 1");
        $chk->execute([':num' => $candidate]);
        $exists = (bool)$chk->fetch();
        if ($exists) {
            $seq++;
        }
    } while ($exists);
    return $candidate;
}

/**
 * Email a PDF reservation invoice to a customer.
 *
 * @param array<string,mixed> $invoice
 * @param array<string,mixed> $booking
 * @param array<int,array<string,mixed>> $bankAccounts
 * @return array{ok:bool,error:?string}
 */
function sendInvoiceEmail(array $invoice, array $booking, array $bankAccounts, string $pdfBinary): array {
    $guestEmailRaw = trim((string)($invoice['guest_email'] ?? ''));
    if ($guestEmailRaw === '' || !filter_var($guestEmailRaw, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'error' => 'Invalid or missing guest email address.'];
    }
    if ($pdfBinary === '') {
        return ['ok' => false, 'error' => 'Invoice PDF could not be generated.'];
    }

    $cfg = mailConfig();
    $replyTo   = (string)($cfg['to_email'] ?? 'murshidmunzeer@gmail.com');
    $replyName = (string)($cfg['to_name'] ?? 'Affinity Villa');

    $invNoRaw     = (string)($invoice['invoice_number'] ?? 'INVOICE');
    $guestNameRaw = trim((string)($invoice['guest_name'] ?? 'Guest'));
    $guestName    = e($guestNameRaw !== '' ? $guestNameRaw : 'Guest');
    $invNo        = e($invNoRaw);
    $ref          = e((string)($booking['booking_ref'] ?? ''));
    $villa        = e((string)($booking['villa_name'] ?? 'Affinity Villa Dikoya'));
    $checkIn      = e((string)($booking['check_in'] ?? ''));
    $checkOut     = e((string)($booking['check_out'] ?? ''));
    $nights       = (int)($booking['total_nights'] ?? 1);
    $contact      = e(trim((string)($invoice['guest_contact'] ?? '')) !== '' ? (string)$invoice['guest_contact'] : 'Not provided');
    $idNo         = e(trim((string)($invoice['guest_identity_no'] ?? '')) !== '' ? (string)$invoice['guest_identity_no'] : 'Not provided');
    $adults       = (int)($invoice['adults'] ?? 1);
    $kids         = (int)($invoice['kids'] ?? 0);
    $totalPax     = $adults + $kids;
    $dueHours     = max(1, (int)($invoice['payment_due_hours'] ?? 24));
    $totalFmt     = number_format((float)($invoice['total_amount'] ?? 0), 2);
    $advanceFmt   = number_format((float)($invoice['advance_amount'] ?? 0), 2);
    $balanceFmt   = number_format((float)($invoice['balance_amount'] ?? 0), 2);

    $bankHtml = '';
    if (!empty($bankAccounts)) {
        $rows = '';
        foreach ($bankAccounts as $acct) {
            $bName   = e((string)($acct['bank_name'] ?? ''));
            $bBranch = e((string)($acct['branch'] ?? ''));
            $aName   = e((string)($acct['account_name'] ?? ''));
            $aNum    = e((string)($acct['account_number'] ?? ''));
            $swift   = trim((string)($acct['swift_code'] ?? ''));
            $rows .= '<div style="padding:10px 12px;margin-top:8px;background:#ffffff;border:1px solid #d7e7dc;border-radius:6px;">'
                . '<strong>' . $bName . '</strong>' . ($bBranch !== '' ? ' — ' . $bBranch : '') . '<br>'
                . 'Account Name: ' . $aName . '<br>'
                . 'Account No: <strong>' . $aNum . '</strong>'
                . ($swift !== '' ? '<br>SWIFT / Code: ' . e($swift) : '')
                . '</div>';
        }
        $bankHtml = '<div style="margin-top:20px;padding:16px;background:#f2f7f4;border-radius:6px;max-width:640px;">'
            . '<strong style="color:#0b2a3d;">Bank Transfer Details (Reference: ' . $ref . ')</strong>'
            . $rows
            . '</div>';
    }

    $html = <<<HTML
<!DOCTYPE html>
<html>
<body style="font-family:Arial,Helvetica,sans-serif;color:#1a1a1a;line-height:1.5;">
  <h2 style="color:#0b2a3d;margin-bottom:6px;">Reservation Invoice — Affinity Villa</h2>
  <p style="margin:0 0 14px;">Hi {$guestName},</p>
  <p style="margin:0 0 16px;">Please find your PDF invoice (<strong>{$invNo}</strong>) attached for your reservation at <strong>{$villa}</strong>.</p>

  <div style="margin:16px 0;padding:14px 16px;background:#fffbeb;border-left:4px solid #d97706;max-width:640px;">
    <strong style="color:#92400e;">Important Payment Notice (Bank Transfer Only)</strong><br>
    To secure your reservation, please pay the <strong>advance payment of LKR {$advanceFmt} within {$dueHours} hours</strong> via bank transfer only. The remaining balance of <strong>LKR {$balanceFmt}</strong> is payable on arrival.
  </div>

  <table cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%;max-width:640px;">
    <tr style="background:#f4f7f5;"><td style="width:180px;"><strong>Invoice No</strong></td><td>{$invNo}</td></tr>
    <tr><td><strong>Booking Reference</strong></td><td>{$ref}</td></tr>
    <tr style="background:#f4f7f5;"><td><strong>Guest Name</strong></td><td>{$guestName}</td></tr>
    <tr><td><strong>Contact No</strong></td><td>{$contact}</td></tr>
    <tr style="background:#f4f7f5;"><td><strong>Identity No (NIC/Passport)</strong></td><td>{$idNo}</td></tr>
    <tr><td><strong>Check-in Date</strong></td><td>{$checkIn} (13:00 – 22:00)</td></tr>
    <tr style="background:#f4f7f5;"><td><strong>Check-out Date</strong></td><td>{$checkOut} (07:00 – 11:00)</td></tr>
    <tr><td><strong>No. of Nights</strong></td><td>{$nights}</td></tr>
    <tr style="background:#f4f7f5;"><td><strong>No. of Pax</strong></td><td>{$adults} Adults, {$kids} Kids (Total: {$totalPax})</td></tr>
    <tr><td><strong>Total Amount</strong></td><td><strong>LKR {$totalFmt}</strong></td></tr>
    <tr style="background:#e6f6ec;"><td><strong>Advance Payment Due</strong></td><td><strong>LKR {$advanceFmt}</strong> (within {$dueHours} hrs)</td></tr>
    <tr style="background:#f4f7f5;"><td><strong>Balance on Arrival</strong></td><td><strong>LKR {$balanceFmt}</strong></td></tr>
  </table>

  {$bankHtml}

  <p style="margin-top:20px;font-size:13px;color:#444;">After completing your bank transfer, please reply to this email or send your payment receipt on WhatsApp to <a href="tel:+94777554542">+94 77 755 4542</a> quoting <strong>{$ref}</strong>.</p>
  <p style="margin-top:16px;font-size:12px;color:#666;">Affinity Villa Dikoya · Mandakini Lands, 53, Ottery Road, Dickoya, Hatton, Sri Lanka</p>
</body>
</html>
HTML;

    $safeFileRef = preg_replace('/[^A-Za-z0-9_-]+/', '-', $invNoRaw);
    $filename = 'Affinity-Villa-Invoice-' . $safeFileRef . '.pdf';
    $subject  = 'Invoice ' . $invNoRaw . ' — Affinity Villa Reservation (' . (string)($booking['booking_ref'] ?? '') . ')';

    return sendMail(
        $guestEmailRaw,
        $subject,
        $html,
        $replyTo,
        $replyName,
        $guestNameRaw,
        [['content' => $pdfBinary, 'filename' => $filename, 'type' => 'application/pdf']]
    );
}
