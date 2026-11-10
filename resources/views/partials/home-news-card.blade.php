<article @class(['card', 'news-card', 'h-100', 'news-featured-card' => $featured])>
    <div class="news-image-frame">
        @if($featured)<span class="news-featured-badge"><i class="fa-solid fa-thumbtack" aria-hidden="true"></i> Featured</span>@endif
        <img class="news-image" src="{{ $story->image_url }}" alt="" loading="lazy" decoding="async" draggable="false">
        <p class="news-date"><i class="fa-regular fa-calendar" aria-hidden="true"></i> <time datetime="{{ $story->news_date->toDateString() }}">{{ $story->news_date->format('j M Y') }}</time></p>
    </div>
    <div class="news-content">
        <h3 class="news-title">
            <a class="home-news-link" href="{{ $story->article_url }}">{{ $story->title }}</a>
        </h3>
        @if($story->is_external)<small class="news-source">Source: {{ $story->source_name }} &nearr;</small>@endif
        <div class="news-bottom"><x-news-domain-tag :domain="$story->domain" /><i class="fa-solid fa-arrow-right news-open-arrow" aria-hidden="true"></i></div>
    </div>
</article>
