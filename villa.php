<?php
$pageTitle = 'The Villa — Affinity Villa Dikoya, Sri Lanka';
require_once __DIR__ . '/includes/header.php';

$villa = getPrimaryVilla();

$gallery = [
    ['src' => 'assets/images/villa/gallery-07.jpg', 'label' => 'Aerial view of Affinity Villa Dikoya'],
    ['src' => 'assets/images/villa/gallery-04.jpg', 'label' => 'Twilight terraces & A-frame architecture'],
    ['src' => 'assets/images/villa/gallery-01.jpg', 'label' => 'Bright mountain-view bedroom'],
    ['src' => 'assets/images/villa/gallery-06.jpg', 'label' => 'Suite with seating area & balcony access'],
    ['src' => 'assets/images/villa/gallery-02.jpg', 'label' => 'Villa living spaces'],
    ['src' => 'assets/images/villa/gallery-03.jpg', 'label' => 'Comfortable guest room'],
    ['src' => 'assets/images/villa/gallery-05.jpg', 'label' => 'Interior details'],
    ['src' => 'assets/images/villa/gallery-08.jpg', 'label' => 'Hill-country surroundings'],
    ['src' => 'assets/images/villa/gallery-09.jpg', 'label' => 'Outdoor terrace moments'],
    ['src' => 'assets/images/villa/gallery-10.jpg', 'label' => 'Relaxing villa interiors'],
];
?>

<section class="page-banner" style="background-image:url('<?= e(url($villa['image_path'])) ?>');">
  <div class="container">
    <span class="eyebrow" style="color:#8ce67c;">Mandakini Lands • 53, Ottery Road • Dickoya • Hatton</span>
    <h1>Affinity Villa Dikoya</h1>
    <p>Your perfect mountain retreat in Sri Lanka's mystic hill country — one exclusive villa, unforgettable stays.</p>
  </div>
</section>

<div class="villa-page">

