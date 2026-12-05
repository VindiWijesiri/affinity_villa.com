<?php
$pageTitle = 'The Villa — Affinity Villa Dickoya, Sri Lanka';
require_once __DIR__ . '/includes/header.php';
$villas = getAllVillas();
?>

<section class="page-banner" style="background-image:url('<?= e(url('assets/images/hero-villa.jpg')) ?>');">
  <div class="container">
    <span class="eyebrow" style="color:#8ce67c;">Dickoya • Hatton • Sri Lanka</span>
    <h1>Welcome to Affinity Villa</h1>
    <p>Your Perfect Retreat in Dickoya — cradled in the heart of Sri Lanka's mystic hill country.</p>
  </div>
</section>

<!-- Editorial Story + Key Promise -->
<section class="section">
  <div class="container">
    <div class="about-split">
      <div>
        <span class="eyebrow">Your Perfect Retreat in Dickoya</span>
        <h2 class="section-title">⛰️ Welcome to Affinity Villa 🏠</h2>
        <p style="margin-bottom:14px;">
          Experience the epitome of tranquility as you uncover the charm of <strong>Affinity Villa</strong>, cradled in the heart of Dickoya, Sri Lanka's mystic hill country. Each corner resonates with the warmth of home, offering a sanctuary whether you seek peaceful solitude or a charming getaway.
        </p>
        <p style="margin-bottom:14px;">
          Our promise is simple — an unforgettable stay filled with unparalleled comfort, convenience, and hospitality. Our villa boasts luxurious amenities including spacious verandas, a fully equipped kitchen, and a welcoming living room where you can unwind amidst the breathtaking mountain views.
        </p>
        <p style="margin-bottom:14px;">
          Indulge in our array of facilities designed to enhance your stay, from Wi-Fi access and satellite TV / Netflix to the services of an in-house chef and daily housekeeping. Relax knowing that all your needs will be catered to with our dedicated service.
        </p>
        <p style="margin-bottom:24px;">
          Whether you're traveling with your small family or planning a getaway with friends, Affinity Villa caters to all your needs. <strong>Secure up to three villas exclusively</strong> for your extended family and friends, and create unforgettable memories in the privacy and comfort of your own retreat.
        </p>

        <div style="display:flex;flex-wrap:wrap;gap:12px;">
          <a href="<?= e(url('booking.php')) ?>" class="btn btn-primary">
            <i class="fa-regular fa-calendar-check"></i> Check Availability &amp; Reserve
          </a>
          <a href="tel:+94777554542" class="btn btn-outline-green">
            <i class="fa-solid fa-phone"></i> +94 77 755 4542
          </a>
        </div>
      </div>

      <div style="display:grid;gap:18px;">
        <div class="about-media" style="height:280px;">
          <img src="<?= e(url('assets/images/villa-aerial.jpg')) ?>" alt="Affinity Villa Exterior" style="height:100%;">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
          <div class="card" style="padding:20px;background:var(--mint-bg);">
            <i class="fa-solid fa-house-user" style="font-size:1.6rem;color:var(--green);margin-bottom:8px;"></i>
            <h4 style="font-family:var(--font-sans);font-size:1rem;margin-bottom:4px;">Up to 3 Exclusive Villas</h4>
            <p style="font-size:0.86rem;">Book one villa or reserve all three for extended family &amp; group retreats.</p>
          </div>
          <div class="card" style="padding:20px;background:var(--mint-bg);">
            <i class="fa-solid fa-route" style="font-size:1.6rem;color:var(--green);margin-bottom:8px;"></i>
            <h4 style="font-family:var(--font-sans);font-size:1rem;margin-bottom:4px;">Iconic Hill Locales</h4>
            <p style="font-size:0.86rem;">Castlereigh Reservoir &amp; Christ Church (30m), Aberdeen Falls &amp; Nuwara Eliya (1h).</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 3 Villas Showcase -->
