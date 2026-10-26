@extends('layouts.portal')
@php
$pageTitle = 'Smart Living Indicators | Smart Iskandar Puteri';
$activePage = 'domains';
$pageStyles = ['css/governance.css', 'css/domain-themes.css', 'css/indicator-layout.css', 'css/domain-dashboard.css', 'css/smart-living.css', 'css/domain-intro-background.css'];
$categories = ['Health', 'Housing', 'Recreation', 'Safety', 'Sports & Recreation'];
$indicators = [
  ['Online Unified Health File', 0, 'fa-file-medical', 'Percentage of the population with an online unified health file accessible to healthcare providers.'],
  ['Medical Appointment', 0, 'fa-calendar-check', 'Remote medical appointments per 100,000 population.'],
  ['Real-time Air & Water Alert', 0, 'fa-bell', 'Percentage of the population with access to real-time air and water quality alerts.'],
  ['Smart Electric Meter', 1, 'fa-bolt', 'Percentage of households with smart energy meters.'],
  ['Smart Water Meter', 1, 'fa-droplet', 'Percentage of households with smart water meters.'],
  ['Online Booking', 2, 'fa-calendar-days', 'Percentage of public recreation services that can be booked online.'],
  ['Digital Surveillance / CCTV', 3, 'fa-video', 'Percentage of city area covered by digital surveillance cameras.'],
  ['Volunteer Smartphone Patrol', 3, 'fa-mobile-screen-button', 'Use and availability of smartphone-based community safety patrol.'],
  ['Fire Safety', 3, 'fa-fire-extinguisher', 'High-risk buildings with fire certificates.'],
  ['Fire & Rescue Response', 3, 'fa-truck', 'Fire and rescue response time.'],
  ['Crime Index', 3, 'fa-shield-halved', 'Crime index against the relevant threshold.'],
  ['Online Sports/Recreation Booking', 4, 'fa-person-running', 'Online bookings for sports and recreational activities.'],
  ['Digitalised Cultural Records', 4, 'fa-landmark', 'Percentage of cultural records digitised.'],
  ['E-Books', 4, 'fa-book-open', 'Number of public library e-book titles.'],
  ['Active Library Users', 4, 'fa-users', 'Percentage of the population who are active public library users.'],
];
$initiatives = [
  ['Smart Parking / ParkMax@MBIP', 'fa-square-parking', 'Launched on 1 April 2024, ParkMax@MBIP supports digital parking payments, e-coupon purchases and balance checking and updates.', 'Digital and convenient city services. No specific ISO indicator mapping is asserted.'],
  ['Smart Building Platform', 'fa-house-chimney', 'Integrates solar energy, water and electricity monitoring, the Rainwater Collection System (SPAH), and lighting sensors.', 'Smart housing and buildings, resource monitoring and efficient utilities.'],
  ['AI CCTV / Smart Surveillance', 'fa-video', 'AI CCTV supports city surveillance. The Iskandar Puteri Command and Control Centre (IPCCC) provides 24/7 monitoring of safety, traffic, disasters and other city incidents.', 'Relevant to digital surveillance and community safety; a suggested relationship rather than a confirmed indicator mapping.'],
  ['Smart, Low-Carbon & Sustainable Neighbourhoods', 'fa-tree', 'The Iskandar Puteri 2035 planning material discusses smart homes and sustainable neighbourhoods, including neighbourhood recycling associated with Smart People and Smart Living.', 'Quality of living, sustainable communities and neighbourhood participation.'],
];
@endphp
@section('content')

