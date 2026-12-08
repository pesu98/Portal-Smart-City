@extends('layouts.portal')
@php
$pageTitle = 'Achievements & Awards | Smart Iskandar Puteri';
$activePage = 'achievements';
$pageStyles = ['css/achievements.css'];
$achievementHeroVersion = filemtime(public_path('images/hero-achievement.jpg'));
$achievementHeroImage = $pageHeaderImageUrl ?? asset('images/hero-achievement.jpg').'?v='.$achievementHeroVersion;
$descriptions = [
    'Smart City' => 'Recognising connected, sustainable and people-centred smart city development.',
    'Digital Transformation' => 'Recognising more accessible digital services for residents and businesses.',
    'Sustainability' => 'Highlighting progress towards a greener, more resilient city.',
    'Innovation' => 'Celebrating new approaches to improving public service delivery.',
    'Mobility' => 'Recognising smarter, more accessible urban mobility.',
    'Environment' => 'Highlighting efforts to protect and enhance the local environment.',
    'Governance' => 'Recognising transparent, accountable and coordinated governance.',
    'Community' => 'Celebrating community participation and inclusive city development.',
];
$usingManagedAchievements = isset($achievementRecords) && $achievementRecords->isNotEmpty();
$sampleAwards = [
    ['2025','Smart City Excellence Recognition','Smart City','National','trophy'],['2024','Digital Transformation Award','Digital Transformation','State','medal'],['2024','Sustainability Leadership Recognition','Sustainability','National','trophy'],['2023','Innovation in Public Services','Innovation','State','medal'],['2023','Smart Mobility Achievement','Mobility','Local','certificate'],['2022','Environmental Stewardship Award','Environment','National','trophy'],['2022','Good Governance Recognition','Governance','National','certificate'],['2021','Community Engagement Award','Community','Local','medal'],['2021','International Smart City Recognition','Smart City','International','trophy'],['2020','Digital Services Certification','Digital Transformation','National','certificate'],['2019','Green City Programme Recognition','Sustainability','State','medal'],['2018','Smart City Framework Milestone','Smart City','Local','certificate'],['2026','Connected City Progress','Smart City','Local','trophy'],['2025','Inclusive Digital Services','Digital Transformation','Local','certificate'],['2025','Community Partnership Recognition','Community','State','medal'],['2024','Urban Innovation Milestone','Innovation','Local','certificate'],['2023','Sustainable Mobility Recognition','Mobility','State','medal'],['2022','Green Neighbourhood Programme','Environment','Local','trophy'],['2020','Collaborative Governance Milestone','Governance','Local','certificate'],['2018','Community Sustainability Programme','Sustainability','Local','medal'],
];
$samplePhotos = [
    ['image' => asset('images/hero-achievement.jpg'), 'alt' => 'Aerial view of civic buildings and landscaped grounds', 'isSample' => true],
    ['image' => asset('images/mbip.jpeg'), 'alt' => 'MBIP building and surrounding landscape', 'isSample' => true],
    ['image' => asset('images/hero-gov.jpg'), 'alt' => 'Civic building with landscaped gardens', 'isSample' => true],
    ['image' => asset('images/journeyhero.webp'), 'alt' => 'Waterfront buildings and green spaces', 'isSample' => true],
    ['image' => asset('images/journey.jpg'), 'alt' => 'Coastal development and waterfront landscape', 'isSample' => true],
];
$categoryPhotoSets = [
    'Smart City' => [0,1,3], 'Digital Transformation' => [1,2,0], 'Sustainability' => [3,4,2],
    'Innovation' => [2,1,0], 'Mobility' => [4,3,1], 'Environment' => [3,4,2], 'Governance' => [1,2,0], 'Community' => [3,1,4],
];