<!-- Story + Hero Media -->
<section class="section">
  <div class="container">
    <div class="about-split">
      <div>
        <span class="eyebrow">Your Perfect Retreat in Dickoya</span>
        <h2 class="section-title">Welcome to Affinity Villa</h2>
        <p>
          Experience the epitome of tranquility at <strong>Affinity Villa Dikoya</strong>, cradled in the heart of Sri Lanka's mystic hill country. This is a <strong>single exclusive villa</strong> — your private sanctuary for peaceful solitude, family getaways, or a charming escape with friends. Every corner is designed to feel warm and welcoming, so the moment you arrive, the villa feels like a home away from home.
        </p>
        <p>
          Located at <strong>Mandakini Lands, 53, Ottery Road, Dickoya</strong>, the villa sits among lush hills with mountain-view rooms, furnished balconies and terraces, a garden setting, and warm hospitality. Wake to cool highland air, watch mist drift across tea estates, and unwind on open terraces as evening lights glow against the hillside.
        </p>
        <p>
          Guests enjoy complimentary Wi‑Fi, free private parking, soundproofed rooms, private bathrooms with showers and toiletries, separate sitting and dining areas, and easy access to Hatton's iconic locales — including Christ Church Warleigh and Castlereagh Reservoir (about 6 km). Whether you cook together in the shared kitchen or request chef service for an authentic Sri Lankan feast, every meal can become part of the mountain experience.
        </p>
        <p>
          <?= e($villa['description']) ?> Our promise is simple: an unforgettable stay filled with comfort, convenience, and genuine hospitality — at a reasonable rate that makes returning to Dickoya easy.
        </p>

        <div style="display:flex;flex-wrap:wrap;gap:12px;margin:22px 0;">
          <a href="<?= e(url('booking.php?villa_id=' . (int)$villa['id'])) ?>" class="btn btn-primary">
            <i class="fa-regular fa-calendar-check"></i> Check Availability &amp; Reserve
          </a>
          <a href="tel:+94777554542" class="btn btn-outline-green">
            <i class="fa-solid fa-phone"></i> +94 77 755 4542
          </a>
        </div>

        <div style="display:flex;gap:18px;flex-wrap:wrap;font-size:0.9rem;font-weight:700;color:var(--navy);">
          <span><i class="fa-solid fa-bed" style="color:var(--green);"></i> <?= (int)$villa['bedrooms'] ?> Bedrooms</span>
          <span><i class="fa-solid fa-bath" style="color:var(--green);"></i> <?= (int)$villa['bathrooms'] ?> Bathrooms</span>
          <span><i class="fa-solid fa-users" style="color:var(--green);"></i> Up to <?= (int)$villa['max_guests'] ?> Guests</span>
          <span><i class="fa-solid fa-tag" style="color:var(--green);"></i> From LKR <?= number_format((float)$villa['price_per_night']) ?> / night</span>
        </div>
      </div>

      <div style="display:grid;gap:18px;">
        <div class="about-media" style="height:320px;">
          <img src="<?= e(url('assets/images/villa/gallery-04.jpg')) ?>" alt="Affinity Villa Dikoya at twilight" style="height:100%;width:100%;object-fit:cover;">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
          <div class="card" style="padding:20px;background:var(--mint-bg);">
            <i class="fa-solid fa-house" style="font-size:1.6rem;color:var(--green);margin-bottom:8px;"></i>
            <h4 style="font-family:var(--font-sans);font-size:1rem;margin-bottom:4px;">One Exclusive Villa</h4>
            <p style="font-size:0.86rem;">A single private retreat in Dickoya — book the whole villa for your family or group.</p>
          </div>
          <div class="card" style="padding:20px;background:var(--mint-bg);">
            <i class="fa-solid fa-mountain-sun" style="font-size:1.6rem;color:var(--green);margin-bottom:8px;"></i>
            <h4 style="font-family:var(--font-sans);font-size:1rem;margin-bottom:4px;">Mountain Views</h4>
            <p style="font-size:0.86rem;">Balconies, terraces &amp; garden outlooks over Dickoya's tea-country hills.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Life at the Villa -->
<section class="section section-mint">
  <div class="container">
    <div class="about-split villa-life-split">
      <div class="villa-prose">
        <span class="eyebrow">Life at the Villa</span>
        <h2 class="section-title">A Day in Dickoya's Cool Highlands</h2>
        <p>
          Mornings at Affinity Villa begin softly. Open your curtains to soft highland light, step onto a furnished balcony, and breathe in the cool air that makes Dickoya famous. The villa's multi-level terraces invite slow coffee moments, quiet reading, or simply watching clouds move across the tea hills. Inside, bright rooms with clean finishes, wood accents, and generous windows keep the atmosphere calm and open.
        </p>
        <p>
          Midday is perfect for exploring nearby Hatton attractions, or staying in to cook a shared meal in the on-site kitchen. Families often gather in the sitting and dining areas, while friends spread out across balconies and the garden. In the evening, terrace lights warm the white façade as you barbecue outdoors, enjoy chef-prepared dishes, or settle in with Wi‑Fi and a flat-screen TV after a day of waterfalls, reservoirs, and tea-country roads.
        </p>
        <p>
          Because this is one exclusive villa — not a hotel corridor of anonymous rooms — your group keeps privacy, flexibility, and a true sense of place. It is ideal for Adam's Peak pilgrimage stops, weekend family escapes from Colombo or Kandy, and longer hill-country holidays where comfort matters as much as scenery.
        </p>
      </div>
      <div class="about-media villa-life-media">
        <img src="<?= e(url('assets/images/villa/gallery-06.jpg')) ?>"
             alt="Bright suite interior at Affinity Villa Dikoya"
             style="width:100%;height:100%;object-fit:cover;"
             onerror="this.src='<?= e(url('assets/images/villa/gallery-01.jpg')) ?>'">
      </div>
    </div>

    <div class="villa-highlights">
      <div class="card villa-highlight">
        <i class="fa-solid fa-mug-hot"></i>
        <h3>Morning Calm</h3>
        <p>Balcony views, cool climate, and quiet terraces made for slow starts in the hills.</p>
      </div>
      <div class="card villa-highlight">
        <i class="fa-solid fa-kitchen-set"></i>
        <h3>Shared Kitchen</h3>
        <p>Cook together with on-site facilities, or request chef service for local flavours.</p>
      </div>
      <div class="card villa-highlight">
        <i class="fa-solid fa-fire-burner"></i>
        <h3>Terrace Evenings</h3>
        <p>Outdoor dining and BBQ moments under string lights with mountain air all around.</p>
      </div>
      <div class="card villa-highlight">
        <i class="fa-solid fa-wifi"></i>
        <h3>Stay Connected</h3>
        <p>Complimentary Wi‑Fi in rooms and public spaces, plus flat-screen TVs for downtime.</p>
      </div>
    </div>
  </div>
