@extends('layouts.portal')
@php
    $pageTitle = 'Level '.$selectedLevel.' - '.$levels[$selectedLevel]['title'].' | Smart Iskandar Puteri';
    $activePage = 'ratings';
    $pageStyles = ['css/domain-themes.css', 'css/ratings.css'];
    $ratingsHeroImage = 'images/Puteri-Harbour-9.jpg';
@endphp
@section('content')
<main class="ratings-page" data-selected-level="{{ $selectedLevel }}">
    <section class="portal-page-hero portal-image-hero portal-photo-hero rating-overview" aria-labelledby="ratings-title">
        <img class="portal-hero-photo" src="{{ asset($ratingsHeroImage.'?v='.filemtime(public_path($ratingsHeroImage))) }}" alt="" fetchpriority="high">
        <div class="container">
            @include('partials.breadcrumb', ['items' => [['Home', 'index.php'], ['Ratings', null]]])
            <span class="hero-eyebrow">Smart City Rating Programme</span>
            <h1 id="ratings-title">Smart City <span>Ratings</span></h1>
            <p>Select a level to explore its criteria, evidence requirements and indicators.</p>
            <a class="portal-hero-scroll" href="#level-progression">Explore rating levels <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
        </div>
    </section>
    <nav class="rating-selector" id="level-progression" aria-label="Choose a rating level">
        <div class="container rating-level-cards">
            @foreach($levels as $number => $item)
            <a class="rating-level-card{{ $number === $selectedLevel ? ' is-current' : '' }}" id="rating-tab-{{ $number }}" href="{{ route($ratingsRoute ?? 'ratings.index', ['level' => $number]) }}" data-rating-select="{{ $number }}" data-rating-title="{{ $item['title'] }}" aria-controls="rating-panel-{{ $number }}" @if($number === $selectedLevel) aria-current="page" @endif>
                <span class="rating-step-number" aria-hidden="true">{{ $number }}</span>
                <span class="rating-level-card-copy"><strong><span class="visually-hidden">Level {{ $number }}: </span>{{ $item['short_title'] }}</strong>
                    <span class="rating-badge {{ $number === 1 && !($workbookMode ?? false) ? 'is-achieved' : ($number === 2 ? 'is-target' : 'is-neutral') }}">{{ $number === 2 ? 'Target 2026' : $item['status'] }}</span>
                    @if(isset($panels[$number]['workbookAssessment']))<small>{{ $panels[$number]['workbookAssessment']['required'] }} required indicators</small>@endif
                    @if($panels[$number]['summary'])<small>{{ $panels[$number]['summary']['indicators_total'] }} required indicators</small>@endif
                </span>
            </a>
            @endforeach
        </div>
    </nav>
    @foreach($panels as $number => $panel)
    <div class="rating-level-panel" id="rating-panel-{{ $number }}" data-rating-panel="{{ $number }}" aria-labelledby="rating-tab-{{ $number }}" @if($number !== $selectedLevel) hidden @endif>
        @if(isset($panel['workbookAssessment']))
            @include('partials.workbook.rating-panel', $panel)
        @else
            @include('partials.ratings.panel', $panel)
        @endif
    </div>
    @endforeach
    <p class="visually-hidden" id="rating-selection-status" role="status" aria-live="polite"></p>
</main>
<script src="{{ asset('js/ratings.js?v='.filemtime(public_path('js/ratings.js'))) }}" defer></script>
@endsection