if ($usingManagedAchievements) {
    $achievementEntries = $achievementRecords->values()->map(function ($record) {
        $photos = [];
        if ($record->cover_image) {
            $photos[] = ['image' => \Illuminate\Support\Facades\Storage::disk('public')->url($record->cover_image), 'alt' => $record->image_alt ?: $record->title, 'isSample' => false];
        }
        foreach ($record->photos ?? [] as $path) {
            $photos[] = ['image' => \Illuminate\Support\Facades\Storage::disk('public')->url($path), 'alt' => $record->title, 'isSample' => false];
        }
        return [
            'year' => (string) $record->achievement_year, 'title' => $record->title, 'category' => $record->category,
            'level' => $record->recognition_level, 'icon' => $record->icon, 'type' => $record->achievement_type,
            'awarding_body' => $record->awarding_body, 'description' => $record->description, 'is_sample' => false,
            'featured' => $record->is_featured, 'cover' => $record->cover_image ? $photos[0] : null, 'photos' => $photos,
        ];
    })->all();
    $awards = array_map(fn ($entry) => [$entry['year'], $entry['title'], $entry['category'], $entry['level'], $entry['icon']], $achievementEntries);
    $awardPhotos = [];
    $awardPhotoSets = [];
    foreach ($achievementEntries as $entry) {
        $indices = [];
        foreach ($entry['photos'] as $photo) {
            $indices[] = count($awardPhotos);
            $awardPhotos[] = $photo;
        }
        $awardPhotoSets[] = $indices;
    }
    $featuredIndex = collect($achievementEntries)->search(fn ($entry) => $entry['featured']);
    $featuredIndex = $featuredIndex === false ? 0 : $featuredIndex;
    $featuredAchievement = $achievementEntries[$featuredIndex];
    $timelineItems = collect($achievementEntries)->sortBy('year')->unique('year')->take(5)->map(fn ($entry) => [$entry['year'], $entry['icon'], $entry['title']])->values()->all();
    $kpis = [
        ['star', count($achievementEntries), 'Total Achievements'],
        ['trophy', collect($achievementEntries)->whereIn('type', ['Award', 'Recognition'])->count(), 'Awards & Recognition'],
        ['flag', collect($achievementEntries)->where('type', 'Milestone')->count(), 'Smart City Milestones'],
        ['people-group', collect($achievementEntries)->where('type', 'Collaboration')->count(), 'Strategic Collaborations'],
    ];
    $kpiNote = 'Portal records';
} else {
    // Existing illustrative content remains the fallback until an admin enters real records.
    $achievementEntries = array_map(function ($award) use ($descriptions, $samplePhotos, $categoryPhotoSets) {
        [$year, $title, $category, $level, $icon] = $award;
        $indices = $categoryPhotoSets[$category];
        return [
            'year' => $year, 'title' => $title, 'category' => $category, 'level' => $level, 'icon' => $icon,
            'type' => 'Award', 'awarding_body' => null, 'description' => $descriptions[$category], 'is_sample' => true,
            'featured' => false, 'cover' => $samplePhotos[0], 'photos' => array_map(fn ($index) => $samplePhotos[$index], $indices),
        ];
    }, $sampleAwards);
    $awards = $sampleAwards;
    $awardPhotos = $samplePhotos;
    $awardPhotoSets = array_map(fn ($award) => $categoryPhotoSets[$award[2]], $awards);
    $featuredIndex = 0;
    $featuredAchievement = $achievementEntries[$featuredIndex];
    $timelineItems = [['2018','flag','Framework milestone'],['2020','certificate','Digital services certified'],['2022','leaf','Governance recognised'],['2024','people-group','Sustainability leadership'],['2026','trophy','Latest recognition']];
    $kpis = [['star',20,'Total Achievements'],['trophy',8,'Awards & Recognition'],['flag',12,'Smart City Milestones'],['people-group',15,'Strategic Collaborations']];
    $kpiNote = 'Sample figure';
}
$galleryPhotos = $awardPhotos;
@endphp
@section('content')

