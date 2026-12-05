<?php
$pageTitle = 'Affinity Villa — Your Perfect Retreat in Dickoya, Sri Lanka';
require_once __DIR__ . '/includes/header.php';

$testimonials = getApprovedTestimonials(6);
$today = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));
$dayAfter = date('Y-m-d', strtotime('+3 days'));

$facilities = [
    ['icon' => 'fa-bed', 'label' => 'Four Bedrooms'],
    ['icon' => 'fa-bath', 'label' => 'Four Attached Bathrooms'],
    ['icon' => 'fa-couch', 'label' => 'Spacious Living Room'],
    ['icon' => 'fa-utensils', 'label' => 'Dining Hall'],
    ['icon' => 'fa-kitchen-set', 'label' => 'Fully Equipped Kitchen'],
    ['icon' => 'fa-wifi', 'label' => 'Wi-Fi Access'],
    ['icon' => 'fa-tv', 'label' => 'Netflix & Satellite TV'],
    ['icon' => 'fa-hat-chef', 'label' => 'In-house Chef', 'fallback' => 'fa-bell-concierge'],
    ['icon' => 'fa-fire-burner', 'label' => 'BBQ Machine'],
    ['icon' => 'fa-temperature-high', 'label' => 'Hot Water 24/7'],
    ['icon' => 'fa-layer-group', 'label' => 'Bath Towels & Linen'],
    ['icon' => 'fa-broom', 'label' => 'Daily Housekeeping'],
    ['icon' => 'fa-square-parking', 'label' => 'Free Private Parking'],
    ['icon' => 'fa-mountain-sun', 'label' => 'Breathtaking Mountain View'],
];

$attractions = [
    [
        'title' => 'Castlereigh Reservoir',
        'time'  => '30 Minutes',
        'img'   => url('assets/images/attraction-castlereigh.jpg'),
        'fallback' => url('assets/images/hero-villa.jpg'),
    ],
    [
        'title' => 'Christ Church Dickoya',
        'time'  => '30 Minutes',
        'img'   => 'https://images.unsplash.com/photo-1548625149-fc4a29cf7092?auto=format&fit=crop&w=800&q=80',
        'fallback' => url('assets/images/villa-aerial.jpg'),
    ],
    [
        'title' => 'Aberdeen Falls',
        'time'  => '1 Hour',
        'img'   => 'https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?auto=format&fit=crop&w=800&q=80',
        'fallback' => url('assets/images/attraction-castlereigh.jpg'),
    ],
    [
        'title' => 'Nuwara Eliya',
        'time'  => '1 Hour',
        'img'   => 'https://images.unsplash.com/photo-1586611292717-f828b167408c?auto=format&fit=crop&w=800&q=80',
        'fallback' => url('assets/images/hero-villa.jpg'),
    ],
];
?>

<!-- 1. Hero Section -->
<section class="hero-section">
  <div class="hero-bg" id="heroBg" style="background-image: url('<?= e(url('assets/images/hero-villa.jpg')) ?>');"></div>
  <div class="hero-overlay"></div>

  <div class="container">
    <div class="hero-content">
      <div class="hero-location">
        <i class="fa-solid fa-location-dot" style="color:var(--green-bright);"></i>
        DICKOYA, SRI LANKA
      </div>
      <h1 class="hero-title">
        Welcome to<br>
        Affinity <span class="highlight">Villa</span>
      </h1>
      <p class="hero-tagline">Your Perfect Retreat in Dickoya!</p>
      <p class="hero-desc">
        A luxurious hill country villa offering comfort, privacy and breathtaking mountain views for families and groups.
      </p>
      <div class="hero-btns">
        <a href="<?= e(url('booking.php')) ?>" class="btn btn-primary">
          Book Your Stay <i class="fa-solid fa-arrow-right"></i>
        </a>
        <a href="<?= e(url('villa.php')) ?>" class="btn btn-glass">
          Explore Villa <i class="fa-solid fa-circle-play"></i>
        </a>
      </div>
    </div>
  </div>

  <div class="hero-dots" aria-label="Hero Image Slides">
    <button type="button" class="hero-dot active" data-img="<?= e(url('assets/images/hero-villa.jpg')) ?>" aria-label="Slide 1"></button>
    <button type="button" class="hero-dot" data-img="<?= e(url('assets/images/villa-aerial.jpg')) ?>" aria-label="Slide 2"></button>
    <button type="button" class="hero-dot" data-img="<?= e(url('assets/images/attraction-castlereigh.jpg')) ?>" aria-label="Slide 3"></button>
  </div>
