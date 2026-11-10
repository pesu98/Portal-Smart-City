@extends('layouts.portal')
@php
$pageTitle = $news->title . ' | Smart Iskandar Puteri';
$activePage = 'news';
$pageStyles = ['css/domain-themes.css', 'css/news-tags.css', 'css/news.css', 'css/news-article.css'];
$isPreview = $isPreview ?? false;
$articleImage = $isPreview ? $previewImage : $news->image_url;
@endphp
@section('content')
<main class="news-page news-article-page">
    <article class="container news-article">
        <nav class="news-article-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>
            <span>Media</span><span aria-hidden="true">/</span>
            <a href="{{ route('news') }}">News</a><span aria-hidden="true">/</span>
            <span aria-current="page">{{ $news->title }}</span>
        </nav>
        @if($isPreview)<p class="news-article-preview" role="status">Unsaved preview. Changes shown here have not been saved.</p>@endif
        <header class="news-article-heading">
            <h1>{{ $news->title }}</h1>
            <div class="news-article-meta">
                <time datetime="{{ $news->news_date->toDateString() }}">{{ $news->news_date->format('j F Y') }}</time>
                @if($news->domain_label)<span aria-hidden="true">&bull;</span><x-news-domain-tag :domain="$news->domain" />@endif
                @if($news->content)<span aria-hidden="true">&bull;</span><span title="Estimated at 200 words per minute">{{ $news->reading_minutes }} min read</span>@endif
            </div>
            @if(!$isPreview)
            <div class="news-article-tools" data-article-tools data-url="{{ route('news.show', $news) }}" data-title="{{ $news->title }}" hidden>
                <button type="button" data-share hidden>Share <span aria-hidden="true">&nearr;</span></button>
                <button type="button" data-print>Print</button>
                <button type="button" data-copy>Copy link</button>
                <span class="news-share-status" role="status" aria-live="polite"></span>
                <label class="news-copy-fallback" hidden>Article link<input type="text" readonly value="{{ route('news.show', $news) }}"></label>
            </div>
            @endif
            @if($news->short_description)<p class="news-article-intro">{{ $news->short_description }}</p>@endif
        </header>
        @if($articleImage)<figure class="news-article-figure"><img class="news-article-image" src="{{ $articleImage }}" alt="{{ $news->title }}" fetchpriority="high"></figure>@endif
        <div class="news-article-body">
            @if($news->is_external)
                <p>Source: {{ $news->source_name }}</p>
                @if($news->has_external_link)<p><a class="news-button" href="{{ $news->external_url }}">Read original article &nearr;</a></p>
                @else<p>The original article link is currently unavailable.</p>@endif
            @else
            @forelse($news->content_blocks as $block)
                @if($block['type'] === 'heading')<h2>{{ $block['text'] }}</h2>
                @else<p class="news-article-paragraph">{{ $block['text'] }}</p>@endif
            @empty
                <p>The full article is not yet available on this portal.</p>
            @endforelse
            @endif
            <a class="news-article-back" href="{{ route('news') }}"><span aria-hidden="true">&larr;</span> Back to News</a>
        </div>
        @if(!$isPreview)
        @if($previousNews || $nextNews)
        <nav class="news-article-neighbours" aria-label="Article navigation">
            @if($previousNews)<a href="{{ $previousNews->article_url }}"><span>&larr; Previous Article</span><strong>{{ $previousNews->title }}</strong></a>@endif
            @if($nextNews)<a class="news-article-next" href="{{ $nextNews->article_url }}"><span>Next Article &rarr;</span><strong>{{ $nextNews->title }}</strong></a>@endif
        </nav>
        @endif
        @if($relatedNews->isNotEmpty())
        <section class="news-related" aria-labelledby="related-news-heading">
            <div class="news-related-heading"><h2 id="related-news-heading">Related News</h2><a href="{{ route('news') }}">View all news &rarr;</a></div>
            <div class="news-related-grid">
                @foreach($relatedNews as $related)
                <a class="news-related-card" href="{{ $related->article_url }}">
                    <img src="{{ $related->image_url }}" alt="" loading="lazy">
                    <div class="news-related-copy"><x-news-domain-tag :domain="$related->domain" /><time datetime="{{ $related->news_date->toDateString() }}">{{ $related->news_date->format('j M Y') }}</time><h3>{{ $related->title }}</h3>
                    @if($related->short_description)<p>{{ $related->short_description }}</p>@endif
                    @if($related->is_external)<small class="news-source">Source: {{ $related->source_name }}</small>@endif
                    <span class="news-related-more">{{ $related->is_external ? 'Read at Source' : 'Read More' }} &rarr;</span></div>
                </a>
                @endforeach
            </div>
        </section>
        @endif
        @endif
    </article>
</main>
<script src="{{ asset('js/news-article.js?v=' . filemtime(public_path('js/news-article.js'))) }}" defer></script>
@endsection