<main class="aw-page" data-sample-content="{{ $usingManagedAchievements ? 'false' : 'true' }}">
<section class="portal-page-hero portal-image-hero portal-photo-hero aw-hero"><img class="portal-hero-photo" src="{{ $achievementHeroImage }}" alt="" fetchpriority="high"><div class="container"><div class="aw-hero-copy"><span class="aw-kicker">Recognition &amp; Progress</span><h1>Achievements &amp;<br><span>Awards</span></h1><p>Celebrating the milestones, recognition and achievements that reflect Iskandar Puteri’s journey towards becoming a smarter, more sustainable and innovative city.</p><a class="portal-hero-scroll" href="#page-content">Explore our achievements <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a></div><div class="aw-hero-art" aria-hidden="true"><img src="{{ asset('images/infrastructure-skyline.png') }}" alt=""><i class="fa-solid fa-trophy"></i></div></div></section>
<div class="container aw-body" id="page-content">
  <section class="aw-kpis" aria-label="{{ $usingManagedAchievements ? 'Achievement figures' : 'Sample achievement figures' }}">
    @foreach($kpis as [$icon,$number,$label])
      <article class="aw-card" data-aw-reveal>
        <i class="fa-solid fa-{{ $icon }} aw-icon" aria-hidden="true"></i>
        <strong><span class="visually-hidden">{{ $number }}{{ $usingManagedAchievements ? '' : '+' }}</span><span data-aw-count="{{ $number }}" data-suffix="{{ $usingManagedAchievements ? '' : '+' }}" aria-hidden="true">{{ $number }}{{ $usingManagedAchievements ? '' : '+' }}</span></strong>
        <span>{{ $label }}</span><small>{{ $kpiNote }}</small>
      </article>
    @endforeach
  </section>

  @if(count($achievementEntries))
  <section class="aw-section aw-feature-section" aria-labelledby="aw-feature-title">
    <span class="aw-kicker">Featured achievement</span>
    <article class="aw-feature aw-card" data-aw-reveal>
      <div class="aw-art aw-photo">
        @if($featuredAchievement['cover'])<img src="{{ $featuredAchievement['cover']['image'] }}" alt="{{ $featuredAchievement['cover']['alt'] }}" loading="lazy" width="1536" height="700">@else<i class="fa-solid fa-{{ $featuredAchievement['icon'] }}" aria-hidden="true"></i>@endif
        <span class="aw-year">{{ $featuredAchievement['year'] }}@if($featuredAchievement['is_sample']) &middot; Sample @endif</span>
        <span class="aw-award-seal" aria-hidden="true"><i class="fa-solid fa-{{ $featuredAchievement['icon'] }}"></i></span>
        @if($featuredAchievement['is_sample'])<span class="aw-photo-note">City context image</span>@endif
      </div>
      <div class="aw-feature-copy">
        <div class="aw-tags"><span>{{ $featuredAchievement['category'] }}</span><span class="aw-level" data-level="{{ $featuredAchievement['level'] }}"><i class="fa-solid fa-award" aria-hidden="true"></i> {{ $featuredAchievement['level'] }}</span></div>
        <h2 id="aw-feature-title">{{ $featuredAchievement['title'] }}</h2>
        <p>{{ $featuredAchievement['description'] }}</p>
        <dl class="aw-facts"><div><dt>Recognition year</dt><dd>{{ $featuredAchievement['year'] }}</dd></div>@if($featuredAchievement['awarding_body'])<div><dt>Awarded by</dt><dd>{{ $featuredAchievement['awarding_body'] }}</dd></div>@elseif($featuredAchievement['is_sample'])<div><dt>Awarded by</dt><dd>[Awarding body]</dd></div>@endif</dl>
        <button class="aw-button" data-aw-detail="{{ $featuredIndex }}" type="button" aria-haspopup="dialog">View Details <span aria-hidden="true">&rarr;</span></button>
      </div>
    </article>
  </section>
  @endif

  <section class="aw-section aw-list-section" id="all-achievements" aria-labelledby="aw-list-title">
    <form class="aw-filters aw-card" hidden>
      <label>Search achievements<input id="aw-search" type="search" placeholder="Search by keyword"></label>
      @foreach(['year'=>['All Years',array_values(array_unique(array_column($awards,0)))],'category'=>['All Categories',array_values(array_unique(array_column($awards,2)))],'level'=>['All Levels',array_values(array_unique(array_column($awards,3)))]] as $key=>[$all,$options])
        <label>{{ $key==='level'?'Recognition Level':ucfirst($key) }}<select id="aw-{{ $key }}"><option value="all">{{ $all }}</option>@foreach($options as $option)<option>{{ $option }}</option>@endforeach</select></label>
      @endforeach
    </form>
    <div class="aw-heading-row"><h2 id="aw-list-title">All Achievements &amp; Awards</h2><p id="aw-results" role="status" aria-live="polite">{{ $usingManagedAchievements ? count($achievementEntries).' portal records' : count($achievementEntries).' sample achievements' }}</p></div>
    <div class="aw-grid">
      @foreach($achievementEntries as $index=>$entry)
        <article class="aw-card aw-item" data-year="{{ $entry['year'] }}" data-category="{{ $entry['category'] }}" data-level="{{ $entry['level'] }}" data-aw-reveal>
          <div class="aw-art aw-photo">
            @if($entry['cover'])<img src="{{ $entry['cover']['image'] }}" alt="{{ $entry['cover']['alt'] }}" loading="lazy" width="640" height="420">@else<i class="fa-solid fa-{{ $entry['icon'] }}" aria-hidden="true"></i>@endif
            <span class="aw-year">{{ $entry['year'] }}@if($entry['is_sample']) &middot; Sample @endif</span>
            <span class="aw-award-seal" aria-hidden="true"><i class="fa-solid fa-{{ $entry['icon'] }}"></i></span>
            @if($entry['is_sample'])<span class="aw-photo-note">City context image</span>@endif
          </div>
          <div class="aw-card-copy">
            <div class="aw-tags"><span>{{ $entry['category'] }}</span><span class="aw-level" data-level="{{ $entry['level'] }}">{{ $entry['level'] }}</span></div>
            <h3>{{ $entry['title'] }}</h3><p>{{ $entry['description'] }}</p>
            @if($entry['awarding_body'])<small>{{ $entry['awarding_body'] }}</small>@elseif($entry['is_sample'])<small>[Awarding body]</small>@endif
            <button class="aw-detail-link" data-aw-detail="{{ $index }}" type="button" aria-haspopup="dialog" aria-label="View details: {{ $entry['title'] }}">View Details <span aria-hidden="true">&rarr;</span></button>
          </div>
        </article>
      @endforeach
    </div>
    <div class="aw-empty" hidden><h3>No matching achievements</h3><p>Try another keyword or filter.</p><button class="aw-button" id="aw-reset" type="button">Reset filters</button></div>
    <div class="aw-more"><button class="aw-button" id="aw-more" type="button" hidden>Load More Achievements</button></div>
  </section>

  @if(count($timelineItems) > 1)
  <section class="aw-section aw-network-section" aria-labelledby="aw-timeline-title">
    <div class="aw-centered"><span class="aw-kicker">Achievement timeline</span><h2 id="aw-timeline-title">Recognition through the years</h2><p>{{ $usingManagedAchievements ? 'Achievement records by year' : 'Illustrative milestones' }}</p></div>
    <ol class="aw-timeline aw-card">
      @foreach($timelineItems as [$year,$icon,$label])
        <li><span class="aw-point" aria-hidden="true"></span><i class="fa-solid fa-{{ $icon }} aw-icon" aria-hidden="true"></i><strong>{{ $year }}</strong><span>{{ $label }}</span></li>
      @endforeach
    </ol>
  </section>
  @endif

  @if(count($galleryPhotos))
  <section class="aw-section aw-gallery-section" aria-labelledby="aw-gallery-title">
    <div class="aw-heading-row"><div><span class="aw-kicker">Recognition gallery</span><h2 id="aw-gallery-title">Moments of recognition</h2></div><a class="aw-button" href="{{ portal_url('gallery.php') }}">View Gallery</a></div>
    <div class="aw-gallery">
      @if($usingManagedAchievements)
        @foreach($galleryPhotos as $i=>$photo)
          <button class="aw-art aw-photo aw-gallery-tile" type="button" data-aw-gallery="{{ $i }}" data-caption="{{ $photo['alt'] }}" data-aw-reveal aria-haspopup="dialog" aria-label="Preview image: {{ $photo['alt'] }}">
            <img src="{{ $photo['image'] }}" alt="{{ $photo['alt'] }}" loading="lazy" width="640" height="420"><span class="aw-gallery-expand" aria-hidden="true"><i class="fa-solid fa-expand"></i></span><span class="aw-gallery-caption">{{ $photo['alt'] }}</span>
          </button>
        @endforeach
      @else
        @foreach(['Award ceremony','Certificate presentation','Trophy showcase','Programme launch','Recognition event'] as $i=>$caption)
          <button class="aw-art aw-photo aw-gallery-tile" type="button" data-aw-gallery="{{ $i }}" data-caption="{{ $caption }}" data-aw-reveal aria-haspopup="dialog" aria-label="Preview {{ strtolower($caption) }} - context image">
            <img src="{{ $awardPhotos[$i]['image'] }}" alt="{{ $awardPhotos[$i]['alt'] }}" loading="lazy" width="640" height="420"><span class="aw-gallery-expand" aria-hidden="true"><i class="fa-solid fa-expand"></i></span><span class="aw-gallery-caption">{{ $caption }}<small>Sample &middot; city context image</small></span>
          </button>
        @endforeach
      @endif
    </div>
  </section>
  @endif
