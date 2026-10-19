@extends('layouts.admin')
@section('title', 'Dashboard')
@section('header-description', 'Welcome back. Here is the latest from your News and Gallery content.')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-dashboard.css?v='.filemtime(public_path('css/admin-dashboard.css'))) }}">
@endpush
@section('content')
<div class="admin-dashboard">
    <section class="dashboard-summary" aria-label="Content summary">
        <a class="admin-card dashboard-stat" href="{{ route('admin.news.index') }}"><span class="dashboard-icon"><x-admin.icon name="news" /></span><div><strong>{{ number_format($totalNews) }}</strong><span>Total News</span></div></a>
        <a class="admin-card dashboard-stat" href="{{ route('admin.news.index') }}"><span class="dashboard-icon"><x-admin.icon name="check" /></span><div><strong>{{ number_format($publishedNews) }}</strong><span>Published News</span></div></a>
        <a class="admin-card dashboard-stat" href="{{ route('admin.gallery.index') }}"><span class="dashboard-icon"><x-admin.icon name="image" /></span><div><strong>{{ number_format($totalGalleryImages) }}</strong><span>Total Gallery Images</span></div></a>
    </section>
    <p class="dashboard-publication-note">All saved news articles are published on the public portal.</p>

    <section class="dashboard-actions" aria-labelledby="quick-actions-title">
        <h2 id="quick-actions-title">Quick Actions</h2>
        <div class="dashboard-action-grid">
            <a class="admin-card dashboard-action is-primary" href="{{ route('admin.news.create') }}"><span class="dashboard-icon"><x-admin.icon name="plus" /></span><div><strong>Add News</strong><span>Write a new article</span></div></a>
            <a class="admin-card dashboard-action" href="{{ route('admin.news.index') }}"><span class="dashboard-icon"><x-admin.icon name="news" /></span><div><strong>Manage News</strong><span>Edit or remove articles</span></div></a>
            <a class="admin-card dashboard-action" href="{{ route('admin.gallery.index', ['upload' => 1]) }}"><span class="dashboard-icon"><x-admin.icon name="upload" /></span><div><strong>Upload Gallery Image</strong><span>Choose an album to add photos</span></div></a>
            <a class="admin-card dashboard-action" href="{{ route('admin.gallery.index') }}"><span class="dashboard-icon"><x-admin.icon name="image" /></span><div><strong>Manage Gallery</strong><span>Organise albums and images</span></div></a>
        </div>
    </section>

    <div class="dashboard-recent-grid">
        <section class="admin-card dashboard-panel" aria-labelledby="recent-news-title">
            <div class="dashboard-panel-heading"><h2 id="recent-news-title">Recent News</h2><a href="{{ route('admin.news.index') }}">View all <span aria-hidden="true">&rarr;</span><span class="admin-visually-hidden"> news</span></a></div>
            <ul class="dashboard-news-list">
                @forelse($recentNews as $item)
                    <li class="dashboard-news-item">
                        <img src="{{ $item->image_url }}" alt="" loading="lazy">
                        <div class="dashboard-news-copy"><a href="{{ route('admin.news.edit', $item) }}">{{ $item->title }}</a><time datetime="{{ $item->news_date->toDateString() }}">{{ $item->news_date->format('j M Y') }}</time></div>
                        <span class="dashboard-status">Published</span>
                        <a class="admin-icon-button" href="{{ route('admin.news.edit', $item) }}" aria-label="Edit {{ $item->title }}"><x-admin.icon name="edit" /></a>
                    </li>
                @empty
                    <li class="dashboard-empty"><span class="dashboard-icon"><x-admin.icon name="news" /></span><h3>No news articles yet</h3><p>Add your first article to share an update on the public portal.</p><a class="admin-button is-soft" href="{{ route('admin.news.create') }}">Add News</a></li>
                @endforelse
            </ul>
        </section>
        <section class="admin-card dashboard-panel" aria-labelledby="recent-gallery-title">
            <div class="dashboard-panel-heading"><h2 id="recent-gallery-title">Recent Gallery</h2><a href="{{ route('admin.gallery.index') }}">View all <span aria-hidden="true">&rarr;</span><span class="admin-visually-hidden"> gallery albums</span></a></div>
            <div class="dashboard-gallery-grid">
                @forelse($recentImages as $image)
                    <a class="dashboard-gallery-item" href="{{ route('admin.gallery.images.index', $image->gallery_album_id) }}">
                        <img src="{{ $image->image_url }}" alt="{{ $image->caption ?: $image->album->title }}" loading="lazy">
                        <strong>{{ $image->caption ?: $image->album->title }}</strong>
                        @if($image->caption && $image->caption !== $image->album->title)<span>{{ $image->album->title }}</span>@endif
                        @if($image->created_at)<time datetime="{{ $image->created_at->toIso8601String() }}">Uploaded {{ $image->created_at->format('j M Y') }}</time>@endif
                    </a>
                @empty
                    <div class="dashboard-empty"><span class="dashboard-icon"><x-admin.icon name="image" /></span><h3>No gallery images yet</h3><p>Choose an album or create one to start uploading photos.</p><a class="admin-button is-soft" href="{{ route('admin.gallery.index', ['upload' => 1]) }}">Upload Gallery Image</a></div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
