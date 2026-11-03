@extends('layouts.portal')
@php
$pageTitle='Achievements & Awards | Smart Iskandar Puteri';$activePage='achievements';$pageStyles=['css/achievements.css'];
$awards=[
['2025','Smart City Excellence Recognition','Smart City','National','trophy'],['2024','Digital Transformation Award','Digital Transformation','State','medal'],['2024','Sustainability Leadership Recognition','Sustainability','National','trophy'],['2023','Innovation in Public Services','Innovation','State','medal'],['2023','Smart Mobility Achievement','Mobility','Local','certificate'],['2022','Environmental Stewardship Award','Environment','National','trophy'],['2022','Good Governance Recognition','Governance','National','certificate'],['2021','Community Engagement Award','Community','Local','medal'],['2021','International Smart City Recognition','Smart City','International','trophy'],['2020','Digital Services Certification','Digital Transformation','National','certificate'],['2019','Green City Programme Recognition','Sustainability','State','medal'],['2018','Smart City Framework Milestone','Smart City','Local','certificate'],['2026','Connected City Progress','Smart City','Local','trophy'],['2025','Inclusive Digital Services','Digital Transformation','Local','certificate'],['2025','Community Partnership Recognition','Community','State','medal'],['2024','Urban Innovation Milestone','Innovation','Local','certificate'],['2023','Sustainable Mobility Recognition','Mobility','State','medal'],['2022','Green Neighbourhood Programme','Environment','Local','trophy'],['2020','Collaborative Governance Milestone','Governance','Local','certificate'],['2018','Community Sustainability Programme','Sustainability','Local','medal']];
$descriptions=['Smart City'=>'Recognising connected, sustainable and people-centred smart city development.','Digital Transformation'=>'Recognising more accessible digital services for residents and businesses.','Sustainability'=>'Highlighting progress towards a greener, more resilient city.','Innovation'=>'Celebrating new approaches to improving public service delivery.','Mobility'=>'Recognising smarter, more accessible urban mobility.','Environment'=>'Highlighting efforts to protect and enhance the local environment.','Governance'=>'Recognising transparent, accountable and coordinated governance.','Community'=>'Celebrating community participation and inclusive city development.'];
// Context photographs are temporary visuals, not evidence of the sample awards.
$awardPhotos = [
    ['image' => asset('images/hero-achievement.jpg'), 'alt' => 'Aerial view of civic buildings and landscaped grounds'],
    ['image' => asset('images/mbip.jpeg'), 'alt' => 'MBIP building and surrounding landscape'],
    ['image' => asset('images/hero-gov.jpg'), 'alt' => 'Civic building with landscaped gardens'],
    ['image' => asset('images/journeyhero.webp'), 'alt' => 'Waterfront buildings and green spaces'],
    ['image' => asset('images/journey.jpg'), 'alt' => 'Coastal development and waterfront landscape'],
];
// Temporary context sets by category; replace these with each award's official photos when available.
$categoryPhotoSets = [
    'Smart City' => [0, 1, 3], 'Digital Transformation' => [1, 2, 0],
    'Sustainability' => [3, 4, 2], 'Innovation' => [2, 1, 0],
    'Mobility' => [4, 3, 1], 'Environment' => [3, 4, 2],
    'Governance' => [1, 2, 0], 'Community' => [3, 1, 4],
];
$awardPhotoSets = array_map(fn ($award) => $categoryPhotoSets[$award[2]], $awards);
@endphp
@section('content')

