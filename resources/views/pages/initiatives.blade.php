@extends('layouts.portal')
@php
$pageTitle = 'Smart City Initiatives | Smart Iskandar Puteri';
$activePage = 'initiatives';
$pageStyles = ['css/domain-themes.css', 'css/initiatives.css'];
$initiatives = config('initiative_samples');
$workbookMode = isset($workbookInitiatives);
$featuredSystem = $workbookMode ? $workbookInitiatives->firstWhere('parkmax', true) : null;
$domains = ['governance' => 'Smart Governance', 'economy' => 'Smart Economy', 'living' => 'Smart Living', 'people' => 'Smart People', 'mobility' => 'Smart Mobility', 'environment' => 'Smart Environment', 'infrastructure' => 'Smart Infrastructure'];
@endphp
@section('content')

<main class="initiatives-page">
    <section class="portal-page-hero portal-image-hero il-hero">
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
                        @if($workbookMode)<option value="{{ config('workbook.assessment.year') }}">{{ config('workbook.assessment.year') }}</option>@else<option value="2024">2024</option>@endif
                        <option value="unknown">Year not specified</option>
                    </select></label></div>
            <div class="il-filter-bottom">
                <label class="il-status-select">Status<select id="initiative-status">@foreach(($workbookMode ? ['all'=>'All Statuses','active'=>'Active','inactive'=>'Inactive','unconfirmed'=>'Status not confirmed','featured'=>'Featured'] : ['all'=>'All Statuses','ongoing'=>'Ongoing','completed'=>'Completed','planning'=>'Planning','featured'=>'Featured']) as $key=>$label)<option value="{!! $key !!}">{!! $label !!}</option>@endforeach</select></label><button class="il-reset" type="button">Reset filters</button>
            </div>
        </form>
        @if(!$workbookMode || $featuredSystem)
        <section class="il-featured" aria-labelledby="featured-initiative"><span class="il-eyebrow">Featured initiative</span>
            <div class="il-feature-card">
                <div class="il-art mobility"><i class="fa-solid fa-square-parking" aria-hidden="true"></i></div>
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
                    <p id="initiative-count" role="status" aria-live="polite">{{ $workbookMode ? $workbookInitiatives->count() : count($initiatives) }} initiatives</p>
                </div><label class="il-sort" hidden>Sort by<select id="initiative-sort">
                        <option value="default">Recommended</option>
                        <option value="newest">{{ $workbookMode ? 'Evaluation year' : 'Newest known launch' }}</option>
                        <option value="name">Name A–Z</option>
                    </select></label>
            </div>
            <div class="il-grid">
                @if($workbookMode)
                    @include('partials.workbook.initiative-cards')
                @else
                @php
foreach ($initiatives as $index => [$name, $domain, $icon, $description]): $parkmax = $index === 5;
@endphp
                    <article class="il-card" data-domain="{!! $domain !!}" data-year="{!! $parkmax ? '2024' : 'unknown' !!}" data-status="{!! $parkmax ? 'ongoing' : 'unknown' !!}" data-featured="{!! $parkmax ? 'true' : 'false' !!}" data-name="{!! htmlspecialchars($name, ENT_QUOTES) !!}">
                        <div class="il-art {!! $domain !!}"><i class="fa-solid fa-{!! $icon !!}" aria-hidden="true"></i></div>
                        <div class="il-card-body">
                            <div class="il-tags"><span class="il-domain-badge domain-{!! $domain !!}">{!! $domains[$domain] !!}</span>@if($parkmax)<span>Ongoing</span><span class="il-feature-tag">Featured</span>@endif</div>
                            <h3>{!! htmlspecialchars($name) !!}</h3>
                            <p>{!! htmlspecialchars($description) !!}</p><a href="{{ portal_url(($parkmax ? 'parkmax.php' : 'smart-' . $domain . '.php#related-governance')) }}">{!! $parkmax ? 'View Details' : 'Explore in ' . $domains[$domain] !!} →</a>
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
