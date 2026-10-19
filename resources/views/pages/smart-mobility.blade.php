@extends('layouts.portal')
@php
$pageTitle = 'Smart Mobility Indicators | Smart Iskandar Puteri';
$activePage = 'domains';
$pageStyles = ['css/governance.css', 'css/domain-themes.css', 'css/indicator-layout.css', 'css/domain-dashboard.css', 'css/smart-mobility.css'];
$categories = ['Smart Parking', 'Electric Mobility', 'Active & Sustainable Mobility', 'Intelligent Transportation'];
$indicators = [
['Digital Parking Payment', 0, 'fa-mobile-screen-button', 'Availability of electronic parking payment services.'],
['Smart Parking Accessibility', 0, 'fa-square-parking', 'Access to digital parking facilities and services.'],
['EV Charging Infrastructure', 1, 'fa-charging-station', 'Availability and coverage of EV charging stations.'],
['EV Parking Facilities', 1, 'fa-car', 'Provision of designated EV parking facilities.'],
['Cycling Lane Infrastructure', 2, 'fa-bicycle', 'Availability and length of dedicated bicycle lanes.'],
['Bicycle Lane Lighting', 2, 'fa-lightbulb', 'Coverage of illuminated bicycle routes.'],
['Solar-Powered Road Signage', 2, 'fa-solar-panel', 'Adoption of solar-powered road signage.'],
['Intelligent Traffic Light System', 3, 'fa-traffic-light', 'Implementation of intelligent traffic-management technology.'],
['Integrated Traffic Monitoring', 3, 'fa-display', 'Availability of centralised traffic monitoring capabilities.'],
];
$initiatives = [
['ParkMax@MBIP Smart Parking', 'fa-square-parking', 'Digital parking services allowing users to pay parking charges, purchase e-coupons and manage their parking balance through a mobile application.', 'Available since April 2024.', 'Digital Parking Payment; Smart Parking Accessibility.'],
['EV Charging Infrastructure', 'fa-charging-station', 'Charging facilities supporting electric vehicle adoption and easier access to charging services.', 'MBIP programme figure supplied for this portal: 57 EV charging stations identified and provided. This is not a current achievement value for these proposed indicators.', 'EV Charging Infrastructure; EV Parking Facilities.'],
['Illuminated Bicycle Lanes', 'fa-bicycle', 'Cycling-route lighting to improve visibility and support safer cycling, particularly at night.', 'MBIP programme figure supplied for this portal: a 35 km cycling route equipped with blue lighting. This is not a current achievement value for these proposed indicators.', 'Cycling Lane Infrastructure; Bicycle Lane Lighting.'],
['MBIP Intelligent Traffic Light System (MBIPITS)', 'fa-traffic-light', 'A smart traffic-management initiative intended to improve urban traffic operations.', 'Listed under Smart Infrastructure and cross-referenced here for its relevance to mobility.', 'Intelligent Traffic Light System; Integrated Traffic Monitoring.'],
];
@endphp
@section('content')

<noscript>
  <style>
    .mobility-car-intro { display:none!important; }
    html:has(.mobility-car-intro[open]) { overflow:initial!important; }
    .mobility-photo-hero[data-mobility-entrance] [data-mobility-wording] {
      opacity: 1 !important;
      visibility: visible !important;
      transform: none !important;
    }
  </style>
