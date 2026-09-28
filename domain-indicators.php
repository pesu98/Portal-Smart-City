<?php
$names = [
  'economy' => 'Smart Economy',
  'living' => 'Smart Living',
  'people' => 'Smart People',
  'mobility' => 'Smart Mobility',
  'environment' => 'Smart Environment',
  'infrastructure' => 'Smart Infrastructure',
];
$key = $_GET['domain'] ?? '';
if (in_array($key, ['economy', 'living', 'people', 'mobility', 'environment', 'infrastructure'], true)) {
  header('Location: smart-' . $key . '.php');
  exit;
}
if (!is_string($key) || !isset($names[$key])) {
  header('Location: domains.php');
  exit;
}
$name = $names[$key];
$pageTitle = $name . ' Indicators | Smart Iskandar Puteri';
$activePage = 'domains';
$pageStyles = ['css/governance.css', 'css/domain-indicators.css', 'css/domain-themes.css'];
require __DIR__ . '/includes/header.php';
?>
<main class="governance-page domain-theme domain-<?= $key ?>">
  <div class="container">
    <nav class="governance-breadcrumb" aria-label="Breadcrumb"><a href="domains.php">Domains</a><span aria-hidden="true">/</span><span aria-current="page"><?= $name ?></span></nav>
    <section class="section-pad fractal-panel" aria-labelledby="domain-indicators-title">
      <div class="fractal-glass" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>
      <div class="section-heading">
        <span class="eyebrow">Domain indicators</span>
        <h1 id="domain-indicators-title"><?= $name ?></h1>
        <p>Indicators coming soon. Categories and indicators for this domain will be available here once added.</p>
      </div>
      <a class="solid-button glass-button" href="domains.php">Explore all domains <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </section>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
