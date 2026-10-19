<article @class(['card', 'news-card', 'h-100', 'news-featured-card' => $featured])>
    <div class="news-image-frame">
        @if($featured)<span class="news-featured-badge"><i class="fa-solid fa-thumbtack" aria-hidden="true"></i> Featured</span>@endif
        <img class="news-image" src="{{ $story->image_url }}" alt="" loading="lazy" decoding="async" draggable="false">
        <p class="news-date"><i class="fa-regular fa-calendar" aria-hidden="true"></i> <time datetime="{{ $story->news_date->toDateString() }}">{{ $story->news_date->format('j M Y') }}</time></p>
    </div>
    <div class="news-content">
        <h3 class="news-title">
            @if($story->external_url)
                <a class="home-news-link" href="{{ $story->external_url }}" target="_blank" rel="noopener noreferrer">{{ $story->title }}<span class="visually-hidden"> (opens in a new tab)</span></a>
            @else
                {{ $story->title }}
            @endif
        </h3>
        <div class="news-bottom"><span>{{ $story->source }}</span>@if($story->external_url)<i class="fa-solid fa-arrow-right news-open-arrow" aria-hidden="true"></i>@endif</div>
    </div>
</article>
