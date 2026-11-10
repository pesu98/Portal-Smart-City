@extends('layouts.admin')
@section('title', ($addingAlbum ?? false) ? 'Add Gallery Album' : 'Manage Gallery Images')
@php($galleryRouteParameters = ['album' => $album, ...(($addingAlbum ?? false) ? ['flow' => 'add'] : [])])
@include('admin.gallery.assets')
@section('header-subtitle')<p class="gallery-album-label"><x-admin.icon name="image" />Album: {{ $album->title }}</p>@endsection
@section('header-actions')<a class="admin-button is-outline" href="{{ route('admin.gallery.edit', $galleryRouteParameters) }}">&larr; Back to Album Details</a>@endsection
@section('content')
@include('admin.gallery.errors')

<div class="gallery-unsaved" data-gallery-dirty role="status" hidden>Captions or image order changed. Click <strong>Save Order</strong> to keep your changes.</div>
<form action="{{ route('admin.gallery.images.store', $galleryRouteParameters) }}" method="POST" enctype="multipart/form-data" class="admin-card gallery-photo-step" data-gallery-upload-form data-gallery-limit="{{ $imageLimit }}" data-gallery-remaining="{{ $remainingSlots }}">
@csrf
@include('admin.gallery.steps', ['currentStep' => 2])
<div class="admin-drop-zone gallery-multi-drop" data-gallery-drop data-gallery-input="gallery-files"><span class="gallery-upload-icon"><x-admin.icon name="upload" /></span><h2>Drag &amp; drop images here</h2><p>JPG, PNG or WebP, up to 10 MB each. Maximum {{ $imageLimit }} photos per album (cover image separate). Up to 30 MB per batch.</p><button class="admin-button" type="button" data-gallery-browse="gallery-files" @disabled($remainingSlots === 0)><x-admin.icon name="plus" />Choose Images</button><input id="gallery-files" name="images[]" class="admin-visually-hidden" type="file" multiple required @disabled($remainingSlots === 0) aria-describedby="gallery-upload-capacity" accept="image/jpeg,image/png,image/webp" aria-label="Select images to upload"></div>
<p class="admin-help" id="gallery-upload-capacity" role="status">{{ $images->count() }} / {{ $imageLimit }} photos in this album. @if($remainingSlots > 0)You can add {{ $remainingSlots }} more {{ $remainingSlots === 1 ? 'photo' : 'photos' }}.@else Album limit reached. Delete existing photos to free a slot before uploading.@endif</p>
<p class="admin-field-error" data-gallery-upload-error role="alert" hidden></p>
<div class="gallery-pending-grid" data-gallery-pending aria-live="polite"></div>
<div class="gallery-upload-actions" data-gallery-upload-actions hidden><span data-gallery-upload-count></span><button class="admin-button" type="submit"><x-admin.icon name="upload" />Upload Images</button><button class="admin-button is-soft" type="button" data-gallery-upload-clear>Clear selection</button></div>
</form>
<div class="gallery-stats"><div class="admin-card"><span class="admin-info-icon"><x-admin.icon name="image" /></span><div><small>TOTAL IMAGES</small><strong>{{ $images->count() }}</strong></div></div><div class="admin-card"><span class="admin-info-icon"><x-admin.icon name="grid" /></span><div><small>ALBUM DATE</small><strong>{{ $album->album_date->format('j M Y') }}</strong></div></div><div class="admin-card"><span class="admin-info-icon"><x-admin.icon name="news" /></span><div><small>ALBUM TITLE</small><strong>{{ $album->title }}</strong></div></div></div>
<form action="{{ route('admin.gallery.images.update', $galleryRouteParameters) }}" method="POST" id="gallery-order-form" data-gallery-order-form>@csrf @method('PUT')
<div class="admin-card gallery-image-toolbar"><label class="gallery-check"><input type="checkbox" data-gallery-select-all @disabled($images->isEmpty())>Select all</label><span data-gallery-selection-count>0 selected</span><div><button class="admin-button" type="submit" @disabled($images->isEmpty())><x-admin.icon name="check" />Save Order</button><button class="admin-button is-soft" type="button" data-gallery-browse="gallery-files" @disabled($remainingSlots === 0)><x-admin.icon name="plus" />Upload More Images</button><button class="admin-button gallery-button-danger" type="button" data-gallery-delete-selected disabled><x-admin.icon name="trash" />Delete Selected</button></div></div>
<p class="admin-help">Drag an image using its handle, focus the handle and press the Up/Down arrow keys, or type a sort order number. Lower numbers appear first. Save Order also saves captions.</p>
<div class="gallery-managed-grid" data-gallery-managed>
@foreach($images as $index=>$image)
<article class="admin-card gallery-managed-image" data-image-id="{{ $image->id }}">
    <div class="gallery-managed-photo"><img src="{{ $image->image_url }}" alt="{{ $image->caption ?: 'Album photo' }}" loading="lazy"><input type="checkbox" value="{{ $image->id }}" data-gallery-select aria-label="Select image {{ $loop->iteration }}"><button class="gallery-drag-handle" type="button" draggable="true" aria-label="Drag image {{ $loop->iteration }} to reorder" title="Drag to reorder; use Up/Down arrow keys when focused"><x-admin.icon name="grip" /></button></div>
    <div class="gallery-managed-fields"><input type="hidden" name="images[{{ $index }}][id]" value="{{ $image->id }}">
        <div><label for="caption-{{ $image->id }}">Caption</label><input id="caption-{{ $image->id }}" name="images[{{ $index }}][caption]" value="{{ old('images.'.$index.'.caption', $image->caption) }}" maxlength="1000" placeholder="Add a caption" @error('images.'.$index.'.caption') aria-invalid="true" @enderror></div>
        <div><label for="order-{{ $image->id }}">Order</label><input id="order-{{ $image->id }}" name="images[{{ $index }}][sort_order]" type="number" required min="0" max="2147483647" value="{{ old('images.'.$index.'.sort_order', $image->sort_order) }}" data-gallery-order @error('images.'.$index.'.sort_order') aria-invalid="true" @enderror></div>
        <div class="gallery-image-card-actions"><button class="gallery-card-icon" type="button" data-gallery-edit-caption aria-label="Edit caption for image {{ $loop->iteration }}" title="Edit caption"><x-admin.icon name="edit" /></button><button class="gallery-card-icon" type="button" data-gallery-preview-image aria-label="Preview image {{ $loop->iteration }}" title="Preview image"><x-admin.icon name="eye" /></button><button class="admin-button gallery-button-danger" type="button" data-gallery-delete-image="{{ $image->id }}"><x-admin.icon name="trash" /><span>Delete</span></button></div>
    </div>