</section>

<!-- 2. Floating Availability Check Bar (Open to All Visitors) -->
<div class="container availability-wrapper">
  <form action="<?= e(url('booking.php')) ?>" method="GET" class="availability-bar">
    <div class="avail-intro">
      <div class="avail-icon">
        <i class="fa-regular fa-calendar-check"></i>
      </div>
      <div>
        <h3>Book Your Villa</h3>
        <p>Check availability and reserve your stay</p>
      </div>
    </div>

    <div class="avail-field">
      <label for="check_in">Check-in</label>
      <div class="avail-input-wrap">
        <i class="fa-regular fa-calendar"></i>
        <input type="date" id="check_in" name="check_in" min="<?= e($today) ?>" value="<?= e($tomorrow) ?>" required>
      </div>
    </div>

    <div class="avail-field">
      <label for="check_out">Check-out</label>
      <div class="avail-input-wrap">
        <i class="fa-regular fa-calendar"></i>
        <input type="date" id="check_out" name="check_out" min="<?= e($tomorrow) ?>" value="<?= e($dayAfter) ?>" required>
      </div>
    </div>

    <div class="avail-field">
      <label for="guests">Guests</label>
      <div class="avail-input-wrap">
        <i class="fa-solid fa-user-group"></i>
        <select id="guests" name="guests">
          <?php for ($g = 1; $g <= 12; $g++): ?>
            <option value="<?= $g ?>" <?= $g === 2 ? 'selected' : '' ?>><?= $g ?> <?= $g === 1 ? 'Guest' : 'Guests' ?></option>
          <?php endfor; ?>
        </select>
      </div>
    </div>

    <button type="submit" class="btn btn-primary" style="height:50px;">
      <i class="fa-solid fa-magnifying-glass"></i> Check Availability
    </button>
  </form>
</div>

<!-- 3. 4-Column Highlights Strip -->
<section class="highlights-strip">
  <div class="container">
    <div class="highlights-grid">
      <div class="highlight-item">
        <i class="fa-solid fa-mountain-sun"></i>
        <span>Stunning Mountain Views</span>
      </div>
      <div class="highlight-item">
        <i class="fa-solid fa-house-chimney-window"></i>
        <span>Luxurious &amp; Spacious</span>
      </div>
      <div class="highlight-item">
        <i class="fa-solid fa-people-group"></i>
        <span>Ideal for Families &amp; Groups</span>
      </div>
      <div class="highlight-item">
        <i class="fa-solid fa-award"></i>
        <span>Warm Hospitality</span>
      </div>
    </div>
  </div>
</section>

<!-- 4. About Affinity Villa Section -->
<section class="section">
  <div class="container">
    <div class="about-split">
      <div class="about-media">
        <img src="<?= e(url('assets/images/villa-aerial.jpg')) ?>" alt="Affinity Villa Aerial View in Dickoya">
        <a href="<?= e(url('villa.php')) ?>" class="play-badge" title="Explore The Villa">
          <i class="fa-solid fa-play" style="margin-left:3px;"></i>
        </a>
      </div>

      <div>
        <span class="eyebrow">About Affinity Villa</span>
        <h2 class="section-title">A Home Away From Home in the Heart of Dickoya</h2>
        <p style="margin-bottom:16px;">
          Experience the epitome of tranquility as you uncover the charm of Affinity Villa, cradled in the heart of Dickoya, Sri Lanka's mystic hill country. Each corner resonates with the warmth of home, offering a sanctuary whether you seek peaceful solitude or a charming getaway.
        </p>
        <p style="margin-bottom:26px;">
          Whether you're traveling with your small family or planning a getaway with friends, secure up to <strong>three exclusive villas</strong> for your extended family and create unforgettable memories surrounded by misty tea hills.
        </p>
        <a href="<?= e(url('about.php')) ?>" class="btn btn-outline-green">
          Learn More <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- 5. Facilities & Amenities Section -->