</section>

<!-- Rooms & Spaces -->
<section class="section">
  <div class="container">
    <div class="about-split villa-rooms-split">
      <div class="about-media" style="min-height:360px;">
        <img src="<?= e(url('assets/images/villa/gallery-01.jpg')) ?>" alt="Mountain-view bedroom at Affinity Villa" style="height:100%;width:100%;object-fit:cover;">
      </div>
      <div class="villa-prose">
        <span class="eyebrow">Rooms &amp; Spaces</span>
        <h2 class="section-title">Designed for Rest, Views &amp; Togetherness</h2>
        <p>
          Affinity Villa Dikoya offers <strong>four guest bedrooms</strong> with private bathrooms, mountain outlooks, and thoughtfully arranged interiors. Rooms feature private furnished balconies or patio access, soundproofing for peaceful nights, free toiletries, towels, and comfortable bedding. Deluxe double and family-style room layouts make it easy to host couples, parents with children, or a mixed group of friends.
        </p>
        <p>
          Beyond the bedrooms, shared living and dining spaces give everyone room to gather. Separate sitting areas, desks for light work, tea and kettle facilities, and closets for longer stays keep the villa practical as well as beautiful. The architecture — with its distinctive A-frame silhouette, wraparound terraces, and hillside setting — is as memorable as the views themselves.
        </p>
        <ul class="villa-checklist">
          <li><i class="fa-solid fa-circle-check"></i> Mountain-view rooms with large windows and natural light</li>
          <li><i class="fa-solid fa-circle-check"></i> Private bathrooms with showers and complimentary toiletries</li>
          <li><i class="fa-solid fa-circle-check"></i> Furnished balconies / terraces on multiple levels</li>
          <li><i class="fa-solid fa-circle-check"></i> Separate sitting and dining areas for group comfort</li>
          <li><i class="fa-solid fa-circle-check"></i> Garden spaces and outdoor dining / BBQ terrace</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Photo Gallery -->
<section class="section section-mint">
  <div class="container">
    <div class="villa-section-intro">
      <span class="eyebrow">Photo Gallery</span>
      <h2 class="section-title">Inside Affinity Villa Dikoya</h2>
      <p>
        Explore real photographs of the villa — from the aerial hillside setting and twilight terraces to bright mountain-view bedrooms and relaxed interiors. These images reflect the same property listed as Affinity Villa Dikoya on major travel platforms, so what you see is what you book.
      </p>
    </div>

    <div class="villa-gallery" id="villaGallery">
      <?php foreach ($gallery as $i => $photo): ?>
        <button type="button"
                class="villa-gallery-item <?= $i === 0 ? 'featured' : '' ?>"
                data-gallery-index="<?= $i ?>"
                aria-label="Open photo: <?= e($photo['label']) ?>">
          <img src="<?= e(url($photo['src'])) ?>"
               alt="<?= e($photo['label']) ?>"
               loading="<?= $i < 3 ? 'eager' : 'lazy' ?>"
               onerror="this.src='<?= e(url('assets/images/hero-villa.jpg')) ?>'">
          <span class="villa-gallery-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
          <span class="villa-gallery-caption"><?= e($photo['label']) ?></span>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Gallery Lightbox -->
