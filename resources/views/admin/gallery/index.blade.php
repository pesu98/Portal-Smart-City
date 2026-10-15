@extends('layouts.admin')
@section('title', 'Gallery Albums')
@include('admin.gallery.assets')
@section('header-actions')<a class="admin-button" href="{{ route('admin.gallery.create') }}"><x-admin.icon name="plus" />Create New Album</a>@endsection
@section('content')
@include('admin.gallery.errors')
<form class="admin-card gallery-admin-filters" method="GET" action="{{ route('admin.gallery.index') }}" data-gallery-filters>
    <div class="admin-field"><label for="album-search">Search album</label><div class="admin-search"><x-admin.icon name="search" /><input id="album-search" name="search" maxlength="100" value="{{ $filters['search'] ?? '' }}" placeholder="Search album"></div></div>
    <div class="admin-field"><label for="album-year">Year</label><select id="album-year" name="year"><option value="">All Years</option>@foreach($years as $year)<option value="{{ $year }}" @selected(($filters['year'] ?? '')==$year)>{{ $year }}</option>@endforeach</select></div>
    <div class="admin-field"><label for="album-sort">Sort by</label><select id="album-sort" name="sort"><option value="date" @selected($sort==='date')>Date</option><option value="sort_order" @selected($sort==='sort_order')>Sort order</option></select></div>
    <div class="admin-field"><label for="album-direction">Order</label><select id="album-direction" name="direction"><option value="asc" @selected($direction==='asc')>Oldest / Lowest first</option><option value="desc" @selected($direction==='desc')>Latest / Highest first</option></select></div>
    <button class="admin-button is-soft" type="submit">Search</button><a class="admin-cancel" href="{{ route('admin.gallery.index') }}">Reset</a>
</form>
<div class="gallery-admin-list-meta"><span>Showing {{ $albums->firstItem() ?? 0 }}?{{ $albums->lastItem() ?? 0 }} of {{ $albums->total() }} albums</span><span>? Albums appear on the public portal by sort order</span></div>
<div class="gallery-admin-albums">
@forelse($albums as $album)
<article class="admin-card gallery-admin-album">
    <div class="gallery-admin-cover"><img src="{{ $album->cover_url }}" alt="" loading="lazy"><span class="gallery-admin-image-count"><x-admin.icon name="image" />{{ $album->images_count }} images</span></div>
    <div class="gallery-admin-album-copy"><h2>{{ $album->title }}</h2><p>{{ $album->short_description ?: 'No description added.' }}</p>
        <div class="gallery-admin-meta"><time datetime="{{ $album->album_date->toDateString() }}">{{ $album->album_date->format('j M Y') }}</time><span>{{ $album->images_count }} images</span><span>? Order {{ $album->sort_order }}</span></div>
        <div class="gallery-admin-actions">
            <a class="admin-button is-soft" href="{{ route('admin.gallery.edit', $album) }}"><x-admin.icon name="edit" />Edit Album</a>
            <a class="admin-button gallery-button-teal" href="{{ route('admin.gallery.images.index', $album) }}"><x-admin.icon name="image" />Manage Images</a>
            <a class="admin-button gallery-button-muted" href="{{ route('gallery') }}#album-{{ $album->id }}" target="_blank" rel="noopener"><x-admin.icon name="eye" />Preview</a>
            <button class="admin-button gallery-button-danger" type="button" data-gallery-delete="{{ route('admin.gallery.destroy', $album) }}" data-gallery-title="{{ $album->title }}"><x-admin.icon name="trash" />Delete</button>
        </div>
    </div>
</article>
@empty
<div class="admin-card admin-empty"><x-admin.icon name="image" /><h2>No albums found</h2><p>Create an album or try different filters.</p><a class="admin-button" href="{{ route('admin.gallery.create') }}">Create New Album</a></div>
@endforelse
</div>
@include('admin.gallery.pagination')
@endsection
@push('dialogs')
<dialog class="admin-dialog" id="gallery-delete-album" aria-labelledby="gallery-delete-heading"><div class="admin-dialog-heading"><h2 id="gallery-delete-heading">Delete album?</h2><button class="admin-icon-button" type="button" data-close-dialog aria-label="Close"><x-admin.icon name="close" /></button></div><p>This deletes <strong data-gallery-delete-title></strong> and all its images. This cannot be undone.</p><form method="POST" data-gallery-delete-form>@csrf @method('DELETE')<div class="admin-form-actions"><button class="admin-button gallery-button-danger" type="submit">Delete Album</button><button class="admin-button is-soft" type="button" data-close-dialog>Cancel</button></div></form></dialog>
@endpush