<section class="section section-mint">
  <div class="container">
    <div style="text-align:center;max-width:680px;margin:0 auto 42px;">
      <span class="eyebrow">Our Exclusive Residences</span>
      <h2 class="section-title">Choose Your Sanctuary in Dickoya</h2>
      <p>Each villa features four private bedrooms, four attached bathrooms, and full access to our hill-country hospitality.</p>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:26px;">
      <?php foreach ($villas as $v): ?>
        <article class="card" style="padding:0;overflow:hidden;display:flex;flex-direction:column;">
          <div style="position:relative;height:220px;overflow:hidden;">
            <img src="<?= e(url($v['image_path'])) ?>" alt="<?= e($v['name']) ?>" style="width:100%;height:100%;object-fit:cover;" onerror="this.src='<?= e(url('assets/images/hero-villa.jpg')) ?>'">
            <span style="position:absolute;top:14px;right:14px;background:rgba(11,34,57,0.88);color:#fff;padding:6px 14px;border-radius:999px;font-size:0.8rem;font-weight:700;">
              LKR <?= number_format((float)$v['price_per_night']) ?> / night
            </span>
          </div>
          <div style="padding:24px;flex:1;display:flex;flex-direction:column;justify-content:space-between;">
            <div>
              <h3 style="font-size:1.3rem;margin-bottom:6px;"><?= e($v['name']) ?></h3>
              <p style="font-size:0.85rem;color:var(--green-dark);font-weight:700;margin-bottom:10px;"><?= e($v['tagline']) ?></p>
              <p style="font-size:0.92rem;margin-bottom:18px;"><?= e($v['description']) ?></p>
            </div>
            <div>
              <div style="display:flex;gap:14px;flex-wrap:wrap;font-size:0.84rem;font-weight:600;color:var(--navy);padding:12px 0;border-top:1px solid var(--border);margin-bottom:16px;">
                <span><i class="fa-solid fa-bed" style="color:var(--green);"></i> <?= (int)$v['bedrooms'] ?> Bedrooms</span>
                <span><i class="fa-solid fa-bath" style="color:var(--green);"></i> <?= (int)$v['bathrooms'] ?> Bathrooms</span>
                <span><i class="fa-solid fa-users" style="color:var(--green);"></i> Up to <?= (int)$v['max_guests'] ?> Guests</span>
              </div>
              <a href="<?= e(url('booking.php?villa_id=' . (int)$v['id'])) ?>" class="btn btn-primary" style="width:100%;">
                Check Availability &amp; Book <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Complete Features & Amenities Breakdown -->
<section class="section">
  <div class="container">
    <div style="text-align:center;max-width:680px;margin:0 auto 42px;">
      <span class="eyebrow">Features &amp; Amenities</span>
      <h2 class="section-title">Everything Included in Your Stay</h2>
      <p>Experience the comfort and convenience of home while exploring the wonders of Dickoya, all at a reasonable and affordable price.</p>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px;">
      <div class="card">
        <h3 style="font-size:1.25rem;margin-bottom:16px;"><i class="fa-solid fa-house-chimney" style="color:var(--green);margin-right:8px;"></i> Villa Spaces</h3>
        <ul style="list-style:none;display:grid;gap:10px;font-size:0.94rem;">
          <li><i class="fa-solid fa-circle-check" style="color:var(--green);margin-right:8px;"></i> Four Bedrooms</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green);margin-right:8px;"></i> Four Attached Bathrooms</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green);margin-right:8px;"></i> Spacious Veranda &amp; Living Room</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green);margin-right:8px;"></i> Dining Hall</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green);margin-right:8px;"></i> Family Kitchen</li>
        </ul>
      </div>

      <div class="card">
        <h3 style="font-size:1.25rem;margin-bottom:16px;"><i class="fa-solid fa-utensils" style="color:var(--green);margin-right:8px;"></i> Dining &amp; Entertainment</h3>
        <ul style="list-style:none;display:grid;gap:10px;font-size:0.94rem;">
          <li><i class="fa-solid fa-circle-check" style="color:var(--green);margin-right:8px;"></i> Wi-Fi Access &amp; Netflix</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green);margin-right:8px;"></i> In-house Chef</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green);margin-right:8px;"></i> Kitchen Amenities &amp; Indoor Dining Table</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green);margin-right:8px;"></i> Kettle, Toaster &amp; Microwave</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green);margin-right:8px;"></i> BBQ Machine</li>
        </ul>
      </div>

      <div class="card">
        <h3 style="font-size:1.25rem;margin-bottom:16px;"><i class="fa-solid fa-sparkles" style="color:var(--green);margin-right:8px;"></i> Comfort &amp; Care</h3>
        <ul style="list-style:none;display:grid;gap:10px;font-size:0.94rem;">
          <li><i class="fa-solid fa-circle-check" style="color:var(--green);margin-right:8px;"></i> Bathroom Amenities &amp; Bath Towels</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green);margin-right:8px;"></i> Hot Water 24/7</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green);margin-right:8px;"></i> Iron &amp; Ironing Board</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green);margin-right:8px;"></i> Linen &amp; Towels Changed Every 2 Days</li>
          <li><i class="fa-solid fa-circle-check" style="color:var(--green);margin-right:8px;"></i> Mountain View, Balcony, Free Private Parking &amp; Daily Housekeeping</li>
        </ul>
      </div>
    </div>

    <div style="margin-top:40px;background:var(--navy);color:#fff;border-radius:var(--radius-lg);padding:34px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:20px;">
      <div>
        <h3 style="color:#fff;font-size:1.5rem;margin-bottom:6px;">Don't Miss Out — Reserve Your Stay Now!</h3>
        <p style="color:rgba(255,255,255,0.82);margin:0;">Book your unforgettable getaway online or call us directly at <strong>+94 77 755 4542</strong>.</p>
      </div>
      <a href="<?= e(url('booking.php')) ?>" class="btn btn-primary">
        Reserve Affinity Villa <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