<main class="aw-page">
<section class="portal-page-hero portal-image-hero portal-photo-hero aw-hero"><img class="portal-hero-photo" src="{{ asset('images/hero-achievement.jpg?v=' . (filemtime(public_path('images/hero-achievement.jpg')))) }}" alt="" fetchpriority="high"><div class="container"><div class="aw-hero-copy"><span class="aw-kicker">Recognition &amp; Progress</span><h1>Achievements &amp;<br><span>Awards</span></h1><p>Celebrating the milestones, recognition and achievements that reflect Iskandar Puteri’s journey towards becoming a smarter, more sustainable and innovative city.</p><a class="portal-hero-scroll" href="#page-content">Explore our achievements <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a></div><div class="aw-hero-art" aria-hidden="true"><img src="{{ asset('images/infrastructure-skyline.png') }}" alt=""><i class="fa-solid fa-trophy"></i></div></div></section>
<div class="container aw-body" id="page-content">
  <section class="aw-kpis" aria-label="Sample achievement figures">
    @foreach([['star',20,'Total Achievements'],['trophy',8,'Awards & Recognition'],['flag',12,'Smart City Milestones'],['people-group',15,'Strategic Collaborations']] as [$icon,$number,$label])
      <article class="aw-card" data-aw-reveal>
        <i class="fa-solid fa-{{ $icon }} aw-icon" aria-hidden="true"></i>
        <strong><span class="visually-hidden">{{ $number }}+</span><span data-aw-count="{{ $number }}" aria-hidden="true">{{ $number }}+</span></strong>
        <span>{{ $label }}</span><small>Sample figure</small>
      </article>
    @endforeach
  </section>

  <section class="aw-section aw-feature-section" aria-labelledby="aw-feature-title">
    <span class="aw-kicker">Featured achievement</span>
    <article class="aw-feature aw-card" data-aw-reveal>
      <div class="aw-art aw-photo">
        <img src="{{ $awardPhotos[0]['image'] }}" alt="{{ $awardPhotos[0]['alt'] }}" loading="lazy" width="1536" height="700">
        <span class="aw-year">2025 &middot; Sample</span>
        <span class="aw-award-seal" aria-hidden="true"><i class="fa-solid fa-trophy"></i></span>
        <span class="aw-photo-note">City context image</span>
      </div>
      <div class="aw-feature-copy">
        <div class="aw-tags"><span>Smart City</span><span class="aw-level" data-level="National"><i class="fa-solid fa-award" aria-hidden="true"></i> National</span></div>
        <h2 id="aw-feature-title">Smart City Excellence Recognition</h2>
        <p>Recognition for progress in delivering connected, sustainable and people-centred smart city services.</p>
        <dl class="aw-facts"><div><dt>Recognition year</dt><dd>2025</dd></div><div><dt>Awarded by</dt><dd>[Awarding body]</dd></div></dl>
        <button class="aw-button" data-aw-detail="0" type="button" aria-haspopup="dialog">View Details <span aria-hidden="true">&rarr;</span></button>
      </div>
    </article>
  </section>

  <section class="aw-section aw-list-section" aria-labelledby="aw-list-title">
    <form class="aw-filters aw-card" hidden>
      <label>Search achievements<input id="aw-search" type="search" placeholder="Search by keyword"></label>
      @foreach(['year'=>['All Years',array_values(array_unique(array_column($awards,0)))],'category'=>['All Categories',array_values(array_unique(array_column($awards,2)))],'level'=>['All Levels',array_values(array_unique(array_column($awards,3)))]] as $key=>[$all,$options])
        <label>{{ $key==='level'?'Recognition Level':ucfirst($key) }}<select id="aw-{{ $key }}"><option value="all">{{ $all }}</option>@foreach($options as $option)<option>{{ $option }}</option>@endforeach</select></label>
      @endforeach
    </form>
    <div class="aw-heading-row"><h2 id="aw-list-title">All Achievements &amp; Awards</h2><p id="aw-results" role="status" aria-live="polite">20 sample achievements</p></div>
    <div class="aw-grid">
      @foreach($awards as $index=>[$year,$title,$category,$level,$icon])
        @php($photo = $awardPhotos[$index % count($awardPhotos)])
        <article class="aw-card aw-item" data-year="{{ $year }}" data-category="{{ $category }}" data-level="{{ $level }}" data-aw-reveal>
          <div class="aw-art aw-photo">
            <img src="{{ $photo['image'] }}" alt="{{ $photo['alt'] }}" loading="lazy" width="640" height="420">
            <span class="aw-year">{{ $year }} &middot; Sample</span>
            <span class="aw-award-seal" aria-hidden="true"><i class="fa-solid fa-{{ $icon }}"></i></span>
            <span class="aw-photo-note">City context image</span>
          </div>
          <div class="aw-card-copy">
            <div class="aw-tags"><span>{{ $category }}</span><span class="aw-level" data-level="{{ $level }}">{{ $level }}</span></div>
            <h3>{{ $title }}</h3><p>{{ $descriptions[$category] }}</p><small>[Awarding body]</small>
            <button class="aw-detail-link" data-aw-detail="{{ $index }}" type="button" aria-haspopup="dialog" aria-label="View details: {{ $title }}">View Details <span aria-hidden="true">&rarr;</span></button>
          </div>
        </article>
      @endforeach
    </div>
    <div class="aw-empty" hidden><h3>No matching achievements</h3><p>Try another keyword or filter.</p><button class="aw-button" id="aw-reset" type="button">Reset filters</button></div>
    <div class="aw-more"><button class="aw-button" id="aw-more" type="button" hidden>Load More Achievements</button></div>
  </section>

  <section class="aw-section aw-network-section" aria-labelledby="aw-timeline-title">
    <div class="aw-centered"><span class="aw-kicker">Achievement timeline</span><h2 id="aw-timeline-title">Recognition through the years</h2><p>Illustrative milestones</p></div>
    <ol class="aw-timeline aw-card">
      @foreach([['2018','flag','Framework milestone'],['2020','certificate','Digital services certified'],['2022','leaf','Governance recognised'],['2024','people-group','Sustainability leadership'],['2026','trophy','Latest recognition']] as [$year,$icon,$label])
        <li><span class="aw-point" aria-hidden="true"></span><i class="fa-solid fa-{{ $icon }} aw-icon" aria-hidden="true"></i><strong>{{ $year }}</strong><span>{{ $label }}</span></li>
      @endforeach
    </ol>
  </section>

  <section class="aw-section aw-gallery-section" aria-labelledby="aw-gallery-title">
    <div class="aw-heading-row"><div><span class="aw-kicker">Recognition gallery</span><h2 id="aw-gallery-title">Moments of recognition</h2></div><a class="aw-button" href="{{ portal_url('gallery.php') }}">View Gallery</a></div>
    <div class="aw-gallery">
      @foreach(['Award ceremony','Certificate presentation','Trophy showcase','Programme launch','Recognition event'] as $i=>$caption)
        <button class="aw-art aw-photo aw-gallery-tile" type="button" data-aw-gallery="{{ $i }}" data-caption="{{ $caption }}" data-aw-reveal aria-haspopup="dialog" aria-label="Preview {{ strtolower($caption) }} - context image">
          <img src="{{ $awardPhotos[$i]['image'] }}" alt="{{ $awardPhotos[$i]['alt'] }}" loading="lazy" width="640" height="420">
          <span class="aw-gallery-expand" aria-hidden="true"><i class="fa-solid fa-expand"></i></span>
          <span class="aw-gallery-caption">{{ $caption }}<small>Sample &middot; city context image</small></span>
        </button>
      @endforeach
    </div>
  </section>
