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
 * Fetch all active villas.
 */
function getAllVillas(): array {
    $pdo = getDB();
    if ($pdo) {
        $stmt = $pdo->query("SELECT * FROM villas WHERE is_active = 1 ORDER BY id ASC");
        return $stmt->fetchAll();
    }
    // Fallback if MySQL service is offline
    return [
        [
            'id' => 1,
            'name' => 'Affinity Villa — Emerald Peak',
            'slug' => 'emerald-peak',
            'tagline' => 'Flagship 4-Bedroom A-Frame Mountain Sanctuary',
            'description' => 'Our signature A-frame villa featuring four spacious bedrooms with attached bathrooms, expansive veranda, dining hall, fully equipped family kitchen, Netflix, Wi-Fi, BBQ machine, and panoramic views of Dickoya.',
            'bedrooms' => 4,
            'bathrooms' => 4,
            'max_guests' => 10,
            'price_per_night' => 45000.00,
            'image_path' => 'assets/images/hero-villa.jpg',
        ],
        [
            'id' => 2,
            'name' => 'Affinity Villa — Tea Mist Residence',
            'slug' => 'tea-mist-residence',
            'tagline' => 'Serene Hill-Country Retreat for Families & Groups',
            'description' => 'Cradled amidst lush tea estates in Dickoya, offering four serene bedrooms, four attached modern bathrooms, cozy living lounge, in-house chef service, 24/7 hot water, and private mountain-view balconies.',
            'bedrooms' => 4,
            'bathrooms' => 4,
            'max_guests' => 10,
            'price_per_night' => 42000.00,
            'image_path' => 'assets/images/villa-aerial.jpg',
        ],
        [
            'id' => 3,
            'name' => 'Affinity Villa — Highland Crest',
            'slug' => 'highland-crest',
            'tagline' => 'Private Ridge Villa with Panoramic Veranda',
            'description' => 'Ideal for extended family gatherings and group retreats. Features four bedrooms, four attached bathrooms, indoor dining, BBQ terrace, daily housekeeping, and seamless access to Hatton and Nuwara Eliya.',
            'bedrooms' => 4,
            'bathrooms' => 4,
            'max_guests' => 10,
            'price_per_night' => 42000.00,
            'image_path' => 'assets/images/villa-interior.jpg',
        ],
    ];
}

/**
 * Check villa availability for given dates and guest count.
 * Available to both unregistered visitors and logged-in users.
 */
function checkVillaAvailability(string $checkIn, string $checkOut, int $guests = 2): array {
    $villas = getAllVillas();
    $pdo = getDB();
    $bookedIds = [];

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
        $bookedIds = array_column($stmt->fetchAll(), 'villa_id');
    }

    $results = [];
    foreach ($villas as $v) {
        $isBooked = in_array((int)$v['id'], array_map('intval', $bookedIds), true);
        $v['is_available'] = !$isBooked;
        $results[] = $v;
    }
    return $results;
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
