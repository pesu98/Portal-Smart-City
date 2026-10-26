@extends('layouts.portal')
@php
$pageTitle='Smart City Dashboard | Smart Iskandar Puteri';$activePage='dashboard';$pageStyles=['css/dashboard.css','css/domain-themes.css'];
$domains=['governance'=>'Governance','economy'=>'Economy','living'=>'Living','people'=>'People','mobility'=>'Mobility','environment'=>'Environment','infrastructure'=>'Infrastructure'];
@endphp
@section('content')

<main class="db-page">
<section class="portal-page-hero portal-image-hero db-hero"><div class="container"><div class="db-hero-copy"><span class="db-kicker">Smart City Performance</span><h1>Smart City<br><span>Dashboard</span></h1><p>Explore the progress and performance of Smart City Iskandar Puteri across its seven smart city domains.</p><a class="portal-hero-scroll" href="#page-content">Explore city performance <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a><div class="db-chips"><span><i class="db-dot"></i> Demo monitoring</span><span>7 Smart Domains</span><span>Open Data Preview</span></div></div><div class="db-hero-art" aria-hidden="true"><div class="db-orbit"></div><svg viewBox="0 0 360 210"><path id="db-network" d="M30 80 180 20 310 65 275 170 85 170Z" fill="none" stroke="#65d5d9"/><g fill="#67eee0"><circle cx="30" cy="80" r="4"/><circle cx="180" cy="20" r="5"/><circle cx="310" cy="65" r="4"/><circle cx="275" cy="170" r="5"/></g><circle r="4" fill="white" class="db-packet"><animateMotion dur="7s" repeatCount="indefinite"><mpath href="#db-network"/></animateMotion></circle></svg><div class="db-data-panel"><i class="fa-solid fa-chart-column"></i><i class="fa-solid fa-chart-line"></i></div></div></div></section>
<div class="container db-body" id="page-content"><form class="db-filters db-card"><label>Year<select id="db-year"><option value="2026">2026</option><option value="2025">2025</option><option value="2024">2024</option><option value="2023">2023</option><option value="2022">2022</option></select></label><label>Domain<select id="db-domain"><option value="all">All Domains</option>@foreach($domains as $key=>$label)<option value="{!! $key !!}">Smart {!! $label !!}</option>@endforeach</select></label><label>Indicator Status<select id="db-status"><option value="all">All Statuses</option><option value="achieved">Achieved</option><option value="progress">In Progress</option><option value="notstarted">Not Started</option><option value="pending">Data Pending</option></select></label><button type="reset">Reset Filters</button><span class="db-updated"><i class="db-dot"></i> Demo · Reference year: <span id="db-reference-year">2026</span></span></form>
<p id="db-filter-summary" class="visually-hidden" role="status" aria-live="polite"></p>
<section class="db-overview-grid" aria-label="Smart City performance overview">
  <article class="db-card db-overall" data-db-reveal aria-labelledby="db-overall-title">
    <div class="db-gauge-wrap"><div class="db-gauge" id="db-gauge" role="img" aria-label="Overall progress"><svg class="db-gauge-ring" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><defs><linearGradient id="db-gauge-gradient" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#0bb9ad"/><stop offset="100%" stop-color="#087ec8"/></linearGradient></defs><circle cx="50" cy="50" r="44" fill="none" stroke="#e2eff5" stroke-width="9"/><circle class="db-gauge-arc" cx="50" cy="50" r="44" fill="none" stroke="url(#db-gauge-gradient)" stroke-width="9" stroke-linecap="round" pathLength="100" transform="rotate(-90 50 50)"/></svg><div><strong id="db-gauge-value">&mdash;</strong><span>Overall Progress</span></div></div></div>
    <div class="db-overall-copy"><span class="db-kicker">Overall Smart City Progress</span><h2 id="db-overall-title" class="visually-hidden">Progress overview</h2><strong id="db-overall" data-db-count>&mdash;</strong><p>overall progress across the selected domains</p><small class="db-delta" id="db-overall-delta"></small><ul class="db-legend" id="db-overall-legend"></ul></div>
  </article>
  <div class="db-kpis db-primary-kpis">
    @foreach([['chart-column','total','Total Indicators'],['circle-check','achieved','Achieved'],['clock','progress','In Progress']] as [$icon,$key,$label])
      <article class="db-card db-kpi db-kpi-{{ $key }}" data-db-reveal>
        <i class="fa-solid fa-{{ $icon }} db-icon" aria-hidden="true"></i>
        <div class="db-kpi-copy"><span>{{ $label }}</span><strong id="db-{{ $key }}" data-db-count>&mdash;</strong></div>
        <small class="db-delta" id="db-{{ $key }}-delta"></small>
      </article>
    @endforeach
  </div>
</section>
<p class="db-context db-overview-note">Trend figures are sample data for demonstration.</p>
<section class="db-section db-highlights" data-db-reveal aria-labelledby="db-insights-title"><h2 id="db-insights-title" class="visually-hidden">Highlights at a glance</h2><div class="db-insights">
  <article class="db-card db-insight-best"><i class="fa-solid fa-star db-icon" aria-hidden="true"></i><span>Top Performing Domain</span><strong id="db-best">&mdash;</strong><small id="db-best-detail"></small></article>
  <article class="db-card db-insight-growth"><i class="fa-solid fa-arrow-trend-up db-icon" aria-hidden="true"></i><span>Most Improved Since 2022</span><strong id="db-improved">&mdash;</strong><small id="db-improved-detail"></small></article>
  <article class="db-card db-insight-attention"><i class="fa-solid fa-magnifying-glass-chart db-icon" aria-hidden="true"></i><span>Area Requiring Attention</span><strong id="db-attention">&mdash;</strong><small id="db-attention-detail"></small></article>
  <article class="db-card db-insight-coverage"><i class="fa-solid fa-database db-icon" aria-hidden="true"></i><span>Data Coverage</span><strong id="db-coverage">&mdash;</strong><small id="db-coverage-detail"></small></article>
