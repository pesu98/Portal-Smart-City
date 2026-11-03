<header id="top">
    <nav class="navbar navbar-expand-xl" aria-label="Main navigation">
      <div class="container">
        <a class="navbar-brand brand" href="{{ portal_url('index.php') }}" aria-label="Bandar Pintar Iskandar Puteri home">
          <img class="mbip-brand-logo" src="{{ asset('images/logo2.png') }}" alt="Majlis Bandaraya Iskandar Puteri logo">
          <img class="smart-city-brand-logo" src="{{ asset('images/smartcitylogo.png') }}" alt="Smart City Iskandar Puteri logo">
          <span class="brand-text" style="font-family: Inter; font-weight: 800;"><strong>SMART CITY</strong><strong>ISKANDAR PUTERI</strong></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primary-navigation" aria-controls="primary-navigation" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="primary-navigation">
          <ul class="navbar-nav mx-auto mb-2 mb-xl-0">
            <li class="nav-item"><a class="nav-link{!! ($activePage ?? '') === 'home' ? ' active' : '' !!}" href="{{ portal_url('index.php') }}" {!! ($activePage ?? '') === 'home' ? ' aria-current="page"' : '' !!}>Home</a></li>
            <li class="nav-item dropdown">
              <button class="nav-link dropdown-toggle{{ in_array($activePage ?? '', ['ratings', 'domains'], true) ? ' active' : '' }}" id="ratings-menu" type="button" data-bs-toggle="dropdown" aria-expanded="false">Ratings</button>
              <ul class="dropdown-menu ratings-menu" aria-labelledby="ratings-menu">
                @foreach(config('ratings.levels') as $ratingNumber => $ratingItem)
                <li>
                  <a class="dropdown-item{{ request()->routeIs('ratings.show') && (int) request()->route('level') === $ratingNumber ? ' active' : '' }}" href="{{ route('ratings.show', ['level' => $ratingNumber]) }}" @if(request()->routeIs('ratings.show') && (int) request()->route('level') === $ratingNumber) aria-current="page" @endif>
                    <span>Level {{ $ratingNumber }}: {{ $ratingItem['title'] }}</span>
                    @if($ratingNumber === 1)
                      <small class="ratings-menu-status">Achieved</small>
                    @elseif($ratingNumber === 2)
                      <small class="ratings-menu-status ratings-menu-status--target">Target 2026</small>
                    @endif
                  </a>
                </li>
                @endforeach
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item{{ ($activePage ?? '') === 'domains' ? ' active' : '' }}" href="{{ route('domains') }}" @if(($activePage ?? '') === 'domains') aria-current="{{ request()->routeIs('domains') ? 'page' : 'location' }}" @endif>Domains / Indicators</a></li>
              </ul>
            </li>
            <li class="nav-item"><a class="nav-link{!! ($activePage ?? '') === 'dashboard' ? ' active' : '' !!}" href="{{ portal_url('dashboard.php') }}" {!! ($activePage ?? '') === 'dashboard' ? ' aria-current="page"' : '' !!}>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link{!! in_array($activePage ?? '', ['initiatives', 'parkmax'], true) ? ' active' : '' !!}" href="{{ portal_url('initiatives.php') }}" {!! ($activePage ?? '') === 'initiatives' ? ' aria-current="page"' : '' !!}>Initiatives</a></li>
            <li class="nav-item dropdown">
              <button class="nav-link dropdown-toggle{!! in_array($activePage ?? '', ['news', 'gallery'], true) ? ' active' : '' !!}" id="media-menu" type="button" data-bs-toggle="dropdown" aria-expanded="false">Media</button>
              <ul class="dropdown-menu dropdown-menu-xl-end" aria-labelledby="media-menu">
                <li><a class="dropdown-item{!! ($activePage ?? '') === 'news' ? ' active' : '' !!}" href="{{ portal_url('news.php') }}" {!! ($activePage ?? '') === 'news' ? ' aria-current="page"' : '' !!}>News</a></li>
                <li><a class="dropdown-item{!! ($activePage ?? '') === 'gallery' ? ' active' : '' !!}" href="{{ portal_url('gallery.php') }}" {!! ($activePage ?? '') === 'gallery' ? ' aria-current="page"' : '' !!}>Gallery</a></li>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <button class="nav-link dropdown-toggle{!! in_array($activePage ?? '', ['about', 'governance', 'journey', 'achievements'], true) ? ' active' : '' !!}" id="about-menu" type="button" data-bs-toggle="dropdown" aria-expanded="false">About</button>
              <ul class="dropdown-menu dropdown-menu-xl-end" aria-labelledby="about-menu">
                <li><a class="dropdown-item{!! ($activePage ?? '') === 'about' ? ' active' : '' !!}" href="{{ portal_url('about.php') }}" {!! ($activePage ?? '') === 'about' ? ' aria-current="page"' : '' !!}>Iskandar Puteri</a></li>
                <li><a class="dropdown-item{!! ($activePage ?? '') === 'governance' ? ' active' : '' !!}" href="{{ portal_url('governance.php') }}" {!! ($activePage ?? '') === 'governance' ? ' aria-current="page"' : '' !!}>Governance</a></li>
                <li><a class="dropdown-item{!! ($activePage ?? '') === 'journey' ? ' active' : '' !!}" href="{{ portal_url('journey.php') }}" {!! ($activePage ?? '') === 'journey' ? ' aria-current="page"' : '' !!}>Journey</a></li>
                <li><a class="dropdown-item{!! ($activePage ?? '') === 'achievements' ? ' active' : '' !!}" href="{{ portal_url('achievements.php') }}" {!! ($activePage ?? '') === 'achievements' ? ' aria-current="page"' : '' !!}>Achievements &amp; Awards</a></li>
              </ul>
            </li>
          </ul>
          <div class="nav-actions">
            <button class="search-icon nav-icon-button" type="button" id="portal-search-trigger" aria-controls="navbar-search" aria-expanded="false" aria-label="Open search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
            <div class="language-switch" role="group" aria-label="Language">
              <a href="?lang=bm" lang="ms" aria-label="Bahasa Melayu">BM</a>
              <span aria-hidden="true">|</span>
              <a href="?lang=en" lang="en" aria-label="English">EN</a>
            </div>
            <button class="nav-icon-button" id="theme-toggle" type="button" aria-label="Switch to dark mode" title="Switch theme"><i class="fa-solid fa-moon" aria-hidden="true"></i></button>
            <button class="nav-icon-button account-link" id="profile-login-trigger" type="button" aria-label="Select login" aria-haspopup="dialog" aria-controls="profile-login-modal" aria-expanded="false" title="Login / Account"><i class="fa-regular fa-user" aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
    </nav>
    <div class="scroll-progress" aria-hidden="true"></div>
  </header>

  <section class="navbar-search-panel" id="navbar-search" aria-label="Portal search" hidden>
    <div class="navbar-search-row">
      <form class="hero-search" id="portal-search" role="search"><button class="navbar-search-submit" type="submit" aria-label="Search"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><circle cx="10.5" cy="10.5" r="7.5"/><path d="m16 16 5 5"/></svg></button><input class="form-control" type="search" name="q" placeholder="What are you looking for?" aria-label="Search the portal"></form>
      <button class="navbar-search-close" type="button" aria-label="Close search"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
    </div>
    <p class="search-feedback" role="status" aria-live="polite"></p>
  </section>
