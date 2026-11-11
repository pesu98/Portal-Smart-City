@extends('layouts.portal')
@php
$pageTitle = 'Smart Environment Indicators | Smart Iskandar Puteri';
$activePage = 'domains';
$pageStyles = ['css/governance.css', 'css/domain-themes.css', 'css/indicator-layout.css', 'css/domain-dashboard.css', 'css/smart-environment.css', 'css/domain-intro-background.css'];
$categories = ['Green Spaces & Biodiversity', 'Waste Management & Recycling', 'Environmental Monitoring', 'Sustainable Food Systems'];
$indicators = [
  ['Green Space Coverage', 0, 'fa-tree', 'Availability of green spaces within Iskandar Puteri.'],
  ['Urban Tree Inventory', 0, 'fa-seedling', 'Digital recording and monitoring of urban trees.'],
  ['Smart Green Space Management', 0, 'fa-leaf', 'Use of technology to monitor and manage green spaces.'],
  ['Recycling Participation', 1, 'fa-recycle', 'Community participation in recycling programmes.'],
  ['Used Cooking Oil Recycling', 1, 'fa-droplet', 'Collection and recycling of used cooking oil.'],
  ['Recycling Facility Accessibility', 1, 'fa-map-location-dot', 'Availability of accessible recycling facilities.'],
  ['Environmental Quality Monitoring', 2, 'fa-chart-line', 'Monitoring of environmental conditions through digital systems.'],
  ['Community Garden Participation', 3, 'fa-people-group', 'Community involvement in urban gardening activities.'],
  ['Urban Food Production', 3, 'fa-seedling', 'Development of local food production through urban agriculture.'],
];
$initiatives = [
  ['Smart Green Spaces (IPAC)', 'fa-tree', 'An MBIP programme supporting smarter management of green spaces and urban sustainability.', '', 'Green Space Coverage; Smart Green Space Management.'],
  ['Oil2Wang Project', 'fa-droplet', 'An MBIP recycling initiative focused on collecting used cooking oil and encouraging sustainable waste-management practices.', '', 'Used Cooking Oil Recycling.'],
  ['Sunway Grid Recycling Centre', 'fa-recycle', 'A recycling facility documented under MBIP\'s Smart Environment programme, providing a physical location supporting recycling activities.', '', 'Recycling Participation; Recycling Facility Accessibility.'],
  ['Food Security Community Garden', 'fa-seedling', 'A community-based programme supporting urban agriculture, local food production and sustainable living.', '', 'Community Garden Participation; Urban Food Production.'],
];
@endphp
@section('content')

<main class="governance-page domain-theme domain-environment domain-dashboard">
  <dialog class="environment-intro" data-environment-intro aria-labelledby="environment-intro-title">
    @include('partials.domain-intro-background', ['backdropClass' => 'environment-intro-backdrop'])
    <div class="environment-intro-stage" data-environment-stage aria-hidden="true"></div>
    <div class="environment-intro-copy"><span>SMART CITY ISKANDAR PUTERI</span><strong id="environment-intro-title">Smart Environment</strong><p>Reduce. Reuse. Recycle.</p></div>

  </dialog>
  <div class="indicator-domain-hero domain-hero-illustrated domain-photo-hero">
    <img class="domain-hero-photo" src="{{ asset('images/smart%20environment.jpeg?v=' . (filemtime(public_path('images/smart environment.jpeg')))) }}" alt="" fetchpriority="high">
    <div class="container">
      @include('partials.breadcrumb', ['items' => [['Domains', 'domains.php'], ['Smart Environment', null]], 'includeHome' => false])
      <section class="governance-banner" aria-labelledby="governance-title">
        <div class="governance-banner-copy">
          <div class="governance-title-row"><span class="governance-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>
            <div><span class="eyebrow">Featured domain</span>
              <h1 id="governance-title">Smart <span class="domain-heading-accent">Environment</span></h1>
            </div>
          </div>
          <p>Creating amore sustainable Iskandar Puteri through smart environmental management, recycling initiatives, green spaces and community-driven sustainability programmes.</p>
          <div class="governance-summary">
            <div class="governance-stat"><i class="fa-solid fa-chart-column" aria-hidden="true"></i><span><strong>{{ isset($workbookList) ? $workbookList['records']->count() : 9 }}</strong> {{ isset($workbookList) ? 'Indicators' : 'Proposed Indicators' }}</span></div>
            <div class="governance-stat"><i class="fa-solid fa-layer-group" aria-hidden="true"></i><span><strong>{{ isset($workbookList) ? $workbookList['categories']->count() : 4 }}</strong> {{ isset($workbookList) ? 'ISO Categories' : 'Categories' }}</span></div>
            <div class="governance-stat"><i class="fa-solid fa-flag" aria-hidden="true"></i><span><strong>4</strong> Related Initiatives</span></div>
          </div>
          <a class="portal-hero-scroll domain-hero-scroll" href="#related-governance">View Related Initiatives <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
        </div>



      </section>

    </div>
  </div>
  <div class="container">
    @if(isset($workbookList))
      @include('partials.workbook.indicator-list')
    @else
    <section class="governance-explorer" aria-labelledby="indicators-title">
      <div class="governance-results">
        <div class="governance-results-heading">
          <div><span class="eyebrow">A greener, more sustainable city</span>
            <h2 id="indicators-title">Explore Indicators</h2>
            <p>Proposed measurable indicators based on programme activities. These are not verified official MBIP/MS ISO indicator titles. Categories are portal groupings, not official ISO categories. Definitions, totals and status data are pending confirmation.</p>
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
            <article class="governance-indicator" data-category="{!! $categoryIndex !!}">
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
    @endif

    <section class="governance-related" id="related-governance" aria-labelledby="related-title">
      <div class="section-heading"><span class="eyebrow">From planning to action</span>
        <h2 id="related-title">Related Initiatives</h2>
        <p>Explore initiatives supporting Smart Environment.</p>
      </div>
      @php
$domainLabel = 'Smart Environment';
@endphp
@include('partials.domain-initiative-cards')

    </section>
  </div>
</main>
<script>
  (() => {
    const dialog = document.querySelector('[data-environment-intro]');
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
        const heading = dialog.closest('.domain-environment').querySelector('h1');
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
      .then(() => import("{{ asset('js/environment-intro/environment-intro.js?v=' . filemtime(public_path('js/environment-intro/environment-intro.js'))) }}"))
      .then(({ startEnvironmentIntro }) => {
        if (stopped || !dialog.isConnected || motion.matches) return;
        clearTimeout(watchdog); watchdog = setTimeout(() => finish('fallback'), 9000);
        startEnvironmentIntro(dialog, { signal:listeners.signal, onComplete:finish });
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
      document.querySelector('#indicator-count').textContent = `Showing ${count} of ${cards.length} ${document.querySelector('[data-workbook-list]') ? 'indicators' : 'proposed indicators'}`;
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
