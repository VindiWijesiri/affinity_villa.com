<?php
$pageTitle = 'Attractions & Villa Facilities — Affinity Villa Dickoya';
require_once __DIR__ . '/includes/header.php';

$showcaseItems = [
    [
        'category' => 'attraction',
        'badge'    => '30 Minutes Drive',
        'title'    => 'Castlereigh Reservoir',
        'subtitle' => 'Tranquil Emerald Lake & Tea Estates',
        'desc'     => 'A serene hydro-reservoir surrounded by rolling green tea plantations, misty hills, and peaceful lakeside trails — just 30 minutes from Affinity Villa.',
        'img'      => url('assets/images/attraction-castlereigh.jpg'),
        'fallback' => url('assets/images/hero-villa.jpg'),
        'span'     => 'wide',
    ],
    [
        'category' => 'facility',
        'badge'    => 'Villa Sanctuary',
        'title'    => 'Illuminated A-Frame Architecture & Veranda',
        'subtitle' => 'Spacious Veranda, Balcony & Mountain Views',
        'desc'     => 'Wake up to golden morning mist over Dickoya from your private balcony, or gather on the spacious veranda as twilight settles over the hills.',
        'img'      => url('assets/images/hero-villa.jpg'),
        'fallback' => url('assets/images/villa-aerial.jpg'),
        'span'     => 'normal',
    ],
    [
        'category' => 'attraction',
        'badge'    => '30 Minutes Drive',
        'title'    => 'Christ Church Dickoya',
        'subtitle' => 'Historic 19th-Century Stone Heritage',
        'desc'     => 'An iconic stone-built colonial church nestled amidst tall hill-country trees, offering quiet heritage charm and timeless architecture.',
        'img'      => 'https://images.unsplash.com/photo-1548625149-fc4a29cf7092?auto=format&fit=crop&w=900&q=80',
        'fallback' => url('assets/images/villa-aerial.jpg'),
        'span'     => 'normal',
    ],
    [
        'category' => 'facility',
        'badge'    => 'In-Villa Experience',
        'title'    => 'Four Bedrooms & Four Attached Bathrooms',
        'subtitle' => '24/7 Hot Water, Fresh Linens & Daily Housekeeping',
        'desc'     => 'Each bedroom is thoughtfully designed for restful sleep with crisp hotel linens changed every 2 days, bath towels, and 24/7 hot water.',
        'img'      => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=900&q=80',
        'fallback' => url('assets/images/villa-aerial.jpg'),
        'span'     => 'normal',
    ],
    [
        'category' => 'attraction',
        'badge'    => '1 Hour Drive',
        'title'    => 'Aberdeen Falls',
        'subtitle' => '98-Metre Cascading Jungle Waterfall',
        'desc'     => 'One of Sri Lanka\'s most dramatic waterfalls, plunging into a misty emerald pool surrounded by lush tropical forest.',
        'img'      => 'https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?auto=format&fit=crop&w=900&q=80',
        'fallback' => url('assets/images/attraction-castlereigh.jpg'),
        'span'     => 'normal',
    ],
    [
        'category' => 'facility',
        'badge'    => 'Dining & Culinary',
        'title'    => 'In-House Chef, Family Kitchen & BBQ Machine',
        'subtitle' => 'Indoor Dining Hall, Microwave, Kettle & Toaster',
        'desc'     => 'Savor authentic Sri Lankan feasts prepared by our in-house chef, cook together in the fully equipped family kitchen, or host a mountain BBQ night.',
        'img'      => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=900&q=80',
        'fallback' => url('assets/images/villa-aerial.jpg'),
        'span'     => 'wide',
    ],
    [
        'category' => 'attraction',
        'badge'    => '1 Hour Drive',
        'title'    => 'Nuwara Eliya — Little England',
        'subtitle' => 'Tea Plantations, Gregory Lake & Cool Climate',
        'desc'     => 'Journey an hour up into the heart of Sri Lanka\'s hill capital for scenic tea estates, botanical gardens, and misty mountain peaks.',
        'img'      => 'https://images.unsplash.com/photo-1586611292717-f828b167408c?auto=format&fit=crop&w=900&q=80',
        'fallback' => url('assets/images/attraction-castlereigh.jpg'),
        'span'     => 'normal',
    ],
    [
        'category' => 'facility',
        'badge'    => 'Lounge & Connectivity',
        'title'    => 'Spacious Living Room, Netflix & Free Wi-Fi',
        'subtitle' => 'Satellite TV, Ironing Board & Free Private Parking',
        'desc'     => 'Unwind after exploring Hatton in our warm living lounge with high-speed Wi-Fi, Netflix, satellite TV, and secure private on-site parking.',
        'img'      => url('assets/images/villa-aerial.jpg'),
        'fallback' => url('assets/images/hero-villa.jpg'),
        'span'     => 'normal',
    ],
];
?>

