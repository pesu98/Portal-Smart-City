<?php
$pageTitle = 'Smart People Indicators | Smart Iskandar Puteri';
$activePage = 'domains';
$pageStyles = ['css/governance.css', 'css/domain-themes.css', 'css/indicator-layout.css'];
$categories = ['Digital Literacy & Education', 'Community Participation', 'Sustainability Education'];
$indicators = [
  ['Digital Literacy Participation', 0, 'fa-laptop', 'Participation in digital skills programmes.'],
  ['Robotics & Drone Training', 0, 'fa-robot', 'Participation in robotics and drone learning activities.'],
  ['Coding Skills Development', 0, 'fa-code', 'Participants completing coding programmes.'],
  ['Community Engagement', 1, 'fa-people-group', 'Participation in community development programmes.'],
  ['Digital Inclusion', 1, 'fa-universal-access', 'Accessibility of digital learning opportunities.'],
  ['Sustainability Education Participation', 2, 'fa-graduation-cap', 'Schools and students participating in sustainability education.'],
  ['Recycling Awareness', 2, 'fa-recycle', 'Participation in recycling awareness activities.'],
  ['Low-Carbon Lifestyle Education', 2, 'fa-leaf', 'Participation in low-carbon awareness programmes.'],
];
$initiatives = [
  ['Iskandar Robotics and Drone Zone (DRZ)', 'fa-robot', 'Empowering students and communities through robotics, drone technology, coding and practical digital learning.', 'Located in Medini and developed in collaboration with Iskandar Investment Berhad (IIB).', 'Robotics & Drone Training; Coding Skills Development; Digital Literacy Participation.'],
  ['Johor Sustainability Education', 'fa-leaf', 'Building environmental awareness among educators and students through recycling practices and low-carbon lifestyle education.', 'A collaboration involving MBIP, UTM, IRDA, JPNJ and SWM Environment.', 'Sustainability Education Participation; Recycling Awareness; Low-Carbon Lifestyle Education.'],
];
require __DIR__ . '/includes/header.php';
?>
<main class="governance-page domain-theme domain-people">
  <div class="indicator-domain-hero domain-hero-illustrated">
    <div class="container">
      <?php portal_breadcrumb([['Domains', 'domains.php'], ['Smart People', null]], false); ?>
      <section class="governance-banner" aria-labelledby="governance-title">
        <div class="governance-banner-copy">
          <div class="governance-title-row"><span class="governance-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>
            <div><span class="eyebrow">Featured domain</span>
              <h1 id="governance-title">Smart People</h1>
            </div>
          </div>
          <p>Empowering digitally literate, skilled and environmentally conscious communities through education, innovation and inclusive participation in Iskandar Puteri.</p>
          <div class="governance-summary">
            <div class="governance-stat"><i class="fa-solid fa-chart-column" aria-hidden="true"></i><span><strong>8</strong> Proposed Indicators</span></div>
            <div class="governance-stat"><i class="fa-solid fa-layer-group" aria-hidden="true"></i><span><strong>3</strong> Categories</span></div>
            <div class="governance-stat"><i class="fa-solid fa-flag" aria-hidden="true"></i><span><strong>2</strong> Featured Initiatives</span></div>
            <a class="solid-button glass-button" href="#related-governance">View Related Initiatives <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          </div>
        </div>

        <div class="domain-hero-illustration" aria-hidden="true"><svg viewBox="4 177 1873 589" preserveAspectRatio="xMaxYMax meet" xmlns="http://www.w3.org/2000/svg">
          <image href="images/people-skyline.png?v=<?= filemtime(__DIR__ . '/images/people-skyline.png') ?>" width="1916" height="766" />
        </svg></div>
      </section>

    </div>
  </div>
  <div class="container">
    <section class="governance-explorer" aria-labelledby="indicators-title">
      <div class="governance-results">
        <div class="governance-results-heading">
          <div><span class="eyebrow">Learning and participation</span>
            <h2 id="indicators-title">Explore Indicators</h2>
            <p>Proposed measurable indicators based on programme activities. Official indicator names and dataset are pending confirmation.</p>
          </div>
          <div class="indicator-category-select"><label for="indicator-category">Category</label><select id="indicator-category" aria-controls="governance-indicators">
              <option value="all">All categories</option><?php foreach ($categories as $categoryIndex => $category): ?><option value="<?= $categoryIndex ?>"><?= htmlspecialchars($category) ?></option><?php endforeach; ?>
            </select></div>
          <div class="governance-search">
            <p id="indicator-count" role="status" aria-live="polite">Showing 8 of 8 proposed indicators</p><label for="indicator-search" class="visually-hidden">Search indicators</label>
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
        <p>Explore initiatives supporting Smart People.</p>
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