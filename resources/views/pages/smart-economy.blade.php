@extends('layouts.portal')
@php
$pageTitle = 'Smart Economy Indicators | Smart Iskandar Puteri';
$activePage = 'domains';
$pageStyles = ['css/governance.css', 'css/domain-themes.css', 'css/indicator-layout.css', 'css/domain-dashboard.css', 'css/smart-economy.css', 'css/domain-intro-background.css'];
$categories = ['Digital Economy', 'Business & Entrepreneurship', 'Innovation & Knowledge Economy'];
$indicators = [
  ['Open Data City Services', 0, 'fa-database', 'Percentage of city service contracts that include an open data policy.'],
  ['ICT Workforce', 0, 'fa-laptop-code', 'Percentage of the labour force working in ICT occupations.'],
  ['New Business Growth', 1, 'fa-store', 'Survival rate of new businesses per 100,000 population. This indicator focuses on business survival, rather than new registrations.'],
  ['Education & R&D Workforce', 2, 'fa-flask', 'Percentage of the labour force working in education and research and development.'],
];
$initiatives = [['E-Perolehan 2.0', 'fa-file-contract', 'Digital procurement for connected public services.'], ['Sistem Perlesenan', 'fa-store', 'Business licensing services supporting local enterprise.'], ['One Data Hub MBIP', 'fa-database', 'Connected data supporting informed planning and decisions.']];
@endphp
@section('content')

<main class="governance-page domain-theme domain-economy domain-dashboard">
  <dialog class="economy-intro" data-economy-intro aria-labelledby="economy-intro-title">
    @include('partials.domain-intro-background', ['backdropClass' => 'economy-intro-backdrop'])
    <div class="economy-intro-stage">
      @include('partials.economy-hero-graph')
      <div class="economy-intro-heading"><span>Smart City Iskandar Puteri</span><h2 id="economy-intro-title">Smart Economy</h2></div>
    </div>

  </dialog>
  <div class="indicator-domain-hero domain-hero-illustrated domain-photo-hero economy-hero">
    <img class="domain-hero-photo" src="{{ asset('images/smart%20economy.jpg?v=' . (filemtime(public_path('images/smart economy.jpg')))) }}" alt="" fetchpriority="high">
    <div class="container">
      @include('partials.breadcrumb', ['items' => [['Domains', 'domains.php'], ['Smart Economy', null]], 'includeHome' => false])
      <section class="governance-banner" aria-labelledby="governance-title">
        <div class="governance-banner-copy">
          <div class="governance-title-row"><span class="governance-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>
            <div><span class="eyebrow">Featured domain</span>
              <h1 id="governance-title">Smart <span class="domain-heading-accent">Economy</span></h1>
            </div>
          </div>
          <p>Supporting a vibrant, innovative and inclusive economy through digital services, entrepreneurship and a skilled workforce in Iskandar Puteri.</p>
          <div class="governance-summary">
            <div class="governance-stat"><i class="fa-solid fa-chart-column" aria-hidden="true"></i><span><strong>{{ isset($workbookList) ? $workbookList['records']->count() : 4 }}</strong> {{ isset($workbookList) ? 'Indicators' : 'Indicators' }}</span></div>
            <div class="governance-stat"><i class="fa-solid fa-layer-group" aria-hidden="true"></i><span><strong>{{ isset($workbookList) ? $workbookList['categories']->count() : 3 }}</strong> {{ isset($workbookList) ? 'ISO Categories' : 'Categories' }}</span></div>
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
          <div><span class="eyebrow">Connected public services</span>
            <h2 id="indicators-title">Explore Indicators</h2>
            <p>Discover the key indicators for Smart Economy.</p>
          </div>
          <div class="indicator-category-select"><label for="indicator-category">Category</label><select id="indicator-category" aria-controls="governance-indicators">
              <option value="all">All categories</option>@foreach($categories as $categoryIndex => $category)<option value="{!! $categoryIndex !!}">{!! htmlspecialchars($category) !!}</option>@endforeach
            </select></div>
          <div class="governance-search">
            <p id="indicator-count" role="status" aria-live="polite">Showing 4 of 4 indicators</p><label for="indicator-search" class="visually-hidden">Search indicators</label>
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
    @endif

    <section class="governance-related" id="related-governance" aria-labelledby="related-title">
      <div class="section-heading"><span class="eyebrow">From planning to action</span>
        <h2 id="related-title">Related Initiatives</h2>
        <p>Explore initiatives supporting Smart Economy.</p>
      </div>
      @php
$domainLabel = 'Smart Economy';
@endphp
@include('partials.domain-initiative-cards')

    </section>
  </div>
</main>
<script>
  (() => {
    const dialog = document.querySelector('[data-economy-intro]');
    if (!dialog || dialog.dataset.initialized) return;
    dialog.dataset.initialized = 'true';
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    if (motion.matches || !dialog.showModal) return;
    const graph = dialog.querySelector('[data-economy-graph]');
    const listeners = new AbortController();
    let stopped = false, watchdog, exitTimer;
    const removal = new MutationObserver(() => { if (!dialog.isConnected) finish('removed'); });
    function finish(state = 'complete') {
      if (stopped) return;
      stopped = true;
      clearTimeout(watchdog); clearTimeout(exitTimer);
      listeners.abort(); removal.disconnect(); dialog.close();
      if (dialog.isConnected && state !== 'removed' && state !== 'pagehide') {
        const heading = dialog.closest('.domain-economy').querySelector('h1');
        heading?.setAttribute('tabindex', '-1');
        heading?.focus({ preventScroll:true });
      }
    }

    dialog.addEventListener('cancel', event => { event.preventDefault(); finish('skipped'); }, { signal:listeners.signal });
    dialog.addEventListener('close', () => finish(), { signal:listeners.signal });
    motion.addEventListener('change', () => { if (motion.matches) finish('fallback'); }, { signal:listeners.signal });
    window.addEventListener('pagehide', () => finish('pagehide'), { signal:listeners.signal });
    removal.observe(document.body, { childList:true, subtree:true });
    graph.dataset.state = 'pending';
    dialog.showModal();
    watchdog = setTimeout(() => finish('fallback'), 8000);
    import("{{ asset('js/domain-intro-background.js?v=' . filemtime(public_path('js/domain-intro-background.js'))) }}")
      .then(module => module.prepareDomainIntroBackground(dialog))
      .then(() => import("{{ asset('js/economy-hero-graph.js?v=' . filemtime(public_path('js/economy-hero-graph.js'))) }}"))
      .then(async ({ initializeEconomyGraph }) => {
          const coinSource = graph.querySelector('[data-economy-coin] image')?.getAttribute('href');
          if (coinSource) {
            const coinImage = new Image();
            coinImage.src = coinSource;
            await coinImage.decode();
          }
        if (stopped || !dialog.isConnected || motion.matches) return;
        clearTimeout(watchdog);
        watchdog = setTimeout(() => finish('fallback'), 8000);
        initializeEconomyGraph(graph, { signal:listeners.signal, onComplete:() => {
          dialog.classList.add('is-leaving');
          exitTimer = setTimeout(() => finish(), 300);
        } });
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