</div>

<dialog class="aw-dialog" aria-labelledby="aw-dialog-title" aria-describedby="aw-dialog-description aw-dialog-notice">
  <button id="aw-close" type="button" aria-label="Close achievement details" autofocus>&times;</button>
  <div class="aw-dialog-media" role="region" aria-label="Achievement images" aria-roledescription="carousel" tabindex="0">
    <img id="aw-dialog-image" alt=""><span class="aw-photo-note">City context image</span>
    <div class="aw-slider-controls" hidden><button class="aw-slide-arrow aw-slide-prev" type="button" aria-label="Previous image" aria-controls="aw-dialog-image">&#8249;</button><button class="aw-slide-arrow aw-slide-next" type="button" aria-label="Next image" aria-controls="aw-dialog-image">&#8250;</button><div class="aw-slide-dots" role="group" aria-label="Choose image"></div></div>
    <span id="aw-slide-status" class="visually-hidden" role="status" aria-live="polite" aria-atomic="true"></span>
  </div>
  <div class="aw-dialog-copy">
    <span class="aw-kicker" id="aw-dialog-kicker">Achievement details</span><h2 id="aw-dialog-title"></h2><p id="aw-dialog-meta" class="aw-dialog-meta"></p><p id="aw-dialog-description"></p>
    <dl class="aw-facts" id="aw-dialog-facts"><div><dt>Recognition year</dt><dd id="aw-dialog-year"></dd></div><div><dt>Recognition level</dt><dd id="aw-dialog-level"></dd></div><div><dt>Awarding body</dt><dd id="aw-dialog-body"></dd></div></dl>
    <p class="aw-dialog-notice" id="aw-dialog-notice" hidden>Illustrative content awaiting an official award record. This context photograph does not document the sample achievement.</p>
  </div>
</dialog>
<script type="application/json" id="aw-data">{!! json_encode(['awards'=>$achievementEntries,'descriptions'=>$descriptions,'photos'=>$awardPhotos,'awardPhotoSets'=>$awardPhotoSets],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) !!}</script>
</main><script src="{{ asset('js/achievements.js?v=' . (filemtime(public_path('js/achievements.js')))) }}" defer></script>

@endsection