<div class="villa-lightbox" id="villaLightbox" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-label="Villa photo viewer">
  <div class="villa-lightbox-backdrop" data-lightbox-close></div>
  <button type="button" class="villa-lightbox-close" data-lightbox-close aria-label="Close photo viewer">
    <i class="fa-solid fa-xmark"></i>
  </button>
  <button type="button" class="villa-lightbox-nav prev" id="lightboxPrev" aria-label="Previous photo">
    <i class="fa-solid fa-chevron-left"></i>
  </button>
  <button type="button" class="villa-lightbox-nav next" id="lightboxNext" aria-label="Next photo">
    <i class="fa-solid fa-chevron-right"></i>
  </button>
  <div class="villa-lightbox-stage">
    <img src="" alt="" id="lightboxImage">
    <div class="villa-lightbox-tools">
      <button type="button" id="lightboxZoomOut" aria-label="Zoom out"><i class="fa-solid fa-minus"></i></button>
      <button type="button" id="lightboxZoomReset" aria-label="Reset zoom"><i class="fa-solid fa-compress"></i></button>
      <button type="button" id="lightboxZoomIn" aria-label="Zoom in"><i class="fa-solid fa-plus"></i></button>
    </div>
    <p class="villa-lightbox-caption" id="lightboxCaption"></p>
    <p class="villa-lightbox-counter" id="lightboxCounter"></p>
  </div>
</div>

