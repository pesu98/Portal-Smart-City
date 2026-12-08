@extends('layouts.portal')
@php
$pageTitle = 'Gallery | Smart Iskandar Puteri';
$activePage = 'gallery';
$pageStyles = ['css/gallery.css'];
$years = array_values(array_unique(array_filter(array_map(fn($album) => $album['date'] ? substr($album['date'], 0, 4) : null, $albums))));
rsort($years);
$featuredAlbum = $albums[0] ?? null;
@endphp
@section('content')

<main class="gallery-page">
    <section class="portal-page-hero portal-image-hero gallery-hero" @if($pageHeaderImageUrl) style="--portal-hero-image: url('{{ $pageHeaderImageUrl }}'); background: var(--portal-hero-overlay), var(--portal-hero-image); background-position: center; background-size: cover; background-repeat: no-repeat" @endif>
        <div class="container"><h1>Explore Our<br><span>Gallery</span></h1>
            <p>Explore images of city development, smart initiatives and a more connected Iskandar Puteri.</p><a class="portal-hero-scroll" href="#page-content">Explore photo albums <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
        </div>
    </section>
    <section class="container gallery-content" aria-label="Photo albums" id="page-content">
        <form class="gallery-filters" hidden><label class="gallery-year"><i class="fa-regular fa-calendar-days" aria-hidden="true"></i><span class="visually-hidden">Album year</span><select id="gallery-year">
                    <option value="all">All Years</option>@foreach($years as $year)<option value="{!! $year !!}">{!! $year !!}</option>@endforeach<option value="undated">Undated albums</option>
                </select></label><label class="gallery-search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><span class="visually-hidden">Search albums</span><input id="gallery-search" type="search" placeholder="Search photos (event, location, keyword)"></label><button type="submit" class="gallery-primary">Search</button></form>
        @if($featuredAlbum)
            <section class="gallery-featured" aria-label="Featured gallery album">
                <a class="gallery-album gallery-featured-card" id="album-{{ $featuredAlbum['id'] }}" @if(count($featuredAlbum['photos'])) href="{{ $featuredAlbum['photos'][0][0] }}" @else aria-disabled="true" @endif data-album="0" aria-label="Open {{ htmlspecialchars($featuredAlbum['title']) }} album, {{ count($featuredAlbum['photos']) }} images">
                    <div class="gallery-featured-image"><img src="{{ $featuredAlbum['cover'] }}" alt="" fetchpriority="high"></div>
                    <span class="gallery-album-count"><i class="fa-regular fa-images" aria-hidden="true"></i> {{ count($featuredAlbum['photos']) }} photos</span>
                    <div class="gallery-featured-copy"><span class="gallery-featured-label">Featured album</span><time datetime="{{ $featuredAlbum['date'] }}">{{ \Carbon\Carbon::parse($featuredAlbum['date'])->format('j M Y') }}</time><h2>{{ $featuredAlbum['title'] }}</h2><span class="gallery-featured-link">View album <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span></div>
                </a>
            </section>
        @endif
        <div class="gallery-grid">
            @foreach($albums as $index => $album)
                @if($index === 0) @continue @endif
                <a class="gallery-album" id="album-{{ $album['id'] }}" @if(count($album['photos'])) href="{{ $album['photos'][0][0] }}" @else aria-disabled="true" @endif data-album="{!! $index !!}" aria-label="Open {!! htmlspecialchars($album['title']) !!} album, {!! count($album['photos']) !!} images"><img src="{{ $album['cover'] }}" alt="" loading="lazy">
                    <div><span>{{ \Carbon\Carbon::parse($album['date'])->format('j M Y') }}</span>
                        <h2>{!! htmlspecialchars($album['title']) !!}</h2>
                        @if(empty($album['photos']))<p class="gallery-album-description">Photos coming soon.</p>@endif
                    </div><span class="gallery-album-count"><i class="fa-regular fa-images" aria-hidden="true"></i> {!! count($album['photos']) !!}</span>
                </a>
            @endforeach
        </div>
        <div class="gallery-empty" @if(count($albums)) hidden @endif>
            <h2>{{ empty($albums) ? 'No albums published yet' : 'No matching albums' }}</h2>
            <p>{{ empty($albums) ? 'New photo albums will appear here when they are added.' : 'Try another keyword or year.' }}</p><button type="button" id="gallery-reset" class="gallery-primary">Show all albums</button>
        </div>
        <div class="gallery-bottom">
            <p id="gallery-results" role="status" aria-live="polite">{!! count($albums) !!} albums</p><button type="button" id="gallery-more" class="gallery-primary" hidden>Load more <i class="fa-solid fa-plus" aria-hidden="true"></i></button>
        </div>
    </section>
</main>
<dialog class="gallery-viewer" aria-labelledby="gallery-album-title">
    <div class="gallery-viewer-top">
        <div><span>Photo album</span>
            <h2 id="gallery-album-title"></h2>
        </div>
        <div class="gallery-viewer-actions"><a id="gallery-download" href="#" download aria-label="Download current photo" title="Download photo"><i class="fa-solid fa-download" aria-hidden="true"></i></a><button type="button" id="gallery-fullscreen" aria-label="Enter fullscreen"><i class="fa-solid fa-expand" aria-hidden="true"></i></button><button type="button" id="gallery-close" aria-label="Close album"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button></div>
    </div>
    <div class="gallery-photo-stage"><button type="button" id="gallery-prev" aria-label="Previous photo"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button><img id="gallery-photo" alt=""><button type="button" id="gallery-next" aria-label="Next photo"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button><span id="gallery-photo-error" hidden>This photo could not be loaded. You can continue to the next image.</span></div>
    <div class="gallery-photo-info">
        <div>
            <p id="gallery-photo-caption"></p><span id="gallery-event-date"></span><span id="gallery-location"></span>
        </div>
        <p id="gallery-photo-count" role="status" aria-live="polite"></p>
    </div>
    <div class="gallery-thumbnails" role="group" aria-label="Choose photo"></div>
    <p class="visually-hidden" id="gallery-viewer-status" role="status" aria-live="polite"></p>
</dialog>
<script type="application/json" id="gallery-data">
    {!! json_encode($albums, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
<script src="{{ asset('js/gallery.js?v=' . (filemtime(public_path('js/gallery.js')))) }}" defer></script>

@endsection
