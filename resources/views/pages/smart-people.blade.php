@extends('layouts.portal')
@php
$pageTitle = 'Smart People Indicators | Smart Iskandar Puteri';
$activePage = 'domains';
$pageStyles = ['css/governance.css', 'css/domain-themes.css', 'css/indicator-layout.css', 'css/domain-dashboard.css', 'css/smart-people.css', 'css/domain-intro-background.css'];
$categories = ['Digital Literacy & Education', 'Community Participation', 'Sustainability Education'];
$indicators = [
  ['Digital Literacy Participation', 0, 'fa-laptop', 'Participation in digital skills programmes.'],
  ['Robotics & Drone Training', 0, 'fa-robot', 'Participation in robotics and drone learning activities.'],
  ['Coding Skills Development', 0, 'fa-code', 'Participants completing coding programmes.'],
  ['Community Engagement', 1, 'fa-people-group', 'Participation in community development programmes.'],
  ['Digital Inclusion', 1, 'fa-universal-access', 'Accessibility of digital learning opportunities.'],
  ['Sustainability Education Participation', 2, 'fa-graduation-cap', 'Schools and students participating in sustainability education.'],
  ['Recycling Awareness', 2, 'fa-recycle', 'Participation in recycling awareness activities.'],
  ['Low-Carbon Lifestyle Education', 2, 'fa-leaf', 'Participation in low-carbon awareness programmes.'],
];
$initiatives = [
  ['Iskandar Robotics and Drone Zone (DRZ)', 'fa-robot', 'Empowering students and communities through robotics, drone technology, coding and practical digital learning.', 'Located in Medini and developed in collaboration with Iskandar Investment Berhad (IIB).', 'Robotics & Drone Training; Coding Skills Development; Digital Literacy Participation.'],
  ['Johor Sustainability Education', 'fa-leaf', 'Building environmental awareness among educators and students through recycling practices and low-carbon lifestyle education.', 'A collaboration involving MBIP, UTM, IRDA, JPNJ and SWM Environment.', 'Sustainability Education Participation; Recycling Awareness; Low-Carbon Lifestyle Education.'],
];
@endphp
@section('content')

<main class="governance-page domain-theme domain-people domain-dashboard">
  <dialog class="people-intro" data-people-intro aria-labelledby="people-intro-title">
    @include('partials.domain-intro-background', ['backdropClass' => 'people-intro-backdrop'])
    <div class="people-robot-anchor" aria-hidden="true">
      <div class="people-robot-position"><div class="people-robot-rig">
        @foreach(['leg-left', 'leg-right', 'body'] as $part)
          <img class="people-robot-part people-robot-{{ $part }}" src="{{ asset('images/robot-controller.webp') }}" alt="" width="1356" height="1159" draggable="false">
        @endforeach
        <span class="people-robot-blink"><span class="people-robot-eyelid eye-left"></span><span class="people-robot-eyelid eye-right"></span></span>
      </div></div>
    </div>
    <div class="people-drone-flight-area" aria-hidden="true">
      <div class="people-drone-position">
        <div class="people-drone-rig">
          <img src="{{ asset('images/people-drone.webp') }}" alt="" width="640" height="292" draggable="false">
          <span class="people-drone-rotor rotor-back-left"></span><span class="people-drone-rotor rotor-back-right"></span>
          <span class="people-drone-rotor rotor-front-left"></span><span class="people-drone-rotor rotor-front-right"></span>
        </div>
      </div>
    </div>
    <div class="people-intro-copy"><span>SMART CITY ISKANDAR PUTERI</span><strong id="people-intro-title">Smart People</strong><p>Connecting people and possibilities.</p></div>

  </dialog>
  <div class="indicator-domain-hero domain-hero-illustrated domain-photo-hero">
    <img class="domain-hero-photo" src="{{ asset('images/smart people.jpg?v=' . (filemtime(public_path('images/smart people.jpg')))) }}" alt="" fetchpriority="high">
    <div class="container">
      @include('partials.breadcrumb', ['items' => [['Domains', 'domains.php'], ['Smart People', null]], 'includeHome' => false])
      <section class="governance-banner" aria-labelledby="governance-title">
        <div class="governance-banner-copy">
          <div class="governance-title-row"><span class="governance-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>
            <div><span class="eyebrow">Featured domain</span>
              <h1 id="governance-title">Smart <span class="domain-heading-accent">People</span></h1>
            </div>
          </div>
          <p>Empowering digitally literate, skilled and environmentally conscious communities through education, innovation and inclusive participation in Iskandar Puteri.</p>
          <div class="governance-summary">
            <div class="governance-stat"><i class="fa-solid fa-chart-column" aria-hidden="true"></i><span><strong>{{ isset($workbookList) ? $workbookList['records']->count() : 8 }}</strong> {{ isset($workbookList) ? 'Indicators' : 'Proposed Indicators' }}</span></div>
            <div class="governance-stat"><i class="fa-solid fa-layer-group" aria-hidden="true"></i><span><strong>{{ isset($workbookList) ? $workbookList['categories']->count() : 3 }}</strong> {{ isset($workbookList) ? 'ISO Categories' : 'Categories' }}</span></div>
            <div class="governance-stat"><i class="fa-solid fa-flag" aria-hidden="true"></i><span><strong>2</strong> Featured Initiatives</span></div>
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
          <div><span class="eyebrow">Learning and participation</span>
            <h2 id="indicators-title">Explore Indicators</h2>
            <p>Proposed measurable indicators based on programme activities. Official indicator names and dataset are pending confirmation.</p>
          </div>
          <div class="indicator-category-select"><label for="indicator-category">Category</label><select id="indicator-category" aria-controls="governance-indicators">
              <option value="all">All categories</option>@foreach($categories as $categoryIndex => $category)<option value="{!! $categoryIndex !!}">{!! htmlspecialchars($category) !!}</option>@endforeach
            </select></div>
          <div class="governance-search">
            <p id="indicator-count" role="status" aria-live="polite">Showing 8 of 8 proposed indicators</p><label for="indicator-search" class="visually-hidden">Search indicators</label>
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
        <p>Explore initiatives supporting Smart People.</p>
      </div>
      @php
$domainLabel = 'Smart People';
@endphp
@include('partials.domain-initiative-cards')

    </section>
  </div>
</main>
<script>
  (() => {
    const dialog = document.querySelector('[data-people-intro]');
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
        const heading = dialog.closest('.domain-people').querySelector('h1');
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
      .then(() => import("{{ asset('js/people-robot-intro.js?v=' . filemtime(public_path('js/people-robot-intro.js'))) }}"))
      .then(async ({ startPeopleRobot }) => {
        await Promise.all([...dialog.querySelectorAll('img')].map(image => image.decode()));
        if (stopped || !dialog.isConnected || motion.matches) return;
        clearTimeout(watchdog); watchdog = setTimeout(() => finish('fallback'), 9000);
        startPeopleRobot(dialog, { signal:listeners.signal, onComplete:finish });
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
