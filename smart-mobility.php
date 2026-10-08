<?php
$pageTitle = 'Smart Mobility Indicators | Smart Iskandar Puteri';
$activePage = 'domains';
$pageStyles = ['css/governance.css', 'css/domain-themes.css', 'css/indicator-layout.css'];
$categories = ['Smart Parking', 'Electric Mobility', 'Active & Sustainable Mobility', 'Intelligent Transportation'];
$indicators = [
  ['Digital Parking Payment', 0, 'fa-mobile-screen-button', 'Availability of electronic parking payment services.'],
  ['Smart Parking Accessibility', 0, 'fa-square-parking', 'Access to digital parking facilities and services.'],
  ['EV Charging Infrastructure', 1, 'fa-charging-station', 'Availability and coverage of EV charging stations.'],
  ['EV Parking Facilities', 1, 'fa-car', 'Provision of designated EV parking facilities.'],
  ['Cycling Lane Infrastructure', 2, 'fa-bicycle', 'Availability and length of dedicated bicycle lanes.'],
  ['Bicycle Lane Lighting', 2, 'fa-lightbulb', 'Coverage of illuminated bicycle routes.'],
  ['Solar-Powered Road Signage', 2, 'fa-solar-panel', 'Adoption of solar-powered road signage.'],
  ['Intelligent Traffic Light System', 3, 'fa-traffic-light', 'Implementation of intelligent traffic-management technology.'],
  ['Integrated Traffic Monitoring', 3, 'fa-display', 'Availability of centralised traffic monitoring capabilities.'],
];
$initiatives = [
  ['ParkMax@MBIP Smart Parking', 'fa-square-parking', 'Digital parking services allowing users to pay parking charges, purchase e-coupons and manage their parking balance through a mobile application.', 'Available since April 2024.', 'Digital Parking Payment; Smart Parking Accessibility.'],
  ['EV Charging Infrastructure', 'fa-charging-station', 'Charging facilities supporting electric vehicle adoption and easier access to charging services.', 'MBIP programme figure supplied for this portal: 57 EV charging stations identified and provided. This is not a current achievement value for these proposed indicators.', 'EV Charging Infrastructure; EV Parking Facilities.'],
  ['Illuminated Bicycle Lanes', 'fa-bicycle', 'Cycling-route lighting to improve visibility and support safer cycling, particularly at night.', 'MBIP programme figure supplied for this portal: a 35 km cycling route equipped with blue lighting. This is not a current achievement value for these proposed indicators.', 'Cycling Lane Infrastructure; Bicycle Lane Lighting.'],
  ['MBIP Intelligent Traffic Light System (MBIPITS)', 'fa-traffic-light', 'A smart traffic-management initiative intended to improve urban traffic operations.', 'Listed under Smart Infrastructure and cross-referenced here for its relevance to mobility.', 'Intelligent Traffic Light System; Integrated Traffic Monitoring.'],
];
require __DIR__ . '/includes/header.php';
?>
<main class="governance-page domain-theme domain-mobility">
  <div class="indicator-domain-hero domain-hero-illustrated">
    <div class="container">
      <?php portal_breadcrumb([['Domains', 'domains.php'], ['Smart Mobility', null]], false); ?>
      <section class="governance-banner" aria-labelledby="governance-title">
        <div class="governance-banner-copy">
          <div class="governance-title-row"><span class="governance-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>
            <div><span class="eyebrow">Featured domain</span>
              <h1 id="governance-title">Smart Mobility</h1>
            </div>
          </div>
          <p>Enhancing connectivity and accessibility through intelligent transportation, sustainable mobility solutions and digital services for a more efficient and connected Iskandar Puteri.</p>
          <div class="governance-summary">
            <div class="governance-stat"><i class="fa-solid fa-chart-column" aria-hidden="true"></i><span><strong>9</strong> Proposed Indicators</span></div>
            <div class="governance-stat"><i class="fa-solid fa-layer-group" aria-hidden="true"></i><span><strong>4</strong> Categories</span></div>
            <div class="governance-stat"><i class="fa-solid fa-flag" aria-hidden="true"></i><span><strong>4</strong> Related Initiatives</span></div>
            <a class="solid-button glass-button" href="#related-governance">View Related Initiatives <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          </div>
        </div>


        <div class="domain-hero-illustration" aria-hidden="true"><svg viewBox="4 167 1885 604" preserveAspectRatio="xMaxYMax meet" xmlns="http://www.w3.org/2000/svg">
          <image href="images/mobility-skyline.png?v=<?= filemtime(__DIR__ . '/images/mobility-skyline.png') ?>" width="1916" height="771" />
        </svg></div>
      </section>

    </div>
  </div>
  <div class="container">
    <section class="governance-explorer" aria-labelledby="indicators-title">
      <div class="governance-results">
        <div class="governance-results-heading">
          <div><span class="eyebrow">Connected and sustainable travel</span>
            <h2 id="indicators-title">Explore Indicators</h2>
            <p>Proposed measurable indicators based on programme activities. These are not verified official MBIP/MS ISO indicator titles. Definitions, totals and status data are pending confirmation.</p>
          </div>
          <div class="indicator-category-select"><label for="indicator-category">Category</label><select id="indicator-category" aria-controls="governance-indicators">
              <option value="all">All categories</option><?php foreach ($categories as $categoryIndex => $category): ?><option value="<?= $categoryIndex ?>"><?= htmlspecialchars($category) ?></option><?php endforeach; ?>
            </select></div>
          <div class="governance-search">
            <p id="indicator-count" role="status" aria-live="polite">Showing 9 of 9 proposed indicators</p><label for="indicator-search" class="visually-hidden">Search indicators</label>
            <div><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input type="search" id="indicator-search" placeholder="Search indicators…" aria-controls="governance-indicators"></div>
          </div>
        </div>
        <div class="governance-indicators" id="governance-indicators">
          <?php foreach ($indicators as [$name, $categoryIndex, $icon, $description]): ?>
            <article class="governance-indicator" id="<?= strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $name), '-')) ?>" data-category="<?= $categoryIndex ?>">
              <div class="indicator-card-summary">
                <div class="indicator-title"><span class="governance-icon"><i class="fa-solid <?= $icon ?>" aria-hidden="true"></i></span>
                  <h3><?= htmlspecialchars($name) ?></h3>
                </div>
                <span class="indicator-label">Category</span><span class="indicator-category"><?= htmlspecialchars($categories[$categoryIndex]) ?></span>
                <p><?= htmlspecialchars($description) ?></p>
                <?php if ($name === 'Intelligent Traffic Light System'): ?><a class="indicator-detail-link" href="intelligent-traffic-light.php">View indicator details <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a><?php endif; ?>
                <div class="indicator-metrics">
                  <span class="indicator-status"><span aria-hidden="true"></span>Proposed indicator</span>
                  <div class="indicator-progress-label"><span>Progress preview</span><span>Sample 100%</span></div>
                  <div class="indicator-progress" aria-hidden="true"><span></span></div>
                  <small>Illustrative only · official dataset pending confirmation</small>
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
        <p>Explore initiatives supporting Smart Mobility.</p>
      </div>
      <div class="row g-3">
        <?php foreach ($initiatives as [$initiative, $initiativeIcon, $initiativeDescription, $context, $related]): ?>
          <div class="col-md-6">
            <article class="governance-related-card h-100"><span class="governance-icon"><i class="fa-solid <?= $initiativeIcon ?>" aria-hidden="true"></i></span>
              <div>
                <h3><?= htmlspecialchars($initiative) ?></h3>
                <p><?= htmlspecialchars($initiativeDescription) ?></p>
                <p class="mt-3"><?= htmlspecialchars($context) ?></p>
                <p class="mt-3"><strong>Related proposed indicators:</strong> <?= htmlspecialchars($related) ?></p>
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
      document.querySelector('#indicator-count').textContent = `Showing ${count} of ${cards.length} proposed indicators`;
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