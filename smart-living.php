<?php
$pageTitle = 'Smart Living Indicators | Smart Iskandar Puteri';
$activePage = 'domains';
$pageStyles = ['css/governance.css', 'css/domain-themes.css', 'css/indicator-layout.css'];
$categories = ['Health', 'Housing', 'Recreation', 'Safety', 'Sports & Recreation'];
$indicators = [
  ['Online Unified Health File', 0, 'fa-file-medical', 'Percentage of the population with an online unified health file accessible to healthcare providers.'],
  ['Medical Appointment', 0, 'fa-calendar-check', 'Remote medical appointments per 100,000 population.'],
  ['Real-time Air & Water Alert', 0, 'fa-bell', 'Percentage of the population with access to real-time air and water quality alerts.'],
  ['Smart Electric Meter', 1, 'fa-bolt', 'Percentage of households with smart energy meters.'],
  ['Smart Water Meter', 1, 'fa-droplet', 'Percentage of households with smart water meters.'],
  ['Online Booking', 2, 'fa-calendar-days', 'Percentage of public recreation services that can be booked online.'],
  ['Digital Surveillance / CCTV', 3, 'fa-video', 'Percentage of city area covered by digital surveillance cameras.'],
  ['Volunteer Smartphone Patrol', 3, 'fa-mobile-screen-button', 'Use and availability of smartphone-based community safety patrol.'],
  ['Fire Safety', 3, 'fa-fire-extinguisher', 'High-risk buildings with fire certificates.'],
  ['Fire & Rescue Response', 3, 'fa-truck', 'Fire and rescue response time.'],
  ['Crime Index', 3, 'fa-shield-halved', 'Crime index against the relevant threshold.'],
  ['Online Sports/Recreation Booking', 4, 'fa-person-running', 'Online bookings for sports and recreational activities.'],
  ['Digitalised Cultural Records', 4, 'fa-landmark', 'Percentage of cultural records digitised.'],
  ['E-Books', 4, 'fa-book-open', 'Number of public library e-book titles.'],
  ['Active Library Users', 4, 'fa-users', 'Percentage of the population who are active public library users.'],
];
$initiatives = [
  ['Smart Parking / ParkMax@MBIP', 'fa-square-parking', 'Launched on 1 April 2024, ParkMax@MBIP supports digital parking payments, e-coupon purchases and balance checking and updates.', 'Digital and convenient city services. No specific ISO indicator mapping is asserted.'],
  ['Smart Building Platform', 'fa-house-chimney', 'Integrates solar energy, water and electricity monitoring, the Rainwater Collection System (SPAH), and lighting sensors.', 'Smart housing and buildings, resource monitoring and efficient utilities.'],
  ['AI CCTV / Smart Surveillance', 'fa-video', 'AI CCTV supports city surveillance. The Iskandar Puteri Command and Control Centre (IPCCC) provides 24/7 monitoring of safety, traffic, disasters and other city incidents.', 'Relevant to digital surveillance and community safety; a suggested relationship rather than a confirmed indicator mapping.'],
  ['Smart, Low-Carbon & Sustainable Neighbourhoods', 'fa-tree', 'The Iskandar Puteri 2035 planning material discusses smart homes and sustainable neighbourhoods, including neighbourhood recycling associated with Smart People and Smart Living.', 'Quality of living, sustainable communities and neighbourhood participation.'],
];
require __DIR__ . '/includes/header.php';
?>
<main class="governance-page domain-theme domain-living">
  <div class="indicator-domain-hero domain-hero-illustrated">
    <div class="container">
      <?php portal_breadcrumb([['Domains', 'domains.php'], ['Smart Living', null]], false); ?>
      <section class="governance-banner" aria-labelledby="governance-title">
        <div class="governance-banner-copy">
          <div class="governance-title-row"><span class="governance-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>
            <div><span class="eyebrow">Featured domain</span>
              <h1 id="governance-title">Smart Living</h1>
            </div>
          </div>
          <p>Supporting healthier, safer and more convenient everyday living through connected health, housing, recreation and community services in Iskandar Puteri.</p>
          <div class="governance-summary">
            <div class="governance-stat"><i class="fa-solid fa-chart-column" aria-hidden="true"></i><span><strong>15</strong> Indicators</span></div>
            <div class="governance-stat"><i class="fa-solid fa-layer-group" aria-hidden="true"></i><span><strong>5</strong> Categories</span></div>
            <a class="solid-button glass-button" href="#related-governance">View Related Initiatives <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          </div>
        </div>

        <div class="domain-hero-illustration" aria-hidden="true"><svg viewBox="2 236 1637 511" preserveAspectRatio="xMaxYMax meet" xmlns="http://www.w3.org/2000/svg">
          <image href="images/living-skyline.png?v=<?= filemtime(__DIR__ . '/images/living-skyline.png') ?>" width="1672" height="747" />
        </svg></div>
      </section>

    </div>
  </div>
  <div class="container">
    <section class="governance-explorer" aria-labelledby="indicators-title">
      <div class="governance-results">
        <div class="governance-results-heading">
          <div><span class="eyebrow">Connected everyday living</span>
            <h2 id="indicators-title">Explore Indicators</h2>
            <p>Discover the key indicators for Smart Living.</p>
          </div>
          <div class="indicator-category-select"><label for="indicator-category">Category</label><select id="indicator-category" aria-controls="governance-indicators">
              <option value="all">All categories</option><?php foreach ($categories as $categoryIndex => $category): ?><option value="<?= $categoryIndex ?>"><?= htmlspecialchars($category) ?></option><?php endforeach; ?>
            </select></div>
          <div class="governance-search">
            <p id="indicator-count" role="status" aria-live="polite">Showing 15 of 15 indicators</p><label for="indicator-search" class="visually-hidden">Search indicators</label>
            <div><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input type="search" id="indicator-search" placeholder="Search indicators…" aria-controls="governance-indicators"></div>
          </div>
        </div>
        <div class="governance-indicators" id="governance-indicators">
          <?php foreach ($indicators as [$name, $categoryIndex, $icon, $description]): ?>
            <article class="governance-indicator" data-category="<?= $categoryIndex ?>">
              <div class="indicator-card-summary">
                <div class="indicator-title"><span class="governance-icon"><i class="fa-solid <?= $icon ?>" aria-hidden="true"></i></span>
                  <h3><?= htmlspecialchars($name) ?></h3>
                </div>
                <span class="indicator-label">Category</span><span class="indicator-category"><?= htmlspecialchars($categories[$categoryIndex]) ?></span>
                <p><?= htmlspecialchars($description) ?></p>
                <div class="indicator-metrics">
                  <span class="indicator-status"><span aria-hidden="true"></span>Awaiting data</span>
                  <div class="indicator-progress-label"><span>Progress preview</span><span>Sample 100%</span></div>
                  <div class="indicator-progress" aria-hidden="true"><span></span></div>
                  <small>Illustrative only · not a reported measurement</small>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
        <div id="indicator-empty" class="indicator-empty" hidden>
          <h3>No matching indicators</h3>
          <p>Try another keyword or category.</p><button class="outline-button" type="button" id="indicator-reset">Show all indicators</button>
        </div>
      </div>
    </section>

    <section class="governance-related" id="related-governance" aria-labelledby="related-title">
      <div class="section-heading"><span class="eyebrow">From planning to action</span>
        <h2 id="related-title">Related Initiatives</h2>
        <p>Explore initiatives supporting Smart Living.</p>
      </div>
      <div class="row g-3">
        <?php foreach ($initiatives as [$initiative, $initiativeIcon, $initiativeDescription, $relationship]): ?>
          <div class="col-md-6">
            <article class="governance-related-card h-100"><span class="governance-icon"><i class="fa-solid <?= $initiativeIcon ?>" aria-hidden="true"></i></span>
              <div>
                <h3><?= htmlspecialchars($initiative) ?></h3>
                <p><?= htmlspecialchars($initiativeDescription) ?></p>
                <p class="mt-3"><strong>Possible relationship:</strong> <?= htmlspecialchars($relationship) ?></p>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
</main>
<script>
  (() => {
    const search = document.querySelector('#indicator-search');
    const categorySelect = document.querySelector('#indicator-category');
    const cards = [...document.querySelectorAll('.governance-indicator')];
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('metrics-visible');
            observer.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.15
      });
      cards.forEach(card => observer.observe(card));
    } else {
      cards.forEach(card => card.classList.add('metrics-visible'));
    }

    function filter() {
      const selected = categorySelect.value;
      const words = search.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
      let count = 0;
      cards.forEach(card => {
        const matches = (selected === 'all' || card.dataset.category === selected) && words.every(word => card.textContent.toLowerCase().includes(word));
        card.hidden = !matches;
        if (matches) count++;
      });
      document.querySelector('#indicator-count').textContent = `Showing ${count} of ${cards.length} indicators`;
      document.querySelector('#indicator-empty').hidden = count > 0;
    }
    search.addEventListener('input', filter);
    categorySelect.addEventListener('change', filter);
    document.querySelector('#indicator-reset').addEventListener('click', () => {
      search.value = '';
      categorySelect.value = 'all';
      filter();
      search.focus();
    });
  })();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>