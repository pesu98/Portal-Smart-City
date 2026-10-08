<?php
$pageTitle = 'Intelligent Traffic Light System | Smart Iskandar Puteri';
$activePage = 'domains';
$pageStyles = ['css/indicator-detail.css'];
$history = [2022 => 4, 2023 => 8, 2024 => 12, 2025 => 15, 2026 => 18];
$target = 25;
$current = 18;
$progress = (int) round($current / $target * 100);
require __DIR__ . '/includes/header.php';
?>
<main class="its-page">
  <section class="its-hero" aria-labelledby="its-title">
    <div class="container its-breadcrumb"><?php portal_breadcrumb([['Domains','domains.php'],['Smart Mobility','smart-mobility.php'],['Intelligent Traffic Light System',null]]); ?></div>
    <div class="container its-hero-layout">
      <div class="its-hero-copy"><span class="its-kicker">Smart Mobility Indicator</span><h1 id="its-title">Intelligent Traffic Light <br><span>System</span></h1><p>Measures how many road intersections in Iskandar Puteri are equipped with an intelligent traffic light system that adapts signals to traffic conditions.</p><div class="its-badges"><span>Intelligent Transportation</span><span class="its-status">In Progress · Sample</span><span>Code: MOB-08 · Proposed</span></div></div>
      <div class="its-traffic-art" aria-hidden="true">
        <svg viewBox="0 0 480 290"><defs><linearGradient id="its-network"><stop stop-color="#7d8fff"/><stop offset="1" stop-color="#44e4d2"/></linearGradient></defs><path d="M65 115 240 65 415 120M240 65V20" fill="none" stroke="url(#its-network)" stroke-width="2"/><g fill="#69e3df"><circle cx="65" cy="115" r="5"/><circle cx="240" cy="65" r="6"/><circle cx="415" cy="120" r="5"/></g><path d="M221 35Q240 20 259 35M230 43Q240 35 250 43" fill="none" stroke="#7feee0" stroke-width="3"/>
        <?php foreach ([[65,135],[240,105],[415,140]] as [$x,$y]): ?><g transform="translate(<?= $x ?> <?= $y ?>)"><path d="M0 0V150" stroke="#83c9df" stroke-width="5"/><rect x="-17" y="0" width="34" height="86" rx="10" fill="#102f56" stroke="#70c8dc"/><circle cy="17" r="7" fill="#e3677e" opacity=".55"/><circle cy="42" r="7" fill="#f3c760" opacity=".6"/><circle class="its-green-light" cy="67" r="7" fill="#4ae9ba"/></g><?php endforeach; ?>
        <path d="M0 283H480" stroke="#63d9d2" stroke-width="3" stroke-dasharray="18 14"/></svg>
      </div>
    </div>
  </section>
  <div class="container its-content">
    <section class="its-kpis" aria-label="Sample performance summary">
      <?php foreach ([['traffic-light',$current,'Intersections','Current Value'],['bullseye',$target,'Intersections','Target'],['chart-column',$progress.'%','','Progress'],['calendar-days',2026,'','Reporting Year']] as [$icon,$value,$unit,$label]): ?>
      <article class="its-card"><i class="fa-solid fa-<?= $icon ?> its-icon" aria-hidden="true"></i><div class="its-value"><?= $value ?> <small><?= $unit ?></small></div><h2><?= $label ?></h2></article>
      <?php endforeach; ?>
    </section>
    <p class="its-note"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Design preview · Figures, status and historical values are sample data from the reference, pending official verification.</p>
    <section class="its-card its-target" aria-labelledby="its-target-title"><div class="its-row"><h2 id="its-target-title">Target Achievement</h2><strong><?= $progress ?>%</strong></div><progress value="<?= $current ?>" max="<?= $target ?>" aria-label="Sample target achievement: 18 of 25 intersections">72%</progress><div class="its-scale" aria-hidden="true"><span>0</span><span>5</span><span>10</span><span>15</span><span>20</span><span>25 intersections</span></div></section>

    <section class="its-section" aria-labelledby="its-overview"><span class="its-kicker">Indicator overview</span><h2 id="its-overview">About This Indicator</h2><div class="its-card its-overview">
      <div class="its-fact its-description"><i class="fa-solid fa-circle-info its-icon" aria-hidden="true"></i><div><h3>Indicator Description</h3><p>The Intelligent Traffic Light System indicator tracks the roll-out of adaptive traffic signals at road intersections in Iskandar Puteri. These signals respond to real-time traffic conditions to help vehicles move more smoothly through the city.</p></div></div>
      <?php foreach ([['bullseye','Purpose','To monitor progress towards smoother traffic flow and shorter waiting times at key intersections.'],['traffic-light','What Is Being Measured','The number of intersections fitted with an operating intelligent traffic light system.'],['ruler-horizontal','Unit of Measurement','Number of intersections'],['calendar-days','Reporting Frequency','Annual']] as [$icon,$title,$copy]): ?><div class="its-fact"><i class="fa-solid fa-<?= $icon ?> its-icon" aria-hidden="true"></i><div><h3><?= $title ?></h3><p><?= $copy ?></p></div></div><?php endforeach; ?>
    </div></section>

    <section class="its-card its-section its-chart" aria-labelledby="its-chart-title"><div class="its-row"><h2 id="its-chart-title">Performance Over Time</h2><div class="its-legend"><span>● Sample actual</span><span>┄ Target (25)</span></div></div>
      <svg viewBox="0 0 1000 310" role="img" aria-labelledby="its-chart-title its-chart-description"><desc id="its-chart-description">Sample intersections: 2022, 4; 2023, 8; 2024, 12; 2025, 15; 2026, 18. Target: 25.</desc><defs><linearGradient id="its-line"><stop stop-color="#7862d9"/><stop offset="1" stop-color="#08bdb9"/></linearGradient><linearGradient id="its-area" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#12b9ba" stop-opacity=".22"/><stop offset="1" stop-color="#12b9ba" stop-opacity="0"/></linearGradient></defs>
      <?php foreach ([0,10,20,30] as $tick): $y=260-$tick*7; ?><path d="M65 <?= $y ?>H955" class="its-gridline"/><text x="40" y="<?= $y+5 ?>" text-anchor="end"><?= $tick ?></text><?php endforeach; ?>
      <path d="M65 85H955" class="its-target-line"/><text x="950" y="73" text-anchor="end">Target 25</text><path d="M65 232 287.5 204 510 176 732.5 155 955 134V260H65Z" fill="url(#its-area)"/><path d="M65 232 287.5 204 510 176 732.5 155 955 134" fill="none" stroke="url(#its-line)" stroke-width="5" stroke-linecap="round"/>
      <?php $i=0; foreach ($history as $year=>$value): $x=65+$i++*222.5; $y=260-$value*7; ?><g><circle cx="<?= $x ?>" cy="<?= $y ?>" r="8" class="its-chart-point" tabindex="0" role="img" aria-label="<?= $year ?>: <?= $value ?> intersections, sample"><title><?= $year ?>: <?= $value ?> intersections</title></circle><text class="its-point-value" x="<?= $x ?>" y="<?= $y-20 ?>" text-anchor="middle"><?= $value ?></text><text x="<?= $x ?>" y="295" text-anchor="middle"><?= $year ?></text></g><?php endforeach; ?></svg>
      <details><summary>View sample data table</summary><table><caption>Illustrative annual performance</caption><thead><tr><th scope="col">Year</th><th scope="col">Intersections</th><th scope="col">Target</th></tr></thead><tbody><?php foreach($history as $year=>$value): ?><tr><th scope="row"><?= $year ?></th><td><?= $value ?></td><td><?= $target ?></td></tr><?php endforeach; ?></tbody></table></details>
    </section>

    <div class="its-measure-grid its-section"><section class="its-card"><span class="its-kicker">Measurement details</span><h2>How it is measured</h2><dl class="its-details"><?php foreach (['Numerator'=>'Number of intersections with an operating intelligent traffic light system (sample: 18)','Denominator'=>'Total intersections targeted for the system (sample: 25)','Calculation Method'=>'(Numerator ÷ Denominator) × 100 = 72%','Data Source'=>'Official dataset pending confirmation','Responsible Department / Agency'=>'To be confirmed by MBIP','Reporting Year'=>'2026 · Sample'] as $label=>$value): ?><div><dt><?= $label ?></dt><dd><?= $value ?></dd></div><?php endforeach; ?></dl></section>
    <section class="its-card its-status-card"><span class="its-kicker">Status &amp; progress</span><h2>Where it stands</h2><div class="its-gauge" role="img" aria-label="Sample progress: 72 percent"><div><strong><?= $progress ?>%</strong><span>Progress</span></div></div><dl class="its-details"><div><dt>Current Status</dt><dd><span class="its-status">In Progress · Sample</span></dd></div><div><dt>Progress</dt><dd><?= $progress ?>%</dd></div><div><dt>Target Remaining</dt><dd><span class="its-tag">7 intersections to go</span></dd></div><div><dt>2026 Result</dt><dd>18 of 25</dd></div></dl></section></div>

    <section class="its-section"><span class="its-kicker">Related initiatives</span><h2>Initiatives supporting this indicator</h2><div class="its-three">
      <?php foreach ([['traffic-light','Smart Infrastructure','MBIP Intelligent Traffic Light System','smart-infrastructure.php#related-governance'],['display','Smart Governance','Iskandar Puteri Command and Control Centre','smart-governance.php#related-governance'],['square-parking','Smart Mobility','ParkMax@MBIP Smart Parking','parkmax.php']] as [$icon,$domain,$title,$href]): ?><article class="its-card its-initiative"><div class="its-tile"><i class="fa-solid fa-<?= $icon ?>" aria-hidden="true"></i></div><div class="its-initiative-copy"><span class="its-tag"><?= $domain ?></span><h3><?= $title ?></h3><a class="its-button" href="<?= $href ?>">Explore initiative <span aria-hidden="true">→</span></a></div></article><?php endforeach; ?>
    </div></section>
    <section class="its-section"><span class="its-kicker">Related indicators</span><h2>More Smart Mobility indicators</h2><div class="its-three"><?php foreach ([['charging-station','EV Charging Infrastructure','ev-charging-infrastructure'],['mobile-screen-button','Digital Parking Payment','digital-parking-payment'],['bicycle','Cycling Lane Infrastructure','cycling-lane-infrastructure']] as [$icon,$title,$anchor]): ?><a class="its-card its-related" href="smart-mobility.php#<?= $anchor ?>"><i class="fa-solid fa-<?= $icon ?> its-icon" aria-hidden="true"></i><div><h3><?= $title ?></h3><small>Proposed indicator</small><span>View indicator in list →</span></div></a><?php endforeach; ?></div></section>
    <section class="its-section"><span class="its-kicker">Supporting documents</span><h2>Reports and references</h2><div class="its-three"><?php foreach ([['Report document','Indicator Report 2026'],['Reference document','Reference Document'],['Methodology document','Methodology Document']] as [$type,$title]): ?><article class="its-card its-document"><i class="fa-regular fa-file-lines its-icon" aria-hidden="true"></i><div><span class="its-kicker"><?= $type ?></span><h3><?= $title ?></h3><small>Awaiting official document</small></div><i class="fa-solid fa-lock" aria-label="Not yet available"></i></article><?php endforeach; ?></div></section>
    <nav class="its-bottom-nav" aria-label="Indicator navigation"><a class="its-card" href="smart-mobility.php#digital-parking-payment"><small>← Previous indicator</small><strong>Digital Parking Payment</strong></a><a class="its-button" href="smart-mobility.php">Back to Smart Mobility</a><a class="its-card" href="smart-mobility.php#ev-charging-infrastructure"><small>Next indicator →</small><strong>EV Charging Infrastructure</strong></a></nav>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