<script>
window.VILLA_GALLERY = <?= json_encode(array_map(static function ($photo) {
    return [
        'src' => url($photo['src']),
        'label' => $photo['label'],
    ];
}, $gallery), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
</script>

<!-- Location -->
<section class="section">
  <div class="container">
    <div class="about-split">
      <div class="villa-prose">
        <span class="eyebrow">Location &amp; Exploring</span>
        <h2 class="section-title">Gateway to Hatton's Iconic Locales</h2>
        <p>
          Affinity Villa Dikoya places you in the centre of Sri Lanka's hill-country story. From the villa you can reach <strong>Christ Church Warleigh</strong> and the tranquil waters of <strong>Castlereagh Reservoir</strong> in roughly 15–20 minutes — ideal for lakeside walks, quiet heritage visits, and golden-hour photography among tea estates.
        </p>
        <p>
          Day trips open easily from here: cascading <strong>Aberdeen Falls</strong>, the pilgrim trail toward <strong>Adam's Peak (Sri Pada)</strong> via Nallathanniya, and the scenic drive toward Talawakelle's Devon and St Clair's Falls on the way to Nuwara Eliya. After each adventure, return to your own terraces, hot showers, and a private mountain home rather than a crowded hotel lobby.
        </p>
        <p>
          Free on-site self parking makes self-drive itineraries simple, while tuk-tuks and local transfers from Hatton town or the railway station are easy to arrange. English is spoken at the property, and our team is happy to help with directions, timing tips, and chef arrangements before you arrive.
        </p>
      </div>
      <div style="display:grid;gap:14px;">
        <div class="about-media" style="height:220px;">
          <img src="<?= e(url('assets/images/villa/gallery-07.jpg')) ?>" alt="Affinity Villa hillside setting" style="height:100%;width:100%;object-fit:cover;">
        </div>
        <div class="card" style="padding:18px;background:var(--mint-bg);">
          <h4 style="font-family:var(--font-sans);font-size:1rem;margin-bottom:10px;">Nearby Distances</h4>
          <ul class="villa-checklist" style="margin:0;">
            <li><i class="fa-solid fa-location-dot"></i> Christ Church Warleigh — ~6 km</li>
            <li><i class="fa-solid fa-location-dot"></i> Castlereagh Reservoir — ~6 km</li>
            <li><i class="fa-solid fa-location-dot"></i> Hatton town &amp; railway — short drive</li>
            <li><i class="fa-solid fa-location-dot"></i> Adam's Peak trailhead — about 1 hour</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Amenities -->
<section class="section section-mint">
  <div class="container">
    <div class="villa-section-intro">
      <span class="eyebrow">Features &amp; Amenities</span>
      <h2 class="section-title">Everything Included in Your Stay</h2>
      <p>
        Comfort and convenience inspired by how guests experience Affinity Villa Dikoya — mountain views, private spaces, free connectivity, and thoughtful hospitality that lets you settle in quickly and stay longer with ease.
      </p>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px;">
      <div class="card">
        <h3 style="font-size:1.25rem;margin-bottom:16px;"><i class="fa-solid fa-house-chimney" style="color:var(--green);margin-right:8px;"></i> Villa Spaces</h3>
        <ul class="villa-checklist">
          <li><i class="fa-solid fa-circle-check"></i> Four guest bedrooms</li>
          <li><i class="fa-solid fa-circle-check"></i> Private bathrooms with showers</li>
          <li><i class="fa-solid fa-circle-check"></i> Furnished balconies &amp; terraces</li>
          <li><i class="fa-solid fa-circle-check"></i> Separate sitting &amp; dining areas</li>
          <li><i class="fa-solid fa-circle-check"></i> Shared kitchen / on-site cooking</li>
          <li><i class="fa-solid fa-circle-check"></i> Garden &amp; outdoor lounge spaces</li>
        </ul>
      </div>

      <div class="card">
        <h3 style="font-size:1.25rem;margin-bottom:16px;"><i class="fa-solid fa-utensils" style="color:var(--green);margin-right:8px;"></i> Dining &amp; Convenience</h3>
        <ul class="villa-checklist">
          <li><i class="fa-solid fa-circle-check"></i> Free Wi‑Fi (rooms &amp; public areas)</li>
          <li><i class="fa-solid fa-circle-check"></i> Chef service on request</li>
          <li><i class="fa-solid fa-circle-check"></i> Electric kettle &amp; tea facilities</li>
          <li><i class="fa-solid fa-circle-check"></i> BBQ / outdoor dining terrace</li>
          <li><i class="fa-solid fa-circle-check"></i> Flat-screen TV in rooms</li>
          <li><i class="fa-solid fa-circle-check"></i> Desk / laptop-friendly workspace</li>
        </ul>
      </div>

      <div class="card">
        <h3 style="font-size:1.25rem;margin-bottom:16px;"><i class="fa-solid fa-sparkles" style="color:var(--green);margin-right:8px;"></i> Comfort &amp; Care</h3>
        <ul class="villa-checklist">
          <li><i class="fa-solid fa-circle-check"></i> Mountain views &amp; garden setting</li>
          <li><i class="fa-solid fa-circle-check"></i> Free private / self parking</li>
          <li><i class="fa-solid fa-circle-check"></i> Soundproofed rooms</li>
          <li><i class="fa-solid fa-circle-check"></i> Free toiletries, towels &amp; linens</li>
          <li><i class="fa-solid fa-circle-check"></i> Iron / ironing board on request</li>
          <li><i class="fa-solid fa-circle-check"></i> Family-friendly, child-welcome stay</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Good to Know -->
<section class="section">
  <div class="container">
    <div class="villa-section-intro">
      <span class="eyebrow">Good to Know</span>
      <h2 class="section-title">Stay Details &amp; House Notes</h2>
      <p>
        A clear plan helps your arrival feel effortless. Please review the villa timings and house notes below, then reserve your dates online or call us directly if you need help choosing the right length of stay for your group.
      </p>
    </div>

    <div class="villa-info-grid">
      <div class="card" style="padding:18px;background:var(--mint-bg);">
        <strong style="color:var(--navy);display:block;margin-bottom:6px;">Check-in</strong>
        <p style="margin:0;font-size:0.92rem;">13:00 – 22:00. The main guest checking in should be at least 18 years old.</p>
      </div>
      <div class="card" style="padding:18px;background:var(--mint-bg);">
        <strong style="color:var(--navy);display:block;margin-bottom:6px;">Check-out</strong>
        <p style="margin:0;font-size:0.92rem;">07:00 – 11:00, so you can start early for Adam's Peak or waterfall day trips.</p>
      </div>
      <div class="card" style="padding:18px;background:var(--mint-bg);">
        <strong style="color:var(--navy);display:block;margin-bottom:6px;">Address</strong>
        <p style="margin:0;font-size:0.92rem;">Mandakini Lands, 53, Ottery Road, Dickoya, Hatton, Central Province, Sri Lanka.</p>
      </div>
      <div class="card" style="padding:18px;background:var(--mint-bg);">
        <strong style="color:var(--navy);display:block;margin-bottom:6px;">Breakfast</strong>
        <p style="margin:0;font-size:0.92rem;">Breakfast is not automatically included; use the kitchen or arrange chef service in advance.</p>
      </div>
      <div class="card" style="padding:18px;background:var(--mint-bg);">
        <strong style="color:var(--navy);display:block;margin-bottom:6px;">Children</strong>
        <p style="margin:0;font-size:0.92rem;">Children of all ages are welcome. Tell us your guest mix when booking for the best room plan.</p>
      </div>
      <div class="card" style="padding:18px;background:var(--mint-bg);">
        <strong style="color:var(--navy);display:block;margin-bottom:6px;">Languages</strong>
        <p style="margin:0;font-size:0.92rem;">English is spoken. Contact us on phone or WhatsApp for directions and special requests.</p>
      </div>
    </div>

    <div style="margin-top:40px;background:var(--navy);color:#fff;border-radius:var(--radius-lg);padding:34px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:20px;">
      <div style="max-width:640px;">
        <h3 style="color:#fff;font-size:1.5rem;margin-bottom:8px;">Reserve Affinity Villa Dikoya</h3>
        <p style="color:rgba(255,255,255,0.85);margin:0;text-align:justify;">
          One exclusive villa for your whole group · From LKR <?= number_format((float)$villa['price_per_night']) ?> / night · Call <strong>+94 77 755 4542</strong> or check live availability online and lock in your Dickoya dates today.
        </p>
      </div>
      <a href="<?= e(url('booking.php?villa_id=' . (int)$villa['id'])) ?>" class="btn btn-primary">
        Check Availability <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>
  </div>
</section>

</div>

<style>
.villa-page p {
  text-align: justify;
  text-justify: inter-word;
  hyphens: auto;
}
.villa-prose {
  max-width: 760px;
}
.villa-prose p,
.villa-section-intro p,
.villa-highlight p,
.villa-page .card p {
  text-align: justify;
  text-justify: inter-word;
}
.villa-prose p {
  margin-bottom: 16px;
  line-height: 1.75;
}
.villa-section-intro {
  text-align: center;
  max-width: 760px;
  margin: 0 auto 42px;
}
.villa-section-intro .section-title {
  text-align: center;
}
.villa-section-intro p {
  margin-top: 8px;
}
.villa-highlights {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-top: 28px;
}
.villa-highlight {
  padding: 22px 18px;
}
.villa-highlight i {
  font-size: 1.45rem;
  color: var(--green);
  margin-bottom: 10px;
}
.villa-highlight h3 {
  font-family: var(--font-sans);
  font-size: 1.02rem;
  margin-bottom: 8px;
}
.villa-highlight p {
  font-size: 0.88rem;
  margin: 0;
  color: var(--text-body);
}
.villa-checklist {
  list-style: none;
  display: grid;
  gap: 10px;
  font-size: 0.94rem;
  margin-top: 8px;
}
.villa-checklist i {
  color: var(--green);
  margin-right: 8px;
}
.villa-rooms-split,
.villa-life-split {
  align-items: center;
}
.villa-life-media {
  min-height: 420px;
  height: 100%;
  border-radius: var(--radius-lg);
  overflow: hidden;
  box-shadow: var(--shadow-md);
}
.villa-info-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 14px;
}
.villa-gallery {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}
.villa-gallery-item {
  position: relative;
  margin: 0;
  padding: 0;
  border: none;
  cursor: zoom-in;
  border-radius: var(--radius-md);
  overflow: hidden;
  min-height: 180px;
  background: #0b1f2f;
  box-shadow: var(--shadow-sm);
  display: block;
  width: 100%;
  text-align: left;
  font: inherit;
  color: inherit;
}
.villa-gallery-item.featured {
  grid-column: span 2;
  grid-row: span 2;
  min-height: 380px;
}
.villa-gallery-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.55s ease;
  display: block;
}
.villa-gallery-item:hover img,
.villa-gallery-item:focus-visible img {
  transform: scale(1.05);
}
.villa-gallery-item:focus-visible {
  outline: 3px solid var(--green-bright);
  outline-offset: 2px;
}
.villa-gallery-zoom {
  position: absolute;
  top: 12px;
  right: 12px;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: rgba(7, 23, 40, 0.72);
  color: #fff;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.25s ease;
  z-index: 2;
}
.villa-gallery-item:hover .villa-gallery-zoom,
.villa-gallery-item:focus-visible .villa-gallery-zoom {
  opacity: 1;
}
.villa-gallery-caption {
  position: absolute;
  left: 0;
  right: 0;
  bottom: 0;
  padding: 28px 14px 12px;
  background: linear-gradient(180deg, transparent, rgba(7, 23, 40, 0.88));
  color: #fff;
  font-size: 0.82rem;
  font-weight: 600;
  text-align: left;
}