<main class="governance-page domain-theme domain-living domain-dashboard">
  <div class="indicator-domain-hero domain-hero-illustrated domain-photo-hero" data-living-entrance="pending">
    <dialog class="living-house-intro" data-living-intro aria-label="Smart Living introduction">
      @include('partials.domain-intro-background', ['backdropClass' => 'living-intro-backdrop'])
      <div class="living-intro-stage" data-living-house-stage aria-hidden="true"></div>
      <div class="living-intro-copy" role="status">
        <span>SMART CITY ISKANDAR PUTERI</span>
        <strong>Smart Living</strong>
        <p>Opening the door to smarter living.</p>
      </div>
      <button type="button" class="living-intro-skip" autofocus>Skip intro <span aria-hidden="true">&rarr;</span></button>
    </dialog>
    <img class="domain-hero-photo" src="{{ asset('images/smart%20living.jpeg?v=' . (filemtime(public_path('images/smart living.jpeg')))) }}" alt="" fetchpriority="high">
    <div class="container">
      @include('partials.breadcrumb', ['items' => [['Domains', 'domains.php'], ['Smart Living', null]], 'includeHome' => false])
      <section class="governance-banner" aria-labelledby="governance-title">
        <div class="governance-banner-copy">
          <div class="governance-title-row"><span class="governance-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>
            <div><span class="eyebrow">Featured domain</span>
              <h1 id="governance-title">Smart <span class="domain-heading-accent">Living</span></h1>
            </div>
          </div>
          <p>Supporting healthier, safer and more convenient everyday living through connected health, housing, recreation and community services in Iskandar Puteri.</p>
          <div class="governance-summary">
            <div class="governance-stat"><i class="fa-solid fa-chart-column" aria-hidden="true"></i><span><strong>15</strong> Indicators</span></div>
            <div class="governance-stat"><i class="fa-solid fa-layer-group" aria-hidden="true"></i><span><strong>5</strong> Categories</span></div>
          </div>
          <a class="portal-hero-scroll domain-hero-scroll" href="#related-governance">View Related Initiatives <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
        </div>


      </section>

    </div>
  </div>
  <div class="container">
    <section class="governance-explorer" aria-labelledby="indicators-title">
      <div class="governance-results">
        <div class="governance-results-heading">
          <div><span class="eyebrow">Connected everyday living</span>
            <h2 id="indicators-title">Explore Indicators</h2>
            <p>Discover the key indicators for Smart Living.</p>
          </div>
          <div class="indicator-category-select"><label for="indicator-category">Category</label><select id="indicator-category" aria-controls="governance-indicators">
              <option value="all">All categories</option>@foreach($categories as $categoryIndex => $category)<option value="{!! $categoryIndex !!}">{!! htmlspecialchars($category) !!}</option>@endforeach
            </select></div>
          <div class="governance-search">
            <p id="indicator-count" role="status" aria-live="polite">Showing 15 of 15 indicators</p><label for="indicator-search" class="visually-hidden">Search indicators</label>
            <div><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input type="search" id="indicator-search" placeholder="Search indicators…" aria-controls="governance-indicators"></div>
          </div>
        </div>
        <div class="governance-indicators" id="governance-indicators">
          @foreach($indicators as [$name, $categoryIndex, $icon, $description])
            <article class="governance-indicator" data-category="{!! $categoryIndex !!}">
              <div class="indicator-card-summary">
                <div class="indicator-title"><span class="governance-icon"><i class="fa-solid {!! $icon !!}" aria-hidden="true"></i></span>
                  <h3>{!! htmlspecialchars($name) !!}</h3>
                </div>
                <span class="indicator-label">Category</span><span class="indicator-category">{!! htmlspecialchars($categories[$categoryIndex]) !!}</span>
                <p>{!! htmlspecialchars($description) !!}</p>
                <div class="indicator-metrics">
                  <span class="indicator-status"><span aria-hidden="true"></span>Awaiting data</span>
                  <div class="indicator-progress-label"><span>Progress preview</span><span>Sample 100%</span></div>
                  <div class="indicator-progress" aria-hidden="true"><span></span></div>
                  <small>Illustrative only · not a reported measurement</small>
                </div>
                @if($name === 'Intelligent Traffic Light System')
                  <a class="indicator-detail-link" href="{{ portal_url('intelligent-traffic-light.php') }}">View indicator details <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                @else
                  <details class="domain-indicator-details"><summary>View indicator details <span aria-hidden="true">→</span></summary><p><strong>{!! htmlspecialchars($categories[$categoryIndex]) !!}</strong><br>{!! htmlspecialchars($description) !!}</p><p>Measurement definitions, reporting values and responsible agencies are awaiting confirmation.</p></details>
                @endif
              </div>
            </article>
          @endforeach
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
        <p>Explore initiatives supporting Smart Living.</p>
      </div>
      @php
$domainLabel = 'Smart Living';
@endphp
@include('partials.domain-initiative-cards')

    </section>
  </div>
</main>
<script>

  (() => {
    const hero = document.querySelector('[data-living-entrance]');
    const dialog = hero?.querySelector('[data-living-intro]');
    if (!dialog || hero.dataset.livingEntrance !== 'pending') return;
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    if (motion.matches || !dialog.showModal) { hero.dataset.livingEntrance = 'fallback'; return; }
    const listeners = new AbortController();
    let stopped = false, watchdog;
    const removal = new MutationObserver(() => { if (!dialog.isConnected) finish('removed'); });
    function finish(state = 'complete') {
      if (stopped) return;
      stopped = true;
      clearTimeout(watchdog); listeners.abort(); removal.disconnect();
      hero.dataset.livingEntrance = state;
      dialog.close();
      if (dialog.isConnected && state !== 'removed' && state !== 'pagehide') {
        const heading = hero.querySelector('h1');
        heading?.setAttribute('tabindex', '-1');
        heading?.focus({ preventScroll:true });
      }
    }
    dialog.querySelector('.living-intro-skip').addEventListener('click', () => finish('skipped'), { signal:listeners.signal });
    dialog.addEventListener('keydown', event => {
      if (event.key === 'Tab') {
        event.preventDefault();
        dialog.querySelector('.living-intro-skip').focus();
      }
    }, { signal:listeners.signal });
    dialog.addEventListener('cancel', event => { event.preventDefault(); finish('skipped'); }, { signal:listeners.signal });
    dialog.addEventListener('close', () => finish('complete'), { signal:listeners.signal });
    motion.addEventListener('change', () => { if (motion.matches) finish('fallback'); }, { signal:listeners.signal });
    window.addEventListener('pagehide', () => finish('pagehide'), { signal:listeners.signal });
    removal.observe(document.body, { childList:true, subtree:true });
    dialog.showModal();
    watchdog = setTimeout(() => finish('fallback'), 8000);
    import("{{ asset('js/domain-intro-background.js') }}?v={{ filemtime(public_path('js/domain-intro-background.js')) }}")
      .then(module => module.prepareDomainIntroBackground(dialog))
      .then(() => import("{{ asset('js/living-house/living-house.js') }}?v={{ filemtime(public_path('js/living-house/living-house.js')) }}"))
      .then(module => {
        if (stopped || !dialog.isConnected || motion.matches) return;
        clearTimeout(watchdog);
        // Release the page even if a device cannot finish rendering the intro.
        watchdog = setTimeout(() => finish('fallback'), 15000);
        module.startLivingHouse(dialog, finish);
      }).catch(() => finish('fallback'));
  })();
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
      document.querySelector('#indicator-count').textContent = `Showing ${count} of ${cards.length} indicators`;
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

@endsection
