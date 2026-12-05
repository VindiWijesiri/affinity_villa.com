<?php
$pageTitle = 'Attractions & Villa Facilities — Affinity Villa Dickoya';
require_once __DIR__ . '/includes/header.php';

$showcaseItems = [
    [
        'category' => 'attraction',
        'badge'    => '20 Minutes Drive',
        'title'    => 'Castlereagh Reservoir',
        'subtitle' => 'Bogawantalawa Valley Lake & Tea Estates',
        'desc'     => 'A serene hydro-reservoir in the Bogawantalawa valley, ringed by emerald tea plantations and misty peaks — ideal for lakeside walks, kayaking, and sunrise reflections.',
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
        'img'      => url('assets/images/villa/gallery-04.jpg'),
        'fallback' => url('assets/images/villa-aerial.jpg'),
        'span'     => 'normal',
    ],
    [
        'category' => 'attraction',
        'badge'    => '15 Minutes Drive',
        'title'    => 'Christ Church Warleigh',
        'subtitle' => '1878 Granite Planters\' Church',
        'desc'     => 'A historic Anglican church built in 1878 above Castlereagh Reservoir, with granite walls, English stained glass, a pipe organ, and a churchyard from the planting era.',
        'img'      => 'https://images.unsplash.com/photo-1548625149-fc4a29cf7092?auto=format&fit=crop&w=900&q=80',
        'fallback' => url('assets/images/villa-aerial.jpg'),
        'span'     => 'normal',
    ],
    [
        'category' => 'facility',
        'badge'    => 'In-Villa Experience',
        'title'    => 'Four Bedrooms & Four Attached Bathrooms',
        'subtitle' => '24/7 Hot Water, Fresh Linens & Daily Housekeeping',
        'desc'     => 'Each bedroom is thoughtfully designed for restful sleep with crisp hotel linens, bath towels, and 24/7 hot water after cool highland days.',
        'img'      => url('assets/images/villa/gallery-01.jpg'),
        'fallback' => url('assets/images/villa-aerial.jpg'),
        'span'     => 'normal',
    ],
    [
        'category' => 'attraction',
        'badge'    => '45 Minutes Drive',
        'title'    => 'Aberdeen Falls',
        'subtitle' => '98-Metre Twin-Tier Waterfall',
        'desc'     => 'A dramatic 98-metre cascade on the Kehelgamu Oya near Ginigathhena, reached by a short forest walk — one of the hill country\'s most rewarding waterfall visits.',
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
        'title'    => "Adam's Peak (Sri Pada)",
        'subtitle' => 'Sacred Summit via Nallathanniya',
        'desc'     => 'Hatton is the classic gateway to Sri Pada. Drive to the Nallathanniya trailhead for the overnight pilgrimage climb to the 2,243 m sacred footprint summit.',
        'img'      => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=900&q=80',
        'fallback' => url('assets/images/attraction-castlereigh.jpg'),
        'span'     => 'normal',
    ],
    [
        'category' => 'facility',
        'badge'    => 'Lounge & Connectivity',
        'title'    => 'Spacious Living Room, Netflix & Free Wi-Fi',
        'subtitle' => 'Satellite TV, Ironing Board & Free Private Parking',
        'desc'     => 'Unwind after exploring Hatton in our warm living lounge with high-speed Wi-Fi, Netflix, satellite TV, and secure private on-site parking.',
        'img'      => url('assets/images/villa/gallery-06.jpg'),
        'fallback' => url('assets/images/hero-villa.jpg'),
        'span'     => 'normal',
    ],
    [
        'category' => 'attraction',
        'badge'    => '45–60 Minutes',
        'title'    => "Devon & St Clair's Falls",
        'subtitle' => 'Twin Cascades on the Hatton–Talawakelle Road',
        'desc'     => 'Stop for Devon Falls (97 m) and St Clair\'s — often called the Little Niagara of Sri Lanka — on the scenic drive between Hatton and Nuwara Eliya.',
        'img'      => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=900&q=80',
        'fallback' => url('assets/images/attraction-castlereigh.jpg'),
        'span'     => 'normal',
    ],
    [
        'category' => 'attraction',
        'badge'    => 'About 1 Hour',
        'title'    => 'Laxapana Falls',
        'subtitle' => '126-Metre Cascade near Maskeliya',
        'desc'     => 'One of Sri Lanka\'s tallest waterfalls, plunging on the Maskeliya Oya near Norton Bridge — a memorable day trip from Dickoya through tea-country valleys.',
        'img'      => 'https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?auto=format&fit=crop&w=900&q=80',
        'fallback' => url('assets/images/attraction-castlereigh.jpg'),
        'span'     => 'normal',
    ],
    [
        'category' => 'attraction',
        'badge'    => 'Nearby Walks',
        'title'    => 'Tea Estates & Pekoe Trail',
        'subtitle' => 'Working Plantations Around Hatton',
        'desc'     => 'Wander estate roads past factories, line houses, and kovils. Stages of the Pekoe Trail cross this country toward Norwood, Bogawantalawa, and Castlereagh views.',
        'img'      => url('assets/images/villa/gallery-08.jpg'),
        'fallback' => url('assets/images/attraction-castlereigh.jpg'),
        'span'     => 'wide',
    ],
];