<style>
.filter-pills {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 10px;
  margin-bottom: 38px;
}
.filter-pill {
  padding: 10px 22px;
  border-radius: 999px;
  border: 1.5px solid var(--border);
  background: var(--white);
  color: var(--navy);
  font-weight: 700;
  font-size: 0.88rem;
  cursor: pointer;
  transition: var(--transition);
}
.filter-pill.active, .filter-pill:hover {
  background: var(--green);
  color: var(--white);
  border-color: var(--green);
}
.bento-showcase {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 22px;
}
.bento-card {
  position: relative;
  border-radius: var(--radius-lg);
  overflow: hidden;
  min-height: 360px;
  display: flex;
  align-items: flex-end;
  box-shadow: var(--shadow-md);
  transition: var(--transition);
}
.bento-card.wide {
  grid-column: span 2;
}
.bento-card img {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.65s ease;
}
.bento-card:hover img {
  transform: scale(1.07);
}
.bento-card::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, rgba(7, 23, 40, 0.1) 20%, rgba(7, 23, 40, 0.92) 100%);
}
.bento-body {
  position: relative;
  z-index: 2;
  padding: 26px;
  color: #fff;
}
.bento-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 5px 13px;
  border-radius: 999px;
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  margin-bottom: 10px;
}
.bento-badge.attraction {
  background: rgba(53, 155, 36, 0.92);
  color: #fff;
}
.bento-badge.facility {
  background: rgba(255, 255, 255, 0.92);
  color: var(--navy);
}
.bento-body h3 {
  color: #fff;
  font-size: 1.45rem;
  margin-bottom: 4px;
}
.bento-sub {
  color: #a6e69c;
  font-size: 0.86rem;
  font-weight: 600;
  margin-bottom: 8px;
}
.bento-body p {
  font-size: 0.9rem;
  color: rgba(255, 255, 255, 0.85);
}
@media (max-width: 960px) {
  .bento-showcase { grid-template-columns: 1fr 1fr; }
  .bento-card.wide { grid-column: span 2; }
}
@media (max-width: 640px) {
  .bento-showcase { grid-template-columns: 1fr; }
  .bento-card.wide { grid-column: span 1; }
}
</style>

<section class="page-banner" style="background-image:url('<?= e(url('assets/images/attraction-castlereigh.jpg')) ?>');">
  <div class="container">
    <span class="eyebrow" style="color:#8ce67c;">Attractions &amp; In-Villa Experiences</span>
    <h1>Discover Dickoya &amp; Villa Facilities</h1>
    <p>Where Hatton's iconic mountain locales meet the visual comfort and signature facilities of Affinity Villa.</p>
  </div>
</section>

<section class="section" id="facilities">
  <div class="container">
    <div class="filter-pills" role="tablist">
      <button type="button" class="filter-pill active" data-filter="all">All Experiences</button>
      <button type="button" class="filter-pill" data-filter="attraction"><i class="fa-solid fa-compass"></i> Nearby Attractions</button>
      <button type="button" class="filter-pill" data-filter="facility"><i class="fa-solid fa-house-chimney"></i> Villa Facilities &amp; Spaces</button>
    </div>

    <div class="bento-showcase" id="bentoGrid">
      <?php foreach ($showcaseItems as $item): ?>
        <article class="bento-card <?= $item['span'] === 'wide' ? 'wide' : '' ?>" data-cat="<?= e($item['category']) ?>">
          <img src="<?= e($item['img']) ?>" alt="<?= e($item['title']) ?>" onerror="this.src='<?= e($item['fallback']) ?>'">
          <div class="bento-body">
            <span class="bento-badge <?= e($item['category']) ?>">
              <i class="fa-solid <?= $item['category'] === 'attraction' ? 'fa-location-dot' : 'fa-sparkles' ?>"></i>
              <?= e($item['badge']) ?>
            </span>
            <h3><?= e($item['title']) ?></h3>
            <div class="bento-sub"><?= e($item['subtitle']) ?></div>
            <p><?= e($item['desc']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta-banner" style="background-image:url('<?= e(url('assets/images/hero-villa.jpg')) ?>');">
  <div class="container">
    <h2>Explore Hatton by Day, Relax at <em>Affinity Villa</em> by Night</h2>
    <p>Reserve your mountain sanctuary with up to three exclusive 4-bedroom villas available.</p>
    <a href="<?= e(url('booking.php')) ?>" class="btn btn-primary">
      Check Dates &amp; Availability <i class="fa-solid fa-arrow-right"></i>
    </a>
  </div>
</section>

<script>
document.querySelectorAll('.filter-pill').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.filter-pill').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const filter = btn.dataset.filter;
    document.querySelectorAll('#bentoGrid .bento-card').forEach(card => {
      card.style.display = (filter === 'all' || card.dataset.cat === filter) ? 'flex' : 'none';
    });
  });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