</noscript>
<main class="governance-page domain-theme domain-mobility domain-dashboard mobility-dashboard">
  <div class="indicator-domain-hero domain-hero-illustrated domain-photo-hero mobility-photo-hero" data-mobility-entrance="pending">
    <dialog class="mobility-car-intro" data-mobility-intro open aria-label="Smart Mobility introduction">
      <div class="mobility-intro-backdrop" aria-hidden="true"></div>
      <div class="mobility-intro-stage" data-mobility-intro-stage aria-hidden="true"></div>
      <div class="mobility-intro-copy" role="status">
        <span>SMART CITY ISKANDAR PUTERI</span>
        <strong>Smart Mobility</strong>
        <p>Preparing your journey&hellip;</p>
      </div>
      <button type="button" class="mobility-intro-skip">Skip intro <span aria-hidden="true">&rarr;</span></button>
      <small class="mobility-intro-credit"><a href="https://sketchfab.com/models/57bf6cc56931426e87494f554df1dab6" target="_blank" rel="noopener">Car: vicent091036</a> / <a href="https://creativecommons.org/licenses/by/4.0/" target="_blank" rel="noopener">CC BY 4.0</a></small>
    </dialog>
    <img class="domain-hero-photo mobility-hero-photo" src="{{ asset('images/smart%20mobility.jpg?v=' . (filemtime(public_path('images/smart mobility.jpg')))) }}" alt="" fetchpriority="high">
    <div class="container">
      @include('partials.breadcrumb', ['items' => [['Domains', 'domains.php'], ['Smart Mobility', null]], 'includeHome' => false])
      <section class="governance-banner" aria-labelledby="governance-title">
        <div class="governance-banner-copy" data-mobility-wording>
          <div class="governance-title-row"><span class="governance-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>
            <div><span class="eyebrow">Featured domain</span>
              <h1 id="governance-title">Smart <span class="domain-heading-accent">Mobility</span></h1>
            </div>
          </div>
          <p>Enhancing connectivity and accessibility through intelligent transportation, sustainable mobility solutions and digital services for a more efficient and connected Iskandar Puteri.</p>
          <div class="governance-summary">
            <div class="governance-stat"><i class="fa-solid fa-chart-column" aria-hidden="true"></i><span><strong>9</strong> Proposed Indicators</span></div>
            <div class="governance-stat"><i class="fa-solid fa-layer-group" aria-hidden="true"></i><span><strong>4</strong> Categories</span></div>
            <div class="governance-stat"><i class="fa-solid fa-flag" aria-hidden="true"></i><span><strong>4</strong> Related Initiatives</span></div>
          </div>
          <a class="portal-hero-scroll domain-hero-scroll" href="#related-governance">View Related Initiatives <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
          <div class="mobility-car-space" aria-hidden="true"></div>
        </div>


      </section>

    </div>
    <div class="mobility-car-track" data-mobility-car data-model="{{ asset('models/home-car/car.glb') }}" data-decoder="{{ asset('vendor/draco/') }}/" aria-hidden="true"></div>
    <small class="mobility-car-credit" title="Ferrari 458 Italia; adapted with Smart Mobility maroon paint"><a href="https://sketchfab.com/models/57bf6cc56931426e87494f554df1dab6" target="_blank" rel="noopener">Car: vicent091036</a> / <a href="https://creativecommons.org/licenses/by/4.0/" target="_blank" rel="noopener">CC BY 4.0</a></small>
  </div>
  <div class="container">
    <section class="governance-explorer" aria-labelledby="indicators-title">
      <div class="governance-results">
        <div class="governance-results-heading">
          <div><span class="eyebrow">Connected and sustainable travel</span>
            <h2 id="indicators-title">Explore Indicators</h2>
            <p>Proposed measurable indicators based on programme activities. These are not verified official MBIP/MS ISO indicator titles. Definitions, totals and status data are pending confirmation.</p>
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
              <details class="domain-indicator-details">
                <summary>View indicator details <span aria-hidden="true">→</span></summary>
                <p><strong>{!! htmlspecialchars($categories[$categoryIndex]) !!}</strong><br>{!! htmlspecialchars($description) !!}</p>
                <p>Measurement definitions, reporting values and responsible agencies are awaiting confirmation.</p>
              </details>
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
        <p>Explore initiatives supporting Smart Mobility.</p>
      </div>
      <div class="domain-initiatives">
        @foreach($initiatives as $index => [$initiative, $initiativeIcon, $initiativeDescription, $context, $related])
        <article class="domain-initiative" id="domain-initiative-{!! $index !!}">
          <div class="domain-initiative-art art-{!! $index !!}" aria-hidden="true">
            @if($index === 3)<img src="{{ asset('images/traffic.jpeg') }}" alt="" loading="lazy">@else<i class="fa-solid {!! $initiativeIcon !!}"></i><span>{!! ['Digital parking','Electric mobility','Active travel'][$index] !!}</span>@endif
          </div>
          <div class="domain-initiative-copy">
            <div class="domain-initiative-title"><span class="governance-icon"><i class="fa-solid {!! $initiativeIcon !!}" aria-hidden="true"></i></span>
              <h3>{!! htmlspecialchars($initiative) !!}</h3>
            </div>
            <p>{!! htmlspecialchars($initiativeDescription) !!}</p>
            @if($index === 0)<a class="domain-initiative-link" href="{{ portal_url('parkmax.php') }}" aria-label="Explore ParkMax smart parking"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            @elseif($index === 3)<a class="domain-initiative-link" href="{{ portal_url('smart-infrastructure.php#related-governance') }}" aria-label="Explore the intelligent traffic light initiative"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            @else<details class="domain-initiative-more">
              <summary>More about this initiative <span aria-hidden="true">→</span></summary>
              <p>{!! htmlspecialchars($context) !!}</p>
            </details>@endif
          </div>
        </article>
        @endforeach
      </div>
    </section>
  </div>
</main>
<script>
  (() => {
    const hero = document.querySelector('[data-mobility-entrance]');
    const intro = hero?.querySelector('[data-mobility-intro]');
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    const fallback = () => {
      if (!hero || hero.dataset.mobilityEntrance === 'complete') return;
      hero.dataset.mobilityEntrance = 'fallback';
      intro?.close();
      hero.dispatchEvent(new window.Event('mobility-entrance-fallback'));
    };
    hero?.addEventListener('mobility-entrance-fallback', () => intro?.close());
    intro?.querySelector('.mobility-intro-skip').addEventListener('click', fallback);
    intro?.addEventListener('cancel', event => { event.preventDefault(); fallback(); });
    if (motion.matches || !intro?.showModal) { fallback(); return; }
    intro.removeAttribute('open');
    intro.showModal();
    // Keep the native dialog's focus trap and restore access even if loading fails.
    const motionChanged = () => { if (motion.matches) fallback(); };
    motion.addEventListener('change', motionChanged);
    intro.addEventListener('close', () => motion.removeEventListener('change', motionChanged), { once:true });
    setTimeout(() => { if (hero.dataset.mobilityEntrance === 'pending') fallback(); }, 8000);
    import("{{ asset('js/home-car/home-car.js') }}?v={{ filemtime(public_path('js/home-car/home-car.js')) }}")
      .then(module => module.initializeMobilityCar())
      .catch(fallback);
  })();
  (() => {
    const search = document.querySelector('#indicator-search');
    const categorySelect = document.querySelector('#indicator-category');
    const cards = [...document.querySelectorAll('.governance-indicator')];
    if ('IntersectionObserver' in window) {
      const observer = new window.IntersectionObserver(entries => {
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