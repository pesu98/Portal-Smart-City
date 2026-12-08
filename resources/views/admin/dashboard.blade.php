@extends('layouts.admin')
@section('title', 'Dashboard')
@section('header-description', 'Overview of portal content.')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-dashboard.css?v='.filemtime(public_path('css/admin-dashboard.css'))) }}">
@endpush
@push('scripts')
<script src="{{ asset('js/vendor/chart.umd.min.js?v='.filemtime(public_path('js/vendor/chart.umd.min.js'))) }}" defer></script>
<script src="{{ asset('js/admin-dashboard.js?v='.filemtime(public_path('js/admin-dashboard.js'))) }}" defer></script>
@endpush
@section('content')
<div class="admin-dashboard">
    <section class="dashboard-summary" aria-label="Content summary">
        <a class="admin-card dashboard-stat" href="{{ route('admin.news.index') }}"><span class="dashboard-icon"><x-admin.icon name="news" /></span><div><strong>{{ number_format($totalNews) }}</strong><span>Total News</span></div></a>
        <a class="admin-card dashboard-stat" href="{{ route('admin.news.index') }}"><span class="dashboard-icon"><x-admin.icon name="check" /></span><div><strong>{{ number_format($publishedNews) }}</strong><span>Published News</span></div></a>
        <a class="admin-card dashboard-stat" href="{{ route('admin.gallery.index') }}"><span class="dashboard-icon"><x-admin.icon name="image" /></span><div><strong>{{ number_format($totalGalleryAlbums) }}</strong><span>Gallery Albums</span></div></a>
        <a class="admin-card dashboard-stat" href="{{ route('admin.gallery.index') }}"><span class="dashboard-icon"><x-admin.icon name="image" /></span><div><strong>{{ number_format($totalGalleryImages) }}</strong><span>Gallery Images</span></div></a>
    </section>
    <p class="dashboard-publication-note">Saved news articles are visible on the public portal. Gallery album counts include drafts.</p>

    <section class="dashboard-insights" aria-labelledby="dashboard-insights-title">
        <div class="dashboard-section-heading"><div><p class="dashboard-section-kicker">CONTENT INSIGHTS</p><h2 id="dashboard-insights-title">Content at a glance</h2></div></div>
        <div class="dashboard-insights-grid">
            <article class="admin-card dashboard-panel dashboard-chart-panel" aria-labelledby="news-domain-title">
                <div class="dashboard-panel-heading"><div><h3 id="news-domain-title">News by Smart City Domain</h3><p>Articles grouped by their assigned domain.</p></div></div>
                <div class="dashboard-domain-chart-layout">
                    <div class="dashboard-donut-wrap">
                        <canvas id="news-domain-chart" role="img" aria-label="Donut chart of news articles by Smart City domain"></canvas>
                        <div class="dashboard-donut-center"><strong>{{ number_format($totalNews) }}</strong><span>Total news</span></div>
                    </div>
                    <ul class="dashboard-domain-legend">
                        @foreach($newsByDomain as $domain)
                            <li><span class="dashboard-legend-label"><i style="--legend-color: {{ $domain['color'] }}"></i>{{ $domain['label'] }}</span><strong>{{ number_format($domain['count']) }}</strong></li>
                        @endforeach
                    </ul>
                </div>
            </article>
            <article class="admin-card dashboard-panel dashboard-chart-panel" aria-labelledby="content-activity-title">
                <div class="dashboard-panel-heading"><div><h3 id="content-activity-title">Content Activity</h3><p>News published and gallery albums created in the last six months.</p></div></div>
                <div class="dashboard-activity-chart-wrap"><canvas id="content-activity-chart" role="img" aria-label="Grouped bar chart of monthly news and gallery albums for the last six months"></canvas></div>
                <div class="dashboard-chart-legend" aria-hidden="true"><span><i class="is-news"></i>News published</span><span><i class="is-album"></i>Gallery albums created</span></div>
            </article>
        </div>
    </section>

    <script type="application/json" id="dashboard-chart-data">@json(['domains' => $newsByDomain, 'activity' => $activity, 'totalNews' => $totalNews])</script>

    <section class="dashboard-recent" aria-labelledby="dashboard-recent-title">
        <div class="dashboard-section-heading"><div><p class="dashboard-section-kicker">RECENT CONTENT</p><h2 id="dashboard-recent-title">Latest updates</h2></div></div>
        <div class="dashboard-recent-grid">
            <section class="admin-card dashboard-panel" aria-labelledby="recent-news-title">
                <div class="dashboard-panel-heading"><h3 id="recent-news-title">Recent News</h3><a href="{{ route('admin.news.index') }}">View All <span aria-hidden="true">&rarr;</span><span class="admin-visually-hidden"> news</span></a></div>
                <ul class="dashboard-news-list">
                    @forelse($recentNews as $item)
                        <li class="dashboard-news-item">
                            <img src="{{ $item->image_url }}" alt="" loading="lazy">
                            <div class="dashboard-news-copy"><a href="{{ route('admin.news.edit', $item) }}">{{ $item->title }}</a><time datetime="{{ $item->news_date?->toDateString() }}">{{ $item->news_date?->format('j M Y') }}</time></div>
                            <span class="dashboard-status">Published</span>
                            <a class="admin-icon-button" href="{{ route('admin.news.edit', $item) }}" aria-label="Edit {{ $item->title }}" title="Edit"><x-admin.icon name="edit" /></a>
                        </li>
                    @empty
                        <li class="dashboard-empty"><span class="dashboard-icon"><x-admin.icon name="news" /></span><h3>No news articles yet</h3><p>Add your first article to share an update on the public portal.</p><a class="admin-button is-soft" href="{{ route('admin.news.create') }}">Add News</a></li>
                    @endforelse
                </ul>
            </section>
            <section class="admin-card dashboard-panel" aria-labelledby="recent-gallery-title">
                <div class="dashboard-panel-heading"><h3 id="recent-gallery-title">Recent Gallery</h3><a href="{{ route('admin.gallery.index') }}">View All <span aria-hidden="true">&rarr;</span><span class="admin-visually-hidden"> gallery albums</span></a></div>
                <div class="dashboard-gallery-grid">
                    @forelse($recentAlbums as $album)
                        <a class="dashboard-gallery-item" href="{{ route('admin.gallery.images.index', $album) }}">
                            @if($album->cover_image || $album->images->isNotEmpty())
                                <img src="{{ $album->cover_url }}" alt="" loading="lazy">
                            @else
                                <span class="dashboard-gallery-placeholder"><x-admin.icon name="image" /></span>
                            @endif
                            <strong>{{ $album->title }}</strong>
                            <span class="dashboard-album-meta"><span class="dashboard-album-status {{ $album->status === 'published' ? 'is-published' : 'is-draft' }}">{{ ucfirst($album->status) }}</span><span>{{ number_format($album->images_count) }} {{ \Illuminate\Support\Str::plural('image', $album->images_count) }}</span></span>
                            @if($album->created_at)<time datetime="{{ $album->created_at->toIso8601String() }}">Created {{ $album->created_at->format('j M Y') }}</time>@endif
                        </a>
                    @empty
                        <div class="dashboard-empty"><span class="dashboard-icon"><x-admin.icon name="image" /></span><h3>No gallery albums yet</h3><p>Create an album to start sharing photos on the public portal.</p><a class="admin-button is-soft" href="{{ route('admin.gallery.create') }}">Add Album</a></div>
                    @endforelse
                </div>
            </section>
        </div>
    </section>
</div>
@endsection