/* Lightbox */
.villa-lightbox[hidden] { display: none; }
.villa-lightbox {
  position: fixed;
  inset: 0;
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
}
.villa-lightbox-backdrop {
  position: absolute;
  inset: 0;
  background: rgba(4, 14, 24, 0.92);
  cursor: zoom-out;
}
.villa-lightbox-stage {
  position: relative;
  z-index: 2;
  max-width: min(1100px, 92vw);
  max-height: 88vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
}
.villa-lightbox-stage img {
  max-width: 92vw;
  max-height: 72vh;
  object-fit: contain;
  border-radius: 12px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45);
  transform-origin: center center;
  transition: transform 0.2s ease;
  user-select: none;
  background: #0b1f2f;
}
.villa-lightbox-caption,
.villa-lightbox-counter {
  color: rgba(255, 255, 255, 0.9);
  text-align: center;
  margin: 0;
  max-width: 90vw;
}
.villa-lightbox-caption {
  font-weight: 600;
  font-size: 0.95rem;
}
.villa-lightbox-counter {
  font-size: 0.8rem;
  color: rgba(255, 255, 255, 0.6);
}
.villa-lightbox-close,
.villa-lightbox-nav,
.villa-lightbox-tools button {
  border: none;
  cursor: pointer;
  color: #fff;
  background: rgba(255, 255, 255, 0.12);
  border: 1px solid rgba(255, 255, 255, 0.18);
  backdrop-filter: blur(8px);
}
.villa-lightbox-close {
  position: absolute;
  top: 18px;
  right: 18px;
  z-index: 3;
  width: 44px;
  height: 44px;
  border-radius: 50%;
  font-size: 1.2rem;
}
.villa-lightbox-nav {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  z-index: 3;
  width: 48px;
  height: 48px;
  border-radius: 50%;
  font-size: 1.1rem;
}
.villa-lightbox-nav.prev { left: 18px; }
.villa-lightbox-nav.next { right: 18px; }
.villa-lightbox-close:hover,
.villa-lightbox-nav:hover,
.villa-lightbox-tools button:hover {
  background: var(--green);
  border-color: var(--green);
}
.villa-lightbox-tools {
  display: flex;
  gap: 8px;
  z-index: 3;
}
.villa-lightbox-tools button {
  width: 40px;
  height: 40px;
  border-radius: 10px;
}
body.lightbox-open {
  overflow: hidden;
}
@media (max-width: 960px) {
  .villa-highlights { grid-template-columns: 1fr 1fr; }
  .villa-info-grid { grid-template-columns: 1fr 1fr; }
  .villa-gallery { grid-template-columns: 1fr 1fr; }
  .villa-gallery-item.featured { grid-column: span 2; grid-row: span 1; min-height: 260px; }
  .villa-lightbox-nav.prev { left: 8px; }
  .villa-lightbox-nav.next { right: 8px; }
}
@media (max-width: 560px) {
  .villa-highlights,
  .villa-info-grid,
  .villa-gallery { grid-template-columns: 1fr; }
  .villa-gallery-item.featured { grid-column: span 1; min-height: 220px; }
  .villa-page p { text-align: left; }
  .villa-gallery-zoom { opacity: 1; }
}
</style>

