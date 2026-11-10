@extends('layouts.portal')
@php
$pageTitle='Our Smart City Journey | Smart Iskandar Puteri';
$activePage='journey';
$pageStyles=['css/journey.css'];
$milestones=[
 ['2008','compass','Early Smart City Development Direction','The first direction set for developing Iskandar Puteri with smart city thinking.'],
 ['2012','layer-group','Strengthening Urban Innovation and Planning','Stronger planning and innovation practices to guide the city’s growth.'],
 ['2015','table-cells-large','Expansion of Smart City Initiatives','Smart city initiatives broadened across more areas of city life.'],
 ['2018','leaf','Greater Focus on Smart and Sustainable Development','Sustainability became a clearer priority alongside smart city growth.'],
 ['2019','bullseye','Smart City Framework Alignment','Local efforts aligned with a wider smart city framework.'],
 ['2020','display','Digital Services and Smart Infrastructure Development','Growth of digital services and the infrastructure that supports them.'],
 ['2021','chart-column','Smart City Programme Expansion','The smart city programme widened its scope and reach.'],
 ['2022','map','Johor Smart City Blueprint Implementation','Implementation of the Johor Smart City Blueprint began.'],
 ['2023–2026','wave-square','Implementation, Coordination and Monitoring','Initiatives are delivered, coordinated and monitored across the city.'],
 ['2026–2030','flag','Review, Outcome Assessment and Improvement','Results are reviewed and improvements are planned for the next stage.'],
];
@endphp
@section('content')

<main class="journey-page">
<section class="portal-page-hero portal-image-hero portal-photo-hero jy-hero"><img class="portal-hero-photo" src="{{ asset('images/journeyhero.webp?v=' . (filemtime(public_path('images/journeyhero.webp')))) }}" alt="" fetchpriority="high"><div class="container"><div class="jy-hero-copy"><span class="jy-kicker">Smart City Journey</span><h1>Our Smart City<br><span>Journey</span></h1><p>Explore the key milestones, programmes and developments that have shaped Iskandar Puteri’s transformation towards a smarter, more sustainable and connected city.</p><a class="portal-hero-scroll" href="#page-content">Follow our journey <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a></div><div class="jy-hero-art" aria-hidden="true"><svg viewBox="0 0 500 190"><path d="M0 90H150L200 30H300V100H470M150 90V150H400" fill="none" stroke="currentColor" stroke-width="2"/><g fill="currentColor"><circle cx="150" cy="90" r="5"/><circle cx="200" cy="30" r="6"/><circle cx="300" cy="30" r="5"/><circle cx="470" cy="100" r="6"/><circle cx="400" cy="150" r="5"/></g></svg><img src="{{ asset('images/infrastructure-skyline.png') }}" alt=""></div></div></section>
<div class="container jy-body" id="page-content">
<section class="jy-intro"><div data-jy-reveal><span class="jy-kicker">Journey introduction</span><h2>From vision to a connected city</h2><p>Smart City Iskandar Puteri has evolved step by step through careful planning, collaboration between stakeholders, the adoption of technology and a continued commitment to sustainable development. Each milestone builds on the last, shaping a city that is more connected, efficient and liveable.</p><div class="jy-tags"><span>Planning</span><span>Collaboration</span><span>Technology</span><span>Sustainable Development</span></div></div><div class="jy-road-visual" data-jy-reveal><svg viewBox="0 0 460 280" role="img" aria-label="A roadmap from Plan to Collaborate, Build and Sustain"><defs><pattern id="jy-grid" width="70" height="60" patternUnits="userSpaceOnUse"><path d="M70 0H0V60" fill="none" stroke="#d9eaf2"/></pattern></defs><rect width="460" height="280" fill="url(#jy-grid)"/><path d="M35 220C90 220 100 140 165 140S225 205 290 170S350 55 405 55" fill="none" stroke="#216cde" stroke-width="4"/><path d="M35 220C90 220 100 140 165 140S225 205 290 170S350 55 405 55" fill="none" stroke="#83dfd9" stroke-width="2" stroke-dasharray="5 7"/><g fill="#143663" font-size="13" font-family="Inter, sans-serif" font-weight="700" text-anchor="middle"><circle cx="35" cy="220" r="12" fill="#246add"/><text x="35" y="250">Plan</text><circle cx="165" cy="140" r="13" fill="#0bb9ba"/><text x="165" y="171">Collaborate</text><circle cx="290" cy="170" r="12" fill="#0c9a72"/><text x="290" y="201">Build</text><circle cx="405" cy="55" r="15"/><text x="405" y="86">Sustain</text></g></svg></div></section>
<section class="jy-section" aria-labelledby="timeline-title"><header class="jy-section-heading" data-jy-reveal><span class="jy-kicker">Main timeline</span><h2 id="timeline-title">Milestones along the way</h2><p>Major milestones in the development of Smart City Iskandar Puteri.</p><small class="jy-note">Draft chronology based on the supplied reference. Dates, descriptions and phase statuses await confirmation against official records.</small></header><ol class="jy-timeline">
@php
foreach($milestones as $index=>[$year,$icon,$title,$description]): $state=$index===8?'current':($index===9?'upcoming':'completed');
@endphp<li class="jy-milestone {!! $state !!}"><span class="jy-node" aria-hidden="true"></span><article class="jy-card" data-jy-reveal><div class="jy-card-top"><span class="jy-year"><i class="fa-solid fa-{!! $icon !!} jy-icon" aria-hidden="true"></i>{!! $year !!}</span><span class="jy-status {!! $state !!}">{!! $state==='current'?'Current phase':ucfirst($state) !!}</span></div><h3>{!! $title !!}</h3><p>{!! $description !!}</p></article></li>@endforeach
</ol></section>
<section class="jy-section"><header class="jy-section-heading" data-jy-reveal><span class="jy-kicker">Key milestones</span><h2>Journey highlights</h2></header><div class="jy-highlight-grid">@foreach([['mobile-screen-button','Digital transformation','Services moving online for easier access.'],['bolt','Smart City initiatives launched','Initiatives introduced across the seven domains.'],['people-group','Strategic collaborations','Partnerships that strengthen delivery.'],['leaf','Sustainability progress','Steps towards a greener, more resilient city.']] as [$icon,$title,$description])<article class="jy-card" data-jy-reveal><i class="fa-solid fa-{!! $icon !!} jy-icon" aria-hidden="true"></i><h3>{!! $title !!}</h3><p>{!! $description !!}</p></article>@endforeach</div></section>
</div></main><script src="{{ asset('js/journey.js?v=' . (filemtime(public_path('js/journey.js')))) }}" defer></script>


@endsection