$dayIdeas = [
    [
        'title' => 'Lakeside Morning',
        'time'  => 'Half day',
        'desc'  => 'Drive to Castlereagh Reservoir for misty reflections and a quiet walk, then visit Christ Church Warleigh on the Hatton–Norwood road before lunch back at the villa.',
    ],
    [
        'title' => 'Waterfall Circuit',
        'time'  => 'Full day',
        'desc'  => 'Combine Aberdeen Falls near Ginigathhena with roadside views of Devon and St Clair\'s Falls toward Talawakelle — return for a terrace BBQ as evening lights warm the hills.',
    ],
    [
        'title' => "Adam's Peak Overnight",
        'time'  => 'Night climb',
        'desc'  => 'Rest at Affinity Villa, transfer to Nallathanniya in the evening, climb Sri Pada for sunrise, then recover with hot showers and a quiet day on the veranda.',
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
  text-align: left;
}
.attractions-intro {
  max-width: 760px;
  margin: 0 auto 36px;
  text-align: center;
}
.attractions-intro p {
  text-align: justify;
  line-height: 1.75;
  margin-top: 10px;
}
.day-ideas {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
  margin-top: 28px;
}
.day-idea-card {
  padding: 24px 20px;
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  box-shadow: var(--shadow-sm);
}
.day-idea-card .time-pill {
  display: inline-block;
  font-size: 0.72rem;
  font-weight: 800;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: var(--green-dark);
  background: var(--mint-soft);
  padding: 5px 10px;
  border-radius: 999px;
  margin-bottom: 10px;
}
.day-idea-card h3 {
  font-family: var(--font-sans);
  font-size: 1.1rem;
  margin-bottom: 8px;
}
.day-idea-card p {
  font-size: 0.9rem;
  margin: 0;
  text-align: justify;
  line-height: 1.65;
}
.attractions-tips {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 18px;
  margin-top: 8px;
}
.attractions-tip {
  padding: 22px 20px;
  background: var(--mint-bg);
  border-radius: var(--radius-md);
  border: 1px solid var(--border);
}
.attractions-tip h3 {
  font-family: var(--font-sans);
  font-size: 1.05rem;
  margin-bottom: 8px;
}
.attractions-tip p {
  margin: 0;
  font-size: 0.9rem;
  text-align: justify;
  line-height: 1.65;
}
@media (max-width: 960px) {
  .bento-showcase { grid-template-columns: 1fr 1fr; }
  .bento-card.wide { grid-column: span 2; }
  .day-ideas { grid-template-columns: 1fr; }
  .attractions-tips { grid-template-columns: 1fr; }
  .attractions-intro p,
  .day-idea-card p,
  .attractions-tip p { text-align: left; }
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
    <p>Where Hatton's iconic mountain locales meet the comfort and signature facilities of Affinity Villa.</p>
  </div>
</section>

<section class="section section-mint">
  <div class="container">
    <div class="attractions-intro">
      <span class="eyebrow">Explore From the Villa</span>
      <h2 class="section-title">Hatton's Iconic Locales at Your Doorstep</h2>
      <p>
        Affinity Villa Dikoya places you in the heart of Sri Lanka's tea country. From Castlereagh Reservoir and Christ Church Warleigh to cascading waterfalls and the sacred climb of Adam's Peak, the hills around Hatton reward both short drives and full-day adventures. After each outing, return to your private terraces, hot showers, and a single exclusive villa that feels like home.
      </p>
      <p>
        Use the filters below to browse nearby attractions or focus on Affinity Villa's own spaces — bedrooms, kitchen, lounge, and outdoor dining — so you can plan both exploration and restful evenings with ease.
      </p>
    </div>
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

<section class="section section-mint">
  <div class="container">
    <div class="attractions-intro">
      <span class="eyebrow">Suggested Itineraries</span>
      <h2 class="section-title">Sample Days From Affinity Villa</h2>
      <p>
        These simple plans help first-time visitors balance sightseeing with rest. Adjust timings for weather, pilgrimage season, and your group's pace — our team can also share local tips when you book.
      </p>
    </div>

    <div class="day-ideas">
      <?php foreach ($dayIdeas as $idea): ?>
        <article class="day-idea-card">
          <span class="time-pill"><?= e($idea['time']) ?></span>
          <h3><?= e($idea['title']) ?></h3>
          <p><?= e($idea['desc']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="attractions-intro">
      <span class="eyebrow">Travel Tips</span>
      <h2 class="section-title">Make the Most of Your Dickoya Stay</h2>
    </div>
    <div class="attractions-tips">
      <div class="attractions-tip">
        <h3><i class="fa-solid fa-cloud-sun" style="color:var(--green);margin-right:8px;"></i> Weather &amp; Packing</h3>
        <p>Hill-country evenings are cool. Bring a light jacket, comfortable walking shoes for estate roads and waterfall paths, and layers for Adam's Peak if you climb overnight.</p>
      </div>
      <div class="attractions-tip">
        <h3><i class="fa-solid fa-car" style="color:var(--green);margin-right:8px;"></i> Getting Around</h3>
        <p>Free private parking makes self-drive easy. Tuk-tuks and private transfers from Hatton station are widely available — ask us for approximate timing to each attraction.</p>
      </div>
      <div class="attractions-tip">
        <h3><i class="fa-solid fa-camera" style="color:var(--green);margin-right:8px;"></i> Best Light</h3>
        <p>Castlereagh and the villa terraces are especially beautiful at sunrise and dusk. Waterfalls are dramatic after rain, but paths can be slippery — take care on short forest walks.</p>
      </div>
      <div class="attractions-tip">
        <h3><i class="fa-solid fa-utensils" style="color:var(--green);margin-right:8px;"></i> Meals After Exploring</h3>
        <p>Request chef service before arrival, cook in the shared kitchen, or plan a terrace BBQ after your day out. Hot showers and Wi‑Fi await when you return.</p>
      </div>
    </div>
  </div>
</section>

<section class="cta-banner" style="background-image:url('<?= e(url('assets/images/villa/gallery-07.jpg')) ?>');">
  <div class="container">
    <h2>Explore Hatton by Day, Relax at <em>Affinity Villa</em> by Night</h2>
    <p>Reserve Affinity Villa Dikoya — one exclusive 4-bedroom mountain sanctuary in the hill country.</p>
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
