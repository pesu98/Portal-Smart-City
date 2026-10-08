<?php
$pageTitle = 'Smart City Governance | Smart Iskandar Puteri';
$activePage = 'governance';
$pageStyles = ['css/about-governance.css'];
require __DIR__ . '/includes/header.php';
?>
<main class="ag-page">
  <section class="portal-page-hero portal-image-hero ag-hero">
    <img class="governance-hero-photo" src="images/hero-gov.jpg?v=<?= filemtime(__DIR__ . '/images/hero-gov.jpg') ?>" alt="" fetchpriority="high">
    <div class="container">

      <span class="ag-label">Working together for a smarter city</span>
      <h1>Smart City<br><span>Governance</span></h1>
      <p>A collaborative approach to managing Iskandar Puteri's smart city development, connecting stakeholders and initiatives to build a smarter, more sustainable city.</p><a class="portal-hero-scroll" href="#page-content">Explore our governance <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
    </div>
  </section>
  <section class="container ag-section ag-overview" aria-labelledby="overview-title" id="page-content">
    <div><span class="ag-label">01 — Governance overview</span>
      <h2 id="overview-title">A shared direction.<br><em>Coordinated action.</em></h2>
      <p>MBIP's Smart City Unit guides and coordinates smart city planning and implementation under the supervision of the Mayor.</p>
      <p>This portal brings the work into focus through seven domains, their indicators and related initiatives—helping visitors understand how city priorities connect to action.</p>
      <a class="ag-source" href="https://www.mbip.gov.my/pengurusan/jabatan-bahagian-unit?id=38">Read MBIP’s Smart City Unit profile ↗</a>
    </div>
    <figure><img src="images/mbip.jpeg" alt="Majlis Bandaraya Iskandar Puteri" loading="lazy">
      <figcaption><img src="images/logo2.png" alt="MBIP logo">Majlis Bandaraya Iskandar Puteri</figcaption>
    </figure>
  </section>
  <section class="ag-tint ag-section" aria-labelledby="structure-title">
    <div class="container">
      <div class="ag-heading"><span class="ag-label">02 — Governance structure</span>
        <h2 id="structure-title">Connected leadership &amp; delivery</h2>
        <p>Select a node to explore its role.</p>
      </div>
      <div class="ag-chart">
        <div class="ag-chart-tier">
          <details class="ag-node ag-lead">
            <summary><i class="fa-solid fa-landmark" aria-hidden="true"></i><span>Mayor / MBIP Leadership<small>Direction &amp; oversight</small></span><span class="ag-plus" aria-hidden="true">+</span></summary>
            <p>Provides oversight of the Smart City Unit and the city’s smart development direction.</p>
          </details>
        </div>
        <div class="ag-chart-tier">
          <details class="ag-node ag-unit" open>
            <summary><i class="fa-solid fa-city" aria-hidden="true"></i><span>Smart City Unit<small>Planning &amp; coordination</small></span><span class="ag-plus" aria-hidden="true">+</span></summary>
            <p>Plans, coordinates and monitors smart city implementation, helping translate priorities into practical solutions.</p>
          </details>
        </div>
        <div class="ag-chart-branches">
          <?php foreach (
            [
              ['fa-building', 'MBIP departments', 'Service delivery', 'Departmental expertise connects smart solutions with municipal services.'],
              ['fa-handshake', 'Strategic partners', 'Expertise & collaboration', 'Public agencies, research and industry partners contribute knowledge and collaboration.'],
              ['fa-users', 'Community & stakeholders', 'Participation & feedback', 'Residents and local stakeholders contribute needs and feedback to inform better city services.']
            ] as [$icon, $title, $subtitle, $description]
          ): ?>
            <details class="ag-node">
              <summary><i class="fa-solid <?= $icon ?>" aria-hidden="true"></i><span><?= $title ?><small><?= $subtitle ?></small></span><span class="ag-plus" aria-hidden="true">+</span></summary>
              <p><?= $description ?></p>
            </details>
          <?php endforeach; ?>
        </div>
      </div>
      <p class="ag-chart-note">Simplified coordination view. The lower nodes show collaboration groups, not formal reporting lines.</p>
    </div>
  </section>
  <section class="container ag-section" aria-labelledby="roles-title">
    <div class="ag-heading"><span class="ag-label">03 — Roles &amp; responsibilities</span>
      <h2 id="roles-title">From direction to delivery</h2>
    </div>
    <div class="ag-roles">
      <?php foreach (
        [
          ['fa-compass', 'Planning & direction', 'Shape smart city priorities and align programmes with city development needs.'],
          ['fa-network-wired', 'Coordination', 'Bring departments and stakeholders together around shared implementation priorities.'],
          ['fa-chart-line', 'Monitoring', 'Follow implementation progress and use information to support decisions.'],
          ['fa-handshake', 'Facilitation', 'Encourage collaboration and help practical smart solutions move forward.']
        ] as [$icon, $title, $description]
      ): ?>
        <article class="ag-card"><span class="ag-icon"><i class="fa-solid <?= $icon ?>" aria-hidden="true"></i></span>
          <h3><?= $title ?></h3>
          <p><?= $description ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
  <section class="ag-tint ag-section" aria-labelledby="partners-title">
    <div class="container">
      <div class="ag-heading"><span class="ag-label">04 — Strategic collaboration</span>
        <h2 id="partners-title">Progress through partnership</h2>
        <p>State direction and regional collaboration connect Iskandar Puteri to a wider smart city network.</p>
      </div>
      <div class="ag-partners">
        <?php foreach (
          [
            ['3.png', 'Johor State Government', 'The Johor Smart City Blueprint provides the state-level direction for local smart city development.'],
            ['2.png', 'Iskandar Regional Development Authority', 'Regional collaboration connects local smart city efforts across Iskandar Malaysia.'],
            ['5.jpg', 'Johor Bahru City Council', 'A fellow local authority in the Iskandar Malaysia Smart City network.'],
            ['6.jpg', 'Kulai Municipal Council', 'A fellow local authority contributing to the regional smart city network.']
          ] as [$logo, $name, $description]
        ): ?>
          <article class="ag-card">
            <div class="ag-logo"><img src="images/<?= $logo ?>" alt="<?= $name ?> logo" loading="lazy"></div>
            <h3><?= $name ?></h3>
            <details class="ag-partner-details">
              <summary>Explore collaboration <span aria-hidden="true">+</span></summary>
              <div>
                <p><?= $description ?></p><a class="ag-source" href="https://www.mbip.gov.my/pengurusan/jabatan-bahagian-unit?id=38">Read MBIP’s collaboration overview ↗</a>
              </div>
            </details>
          </article>
        <?php endforeach; ?>
      </div>
      <a class="ag-source" href="https://www.mbip.gov.my/pengurusan/jabatan-bahagian-unit?id=38">Source: MBIP Smart City Unit · regional coordination ↗</a>
    </div>
  </section>
</main>
<script src="js/governance-motion.js?v=<?= filemtime(__DIR__ . '/js/governance-motion.js') ?>" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
