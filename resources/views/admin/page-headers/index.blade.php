@extends('layouts.admin')
@section('title', 'Manage Headers')
@section('header-description', 'Choose the background image used by each public portal page header.')
@push('styles')<link rel="stylesheet" href="{{ asset('css/admin-page-headers.css?v='.filemtime(public_path('css/admin-page-headers.css'))) }}">@endpush
@section('content')
<section class="admin-card page-headers-intro">
    <span class="admin-info-icon is-blue"><x-admin.icon name="image" /></span>
    <div><h2>Public page headers</h2><p>Upload a JPG, PNG or WebP image up to 10 MB. Each selection controls only that page. Leave a page unchanged to keep its current header background.</p></div>
</section>

@foreach($pageGroups as $groupLabel => $pages)
<section class="page-header-group" aria-labelledby="page-header-group-{{ \Illuminate\Support\Str::slug($groupLabel) }}">
    <div class="page-header-group-heading"><h2 id="page-header-group-{{ \Illuminate\Support\Str::slug($groupLabel) }}">{{ $groupLabel }}</h2><span>{{ count($pages) }} {{ count($pages) === 1 ? 'page' : 'pages' }}</span></div>
    <div class="page-headers-grid">
    @foreach($pages as $pageKey => $page)
        @php
            $managedImagePath = $settings->get($pageKey)?->header_image_path;
            $fallbackHeaderUrl = $page['fallback_header_image_url'] ?? null;
            $fallbackHeaderKey = $page['fallback_header_key'] ?? null;
            if (! $fallbackHeaderUrl && $fallbackHeaderKey) {
                $fallbackImagePath = $settings->get($fallbackHeaderKey)?->header_image_path;
                $fallbackHeaderUrl = $fallbackImagePath
                    ? \Illuminate\Support\Facades\Storage::disk('public')->url($fallbackImagePath)
                    : null;
            }
            $headerUrl = $managedImagePath
                ? \Illuminate\Support\Facades\Storage::disk('public')->url($managedImagePath)
                : $fallbackHeaderUrl;
            $hasManagedHeader = filled($managedImagePath);
        @endphp
        <section class="admin-card page-header-card" id="header-{{ $pageKey }}" aria-labelledby="page-header-{{ $pageKey }}-title">
            <div class="page-header-card-heading">
                <span class="admin-info-icon"><x-admin.icon name="image" /></span>
                <div><h3 id="page-header-{{ $pageKey }}-title">{{ $page['label'] }}</h3><p>{{ $page['description'] ?? 'Header background' }}</p></div>
            </div>
            @if($headerUrl)
                <img class="page-header-preview" src="{{ $headerUrl }}" alt="Current {{ $page['label'] }} header background">
                <p class="page-header-source-note">{{ $hasManagedHeader ? 'Custom header image saved' : ($page['fallback_header_label'] ?? 'Using the page default background') }}</p>
            @else
                <div class="page-header-preview page-header-preview-empty"><x-admin.icon name="image" /><span>Using the page default background</span></div>
            @endif
            <form class="page-header-card-form" method="POST" action="{{ route('admin.page-settings.header-image.update', ['page' => $pageKey]) }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="return_to_manager" value="1">
                <label class="admin-page-header-file" for="header-image-{{ $pageKey }}"><span>Choose a new background image</span><input id="header-image-{{ $pageKey }}" type="file" name="header_image" accept="image/jpeg,image/png,image/webp"></label>
                @error('header_image')<p class="admin-field-error">{{ $message }}</p>@enderror
                <div class="page-header-card-actions">
                    @if($hasManagedHeader)<label class="page-header-remove"><input type="checkbox" name="remove_header_image" value="1"><span>{{ $page['reset_label'] ?? 'Use default background' }}</span></label>@endif
                    <button class="admin-button is-soft" type="submit">Save image</button>
                </div>
            </form>
        </section>
    @endforeach
    </div>
</section>
@endforeach
@endsection
