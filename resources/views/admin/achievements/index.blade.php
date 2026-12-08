@extends('layouts.admin')
@section('title', 'Achievements & Awards')
@section('header-description', 'Manage achievements and awards shown on the public portal.')
@push('styles')<link rel="stylesheet" href="{{ asset('css/admin-achievements.css?v='.filemtime(public_path('css/admin-achievements.css'))) }}">@endpush
@section('content')
@include('admin.partials.page-header-image-form', ['pageKey' => 'achievements', 'pageLabel' => 'Achievements & Awards'])
<section class="admin-card admin-list achievement-admin-list">
    <div class="admin-list-heading">
        <div><h2>Achievements &amp; Awards</h2><p class="admin-intro">Records added here appear on the public Achievements &amp; Awards page. Add only verified award and milestone information.</p></div>
        <a class="admin-button" href="{{ route('admin.achievements.create') }}"><x-admin.icon name="plus" />Add Achievement</a>
    </div>
    <form class="admin-list-filters admin-portal-filters" method="GET" action="{{ route('admin.achievements.index') }}">
        <div class="admin-field"><label class="admin-visually-hidden" for="achievement-search">Search achievements</label><div class="admin-search"><x-admin.icon name="search" /><input type="search" id="achievement-search" name="search" value="{{ $search }}" maxlength="120" placeholder="Search by title"></div></div>
        <div class="admin-field"><label for="achievement-sort">Sort by year</label><select name="sort" id="achievement-sort"><option value="newest" @selected($sort === 'newest')>Newest first</option><option value="oldest" @selected($sort === 'oldest')>Oldest first</option></select></div>
        <button class="admin-button is-soft" type="submit">Search</button><a class="admin-cancel" href="{{ route('admin.achievements.index') }}">Reset</a>
    </form>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th scope="col">Achievement</th><th scope="col">Year</th><th scope="col">Category</th><th scope="col">Recognition level</th><th scope="col">Actions</th></tr></thead><tbody>
    @forelse($achievements as $achievement)
        <tr>
            <td><div class="admin-achievement-title"><div class="admin-achievement-thumb">@if($achievement->cover_image)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($achievement->cover_image) }}" alt="" loading="lazy">@else<x-admin.icon name="star" />@endif</div><div><a href="{{ route('admin.achievements.edit', $achievement) }}">{{ $achievement->title }}</a>@if($achievement->is_featured)<small class="achievement-featured-tag">Featured</small>@endif</div></div></td>
            <td class="admin-nowrap">{{ $achievement->achievement_year }}</td><td>{{ $achievement->category }}</td><td><span class="admin-domain-badge">{{ $achievement->recognition_level }}</span></td>
            <td><div class="admin-table-actions"><a class="admin-icon-button" href="{{ route('admin.achievements.edit', $achievement) }}" aria-label="Edit {{ $achievement->title }}" title="Edit"><x-admin.icon name="edit" /></a><a class="admin-icon-button" href="{{ route('achievements') }}#all-achievements" target="_blank" rel="noopener" aria-label="Preview public Achievements and Awards page" title="Preview"><x-admin.icon name="eye" /></a><button class="admin-icon-button is-danger" type="button" data-delete-action="{{ route('admin.achievements.destroy', $achievement) }}" data-delete-title="{{ $achievement->title }}" aria-label="Delete {{ $achievement->title }}" title="Delete"><x-admin.icon name="trash" /></button></div></td>
        </tr>
    @empty
        <tr><td colspan="5"><div class="admin-empty"><x-admin.icon name="star" /><h3>{{ $search ? 'No matching achievements' : 'No achievements added yet' }}</h3><p>{{ $search ? 'Try another title or reset your search.' : 'Add a verified achievement or award to publish it on the public portal.' }}</p><a class="admin-button" href="{{ route('admin.achievements.create') }}">Add Achievement</a></div></td></tr>
    @endforelse
    </tbody></table></div>
    <div class="admin-pagination"><span>Showing {{ $achievements->firstItem() ?? 0 }}–{{ $achievements->lastItem() ?? 0 }} of {{ $achievements->total() }} achievements</span><nav aria-label="Achievement list pagination">@if($achievements->onFirstPage())<span aria-disabled="true">Previous</span>@else<a href="{{ $achievements->previousPageUrl() }}">Previous</a>@endif<span>Page {{ $achievements->currentPage() }} of {{ $achievements->lastPage() }}</span>@if($achievements->hasMorePages())<a href="{{ $achievements->nextPageUrl() }}">Next</a>@else<span aria-disabled="true">Next</span>@endif</nav></div>
</section>
@endsection
@push('dialogs')
<dialog class="admin-dialog" id="delete-news" aria-labelledby="delete-heading"><div class="admin-dialog-heading"><h2 id="delete-heading">Delete achievement?</h2><button type="button" class="admin-icon-button" data-close-dialog aria-label="Close confirmation"><x-admin.icon name="close" /></button></div><p>“<strong data-delete-name></strong>” and its uploaded images will be removed from the portal. This cannot be undone.</p><form method="POST" data-delete-form>@csrf @method('DELETE')<div class="admin-form-actions"><button type="button" class="admin-button is-outline" data-close-dialog autofocus>Cancel</button><button class="admin-button is-danger" type="submit"><x-admin.icon name="trash" />Delete Achievement</button></div></form></dialog>
@endpush
