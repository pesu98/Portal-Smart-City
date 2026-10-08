<?php
$pageTitle = 'News | Smart Iskandar Puteri';
$activePage = 'news';
$pageStyles = ['css/news.css'];
$stories = [
    ['MBIP Shares Smart City Planning and Implementation with Shah Alam', 'MBIP welcomed Shah Alam City Council for a technical visit and knowledge exchange on smart city planning, technology and implementation.', '2025-07-18', '18 Jul 2025', 'Smart Governance', 'Iskandar-Puteri.jpeg', 'Iskandar Puteri cityscape', 'https://www.mbip.gov.my/kalendar-aktiviti/event/753'],
    ['Building Collaboration in Quality Management and Smart Cities', 'A benchmarking visit by Subang Jaya City Council brought opportunities to share municipal quality management practices and smart city implementation experience.', '2025-07-17', '17 Jul 2025', 'Smart Governance', 'mbip.jpeg', 'Majlis Bandaraya Iskandar Puteri', 'https://www.mbip.gov.my/kalendar-aktiviti/event/750']
];
$allNews = array_merge($stories, [
    ['2,000 more CCTVs for Iskandar Puteri', 'The Star reports plans for additional CCTV coverage and connected city monitoring.', '2026-08-28', '28 Aug 2026', 'Smart Living', 'hero-governance.jpg', 'City buildings representing urban monitoring', 'https://www.thestar.com.my/metro/metro-news/2026/08/28/2000-more-cctvs-for-iskandar-puteri'],
    ['Samsung Takes Centre Stage at Iskandar Puteri Command Centre', 'Samsung’s display technology supports monitoring and coordination at IPCCC.', '2026-05-19', '19 May 2026', 'Smart Infrastructure', 'sinf.jpg', 'Digital infrastructure illustration', 'https://news.samsung.com/my/samsung-takes-centre-stage-at-iskandar-puteri-command-centre'],
    ['Johor integrates smart technology for safer, smarter cities', 'New Straits Times reports on connected surveillance and coordinated municipal responses.', '2026-01-13', '13 Jan 2026', 'Smart Governance', 'mbip.jpeg', 'Majlis Bandaraya Iskandar Puteri', 'https://www.nst.com.my/news/regional/2026/01/1355691/johor-integrates-smart-technology-safer-smarter-cities'],
    ['Sunway City Iskandar Puteri earns Platinum distinction at Smart Township Malaysia 2025 Awards', 'EdgeProp reports recognition for Sunway City Iskandar Puteri’s smart township development.', '2025-11-03', '3 Nov 2025', 'Smart City', 'Iskandar-Puteri.jpeg', 'Iskandar Puteri cityscape', 'https://www.edgeprop.my/content/1914281/sunway-city-iskandar-puteri-earns-platinum-distinction-smart-township-malaysia-2025-awards'],
    ['MBIP allocates record RM1mil for green projects', 'The Star reports on MBIP funding for green community projects.', '2026-08-17', '17 Aug 2026', 'Smart Environment', 'sme.jpg', 'Sustainability concept illustration', 'https://www.thestar.com.my/metro/metro-news/2026/08/17/mbip-allocates-record-rm1mil-for-green-projects'],
    ['Blue Carbon Initiative Protects Iskandar Puteri’s Coastal Ecosystems', 'Climate sustainability, mangroves and seagrass conservation.', '2025-07-14', '14 Jul 2025', 'Sustainability', 'sme.jpg', 'Sustainability concept illustration', 'https://www.mbip.gov.my/kalendar-aktiviti/event/745'],
    ['Iskandar Puteri Programme Highlights Mangrove and Seagrass Conservation', 'Community environmental awareness for World Mangrove Day.', '2025-06-30', '30 Jun 2025', 'Environment', 'Iskandar-Puteri.jpeg', 'Iskandar Puteri cityscape', 'https://mbip.gov.my/media/BULETIN_MBIP_BIL.022025_compressed_.pdf'],
    ['MBIP Wins Local Authority Garden Competition at National Landscape Day', 'Urban landscaping and greener public spaces.', '2025-06-28', '28 Jun 2025', 'Green Spaces', 'domains-illustration.png', 'Green city illustration', 'https://mbip.gov.my/media/BULETIN_MBIP_BIL.022025_compressed_.pdf'],
    ['ParkMax@MBIP Makes Digital Parking More Convenient', 'Digital parking payments and municipal services.', '2024-03-31', '31 Mar 2024', 'Smart Mobility', 'sm.webp', 'Smart mobility illustration', 'https://mediadigitaljohor.gov.my/en/aplikasi-parkmaxmbip-mudahkan-pengguna/']
]);
usort($allNews, fn($a, $b) => strcmp($b[2], $a[2]));
$years = array_values(array_unique(array_map(fn($story) => substr($story[2], 0, 4), $allNews)));
rsort($years);
$stories = array_slice($allNews, 0, 5);
require __DIR__ . '/includes/header.php';
?>
<main class="news-page">
    <section class="portal-page-hero portal-image-hero news-banner">
        <div class="container"><h1>News &amp;<br><span>Media</span></h1>
            <p>Stay updated with the latest news, events and announcements<br>on Smart Iskandar Puteri.</p><a class="portal-hero-scroll" href="#page-content">Read the latest news <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
        </div>
    </section>
    <section class="news-recent container" aria-labelledby="recent-title" id="page-content">
        <div class="news-recent-heading"><span class="news-heading-icon"><i class="fa-regular fa-newspaper" aria-hidden="true"></i></span>
            <div>
                <h2 id="recent-title">Recently Added News</h2>
                <p>Latest updates on Smart Iskandar Puteri’s initiatives, collaborations and achievements.</p>
            </div>
        </div>
        <div class="news-recent-layout">
            <div class="news-feature" aria-label="Featured news" aria-roledescription="carousel">
                <?php foreach ($stories as $index => [$title, $description, $date, $label, $category, $image, $alt, $url]): ?>
                    <article class="news-feature-slide" id="news-feature-<?= $index ?>" aria-label="<?= $index + 1 ?> of <?= count($stories) ?>" aria-roledescription="slide" <?= $index ? 'hidden' : '' ?>>
                        <div class="news-feature-image"><img src="images/<?= $image ?>" alt="<?= $alt ?>" <?= $index ? 'loading="lazy"' : 'fetchpriority="high"' ?>><time datetime="<?= $date ?>"><?= $label ?></time><span><?= $category ?></span></div>
                        <div class="news-feature-copy">
                            <h3><?= htmlspecialchars($title) ?></h3>
                            <p><?= htmlspecialchars($description) ?></p><a class="news-button" href="<?= htmlspecialchars($url) ?>">View News <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                <?php endforeach; ?>
                <div class="news-feature-controls" hidden><button type="button" data-step="-1" aria-label="Previous featured news"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
                    <div class="news-feature-dots" role="group" aria-label="Choose featured news"><?php foreach ($stories as $index => $story): ?><button type="button" data-slide="<?= $index ?>" aria-label="Show featured news <?= $index + 1 ?>" aria-controls="news-feature-<?= $index ?>" aria-pressed="<?= $index ? 'false' : 'true' ?>"></button><?php endforeach; ?></div><button type="button" data-step="1" aria-label="Next featured news"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                </div>
                <span id="news-feature-status" role="status" aria-live="polite" class="visually-hidden"></span>
            </div>
            <div class="news-side-list">
                <?php foreach ($stories as $index => [$title, $description, $date, $label, $category, $image, $alt, $url]): ?>
                    <a class="news-side-item" data-story="<?= $index ?>" href="<?= htmlspecialchars($url) ?>" <?= $index < 1 || $index > 3 ? 'hidden' : '' ?>><img src="images/<?= $image ?>" alt="" loading="lazy">
                        <div><time datetime="<?= $date ?>"><?= $label ?></time>
                            <h3><?= htmlspecialchars($title) ?></h3>
                        </div><i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="news-browse container" id="all-news" aria-labelledby="browse-news-title">
        <div class="news-browse-heading"><span>All News</span>
            <h2 id="browse-news-title">Explore Our Latest News</h2>
            <p>Browse news, events and announcements related to Smart Iskandar Puteri.</p>
        </div>
        <div class="news-filterbar" hidden>
            <label class="news-keyword"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><span class="visually-hidden">Search news</span><input id="news-keyword" type="search" placeholder="Search news…" aria-controls="news-grid"></label>
            <label class="news-year-select"><span>Year</span><select id="news-year" aria-controls="news-grid"><option value="all">All Years</option><?php foreach ($years as $year): ?><option value="<?= $year ?>"><?= $year ?></option><?php endforeach; ?></select></label>
        </div>
        <div class="news-browse-grid" id="news-grid">
            <?php foreach ($allNews as [$title, $description, $date, $label, $category, $image, $alt, $url]): ?>
                <article class="news-tile" data-year="<?= substr($date, 0, 4) ?>" data-keywords="<?= htmlspecialchars($title . ' ' . $description . ' ' . $category, ENT_QUOTES, 'UTF-8') ?>">
                    <a href="<?= htmlspecialchars($url) ?>" aria-label="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"><img src="images/<?= $image ?>" alt="<?= $alt ?>" loading="lazy">
                        <div class="news-tile-top"><time datetime="<?= $date ?>"><?= $label ?></time><i class="fa-solid fa-link" aria-hidden="true"></i></div>
                        <h3><?= htmlspecialchars($title) ?></h3>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="news-no-results" hidden>
            <h3>No matching news</h3>
            <p>Try another keyword or year.</p><button class="news-button" type="button" id="news-reset">Show all news</button>
        </div>
        <div class="news-pagination-bar">
            <p id="news-results" role="status" aria-live="polite">Showing <?= count($allNews) ?> news stories</p>
            <nav class="news-pagination" aria-label="News pages"></nav><label class="news-page-size" hidden>Show: <select id="news-page-size" aria-controls="news-grid">
                    <option value="9">9</option>
                    <option value="18">18</option>
                    <option value="27">27</option>
                </select></label>
        </div>
    </section>
</main>
<script src="js/news.js?v=<?= filemtime(__DIR__ . '/js/news.js') ?>" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
