@extends('layouts.portal')
@php
$pageTitle = 'News | Smart Iskandar Puteri';
$activePage = 'news';
$pageStyles = ['css/domain-themes.css', 'css/news-tags.css', 'css/news.css'];
$years = array_values(array_unique(array_map(fn($story) => substr($story[2], 0, 4), $allNews)));
rsort($years);
$stories = array_slice($allNews, 0, 5);
@endphp
@section('content')

<main class="news-page">
    <section class="portal-page-hero portal-image-hero news-banner" @if($pageHeaderImageUrl) style="--portal-hero-image: url('{{ $pageHeaderImageUrl }}'); background: var(--portal-hero-overlay), var(--portal-hero-image); background-position: center 45%; background-size: cover; background-repeat: no-repeat" @endif>
        <div class="container"><h1>News &amp;<br><span>Media</span></h1>
            <p>Stay updated with the latest news, events and announcements<br>on Smart Iskandar Puteri.</p><a class="portal-hero-scroll" href="#page-content">Read the latest news <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
        </div>
    </section>
    <section class="news-recent container" aria-labelledby="recent-title" id="page-content">
        <div class="news-recent-heading"><span class="news-heading-icon"><i class="fa-regular fa-newspaper" aria-hidden="true"></i></span>
            <div>
                <h2 id="recent-title">Recently Added News</h2>
                <p>Latest updates on Smart Iskandar Puteri’s initiatives, collaborations and achievements.</p>
            </div>
        </div>
        @if(empty($stories))<p role="status">No news has been published yet. Please check back soon.</p>@endif
        <div class="news-recent-layout" @if(empty($stories)) hidden @endif>
            <div class="news-feature" aria-label="Featured news" aria-roledescription="carousel">
                @foreach($stories as $index => [$title, $description, $date, $label, $category, $image, $alt, $articleUrl, $domain, $sourceName])
                    <article class="news-feature-slide" id="news-feature-{!! $index !!}" aria-label="{!! $index + 1 !!} of {!! count($stories) !!}" aria-roledescription="slide" {!! $index ? 'hidden' : '' !!}>
                        <div class="news-feature-image"><img src="{{ $image }}" alt="{{ $alt }}" {!! $index ? 'loading="lazy"' : 'fetchpriority="high"' !!}><time datetime="{!! $date !!}">{!! $label !!}</time><span>{!! $category !!}</span>
                            @if($sourceName)<div class="news-feature-source"><x-news-source-tag :source="$sourceName" :domain="$domain" /></div>@endif
                        </div>
                        <div class="news-feature-copy">
                            <x-news-domain-tag :domain="$domain" />
                            <h3>{!! htmlspecialchars($title) !!}</h3>
                            @if($description)<p>{{ $description }}</p>@endif @if($articleUrl)<a class="news-button" href="{{ $articleUrl }}">{{ $sourceName ? 'View Source' : 'View News' }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>@endif
                        </div>
                    </article>
                @endforeach
                <div class="news-feature-controls" hidden><button type="button" data-step="-1" aria-label="Previous featured news"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
                    <div class="news-feature-dots" role="group" aria-label="Choose featured news">@foreach($stories as $index => $story)<button type="button" data-slide="{!! $index !!}" aria-label="Show featured news {!! $index + 1 !!}" aria-controls="news-feature-{!! $index !!}" aria-pressed="{!! $index ? 'false' : 'true' !!}"></button>@endforeach</div><button type="button" data-step="1" aria-label="Next featured news"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                </div>
                <span id="news-feature-status" role="status" aria-live="polite" class="visually-hidden"></span>
            </div>
            <div class="news-side-list">
                @foreach($stories as $index => [$title, $description, $date, $label, $category, $image, $alt, $articleUrl, $domain, $sourceName])
                    <a class="news-side-item" data-story="{!! $index !!}" @if($articleUrl) href="{{ $articleUrl }}" @endif {!! $index < 1 || $index > 3 ? 'hidden' : '' !!}><img src="{{ $image }}" alt="" loading="lazy">
                        <div><div class="news-date-row"><time datetime="{!! $date !!}">{!! $label !!}</time><x-news-source-tag :source="$sourceName" :domain="$domain" /></div>
                            <x-news-domain-tag :domain="$domain" />
                            <h3>{!! htmlspecialchars($title) !!}</h3>
                        </div><i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    <section class="news-browse container" id="all-news" aria-labelledby="browse-news-title">
        <div class="news-browse-heading"><span>All News</span>
            <h2 id="browse-news-title">Explore Our Latest News</h2>
            <p>Browse news, events and announcements related to Smart Iskandar Puteri.</p>
        </div>
        <div class="news-filterbar" hidden>
            <label class="news-keyword"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><span class="visually-hidden">Search news</span><input id="news-keyword" type="search" placeholder="Search news…" aria-controls="news-grid"></label>
            <label class="news-year-select"><span>Year</span><select id="news-year" aria-controls="news-grid"><option value="all">All Years</option>@foreach($years as $year)<option value="{!! $year !!}">{!! $year !!}</option>@endforeach</select></label>
        </div>
        <div class="news-browse-grid" id="news-grid">
            @foreach($allNews as [$title, $description, $date, $label, $category, $image, $alt, $articleUrl, $domain, $sourceName])
                <article class="news-tile" data-year="{!! substr($date, 0, 4) !!}" data-keywords="{!! htmlspecialchars($title . ' ' . $description . ' ' . $category . ' ' . (\App\Models\News::DOMAINS[$domain] ?? ''), ENT_QUOTES, 'UTF-8') !!}">
                    <a @if($articleUrl) href="{{ $articleUrl }}" @endif aria-label="{!! htmlspecialchars($title, ENT_QUOTES, 'UTF-8') !!}"><img src="{{ $image }}" alt="{{ $alt }}" loading="lazy">
                        <div class="news-tile-top"><div class="news-tile-meta"><div class="news-date-row"><time datetime="{!! $date !!}">{!! $label !!}</time><x-news-source-tag :source="$sourceName" :domain="$domain" /></div><x-news-domain-tag :domain="$domain" />
                            </div>@unless($sourceName)<i class="fa-solid fa-link" aria-hidden="true"></i>@endunless</div>
                        <h3>{!! htmlspecialchars($title) !!}</h3>
                        @if($description)<p class="news-tile-description">{{ $description }}</p>@endif
                        <span class="news-tile-read-more">{{ $sourceName ? 'Read at Source' : 'Read More' }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                    </a>
                </article>
            @endforeach
        </div>
        <div class="news-no-results" hidden>
            <h3>{{ empty($allNews) ? 'No news published yet' : 'No matching news' }}</h3>
            <p>{{ empty($allNews) ? 'New updates will appear here when they are published.' : 'Try another keyword or year.' }}</p><button class="news-button" type="button" id="news-reset">Show all news</button>
        </div>
        <div class="news-pagination-bar">
            <p id="news-results" role="status" aria-live="polite">Showing {!! count($allNews) !!} news stories</p>
            <nav class="news-pagination" aria-label="News pages"></nav><label class="news-page-size" hidden>Show: <select id="news-page-size" aria-controls="news-grid">
                    <option value="9">9</option>
                    <option value="18">18</option>
                    <option value="27">27</option>
                </select></label>
        </div>
    </section>
</main>
<script src="{{ asset('js/news.js?v=' . (filemtime(public_path('js/news.js')))) }}" defer></script>


@endsection