<section class="section section-mint">
  <div class="container">
    <div class="section-header-row">
      <div>
        <span class="eyebrow">Facilities &amp; Amenities</span>
        <h2 class="section-title" style="margin-bottom:0;">Everything You Need for a Perfect Stay</h2>
      </div>
      <a href="<?= e(url('attractions.php#facilities')) ?>" class="btn btn-outline-green btn-sm">
        View All Facilities <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

    <div class="facilities-mini-grid">
      <?php foreach ($facilities as $fac): ?>
        <div class="facility-chip">
          <i class="fa-solid <?= e($fac['fallback'] ?? $fac['icon']) ?>"></i>
          <span><?= e($fac['label']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 6. Explore Nearby Attractions -->
<section class="section">
  <div class="container">
    <div class="nearby-layout">
      <div>
        <span class="eyebrow">Explore Nearby</span>
        <h2 class="section-title">Discover Hatton's Iconic Locales</h2>
        <p style="margin-bottom:24px;">
          The villa offers easy access to some of the most beautiful attractions in the hill country — from tranquil reservoirs and historic churches to cascading waterfalls.
        </p>
        <a href="<?= e(url('attractions.php')) ?>" class="btn btn-primary">
          Explore All Attractions <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <div class="nearby-cards">
        <?php foreach ($attractions as $att): ?>
          <a href="<?= e(url('attractions.php')) ?>" class="locale-card">
            <img src="<?= e($att['img']) ?>" alt="<?= e($att['title']) ?>" onerror="this.src='<?= e($att['fallback']) ?>'">
            <div class="locale-info">
              <h4><i class="fa-solid fa-location-dot" style="color:var(--green-bright);margin-right:5px;"></i><?= e($att['title']) ?></h4>
              <span class="locale-meta"><i class="fa-regular fa-clock"></i> <?= e($att['time']) ?></span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- 7. Guest Testimonials & Feedback Collection -->
<section class="section section-mint" id="testimonials">
  <div class="container">
    <div class="section-header-row">
      <div>
        <span class="eyebrow">Guest Testimonials</span>
        <h2 class="section-title" style="margin-bottom:4px;">Loved by Families &amp; Travelers</h2>
        <p class="section-subtitle">Read verified experiences from our guests or share your own memory from Affinity Villa.</p>
      </div>
      <a href="<?= e(url('feedback.php')) ?>" class="btn btn-primary">
        <i class="fa-regular fa-pen-to-square"></i> Share Your Feedback
      </a>
    </div>

    <div class="testimonials-grid">
      <?php foreach ($testimonials as $t): ?>
        <article class="testimonial-card">
          <div>
            <div class="stars" aria-label="<?= (int)$t['rating'] ?> out of 5 stars">
              <?php for ($s = 1; $s <= 5; $s++): ?>
                <i class="fa-<?= $s <= (int)$t['rating'] ? 'solid' : 'regular' ?> fa-star"></i>
              <?php endfor; ?>
              <span style="color:var(--text-light);font-size:0.78rem;margin-left:6px;font-weight:600;"><?= e($t['stay_type'] ?? 'Guest Stay') ?></span>
            </div>
            <p class="testimonial-quote">"<?= e($t['message']) ?>"</p>
          </div>
          <div class="testimonial-author">
            <div class="author-avatar"><?= e(strtoupper(substr($t['guest_name'], 0, 1))) ?></div>
            <div>
              <div class="author-name"><?= e($t['guest_name']) ?></div>
              <div class="author-loc"><i class="fa-solid fa-location-dot" style="color:var(--green);margin-right:4px;"></i><?= e($t['guest_location']) ?></div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 8. Bottom CTA Banner -->
<section class="cta-banner" style="background-image:url('<?= e(url('assets/images/attraction-castlereigh.jpg')) ?>');">
  <div class="container">
    <h2>Reserve Your Stay at <em>Affinity Villa</em> Today!</h2>
    <p>Experience the comfort, convenience and natural beauty of Dickoya with your family and friends.</p>
    <a href="<?= e(url('booking.php')) ?>" class="btn btn-primary">
      <i class="fa-regular fa-calendar-check"></i> Book Your Villa Now <i class="fa-solid fa-arrow-right"></i>
    </a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
