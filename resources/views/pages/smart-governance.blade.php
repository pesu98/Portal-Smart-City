@extends('layouts.portal')
@php
$pageTitle = 'Smart Governance Indicators | Smart Iskandar Puteri';
$activePage = 'domains';
$pageStyles = ['css/governance.css', 'css/domain-themes.css', 'css/indicator-layout.css', 'css/domain-dashboard.css', 'css/smart-governance.css', 'css/domain-intro-background.css'];
$categories = ['Digital Government', 'Open Data & Planning', 'City Management'];
$indicators = [
  ['Online Municipal Services', 0, 'fa-laptop', 'Access to municipal services through digital channels.'],
  ['Digital Planning Submission', 0, 'fa-file-arrow-up', 'Digital submission of planning applications and supporting documents.'],
  ['Digital Records Management', 0, 'fa-folder-open', 'Digital organisation, storage and retrieval of municipal records.'],
  ['One Map MBIP', 1, 'fa-map-location-dot', 'Map-based information to support coordinated city planning.'],
  ['Urban Data Integration', 1, 'fa-database', 'Connecting urban data sources to support informed decisions.'],
  ['Smart City Data Availability', 1, 'fa-chart-column', 'Availability of smart city information for planning and public reference.'],
  ['Integrated City Monitoring', 2, 'fa-display', 'Bringing city information together to support coordinated monitoring.'],
  ['Citizen Digital Engagement', 2, 'fa-comments', 'Digital channels for community feedback and participation.'],
];
$initiatives = [['Iskandar Puteri Command and Control Centre', 'fa-display', 'Bringing city information together to support faster, better informed services.']];
@endphp
@section('content')

<main class="governance-page domain-theme domain-governance domain-dashboard">
  <div class="indicator-domain-hero domain-hero-illustrated domain-photo-hero" data-governance-entrance="pending">
    <dialog class="governance-logo-intro" data-governance-intro data-logo="{{ asset('images/majujohor.png') }}" aria-label="Smart Governance introduction">
      @include('partials.domain-intro-background', ['backdropClass' => 'governance-intro-backdrop'])
      <div class="governance-intro-stage" data-governance-logo-stage aria-hidden="true"></div>
      <div class="governance-intro-copy" role="status">
        <span>SMART CITY ISKANDAR PUTERI</span>
        <strong>Smart Governance</strong>
        <p>Opening connected governance.</p>
      </div>
      <button type="button" class="governance-intro-skip" autofocus>Skip intro <span aria-hidden="true">&rarr;</span></button>
    </dialog>
    <img class="domain-hero-photo" src="{{ asset('images/smart%20governance.webp?v=' . (filemtime(public_path('images/smart governance.webp')))) }}" alt="" fetchpriority="high">
    <div class="container">
      @include('partials.breadcrumb', ['items' => [['Domains', 'domains.php'], ['Smart Governance', null]], 'includeHome' => false])
      <section class="governance-banner governance-banner-layered" aria-labelledby="governance-title">
        <div class="governance-banner-copy">
          <div class="governance-title-row">
            <div><span class="eyebrow">Featured domain</span>
              <h1 id="governance-title">Smart <span class="domain-heading-accent">Governance</span></h1>
            </div>
          </div>
          <p>Transparent, efficient and responsive governance through digital public services, connected city information and community participation for a better Iskandar Puteri.</p>
          <div class="governance-summary">
            <div class="governance-stat"><i class="fa-solid fa-chart-column" aria-hidden="true"></i><span><strong>8</strong> Indicators</span></div>
            <div class="governance-stat"><i class="fa-solid fa-layer-group" aria-hidden="true"></i><span><strong>3</strong> Categories</span></div>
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
          <div><span class="eyebrow">Connected public services</span>
            <h2 id="indicators-title">Explore Indicators</h2>
            <p>Discover the key indicators for Smart Governance.</p>
          </div>
          <div class="indicator-category-select"><label for="indicator-category">Category</label><select id="indicator-category" aria-controls="governance-indicators">
              <option value="all">All categories</option>@foreach($categories as $categoryIndex => $category)<option value="{!! $categoryIndex !!}">{!! htmlspecialchars($category) !!}</option>@endforeach
            </select></div>
          <div class="governance-search">
            <p id="indicator-count" role="status" aria-live="polite">Showing 8 of 8 indicators</p><label for="indicator-search" class="visually-hidden">Search indicators</label>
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
        <p>Explore an initiative supporting Smart Governance.</p>
      </div>
      @php
$domainLabel = 'Smart Governance';
@endphp
@include('partials.domain-initiative-cards')

    </section>
  </div>
</main>
<script>

  (() => {
    const hero = document.querySelector('[data-governance-entrance]');
    const dialog = hero?.querySelector('[data-governance-intro]');
    if (!dialog || hero.dataset.governanceEntrance !== 'pending') return;
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    if (motion.matches || !dialog.showModal) { hero.dataset.governanceEntrance = 'fallback'; return; }
    const listeners = new AbortController();
    let stopped = false, watchdog;
    const removal = new MutationObserver(() => { if (!dialog.isConnected) finish('removed'); });
    function finish(state = 'complete') {
      if (stopped) return;
      stopped = true;
      clearTimeout(watchdog); listeners.abort(); removal.disconnect();
      hero.dataset.governanceEntrance = state;
      dialog.close();
      if (dialog.isConnected && state !== 'removed' && state !== 'pagehide') {
        const heading = hero.querySelector('h1');
        heading?.setAttribute('tabindex', '-1');
        heading?.focus({ preventScroll:true });
      }
    }
    dialog.querySelector('.governance-intro-skip').addEventListener('click', () => finish('skipped'), { signal:listeners.signal });
    dialog.addEventListener('keydown', event => {
      if (event.key === 'Tab') {
        event.preventDefault();
        dialog.querySelector('.governance-intro-skip').focus();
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
      .then(() => import("{{ asset('js/governance-logo/governance-logo.js') }}?v={{ filemtime(public_path('js/governance-logo/governance-logo.js')) }}"))
      .then(module => {
        if (stopped || !dialog.isConnected || motion.matches) return;
        clearTimeout(watchdog);
        // Release the page even if a device cannot finish rendering the intro.
        watchdog = setTimeout(() => finish('fallback'), 15000);
        module.startGovernanceLogo(dialog, finish);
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