<script>
(function () {
  const photos = window.VILLA_GALLERY || [];
  const lightbox = document.getElementById('villaLightbox');
  const imageEl = document.getElementById('lightboxImage');
  const captionEl = document.getElementById('lightboxCaption');
  const counterEl = document.getElementById('lightboxCounter');
  if (!lightbox || !imageEl || !photos.length) return;

  let index = 0;
  let scale = 1;

  const applyZoom = () => {
    imageEl.style.transform = `scale(${scale})`;
  };

  const show = (i) => {
    index = (i + photos.length) % photos.length;
    scale = 1;
    const photo = photos[index];
    imageEl.src = photo.src;
    imageEl.alt = photo.label;
    captionEl.textContent = photo.label;
    counterEl.textContent = `${index + 1} / ${photos.length}`;
    applyZoom();
  };

  const open = (i) => {
    show(i);
    lightbox.hidden = false;
    lightbox.setAttribute('aria-hidden', 'false');
    document.body.classList.add('lightbox-open');
  };

  const close = () => {
    lightbox.hidden = true;
    lightbox.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('lightbox-open');
    scale = 1;
    applyZoom();
  };

  document.querySelectorAll('#villaGallery [data-gallery-index]').forEach((btn) => {
    btn.addEventListener('click', () => open(Number(btn.dataset.galleryIndex) || 0));
  });

  lightbox.querySelectorAll('[data-lightbox-close]').forEach((el) => {
    el.addEventListener('click', close);
  });

  document.getElementById('lightboxPrev')?.addEventListener('click', () => show(index - 1));
  document.getElementById('lightboxNext')?.addEventListener('click', () => show(index + 1));
  document.getElementById('lightboxZoomIn')?.addEventListener('click', () => {
    scale = Math.min(3, scale + 0.25);
    applyZoom();
  });
  document.getElementById('lightboxZoomOut')?.addEventListener('click', () => {
    scale = Math.max(1, scale - 0.25);
    applyZoom();
  });
  document.getElementById('lightboxZoomReset')?.addEventListener('click', () => {
    scale = 1;
    applyZoom();
  });

  imageEl.addEventListener('dblclick', () => {
    scale = scale > 1 ? 1 : 2;
    applyZoom();
  });

  document.addEventListener('keydown', (e) => {
    if (lightbox.hidden) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowLeft') show(index - 1);
    if (e.key === 'ArrowRight') show(index + 1);
    if (e.key === '+' || e.key === '=') {
      scale = Math.min(3, scale + 0.25);
      applyZoom();
    }
    if (e.key === '-' || e.key === '_') {
      scale = Math.max(1, scale - 0.25);
      applyZoom();
    }
  });
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

