<?php
$pageTitle = 'About Iskandar Puteri | Smart Iskandar Puteri';
$activePage = 'about';
$pageStyles = ['css/domain-themes.css', 'css/about.css'];
$domains = [
  ['governance', 'Governance', 'fa-landmark'],
  ['economy', 'Economy', 'fa-chart-line'],
  ['living', 'Living', 'fa-house'],
  ['people', 'People', 'fa-users'],
  ['mobility', 'Mobility', 'fa-bicycle'],
  ['environment', 'Environment', 'fa-leaf'],
  ['infrastructure', 'Infrastructure', 'fa-network-wired']
];
require __DIR__ . '/includes/header.php';
?>
<main class="about-page">
  <section class="about-hero">
    <img src="images/Iskandar-Puteri.jpeg" alt="Iskandar Puteri cityscape" fetchpriority="high">
    <div class="container about-hero-copy">
      <?php portal_breadcrumb([['About', null], ['Iskandar Puteri', null]]); ?>
      <span class="about-kicker">01 / A city with tomorrow in mind</span>
      <h1>Discover Smart<br><em>Iskandar Puteri</em></h1>
      <p>Building a smarter, more sustainable and liveable city through innovation, technology and community collaboration.</p>
      <a href="#smart-city" class="about-scroll">Discover our city <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
    </div>
  </section>

  <div class="about-story" id="smart-city">
    <div class="about-story-stage container">
      <section class="about-definition" aria-labelledby="city-definition">
        <span class="about-kicker">02 / Connected by possibility</span>
        <h2 id="city-definition">What is a<br><em>Smart City?</em></h2>
        <p>A smart city brings technology, data and people together to solve everyday urban challenges. Connected services help a city use resources wisely, protect its environment and improve quality of life.</p>
        <p>From easier access to public services to more efficient transport, the purpose is simple: a better place to live, work and grow.</p>
        <a class="about-source" href="https://www.mbip.gov.my/iskandar-puteri-mampan/smart-city">MBIP · Understanding smart cities ↗</a>
      </section>
      <div class="about-story-picture"><img src="images/smartcity.jpg" alt="Smart city concept"></div>
      <section class="about-local" aria-labelledby="city-local">
        <span class="about-kicker">03 / Our city, moving forward</span>
        <h2 id="city-local">Smart<br><em>Iskandar Puteri</em></h2>
        <p>Majlis Bandaraya Iskandar Puteri (MBIP) connects urban development with digital services, environmental responsibility and community participation.</p>
        <p>Seven smart city domains bring these priorities together—from governance and economic opportunity to everyday living, people, mobility, the environment and infrastructure.</p>
        <a href="domains.php" class="about-link">Explore the seven domains <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
      </section>
    </div>
  </div>

  <section class="about-gallery" aria-labelledby="gallery-title">
    <div class="about-gallery-stage container">
      <div class="about-gallery-heading" data-about-reveal="up"><span class="about-kicker">Smart Iskandar Puteri / In everyday life</span>
        <h2 id="gallery-title">Connect. Participate. <em>Thrive.</em></h2>
        <p>Technology creates possibilities. People and places give them purpose.</p>
      </div>
      <div class="about-gallery-grid">
        <?php foreach (
          [
            [['smart.jpg', 'City architecture'], ['sinf.jpg', 'Digital infrastructure'], ['Iskandar-Puteri.jpeg', 'Iskandar Puteri cityscape']],
            [['people.jpg', 'Drone technology'], ['spp.jpg', 'Smart People illustration'], ['living.jpg', 'Rainwater collection system']],
            [['sme.jpg', 'Sustainability illustration'], ['sm.webp', 'Smart mobility'], ['sliv.jpg', 'Smart Living illustration']]
          ] as $column => $photos
        ): ?>
          <div class="about-photo-column">
            <div class="about-photo-window">
              <?php foreach ($photos as $photoIndex => [$file, $alt]): ?><img src="images/<?= $file ?>" alt="<?= $alt ?>" loading="lazy" class="about-photo" style="--photo-index:<?= $photoIndex ?>"><?php endforeach; ?>
            </div><span><?= ['Connected city', 'Empowered communities', 'Sustainable living'][$column] ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="about-vision" aria-labelledby="vision-title">
    <div class="about-vision-image" data-about-reveal="left"><img src="images/Iskandar-Puteri.jpeg" alt="Cityscape of Iskandar Puteri" loading="lazy"></div>
    <div class="about-vision-content">
      <div data-about-reveal="right"><span class="about-kicker">04 / Vision &amp; objectives</span>
        <h2 id="vision-title">A smarter city.<br><em>A shared future.</em></h2>
        <blockquote lang="ms">“Bandar Raya Pintar, Mampan dan Sejahtera”</blockquote>
      </div>
      <div class="about-objectives">
        <?php foreach ([['fa-city', 'Liveable communities', 'Support a peaceful, welcoming and competitive environment for residents.'], ['fa-leaf', 'Sustainable development', 'Bring planning and city services together to meet community needs.'], ['fa-laptop', 'Better public services', 'Apply technology to make municipal services more efficient and responsive.'], ['fa-handshake', 'Opportunity & trust', 'Encourage investment and strengthen integrity in city management.']] as [$icon, $title, $copy]): ?>
          <article data-about-reveal="up"><i class="fa-solid <?= $icon ?>" aria-hidden="true"></i>
            <div>
              <h3><?= $title ?></h3>
              <p><?= $copy ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="about-framework" aria-labelledby="framework-title">
    <div class="container">
      <div class="about-framework-heading" data-about-reveal="up"><span class="about-kicker">05 / One connected framework</span>
        <h2 id="framework-title">Seven domains.<br><em>One shared direction.</em></h2>
        <p>Explore how the portal connects city priorities with measures and action.</p>
      </div>
      <div class="about-domain-grid" data-about-reveal="up">
        <?php foreach ($domains as [$key, $name, $icon]): ?><a class="about-domain-card domain-theme domain-<?= $key ?>" href="smart-<?= $key ?>.php"><i class="fa-solid <?= $icon ?>" aria-hidden="true"></i><span>Smart <?= $name ?></span></a><?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<script src="js/about-scroll.js?v=<?= filemtime(__DIR__ . '/js/about-scroll.js') ?>" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>