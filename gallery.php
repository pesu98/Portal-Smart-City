<?php
$pageTitle = 'Gallery | Smart Iskandar Puteri';
$activePage = 'gallery';
$pageStyles = ['css/gallery.css'];
// Replace these curated image collections with event albums as dated photos become available.
$albums = [
    ['title' => 'Smart Iskandar Puteri Overview', 'date' => null, 'location' => 'Iskandar Puteri', 'photos' => [['Iskandar-Puteri.jpeg', 'Iskandar Puteri cityscape.'], ['mbip.jpeg', 'Majlis Bandaraya Iskandar Puteri.'], ['smartcity.jpg', 'A vision of a connected smart city.']]],
    ['title' => 'Governance & City Services', 'date' => null, 'location' => null, 'photos' => [['mbip.jpeg', 'MBIP municipal building.'], ['sg.webp', 'Architecture featured in the Smart Governance domain.'], ['hero-governance.jpg', 'City imagery from the Governance page.']]],
    ['title' => 'Green & Liveable City', 'date' => null, 'location' => null, 'photos' => [['sme.jpg', 'Illustration of sustainable energy and greener living.'], ['living.jpg', 'Rainwater collection infrastructure.'], ['domains-illustration.png', 'A connected city with greenery.']]],
    ['title' => 'Smart Mobility', 'date' => null, 'location' => null, 'photos' => [['sm.webp', 'Smart mobility concept.'], ['infrastructure.jpg', 'Connected road infrastructure.'], ['mobility-skyline.png', 'Smart Mobility skyline illustration.']]],
    ['title' => 'People & Digital Learning', 'date' => null, 'location' => null, 'photos' => [['people.jpg', 'Drone technology and digital learning.'], ['spp.jpg', 'Smart People domain imagery.'], ['people-skyline.png', 'Smart People skyline illustration.']]],
    ['title' => 'Innovation & Digital Infrastructure', 'date' => null, 'location' => null, 'photos' => [['sinf.jpg', 'Digital server infrastructure.'], ['infrastructure.jpg', 'Technology supporting urban connections.'], ['infrastructure-skyline.png', 'Smart Infrastructure skyline illustration.']]],
    ['title' => 'Economy & Development', 'date' => null, 'location' => null, 'photos' => [['se.jpg', 'Smart Economy domain imagery.'], ['economy.jpg', 'Economic development imagery.'], ['economy-skyline.png', 'Smart Economy skyline illustration.']]],
    ['title' => 'Smart Living', 'date' => null, 'location' => null, 'photos' => [['sliv.jpg', 'Smart Living domain imagery.'], ['living.jpg', 'Resource-efficient building systems.'], ['living-skyline.png', 'Smart Living skyline illustration.']]]
];
$years = array_values(array_unique(array_filter(array_map(fn($album) => $album['date'] ? substr($album['date'], 0, 4) : null, $albums))));
rsort($years);
require __DIR__ . '/includes/header.php';
?>
<main class="gallery-page">
    <section class="portal-page-hero portal-image-hero gallery-hero">
        <div class="container"><h1>Explore Our<br><span>Gallery</span></h1>
            <p>Explore images of city development, smart initiatives and a more connected Iskandar Puteri.</p><a class="portal-hero-scroll" href="#page-content">Explore photo albums <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
        </div>
    </section>
    <section class="container gallery-content" aria-label="Photo albums" id="page-content">
        <form class="gallery-filters" hidden><label class="gallery-year"><i class="fa-regular fa-calendar-days" aria-hidden="true"></i><span class="visually-hidden">Album year</span><select id="gallery-year">
                    <option value="all">All Years</option><?php foreach ($years as $year): ?><option value="<?= $year ?>"><?= $year ?></option><?php endforeach; ?><option value="undated">Undated albums</option>
                </select></label><label class="gallery-search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><span class="visually-hidden">Search albums</span><input id="gallery-search" type="search" placeholder="Search photos (event, location, keyword)"></label><button type="submit" class="gallery-primary">Search</button></form>
        <p class="gallery-library-note">Curated image collections · event dates have not been provided.</p>
        <div class="gallery-grid">
            <?php foreach ($albums as $index => $album): ?>
                <a class="gallery-album" href="images/<?= $album['photos'][0][0] ?>" data-album="<?= $index ?>" aria-label="Open <?= htmlspecialchars($album['title']) ?> album, <?= count($album['photos']) ?> images"><img src="images/<?= $album['photos'][0][0] ?>" alt="" loading="lazy">
                    <div><span><?= $album['date'] ? substr($album['date'], 0, 4) : 'Image collection' ?></span>
                        <h2><?= htmlspecialchars($album['title']) ?></h2>
                    </div><span class="gallery-album-count"><i class="fa-regular fa-images" aria-hidden="true"></i> <?= count($album['photos']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="gallery-empty" hidden>
            <h2>No matching albums</h2>
            <p>Try another keyword or year.</p><button type="button" id="gallery-reset" class="gallery-primary">Show all albums</button>
        </div>
        <div class="gallery-bottom">
            <p id="gallery-results" role="status" aria-live="polite"><?= count($albums) ?> albums</p><button type="button" id="gallery-more" class="gallery-primary" hidden>Load more <i class="fa-solid fa-plus" aria-hidden="true"></i></button>
        </div>
    </section>
</main>
<dialog class="gallery-viewer" aria-labelledby="gallery-album-title">
    <div class="gallery-viewer-top">
        <div><span>Photo album</span>
            <h2 id="gallery-album-title"></h2>
        </div>
        <div class="gallery-viewer-actions"><a id="gallery-download" href="#" download aria-label="Download current photo" title="Download photo"><i class="fa-solid fa-download" aria-hidden="true"></i></a><button type="button" id="gallery-fullscreen" aria-label="Enter fullscreen"><i class="fa-solid fa-expand" aria-hidden="true"></i></button><button type="button" id="gallery-close" aria-label="Close album"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button></div>
    </div>
    <div class="gallery-photo-stage"><button type="button" id="gallery-prev" aria-label="Previous photo"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button><img id="gallery-photo" alt=""><button type="button" id="gallery-next" aria-label="Next photo"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button><span id="gallery-photo-error" hidden>This photo could not be loaded. You can continue to the next image.</span></div>
    <div class="gallery-photo-info">
        <div>
            <p id="gallery-photo-caption"></p><span id="gallery-event-date"></span><span id="gallery-location"></span>
        </div>
        <p id="gallery-photo-count" role="status" aria-live="polite"></p>
    </div>
    <div class="gallery-thumbnails" role="group" aria-label="Choose photo"></div>
    <p class="visually-hidden" id="gallery-viewer-status" role="status" aria-live="polite"></p>
</dialog>
<script type="application/json" id="gallery-data">
    <?= json_encode($albums, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
</script>
<script src="js/gallery.js?v=<?= filemtime(__DIR__ . '/js/gallery.js') ?>" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>