@extends('layouts.portal')
@php
$pageTitle = 'Smart City Initiatives | Smart Iskandar Puteri';
$activePage = 'initiatives';
$pageStyles = ['css/domain-themes.css', 'css/initiatives.css'];
$initiatives = config('initiative_samples');
$scipMode = isset($scipInitiatives);
$workbookMode = isset($workbookInitiatives);
$featuredSystem = $workbookMode ? $workbookInitiatives->firstWhere('parkmax', true) : null;
$domains = ['governance' => 'Smart Governance', 'economy' => 'Smart Economy', 'living' => 'Smart Living', 'people' => 'Smart People', 'mobility' => 'Smart Mobility', 'environment' => 'Smart Environment', 'infrastructure' => 'Smart Infrastructure'];
@endphp
@section('content')

<main class="initiatives-page">
    <section class="portal-page-hero portal-image-hero il-hero" @if($pageHeaderImageUrl) style="--portal-hero-image: url('{{ $pageHeaderImageUrl }}'); background: var(--portal-hero-overlay), var(--portal-hero-image); background-position: center; background-size: cover; background-repeat: no-repeat" @endif>
        <div class="container">
            <div class="il-hero-copy"><span class="il-eyebrow">Smart City Initiatives</span>
                <h1>Explore Smart City<br><span>Initiatives</span></h1>
                    <p>Browse the initiatives driving Smart City Iskandar Puteri across governance, economy, living, people, mobility, environment, and infrastructure.</p><a class="portal-hero-scroll" href="#page-content">Explore our initiatives <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>
    <div class="container il-body" id="page-content">
        <form class="il-filters" hidden>
            <div class="il-filter-grid"><label>Keyword<input id="initiative-keyword" type="search" placeholder="e.g. parking, drone, map"></label><label>Domain<select id="initiative-domain">
                        <option value="all">All Domains</option>@foreach($domains as $key => $name)<option value="{!! $key !!}">{!! $name !!}</option>@endforeach
                    </select></label><label>{{ $workbookMode ? 'Evaluation year' : 'Year' }}<select id="initiative-year">
                        <option value="all">All Years</option>
                        @if($workbookMode)
                            <option value="{{ config('workbook.assessment.year') }}">{{ config('workbook.assessment.year') }}</option>
                        @elseif($scipMode)
                            @foreach($scipInitiatives->pluck('tahun_siap')->filter()->unique()->sortDesc() as $year)<option value="{{ $year }}">{{ $year }}</option>@endforeach
                        @else
                            <option value="2024">2024</option>
                        @endif
                        @if(!$scipMode)
                            <option value="unknown">Year not specified</option>
                        @elseif($scipInitiatives->contains(fn ($item) => empty($item['tahun_siap'])))
                            <option value="unknown">Year not specified</option>
                        @endif
                    </select></label></div>
            <div class="il-filter-bottom">
                <label class="il-status-select">Status<select id="initiative-status">@foreach(($workbookMode ? ['all'=>'All Statuses','active'=>'Active','inactive'=>'Inactive','unconfirmed'=>'Status not confirmed','featured'=>'Featured'] : ($scipMode ? ['all'=>'Semua status','completed'=>'Telah dilaksanakan','ongoing'=>'Sedang dilaksanakan','planning'=>'Belum dilaksanakan'] : ['all'=>'All Statuses','ongoing'=>'Ongoing','completed'=>'Completed','planning'=>'Planning','featured'=>'Featured'])) as $key=>$label)<option value="{!! $key !!}">{!! $label !!}</option>@endforeach</select></label><button class="il-reset" type="button">Reset filters</button>
            </div>
        </form>
        @if($scipMode)
        <section class="il-featured" aria-labelledby="featured-initiative"><span class="il-eyebrow">Featured initiative</span>
            <div class="il-feature-card">
                <div class="il-art mobility il-art-cover"><img class="il-art-cover-image" src="{{ $featuredInitiativeCoverImageUrl ?? asset('images/park.jpg') }}" alt="" loading="lazy"><span class="il-art-cover-shade" aria-hidden="true"></span><i class="fa-solid fa-square-parking" aria-hidden="true"></i></div>
                <div class="il-feature-copy">
                    <div class="il-tags"><span class="il-domain-badge domain-mobility">Smart Mobility</span><span>Ongoing</span><span class="il-feature-tag">Featured</span></div>
                    <h2 id="featured-initiative">ParkMax@MBIP Smart Parking</h2>
                    <p>A digital smart parking solution that makes parking payment, e-coupon purchase and balance checking easier, faster and more convenient for users in Iskandar Puteri.</p>
                    <a class="il-button" href="{{ portal_url('parkmax.php') }}">View Details →</a>
                </div>
            </div>
        </section>
        @elseif(!$workbookMode || $featuredSystem)
        <section class="il-featured" aria-labelledby="featured-initiative"><span class="il-eyebrow">Featured initiative</span>
            <div class="il-feature-card">
                <div class="il-art mobility il-art-cover"><img class="il-art-cover-image" src="{{ $featuredInitiativeCoverImageUrl ?? asset('images/park.jpg') }}" alt="" loading="lazy"><span class="il-art-cover-shade" aria-hidden="true"></span><i class="fa-solid fa-square-parking" aria-hidden="true"></i></div>
                <div class="il-feature-copy">
                    <div class="il-tags"><span class="il-domain-badge domain-mobility">Smart Mobility</span><span>{{ $workbookMode ? ucfirst($featuredSystem['status']) : 'Ongoing' }}</span><span class="il-feature-tag">Featured</span></div>
                    <h2 id="featured-initiative">{{ $workbookMode ? $featuredSystem['name'] : 'ParkMax@MBIP Smart Parking' }}</h2>
                    <p>{{ $workbookMode ? $featuredSystem['description'] : 'A digital smart parking solution that makes parking payment, e-coupon purchase and balance checking easier, faster and more convenient for users in Iskandar Puteri.' }}</p><a class="il-button" href="{{ portal_url('parkmax.php') }}">View Details →</a>
                </div>
            </div>
        </section>
        @endif
        <section class="il-all" id="all-initiatives" aria-labelledby="all-title">
            <div class="il-list-heading">
                <div>
                    <h2 id="all-title">All Initiatives</h2>
                    <p id="initiative-count" role="status" aria-live="polite">
                        @if($scipMode)
                            {{ $initiativeSummary['total'] }} rekod inisiatif · {{ $initiativeSummary['detailed_total'] }} dengan halaman butiran · {{ $initiativeSummary['completed'] }} telah dilaksanakan · {{ $initiativeSummary['ongoing'] }} sedang dilaksanakan · {{ $initiativeSummary['not_started'] }} belum dilaksanakan · {{ number_format($initiativeSummary['completion_rate'], 1) }}% siap
                        @else
                            {{ $workbookMode ? $workbookInitiatives->count() : count($initiatives) }} initiatives
                        @endif
                    </p>
                </div><label class="il-sort" hidden>Sort by<select id="initiative-sort">
                        <option value="default">Recommended</option>
                        <option value="newest">{{ $workbookMode ? 'Evaluation year' : 'Newest known launch' }}</option>
                        <option value="name">Name A–Z</option>
                    </select></label>
            </div>
            <div class="il-grid">
                @if($scipMode)
                    @php($categoryDomains = config('initiative_catalog.domain_slugs'))
                    @foreach($scipInitiatives as $item)
                      @php($statusFilter = ['selesai' => 'completed', 'dalam_pelaksanaan' => 'ongoing', 'belum_bermula' => 'planning'][$item['status_kod']])
                      @php($domainSlug = $categoryDomains[$item['kategori_kod']])
                      @php($detail = $item['paparan'] === 'butiran_penuh')
                      <article class="il-card" data-id="{{ $item['id'] }}" data-domain="{{ $domainSlug }}" data-year="{{ $item['tahun_siap'] ?: 'unknown' }}" data-status="{{ $statusFilter }}" data-featured="false" data-name="{{ $item['nama'] }}">
                        <div class="il-art {{ $domainSlug }}{{ !empty($item['cover_image_url']) ? ' il-art-cover' : '' }}">
                            @if(!empty($item['cover_image_url']))<img class="il-art-cover-image" src="{{ $item['cover_image_url'] }}" alt="" loading="lazy"><span class="il-art-cover-shade" aria-hidden="true"></span>@endif
                            <i class="fa-solid fa-{{ ['SG'=>'building-columns','SE'=>'chart-line','SP'=>'users','SL'=>'heart','SM'=>'route','SEnv'=>'leaf','SD'=>'network-wired'][$item['kategori_kod']] }}" aria-hidden="true"></i>
                        </div>
                        <div class="il-card-body">
                          <div class="il-tags"><span class="il-domain-badge domain-{{ $domainSlug }}">{{ $item['kategori'] }}</span><span>{{ $item['fasa'] }}</span><span class="initiative-status status-{{ $item['status_kod'] }}">{{ $item['status'] }}</span></div>
                          <h3>{{ $item['nama'] }}</h3>
                          @if($detail && $item['ringkasan'])<p>{{ $item['ringkasan'] }}</p>@endif
                          @if($detail)<a href="{{ route('initiatives.show', ['slug' => $item['slug']]) }}">Lihat butiran →</a>@endif
                        </div>
                      </article>
                    @endforeach
                @elseif($workbookMode)
                    @include('partials.workbook.initiative-cards')
                @else
                @foreach($initiatives as $index => [$name, $domain, $icon, $description])
                    @php($parkmax = $index === 5)
                    <article class="il-card" data-domain="{!! $domain !!}" data-year="{!! $parkmax ? '2024' : 'unknown' !!}" data-status="{!! $parkmax ? 'ongoing' : 'unknown' !!}" data-featured="{!! $parkmax ? 'true' : 'false' !!}" data-name="{!! htmlspecialchars($name, ENT_QUOTES) !!}">
                        <div class="il-art {!! $domain !!}{{ $parkmax ? ' il-art-cover' : '' }}">
                            @if($parkmax)<img class="il-art-cover-image" src="{{ $featuredInitiativeCoverImageUrl ?? asset('images/park.jpg') }}" alt="" loading="lazy"><span class="il-art-cover-shade" aria-hidden="true"></span>@endif
                            <i class="fa-solid fa-{!! $icon !!}" aria-hidden="true"></i>
                        </div>
                        <div class="il-card-body">
                            <div class="il-tags"><span class="il-domain-badge domain-{!! $domain !!}">{!! $domains[$domain] !!}</span>@if($parkmax)<span>Ongoing</span><span class="il-feature-tag">Featured</span>@endif</div>
                            <h3>{!! htmlspecialchars($name) !!}</h3>
                            <p>{!! htmlspecialchars($description) !!}</p><a href="{{ portal_url(($parkmax ? 'parkmax.php' : 'smart-' . $domain . '.php')) }}">{!! $parkmax ? 'View Details' : 'Explore in ' . $domains[$domain] !!} →</a>
                        </div>
                    </article>
                @endforeach
                @endif
            </div>
            <div class="il-empty" hidden>
                <h3>No initiatives found</h3>
                <p>Try another keyword, domain or status.</p><button class="il-reset il-button" type="button">Reset filters</button>
            </div>
            <div class="il-more"><button class="il-button" id="initiative-more" type="button" hidden>Load More Initiatives</button></div>
        </section>
    </div>
</main>
<script src="{{ asset('js/initiatives.js?v=' . (filemtime(public_path('js/initiatives.js')))) }}" defer></script>

@endsection