</div></section>
<section class="db-section db-domain-section db-band" data-db-reveal aria-labelledby="db-domain-title"><div class="db-section-heading"><div><span class="db-kicker">Domain performance</span><h2 id="db-domain-title">Progress by Smart City Domain</h2></div><span class="db-scope" id="db-domain-count">7 Smart Domains</span></div><div class="db-card db-bars" id="db-domain-bars"></div><p class="db-context db-threshold-note">Sample thresholds: <strong>Strong</strong> 80% and above &middot; <strong>Moderate</strong> 70&ndash;79% &middot; <strong>Needs Attention</strong> below 70%. Changes are in percentage points.</p></section>
<section class="db-section db-performance" data-db-reveal aria-labelledby="db-performance-title"><span class="db-kicker">Indicator performance</span><h2 id="db-performance-title">How indicators are doing</h2>
  <div class="db-two">
    <article class="db-card"><h3>Indicator Status</h3><div class="db-donut-layout"><div class="db-donut" id="db-donut" role="img" aria-label="Indicator status distribution"><div><strong id="db-donut-total">&mdash;</strong><span>indicators</span></div></div><ul class="db-legend" id="db-status-legend"></ul></div><p class="db-context db-chart-help">Select a status to filter indicator counts. Select it again to show all statuses.</p></article>
    <article class="db-card"><h3>Indicators by Domain</h3><div class="db-bars" id="db-indicator-bars"></div></article>
  </div>
</section>
<section class="db-trend db-section db-band" data-db-reveal aria-labelledby="db-trend-title"><div class="db-section-heading"><div><span class="db-kicker">Progress trajectory</span><h2 id="db-trend-title">Smart City Progress Over Time</h2><p>Sample trend through the selected year</p></div><span class="db-scope" id="db-trend-delta"></span></div><div class="db-card db-trend-chart"><div class="db-trend-scroll"><svg id="db-trend" viewBox="0 0 900 250" role="group" aria-label="Illustrative smart city progress trend"></svg></div><p class="db-context" id="db-trend-inspect" aria-live="polite">Hover or focus a milestone to see its value.</p><div id="db-trend-description" class="visually-hidden"></div></div></section>
<section class="db-section db-projects" data-db-reveal aria-labelledby="db-projects-title"><span class="db-kicker">Initiative progress</span><h2 id="db-projects-title">Initiatives at a glance</h2>
  <div class="db-project-layout">
    <div class="db-project-summary"><span>Total Initiatives</span><strong id="db-initiative-total" data-db-count>&mdash;</strong><p>Projects across the selected domains</p></div>
    <div class="db-project-statuses">
      @foreach([['ongoing','Ongoing','arrows-rotate'],['completed','Completed','circle-check'],['planned','Planned','calendar']] as [$key,$label,$icon])
        <article class="db-project-status db-project-{{ $key }}"><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i><span>{{ $label }}</span><strong id="db-initiative-{{ $key }}" data-db-count>&mdash;</strong><small id="db-initiative-{{ $key }}-share"></small></article>
      @endforeach
    </div>
  </div>
  <div class="db-card db-project-flow"><span class="db-kicker">Project status flow</span><div class="db-project-stack" id="db-project-stack" role="img" aria-label="Initiative status distribution"></div></div>
  <div class="db-project-domains"><h3>Initiatives by Smart City Domain</h3><div class="db-bars" id="db-initiative-bars"></div></div>
</section>

<section class="db-section db-pulse db-band" data-db-reveal aria-labelledby="db-pulse-title">
  <div class="db-pulse-copy"><span class="db-kicker">Smart City Pulse</span><h2 id="db-pulse-title">One connected ecosystem</h2><p>Seven domains working around one city. Each node shows the selected year's progress.</p><p class="db-context">Domain nodes show progress for the selected year. Choose a domain to focus the dashboard; select it again to return to all domains.</p><span class="db-scope" id="db-pulse-scope"></span></div>
  <div class="db-ecosystem">
    <svg class="db-pulse-lines" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
      @foreach([[50,8],[82,24],[87,62],[69,88],[31,88],[13,62],[18,24]] as [$x,$y])<line x1="50" y1="50" x2="{{ $x }}" y2="{{ $y }}" pathLength="1" />@endforeach
    </svg>
    <div class="db-pulse-hub"><i class="fa-solid fa-city" aria-hidden="true"></i><strong id="db-pulse-value">&mdash;</strong><span>Smart City<br>Iskandar Puteri</span></div>
    <div class="db-pulse-nodes" id="db-pulse-nodes" aria-label="Choose a smart city domain"></div>
  </div>
</section>
</div></main><script src="{{ asset('js/dashboard.js?v=' . (filemtime(public_path('js/dashboard.js')))) }}" defer></script>

@endsection
