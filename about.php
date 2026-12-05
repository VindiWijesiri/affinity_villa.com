<?php
$pageTitle = 'About Us — Affinity Villa Dickoya, Sri Lanka';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner" style="background-image:url('<?= e(url('assets/images/villa-aerial.jpg')) ?>');">
  <div class="container">
    <span class="eyebrow" style="color:#8ce67c;">Our Story &amp; Hospitality</span>
    <h1>About Affinity Villa</h1>
    <p>Cradled in the heart of Dickoya, Sri Lanka — where mountain tranquility meets the warmth of home.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="about-split">
      <div class="about-media">
        <img src="<?= e(url('assets/images/hero-villa.jpg')) ?>" alt="Affinity Villa in Dickoya">
      </div>
      <div>
        <span class="eyebrow">Who We Are</span>
        <h2 class="section-title">A Sanctuary Built Around Family, Comfort &amp; Nature</h2>
        <p style="margin-bottom:14px;">
          Located at <strong>53 Ottery Road, Dickoya, Hatton</strong> — roughly 6.5 km from Hatton Railway Station — Affinity Villa was envisioned as a peaceful hill-country haven where families, friends, and travelers can slow down and reconnect amidst Sri Lanka's emerald tea estates.
        </p>
        <p style="margin-bottom:14px;">
          Our promise is simple: an unforgettable stay filled with unparalleled comfort, convenience, and genuine Sri Lankan hospitality, all at a reasonable and affordable price.
        </p>
        <p style="margin-bottom:24px;">
          With <strong>three exclusive 4-bedroom villas</strong> available, you can book a single sanctuary for your family or reserve all three together for extended family reunions, celebrations, or Adam's Peak pilgrimage groups.
        </p>
        <div style="display:flex;gap:14px;flex-wrap:wrap;">
          <a href="<?= e(url('villa.php')) ?>" class="btn btn-primary">Explore The Villa</a>
          <a href="<?= e(url('contact.php')) ?>" class="btn btn-outline-green">Get in Touch</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-mint">
  <div class="container">
    <div style="text-align:center;max-width:640px;margin:0 auto 42px;">
      <span class="eyebrow">Why Guests Choose Us</span>
      <h2 class="section-title">The Affinity Villa Difference</h2>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:24px;">
      <div class="card">
        <i class="fa-solid fa-mountain-city" style="font-size:2rem;color:var(--green);margin-bottom:14px;"></i>
        <h3 style="font-size:1.25rem;margin-bottom:8px;">Misty Hill-Country Setting</h3>
        <p style="font-size:0.92rem;">Surrounded by tea gardens, cool mountain air, and panoramic views from spacious verandas and private balconies.</p>
      </div>
      <div class="card">
        <i class="fa-solid fa-utensils" style="font-size:2rem;color:var(--green);margin-bottom:14px;"></i>
        <h3 style="font-size:1.25rem;margin-bottom:8px;">In-House Chef &amp; BBQ</h3>
        <p style="font-size:0.92rem;">Enjoy home-cooked Sri Lankan and international meals by our in-house chef, or fire up the villa's BBQ machine.</p>
      </div>
      <div class="card">
        <i class="fa-solid fa-shield-heart" style="font-size:2rem;color:var(--green);margin-bottom:14px;"></i>
        <h3 style="font-size:1.25rem;margin-bottom:8px;">Dedicated Care</h3>
        <p style="font-size:0.92rem;">Daily housekeeping, fresh linen &amp; towels changed every 2 days, 24/7 hot water, and free private parking.</p>
      </div>
      <div class="card">
        <i class="fa-solid fa-compass" style="font-size:2rem;color:var(--green);margin-bottom:14px;"></i>
        <h3 style="font-size:1.25rem;margin-bottom:8px;">Gateway to Hatton</h3>
        <p style="font-size:0.92rem;">30 minutes to Castlereigh Reservoir &amp; Christ Church Dickoya; 1 hour to Aberdeen Falls and Nuwara Eliya.</p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
