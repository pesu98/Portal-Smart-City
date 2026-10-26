@extends('layouts.portal')
@php
$pageTitle = 'Smart Infrastructure Indicators | Smart Iskandar Puteri';
$activePage = 'domains';
$pageStyles = ['css/governance.css', 'css/domain-themes.css', 'css/indicator-layout.css', 'css/domain-dashboard.css', 'css/smart-infrastructure.css', 'css/domain-intro-background.css'];
$categories = ['Digital Connectivity', 'Intelligent Urban Infrastructure', 'Asset Management', 'Integrated City Systems'];
$indicators = [
  ['Broadband Connectivity Coverage', 0, 'fa-wifi', 'Availability of broadband connections across the city.'],
  ['Public Internet Accessibility', 0, 'fa-globe', 'Availability of internet access in public areas.'],
  ['Digital Network Infrastructure', 0, 'fa-network-wired', 'Development of infrastructure supporting digital connectivity.'],
  ['Intelligent Traffic Light System', 1, 'fa-traffic-light', 'Implementation of intelligent traffic signal technology.'],
  ['Smart Street Lighting', 1, 'fa-lightbulb', 'Adoption of sensor-enabled and programmable street lighting.'],
  ['Smart Infrastructure Monitoring', 1, 'fa-display', 'Use of technology to monitor municipal infrastructure.'],
  ['Digital Asset Inventory', 2, 'fa-database', 'Digitisation of municipal asset information.'],
  ['Infrastructure Asset Monitoring', 2, 'fa-chart-line', 'Digital monitoring and management of infrastructure assets.'],
  ['Integrated City Data Systems', 3, 'fa-server', 'Integration of digital infrastructure and municipal monitoring information.'],
];
$initiatives = [
  ['One Inventory MBIP', 'fa-database', 'A digital inventory system intended to improve the efficiency of municipal operations and infrastructure management.', '', 'Digital Asset Inventory; Infrastructure Asset Monitoring.'],
  ['Iskandar Puteri Intelligent Traffic Light System (MBIPITS)', 'fa-traffic-light', 'A smart traffic-light system incorporating sensor technology and remotely managed traffic configurations to improve traffic coordination.', 'Also relevant to Smart Mobility.', 'Intelligent Traffic Light System.'],
  ['Smart Street Lighting (LED)', 'fa-lightbulb', 'Smart LED street lighting incorporating sensors and timers as part of MBIP\'s urban technology initiatives.', '', 'Smart Street Lighting.'],
  ['Iskandar Puteri Command and Control Centre (IPCCC)', 'fa-display', 'A centralised municipal monitoring system integrating city information to support monitoring of traffic, security, disasters and infrastructure.', 'Also featured under Smart Governance.', 'Integrated City Data Systems; Smart Infrastructure Monitoring.'],
];
@endphp
@section('content')

