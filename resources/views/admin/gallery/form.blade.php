@extends('layouts.admin')
@section('title', $album->exists ? 'Edit Gallery Album' : 'Create Gallery Album')
@include('admin.gallery.assets')
@section('content')
@include('admin.gallery.errors')
<div class="admin-editor-grid gallery-admin-editor">
<form class="admin-card gallery-album-form" action="{{ $album->exists ? route('admin.gallery.update', $album) : route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" data-gallery-album-form>
@csrf @if($album->exists) @method('PUT') @endif
<section class="gallery-form-section">
    <div class="gallery-section-heading"><span>1</span><div><h2>Album Details</h2><p>Basic information shown on the public gallery page.</p></div></div>
    <div class="admin-field"><div class="admin-label-row"><label for="title">Album Title <span class="admin-required">*</span></label><span class="admin-muted" data-counter-for="title">0 / 80</span></div>
        <input id="title" name="title" required maxlength="80" value="{{ old('title', $album->title) }}" placeholder="e.g. ParkMax@MBIP Launch Event" @error('title') class="is-invalid" aria-invalid="true" aria-describedby="title-error" @enderror>
        @error('title')<p class="admin-field-error" id="title-error">{{ $message }}</p>@enderror
        <p class="admin-help">Use a clear, descriptive name that visitors will recognise.</p>
    </div>
    <div class="admin-field"><div class="admin-label-row"><label for="short_description">Short Description</label><span class="admin-muted" data-counter-for="short_description">0 / 160</span></div>
        <textarea id="short_description" name="short_description" maxlength="160" rows="4" placeholder="Briefly describe what this album shows" @error('short_description') class="is-invalid" aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('short_description', $album->short_description) }}</textarea>
        @error('short_description')<p class="admin-field-error" id="description-error">{{ $message }}</p>@enderror
        <p class="admin-help">One or two sentences. This appears under the album title on the album card.</p>
    </div>
    <div class="admin-field gallery-short-field"><label for="album_date">Album Date <span class="admin-required">*</span></label><input id="album_date" name="album_date" type="date" required value="{{ old('album_date', $album->album_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" @error('album_date') class="is-invalid" aria-invalid="true" aria-describedby="date-error" @enderror>@error('album_date')<p class="admin-field-error" id="date-error">{{ $message }}</p>@enderror<p class="admin-help">The date of the event or activity shown in the album.</p></div>
</section>
<section class="gallery-form-section">
    <div class="gallery-section-heading"><span>2</span><div><h2>Cover Image</h2><p>The main picture used to represent this album.</p></div></div>
    <div class="admin-upload-grid">
        <div class="admin-drop-zone" data-gallery-drop data-gallery-input="cover_image"><x-admin.icon name="upload" /><strong>Drag &amp; drop cover image here</strong><span>or <button class="admin-text-button" type="button" data-gallery-browse="cover_image">browse files</button></span><small>JPG, PNG or WebP ? max 10 MB</small><input id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp" class="admin-visually-hidden" aria-label="Cover image" @error('cover_image') aria-invalid="true" aria-describedby="cover-error" @enderror></div>
        <div class="gallery-cover-preview"><span class="admin-muted">COVER PREVIEW</span><img data-gallery-cover src="{{ $album->cover_url }}" data-original="{{ $album->cover_url }}" alt="Album cover preview"><p data-gallery-cover-name>{{ $album->cover_image ? basename($album->cover_image) : 'No cover selected' }}</p><button class="admin-button is-soft" type="button" data-gallery-cover-reset hidden>Remove selected image</button></div>
    </div>
    @error('cover_image')<p class="admin-field-error" id="cover-error">{{ $message }}</p>@enderror
    <p class="admin-field-error" data-gallery-upload-error role="alert" hidden></p>
    @if($album->cover_image)<label class="gallery-check"><input type="checkbox" name="remove_cover" value="1" @checked(old('remove_cover'))>Remove current cover when saving</label>@endif
    <p class="admin-help">Optional. Without a cover, the first album photo is used. Add the rest of your photos under Manage Images.</p>
</section>
<section class="gallery-form-section">
    <div class="gallery-section-heading"><span>3</span><div><h2>Display Settings</h2><p>Control where this album appears on the public portal.</p></div></div>
    <div class="admin-field gallery-short-field"><label for="sort_order">Sort Order <span class="admin-required">*</span></label><input id="sort_order" name="sort_order" type="number" min="0" max="2147483647" required value="{{ old('sort_order', $album->sort_order ?? 0) }}" @error('sort_order') class="is-invalid" aria-invalid="true" aria-describedby="order-error" @enderror>@error('sort_order')<p class="admin-field-error" id="order-error">{{ $message }}</p>@enderror<p class="admin-help">Lower numbers appear first. Albums with the same number appear newest first by date.</p></div>
</section>
<div class="admin-form-actions gallery-form-footer"><button class="admin-button" name="next" value="albums" type="submit"><x-admin.icon name="check" />Save Album</button><button class="admin-button is-outline" name="next" value="images" type="submit"><x-admin.icon name="image" />Save &amp; Manage Images</button><a class="admin-cancel" href="{{ route('admin.gallery.index') }}">Cancel</a></div>
</form>
<aside class="admin-info-stack"><section class="admin-card admin-info-card"><h2><span class="admin-info-icon"><x-admin.icon name="alert" /></span>Album Guidelines</h2><div class="gallery-guideline"><h3>Cover image size</h3><p>Use <strong>1200 ? 800 px</strong> (3:2 landscape). JPG, PNG or WebP, up to 10 MB. Keep key subjects near the centre.</p></div><div class="gallery-guideline"><h3>Short description tip</h3><p>Write one or two plain sentences that say what, where and when. Avoid long paragraphs.</p></div><div class="gallery-guideline"><h3>How sorting works</h3><p>Albums are listed by sort order, lowest first. Albums with the same number are shown newest first by date.</p></div></section></aside>
</div>
@endsection
