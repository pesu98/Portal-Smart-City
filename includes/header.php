<?php require_once __DIR__ . '/breadcrumb.php'; ?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script>
    try {
      document.documentElement.dataset.bsTheme = localStorage.getItem('portal-theme') === 'dark' ? 'dark' : 'light';
    } catch (_) {
      document.documentElement.dataset.bsTheme = 'light';
    }
  </script>
  <meta name="description" content="Bandar Pintar Iskandar Puteri smart city portal">
  <title><?= htmlspecialchars($pageTitle ?? 'Bandar Pintar Iskandar Puteri', ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>">
  <?php foreach ($pageStyles ?? [] as $stylesheet): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($stylesheet, ENT_QUOTES, 'UTF-8') ?>?v=<?= filemtime(__DIR__ . '/../' . $stylesheet) ?>">
  <?php endforeach; ?>
  <link rel="stylesheet" href="css/breadcrumb.css?v=<?= filemtime(__DIR__ . '/../css/breadcrumb.css') ?>">
  <link rel="stylesheet" href="css/page-heroes.css?v=<?= filemtime(__DIR__ . '/../css/page-heroes.css') ?>">
  <link rel="stylesheet" href="css/filters.css?v=<?= filemtime(__DIR__ . '/../css/filters.css') ?>">
</head>

<body>
  <header id="top">
    <nav class="navbar navbar-expand-xl" aria-label="Main navigation">
      <div class="container">
        <a class="navbar-brand brand" href="index.php" aria-label="Bandar Pintar Iskandar Puteri home">
          <img class="mbip-brand-logo" src="images/logo2.png" alt="Majlis Bandaraya Iskandar Puteri logo">
          <img class="smart-city-brand-logo" src="images/smartcitylogo.png" alt="Smart City Iskandar Puteri logo">
          <span class="brand-text" style="font-family: Inter; font-weight: 800;"><strong>SMART CITY</strong><strong>ISKANDAR PUTERI</strong></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primary-navigation" aria-controls="primary-navigation" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="primary-navigation">
          <ul class="navbar-nav mx-auto mb-2 mb-xl-0">
            <li class="nav-item"><a class="nav-link<?= ($activePage ?? '') === 'home' ? ' active' : '' ?>" href="index.php" <?= ($activePage ?? '') === 'home' ? ' aria-current="page"' : '' ?>>Home</a></li>
            <li class="nav-item"><a class="nav-link<?= ($activePage ?? '') === 'domains' ? ' active' : '' ?>" href="domains.php" <?= ($activePage ?? '') === 'domains' ? ' aria-current="page"' : '' ?>>Domains</a></li>
            <li class="nav-item"><a class="nav-link<?= ($activePage ?? '') === 'dashboard' ? ' active' : '' ?>" href="dashboard.php" <?= ($activePage ?? '') === 'dashboard' ? ' aria-current="page"' : '' ?>>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link<?= in_array($activePage ?? '', ['initiatives', 'parkmax'], true) ? ' active' : '' ?>" href="initiatives.php" <?= ($activePage ?? '') === 'initiatives' ? ' aria-current="page"' : '' ?>>Initiatives</a></li>
            <li class="nav-item dropdown">
              <button class="nav-link dropdown-toggle<?= in_array($activePage ?? '', ['news', 'gallery'], true) ? ' active' : '' ?>" id="media-menu" type="button" data-bs-toggle="dropdown" aria-expanded="false">Media</button>
              <ul class="dropdown-menu dropdown-menu-xl-end" aria-labelledby="media-menu">
                <li><a class="dropdown-item<?= ($activePage ?? '') === 'news' ? ' active' : '' ?>" href="news.php" <?= ($activePage ?? '') === 'news' ? ' aria-current="page"' : '' ?>>News</a></li>
                <li><a class="dropdown-item<?= ($activePage ?? '') === 'gallery' ? ' active' : '' ?>" href="gallery.php" <?= ($activePage ?? '') === 'gallery' ? ' aria-current="page"' : '' ?>>Gallery</a></li>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <button class="nav-link dropdown-toggle<?= in_array($activePage ?? '', ['about', 'governance', 'journey', 'achievements'], true) ? ' active' : '' ?>" id="about-menu" type="button" data-bs-toggle="dropdown" aria-expanded="false">About</button>
              <ul class="dropdown-menu dropdown-menu-xl-end" aria-labelledby="about-menu">
                <li><a class="dropdown-item<?= ($activePage ?? '') === 'about' ? ' active' : '' ?>" href="about.php" <?= ($activePage ?? '') === 'about' ? ' aria-current="page"' : '' ?>>Iskandar Puteri</a></li>
                <li><a class="dropdown-item<?= ($activePage ?? '') === 'governance' ? ' active' : '' ?>" href="governance.php" <?= ($activePage ?? '') === 'governance' ? ' aria-current="page"' : '' ?>>Governance</a></li>
                <li><a class="dropdown-item<?= ($activePage ?? '') === 'journey' ? ' active' : '' ?>" href="journey.php" <?= ($activePage ?? '') === 'journey' ? ' aria-current="page"' : '' ?>>Journey</a></li>
                <li><a class="dropdown-item<?= ($activePage ?? '') === 'achievements' ? ' active' : '' ?>" href="achievements.php" <?= ($activePage ?? '') === 'achievements' ? ' aria-current="page"' : '' ?>>Achievements &amp; Awards</a></li>
              </ul>
            </li>
          </ul>
          <div class="nav-actions">
            <button class="search-icon nav-icon-button" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-search" aria-controls="navbar-search" aria-expanded="false" aria-label="Open search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
            <div class="language-switch" role="group" aria-label="Language">
              <a href="?lang=bm" lang="ms" aria-label="Bahasa Melayu">BM</a>
              <span aria-hidden="true">|</span>
              <a href="?lang=en" lang="en" aria-label="English">EN</a>
            </div>
            <button class="nav-icon-button" id="theme-toggle" type="button" aria-label="Switch to dark mode" title="Switch theme"><i class="fa-solid fa-moon" aria-hidden="true"></i></button>
            <a class="nav-icon-button account-link" href="login.php" aria-label="Log in to your account" title="Login / Account"><i class="fa-regular fa-user" aria-hidden="true"></i></a>
          </div>
        </div>
      </div>
    </nav>
    <div class="collapse" id="navbar-search">
      <div class="container navbar-search-panel">
        <form class="hero-search" id="portal-search" role="search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input class="form-control" type="search" name="q" placeholder="Search indicators, initiatives or keywords..." aria-label="Search the portal"><button class="btn btn-primary" type="submit">Search</button></form>
        <p class="search-feedback" role="status" aria-live="polite"></p>
      </div>
    </div>
    <div class="scroll-progress" aria-hidden="true"></div>
  </header>