<main class="governance-page domain-theme domain-infrastructure domain-dashboard">
  <dialog class="infrastructure-intro" data-infrastructure-intro aria-labelledby="infrastructure-intro-title">
    @include('partials.domain-intro-background', ['backdropClass' => 'infrastructure-intro-backdrop'])
    <div class="infrastructure-intro-stage" aria-hidden="true">
      <div class="infrastructure-building">
        @for($panel = 0; $panel < 9; $panel++)
          <img class="infrastructure-building-panel" data-building-panel="{{ $panel }}" style="clip-path:inset({{ intdiv($panel, 3) * 100 / 3 }}% {{ (2 - $panel % 3) * 100 / 3 }}% {{ (2 - intdiv($panel, 3)) * 100 / 3 }}% {{ ($panel % 3) * 100 / 3 }}%)" src="{{ asset('images/building-cutout.png') }}" width="1832" height="858" alt="" draggable="false">
        @endfor
        <img class="infrastructure-building-complete" src="{{ asset('images/building-cutout.png') }}" width="1832" height="858" alt="" draggable="false">
      </div>
    </div>
    <div class="infrastructure-intro-copy"><span>SMART CITY ISKANDAR PUTERI</span><strong id="infrastructure-intro-title">Smart Infrastructure</strong><p>Building a connected city.</p></div>

  </dialog>
  <div class="indicator-domain-hero domain-hero-illustrated domain-photo-hero">
    <img class="domain-hero-photo" src="{{ asset('images/smart%20infrastructure.jpeg?v=' . (filemtime(public_path('images/smart infrastructure.jpeg')))) }}" alt="" fetchpriority="high">
    <div class="container">
      @include('partials.breadcrumb', ['items' => [['Domains', 'domains.php'], ['Smart Infrastructure', null]], 'includeHome' => false])
      <section class="governance-banner" aria-labelledby="governance-title">
        <div class="governance-banner-copy">
          <div class="governance-title-row"><span class="governance-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>
            <div><span class="eyebrow">Featured domain</span>
              <h1 id="governance-title">Smart <span class="domain-heading-accent">Infrastructure</span></h1>
            </div>
          </div>
          <p>Strengthening Iskandar Puteri's urban infrastructure through intelligent systems, digital connectivity, integrated monitoring and technology-driven municipal services.</p>
          <div class="governance-summary">
            <div class="governance-stat"><i class="fa-solid fa-chart-column" aria-hidden="true"></i><span><strong>9</strong> Proposed Indicators</span></div>
            <div class="governance-stat"><i class="fa-solid fa-layer-group" aria-hidden="true"></i><span><strong>4</strong> Categories</span></div>
            <div class="governance-stat"><i class="fa-solid fa-flag" aria-hidden="true"></i><span><strong>4</strong> Related Initiatives</span></div>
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
          <div><span class="eyebrow">Connected systems for a smarter city</span>
            <h2 id="indicators-title">Explore Indicators</h2>
            <p>Proposed measurable indicators based on programme activities. These are not verified official MBIP/MS ISO indicator titles. Categories are portal groupings, not official ISO categories. Definitions, totals and status data are pending confirmation. Broadband and public-internet indicators are proposed future measurement areas, not confirmed connectivity achievements.</p>
          </div>
          <div class="indicator-category-select"><label for="indicator-category">Category</label><select id="indicator-category" aria-controls="governance-indicators">
              <option value="all">All categories</option>@foreach($categories as $categoryIndex => $category)<option value="{!! $categoryIndex !!}">{!! htmlspecialchars($category) !!}</option>@endforeach
            </select></div>
          <div class="governance-search">
            <p id="indicator-count" role="status" aria-live="polite">Showing 9 of 9 proposed indicators</p><label for="indicator-search" class="visually-hidden">Search indicators</label>
            <div><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input type="search" id="indicator-search" placeholder="Search indicators…" aria-controls="governance-indicators"></div>
          </div>
        </div>
        <div class="governance-indicators" id="governance-indicators">
          @foreach($indicators as [$name, $categoryIndex, $icon, $description])
            <article class="governance-indicator" id="{!! strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $name), '-')) !!}" data-category="{!! $categoryIndex !!}">
              <div class="indicator-card-summary">
                <div class="indicator-title"><span class="governance-icon"><i class="fa-solid {!! $icon !!}" aria-hidden="true"></i></span>
                  <h3>{!! htmlspecialchars($name) !!}</h3>
                </div>
                <span class="indicator-label">Category</span><span class="indicator-category">{!! htmlspecialchars($categories[$categoryIndex]) !!}</span>
                <p>{!! htmlspecialchars($description) !!}</p>
                <div class="indicator-metrics">
                  <span class="indicator-status"><span aria-hidden="true"></span>Proposed indicator</span>
                  <div class="indicator-progress-label"><span>Progress preview</span><span>Sample 100%</span></div>
                  <div class="indicator-progress" aria-hidden="true"><span></span></div>
                  <small>Illustrative only · official dataset pending confirmation</small>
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
        <p>Explore initiatives supporting Smart Infrastructure.</p>
      </div>
      @php
$domainLabel = 'Smart Infrastructure';
@endphp
@include('partials.domain-initiative-cards')

    </section>
  </div>
</main>
<script>
  (() => {
    const dialog = document.querySelector('[data-infrastructure-intro]');
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    if (!dialog || dialog.dataset.initialized || motion.matches || !dialog.showModal) return;
    dialog.dataset.initialized = 'true';
    const listeners = new AbortController();
    let stopped = false, watchdog;
    const removal = new MutationObserver(() => { if (!dialog.isConnected) finish('removed'); });
    function finish(state = 'complete') {
      if (stopped) return;
      stopped = true;
      clearTimeout(watchdog); listeners.abort(); removal.disconnect(); dialog.close();
      if (dialog.isConnected && state !== 'removed' && state !== 'pagehide') {
        const heading = dialog.closest('.domain-infrastructure').querySelector('h1');
        heading?.setAttribute('tabindex', '-1'); heading?.focus({ preventScroll:true });
      }
    }

    dialog.addEventListener('cancel', event => { event.preventDefault(); finish('skipped'); }, { signal:listeners.signal });
    dialog.addEventListener('close', () => finish(), { signal:listeners.signal });
    motion.addEventListener('change', () => { if (motion.matches) finish('fallback'); }, { signal:listeners.signal });
    window.addEventListener('pagehide', () => finish('pagehide'), { signal:listeners.signal });
    removal.observe(document.body, { childList:true, subtree:true });
    dialog.showModal();
    watchdog = setTimeout(() => finish('fallback'), 10000);
    import("{{ asset('js/domain-intro-background.js?v=' . filemtime(public_path('js/domain-intro-background.js'))) }}")
      .then(module => module.prepareDomainIntroBackground(dialog))
      .then(() => import("{{ asset('js/infrastructure-building-intro.js?v=' . filemtime(public_path('js/infrastructure-building-intro.js'))) }}"))
      .then(async ({ startInfrastructureBuilding }) => {
        await dialog.querySelector('img').decode();
        if (stopped || !dialog.isConnected || motion.matches) return;
        clearTimeout(watchdog); watchdog = setTimeout(() => finish('fallback'), 9000);
        startInfrastructureBuilding(dialog, { signal:listeners.signal, onComplete:finish });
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
      document.querySelector('#indicator-count').textContent = `Showing ${count} of ${cards.length} proposed indicators`;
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