</article>
@endforeach
</div>
@if($images->isEmpty())<div class="admin-card admin-empty"><x-admin.icon name="image" /><h2>No images yet</h2><p>Choose images above to start this album.</p></div>@endif
</form>
<div class="gallery-flow-actions"><a class="admin-button is-outline" href="{{ route('admin.gallery.edit', $galleryRouteParameters) }}">&larr; Back to Album Details</a><div class="gallery-publish-actions"><span class="gallery-status {{ $album->status }}">{{ ucfirst($album->status) }}</span><button class="admin-button is-outline" type="submit" form="gallery-order-form" name="status" value="draft" formaction="{{ route('admin.gallery.images.update', [...$galleryRouteParameters, 'finish' => 1]) }}">Save as Draft</button><button class="admin-button" type="submit" form="gallery-order-form" name="status" value="published" formaction="{{ route('admin.gallery.images.update', [...$galleryRouteParameters, 'finish' => 1]) }}">Publish Album</button></div></div>
@endsection
@push('dialogs')
<dialog class="admin-dialog gallery-image-preview-dialog" id="gallery-image-preview" aria-labelledby="gallery-image-preview-heading"><div class="admin-dialog-heading"><h2 id="gallery-image-preview-heading">Image Preview</h2><button class="admin-icon-button" type="button" data-close-dialog aria-label="Close image preview"><x-admin.icon name="close" /></button></div><img data-gallery-preview-photo alt=""><p data-gallery-preview-caption></p></dialog>
<dialog class="admin-dialog" id="gallery-delete-images" aria-labelledby="gallery-delete-images-heading"><div class="admin-dialog-heading"><h2 id="gallery-delete-images-heading">Delete images?</h2><button class="admin-icon-button" type="button" data-close-dialog aria-label="Close"><x-admin.icon name="close" /></button></div><p data-gallery-delete-message></p><form action="{{ route('admin.gallery.images.destroy', $galleryRouteParameters) }}" method="POST">@csrf @method('DELETE')<div data-gallery-delete-ids></div><div class="admin-form-actions"><button class="admin-button gallery-button-danger" type="submit">Delete Images</button><button class="admin-button is-soft" type="button" data-close-dialog>Cancel</button></div></form></dialog>
@endpush
