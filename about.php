<?php
$pageTitle = 'About Us — Affinity Villa Dickoya, Sri Lanka';
require_once __DIR__ . '/includes/header.php';
$villa = getPrimaryVilla();
?>

<section class="page-banner" style="background-image:url('<?= e(url('assets/images/villa/gallery-04.jpg')) ?>');">
  <div class="container">
    <span class="eyebrow" style="color:#8ce67c;">Our Story &amp; Hospitality</span>
    <h1>About Affinity Villa</h1>
    <p>Cradled in the heart of Dickoya, Sri Lanka — where mountain tranquility meets the warmth of home.</p>
  </div>
</section>

<section class="section about-page">
  <div class="container">
    <div class="about-split">
      <div class="about-media">
        <img src="<?= e(url('assets/images/villa/gallery-07.jpg')) ?>" alt="Affinity Villa Dikoya hillside retreat">
      </div>
      <div class="about-prose">
        <span class="eyebrow">Who We Are</span>
        <h2 class="section-title">A Sanctuary Built Around Family, Comfort &amp; Nature</h2>
        <p>
          Located at <strong>Mandakini Lands, 53, Ottery Road, Dickoya, Hatton</strong> — roughly 6.5 km from Hatton Railway Station — Affinity Villa was envisioned as a peaceful hill-country haven where families, friends, and travelers can slow down and reconnect amidst Sri Lanka's emerald tea estates.
        </p>
        <p>
          Our promise is simple: an unforgettable stay filled with unparalleled comfort, convenience, and genuine Sri Lankan hospitality, all at a reasonable and affordable price. From the cool highland air on the terraces to warm evenings indoors, every detail is shaped around rest, privacy, and togetherness.
        </p>
        <p>
          <strong>Affinity Villa Dikoya</strong> is one exclusive 4-bedroom mountain sanctuary — ideal for families, friends, celebrations, or Adam's Peak pilgrimage groups seeking privacy in Dickoya. Guests return for the views, the space, and the feeling that the villa is truly theirs for the stay.
        </p>
        <div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:22px;">
          <a href="<?= e(url('villa.php')) ?>" class="btn btn-primary">Explore The Villa</a>
          <a href="<?= e(url('contact.php')) ?>" class="btn btn-outline-green">Get in Touch</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-mint about-page">
  <div class="container">
    <div class="about-prose about-centered">
      <span class="eyebrow">Our Philosophy</span>
      <h2 class="section-title">Hospitality That Feels Like Home</h2>
      <p>
        Affinity Villa is not a crowded hotel corridor of anonymous rooms. It is a single private retreat where your group keeps flexibility — cook together, request chef service, barbecue on the terrace, or simply watch mist drift across the tea hills. We believe luxury in Dickoya should feel personal: clean spaces, thoughtful amenities, and hosts who care about your comfort from arrival to checkout.
      </p>
      <p>
        Whether you are escaping Colombo for a quiet weekend, gathering extended family for a celebration, or resting before the overnight climb to Sri Pada, we prepare the villa so you can focus on the moments that matter — sunrise coffee on the balcony, shared meals, and the soft hush of the highlands at night.
      </p>
    </div>

    <div class="about-values">
      <div class="card about-value-card">
        <i class="fa-solid fa-house-heart"></i>
        <h3>Privacy First</h3>
        <p>One exclusive villa for your booking — space for up to <?= (int)$villa['max_guests'] ?> guests without sharing the property with strangers.</p>
      </div>
      <div class="card about-value-card">
        <i class="fa-solid fa-hand-holding-heart"></i>
        <h3>Warm Service</h3>
        <p>From directions and timing tips to chef arrangements, we help your stay feel easy and well looked after.</p>
      </div>
      <div class="card about-value-card">
        <i class="fa-solid fa-leaf"></i>
        <h3>Hill-Country Soul</h3>
        <p>Tea estates, cool climate, and mountain views are part of every day — not a distant backdrop.</p>
      </div>
    </div>
  </div>
</section>