</div>

<dialog class="aw-dialog" aria-labelledby="aw-dialog-title" aria-describedby="aw-dialog-description aw-dialog-notice">
  <button id="aw-close" type="button" aria-label="Close achievement details" autofocus>&times;</button>
  <div class="aw-dialog-media" role="region" aria-label="Achievement images" aria-roledescription="carousel" tabindex="0">
    <img id="aw-dialog-image" alt="">
    <span class="aw-photo-note">City context image</span>
    <div class="aw-slider-controls" hidden>
      <button class="aw-slide-arrow aw-slide-prev" type="button" aria-label="Previous image" aria-controls="aw-dialog-image">&#8249;</button>
      <button class="aw-slide-arrow aw-slide-next" type="button" aria-label="Next image" aria-controls="aw-dialog-image">&#8250;</button>
      <div class="aw-slide-dots" role="group" aria-label="Choose image"></div>
    </div>
    <span id="aw-slide-status" class="visually-hidden" role="status" aria-live="polite" aria-atomic="true"></span>
  </div>
  <div class="aw-dialog-copy">
    <span class="aw-kicker" id="aw-dialog-kicker">Sample achievement</span>
    <h2 id="aw-dialog-title"></h2>
    <p id="aw-dialog-meta" class="aw-dialog-meta"></p>
    <p id="aw-dialog-description"></p>
    <dl class="aw-facts" id="aw-dialog-facts"><div><dt>Recognition year</dt><dd id="aw-dialog-year"></dd></div><div><dt>Recognition level</dt><dd id="aw-dialog-level"></dd></div><div><dt>Awarding body</dt><dd>[Awarding body]</dd></div></dl>
    <p class="aw-dialog-notice" id="aw-dialog-notice">Illustrative content awaiting an official award record. This context photograph does not document the sample achievement.</p>
  </div>
</dialog>
<script type="application/json" id="aw-data">{!! json_encode(['awards'=>$awards,'descriptions'=>$descriptions,'photos'=>$awardPhotos,'awardPhotoSets'=>$awardPhotoSets],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) !!}</script>
</main><script src="{{ asset('js/achievements.js?v=' . (filemtime(public_path('js/achievements.js')))) }}" defer></script>

@endsection
