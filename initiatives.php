<?php
$pageTitle = 'Smart City Initiatives | Smart Iskandar Puteri';
$activePage = 'initiatives';
$pageStyles = ['css/domain-themes.css', 'css/initiatives.css'];
$initiatives = [
    ['Iskandar Puteri Command and Control Centre', 'governance', 'display', 'Centralised monitoring supporting coordinated city operations and municipal services.'],
    ['One Map MBIP', 'governance', 'map', 'Digital mapping to support connected city information and planning.'],
    ['E-Perolehan 2.0', 'economy', 'file-contract', 'Digital procurement supporting connected public services.'],
    ['Iskandar Robotics and Drone Zone', 'people', 'robot', 'Practical learning in robotics, drones, coding and digital skills.'],
    ['Johor Sustainability Education', 'people', 'graduation-cap', 'Environmental awareness, recycling and low-carbon lifestyle education.'],
    ['ParkMax@MBIP Smart Parking', 'mobility', 'square-parking', 'Pay parking, buy e-coupons and check your balance conveniently through a mobile app.'],
    ['EV Charging Infrastructure', 'mobility', 'charging-station', 'Charging facilities supporting electric mobility and access to charging services.'],
    ['Illuminated Bicycle Lanes', 'mobility', 'bicycle', 'Cycling-route lighting to improve visibility and support safer cycling.'],
    ['Smart Green Spaces (IPAC)', 'environment', 'leaf', 'Smarter management of green spaces and urban sustainability.'],
    ['Oil2Wang Project', 'environment', 'droplet', 'Used cooking oil collection supporting sustainable waste management.'],
    ['One Inventory MBIP', 'infrastructure', 'cubes', 'Digital municipal asset information for more efficient infrastructure management.'],
    ['Smart Building Platform', 'living', 'building', 'Solar energy, utility monitoring, rainwater collection and lighting sensors.'],
    ['Intelligent Traffic Light System', 'infrastructure', 'traffic-light', 'Intelligent traffic signals supporting coordinated urban traffic operations.'],
    ['Sunway Grid Recycling Centre', 'environment', 'recycle', 'An accessible facility supporting community recycling activities.'],
    ['Food Security Community Garden', 'environment', 'seedling', 'Community gardening supporting urban agriculture and local food production.'],
    ['Smart Street Lighting (LED)', 'infrastructure', 'lightbulb', 'Smart lighting incorporating sensors and timers.'],
];
$domains = ['governance' => 'Smart Governance', 'economy' => 'Smart Economy', 'living' => 'Smart Living', 'people' => 'Smart People', 'mobility' => 'Smart Mobility', 'environment' => 'Smart Environment', 'infrastructure' => 'Smart Infrastructure'];
require __DIR__ . '/includes/header.php';
?>
<main class="initiatives-page">
    <section class="portal-page-hero portal-image-hero il-hero">
        <div class="container">
            <div class="il-hero-copy"><span class="il-eyebrow">Smart City Initiatives</span>
                <h1>Explore Smart City<br><span>Initiatives</span></h1>
                <p>Browse the initiatives driving Smart City Iskandar Puteri across governance, economy, living, people, mobility, environment, and infrastructure.</p><a class="portal-hero-scroll" href="#page-content">Explore our initiatives <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>
    <div class="container il-body" id="page-content">
        <form class="il-filters" hidden>
            <div class="il-filter-grid"><label>Keyword<input id="initiative-keyword" type="search" placeholder="e.g. parking, drone, map"></label><label>Domain<select id="initiative-domain">
                        <option value="all">All Domains</option><?php foreach ($domains as $key => $name): ?><option value="<?= $key ?>"><?= $name ?></option><?php endforeach; ?>
                    </select></label><label>Year<select id="initiative-year">
                        <option value="all">All Years</option>
                        <option value="2024">2024</option>
                        <option value="unknown">Year not specified</option>
                    </select></label></div>
            <div class="il-filter-bottom">
                <label class="il-status-select">Status<select id="initiative-status"><?php foreach (['all'=>'All Statuses','ongoing'=>'Ongoing','completed'=>'Completed','planning'=>'Planning','featured'=>'Featured'] as $key=>$label): ?><option value="<?= $key ?>"><?= $label ?></option><?php endforeach; ?></select></label><button class="il-reset" type="button">Reset filters</button>
            </div>
        </form>
        <section class="il-featured" aria-labelledby="featured-initiative"><span class="il-eyebrow">Featured initiative</span>
            <div class="il-feature-card">
                <div class="il-art mobility"><i class="fa-solid fa-square-parking" aria-hidden="true"></i></div>
                <div class="il-feature-copy">
                    <div class="il-tags"><span class="il-domain-badge domain-mobility">Smart Mobility</span><span>Ongoing</span><span class="il-feature-tag">Featured</span></div>
                    <h2 id="featured-initiative">ParkMax@MBIP Smart Parking</h2>
                    <p>A digital smart parking solution that makes parking payment, e-coupon purchase and balance checking easier, faster and more convenient for users in Iskandar Puteri.</p><a class="il-button" href="parkmax.php">View Details →</a>
                </div>
            </div>
        </section>
        <section class="il-all" id="all-initiatives" aria-labelledby="all-title">
            <div class="il-list-heading">
                <div>
                    <h2 id="all-title">All Initiatives</h2>
                    <p id="initiative-count" role="status" aria-live="polite"><?= count($initiatives) ?> initiatives</p>
                </div><label class="il-sort" hidden>Sort by<select id="initiative-sort">
                        <option value="default">Recommended</option>
                        <option value="newest">Newest known launch</option>
                        <option value="name">Name A–Z</option>
                    </select></label>
            </div>
            <div class="il-grid">
                <?php foreach ($initiatives as $index => [$name, $domain, $icon, $description]): $parkmax = $index === 5; ?>
                    <article class="il-card" data-domain="<?= $domain ?>" data-year="<?= $parkmax ? '2024' : 'unknown' ?>" data-status="<?= $parkmax ? 'ongoing' : 'unknown' ?>" data-featured="<?= $parkmax ? 'true' : 'false' ?>" data-name="<?= htmlspecialchars($name, ENT_QUOTES) ?>">
                        <div class="il-art <?= $domain ?>"><i class="fa-solid fa-<?= $icon ?>" aria-hidden="true"></i></div>
                        <div class="il-card-body">
                            <div class="il-tags"><span class="il-domain-badge domain-<?= $domain ?>"><?= $domains[$domain] ?></span><?php if ($parkmax): ?><span>Ongoing</span><span class="il-feature-tag">Featured</span><?php endif; ?></div>
                            <h3><?= htmlspecialchars($name) ?></h3>
                            <p><?= htmlspecialchars($description) ?></p><a href="<?= $parkmax ? 'parkmax.php' : 'smart-' . $domain . '.php#related-governance' ?>"><?= $parkmax ? 'View Details' : 'Explore in ' . $domains[$domain] ?> →</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="il-empty" hidden>
                <h3>No initiatives found</h3>
                <p>Try another keyword, domain or status.</p><button class="il-reset il-button" type="button">Reset filters</button>
            </div>
            <div class="il-more"><button class="il-button" id="initiative-more" type="button" hidden>Load More Initiatives</button></div>
        </section>
    </div>
</main>
<script src="js/initiatives.js?v=<?= filemtime(__DIR__ . '/js/initiatives.js') ?>" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>