<section class="section about-page">
  <div class="container">
    <div style="text-align:center;max-width:640px;margin:0 auto 42px;">
      <span class="eyebrow">Why Guests Choose Us</span>
      <h2 class="section-title">The Affinity Villa Difference</h2>
      <p class="section-subtitle">Comfort, location, and hospitality come together in one Dickoya retreat.</p>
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
        <p style="font-size:0.92rem;">Daily housekeeping, fresh linen &amp; towels, 24/7 hot water, free Wi‑Fi, and free private parking.</p>
      </div>
      <div class="card">
        <i class="fa-solid fa-compass" style="font-size:2rem;color:var(--green);margin-bottom:14px;"></i>
        <h3 style="font-size:1.25rem;margin-bottom:8px;">Gateway to Hatton</h3>
        <p style="font-size:0.92rem;">15–20 minutes to Castlereagh Reservoir &amp; Christ Church Warleigh; 45 minutes to Aberdeen Falls; 1 hour to Adam&#39;s Peak trailhead.</p>
      </div>
    </div>
  </div>
</section>

<section class="section section-mint about-page">
  <div class="container">
    <div class="about-split">
      <div class="about-prose">
        <span class="eyebrow">Where We Are</span>
        <h2 class="section-title">Dickoya — Heart of the Tea Country</h2>
        <p>
          Dickoya sits in Sri Lanka's Central Province, in the classic tea-growing highlands around Hatton. From Affinity Villa you can reach Christ Church Warleigh and Castlereagh Reservoir in about 15–20 minutes, wander estate roads, and plan day trips to waterfalls or the Adam's Peak trailhead. The villa's free on-site parking makes self-drive itineraries simple; tuk-tuks and local transfers from Hatton town or the railway station are easy to arrange.
        </p>
        <p>
          Guests often combine a stay here with tea estate visits, lakeside mornings, and evening rest on the terraces. English is spoken at the property, and our team is happy to help with directions, timing tips, and special requests before you arrive.
        </p>
        <ul class="about-checklist">
          <li><i class="fa-solid fa-circle-check"></i> Address: Mandakini Lands, 53, Ottery Road, Dickoya, Hatton</li>
          <li><i class="fa-solid fa-circle-check"></i> From <?= e(formatLkr($villa['price_per_night'])) ?> / night</li>
          <li><i class="fa-solid fa-circle-check"></i> <?= (int)$villa['bedrooms'] ?> bedrooms · <?= (int)$villa['bathrooms'] ?> bathrooms · up to <?= (int)$villa['max_guests'] ?> guests</li>
          <li><i class="fa-solid fa-circle-check"></i> Check-in 13:00–22:00 · Check-out 07:00–11:00</li>
        </ul>
      </div>
      <div class="about-media" style="min-height:320px;">
        <img src="<?= e(url('assets/images/villa/gallery-01.jpg')) ?>" alt="Mountain-view room at Affinity Villa" style="height:100%;width:100%;object-fit:cover;">
      </div>
    </div>
  </div>
</section>

<section class="cta-banner" style="background-image:url('<?= e(url('assets/images/villa/gallery-07.jpg')) ?>');">
  <div class="container">
    <h2>Ready to Experience <em>Affinity Villa</em>?</h2>
    <p>Reserve your exclusive Dickoya retreat — or call us at +94 77 755 4542 for personal assistance.</p>
    <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:center;">
      <a href="<?= e(url('booking.php')) ?>" class="btn btn-primary">
        Check Availability <i class="fa-solid fa-arrow-right"></i>
      </a>
      <a href="<?= e(url('contact.php')) ?>" class="btn btn-glass">Contact Us</a>
    </div>
  </div>
</section>

<style>
.about-page p {
  text-align: justify;
  text-justify: inter-word;
  line-height: 1.75;
  margin-bottom: 14px;
}
.about-prose { max-width: 720px; }
.about-centered {
  text-align: center;
  max-width: 760px;
  margin: 0 auto 36px;
}
.about-centered .section-title { text-align: center; }
.about-centered p { text-align: justify; }
.about-values {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
}
.about-value-card {
  padding: 24px 20px;
}
.about-value-card i {
  font-size: 1.6rem;
  color: var(--green);
  margin-bottom: 12px;
}
.about-value-card h3 {
  font-family: var(--font-sans);
  font-size: 1.1rem;
  margin-bottom: 8px;
}
.about-value-card p {
  font-size: 0.9rem;
  margin: 0;
}
.about-checklist {
  list-style: none;
  display: grid;
  gap: 10px;
  margin-top: 8px;
  font-size: 0.94rem;
  font-weight: 600;
  color: var(--navy);
}
.about-checklist i { color: var(--green); margin-right: 8px; }
@media (max-width: 900px) {
  .about-values { grid-template-columns: 1fr; }
  .about-page p { text-align: left; }
  .about-centered p { text-align: left; }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
