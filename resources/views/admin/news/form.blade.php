@extends('layouts.admin')
@section('title', $news->exists ? 'Edit News' : 'Add News')
@section('content')
<div class="admin-editor-grid">
    <section class="admin-card admin-editor">
        <h2>{{ $news->exists ? 'Edit News Article' : 'Create News Article' }}</h2>
        <p class="admin-intro">{{ $news->exists ? 'Update the details of this news item on the public portal.' : 'Fill in the details below to publish a news item on the public portal.' }}</p>
        @if($errors->any())<div class="admin-notice is-error" role="alert" tabindex="-1" data-error-summary><x-admin.icon name="alert" /><div>Please fix {{ $errors->count() }} {{ Str::plural('error', $errors->count()) }} before saving this article.<ul>@foreach($errors->messages() as $field=>$messages)<li><a href="#{{ $field }}">{{ $messages[0] }}</a></li>@endforeach</ul></div></div>@endif
        <form action="{{ $news->exists ? route('admin.news.update', $news) : route('admin.news.store') }}" method="POST" enctype="multipart/form-data" data-news-form novalidate>
            @csrf
            @if($news->exists) @method('PUT') @endif
            <div class="admin-field">
                <div class="admin-label-row"><label for="title">News Title <span class="admin-required">*</span></label><span id="title-counter" class="admin-muted">{{ mb_strlen(old('title', $news->title ?? '')) }} / 120</span></div>
                <input id="title" name="title" type="text" maxlength="120" required value="{{ old('title', $news->title) }}" placeholder="Enter the news headline" @class(['is-invalid'=>$errors->has('title')]) aria-describedby="title-counter @error('title') title-error @enderror" @error('title') aria-invalid="true" @enderror>
                @error('title')<p class="admin-field-error" id="title-error"><x-admin.icon name="alert" />{{ $message }}</p>@enderror
            </div>
            <div class="admin-field">
                <div class="admin-label-row"><label for="source">Source</label><span class="admin-muted">Optional</span></div>
                <input id="source" name="source" type="text" maxlength="100" list="news-source-options" value="{{ old('source', $news->source) }}" placeholder="e.g. Berita Harian, The Star" @class(['is-invalid'=>$errors->has('source')]) aria-describedby="source-help @error('source') source-error @enderror" @error('source') aria-invalid="true" @enderror>
                <datalist id="news-source-options"><option value="Berita Harian"><option value="The Star"><option value="Bernama"><option value="New Straits Times"><option value="Harian Metro"><option value="MBIP"></datalist>
                @error('source')<p class="admin-field-error" id="source-error"><x-admin.icon name="alert" />{{ $message }}</p>@enderror
                <p class="admin-help" id="source-help">Enter the publisher or organisation. This appears as a small source badge on the public news card.</p>
            </div>
            <div class="admin-field">
                <label for="news_date">Date Published<span class="admin-required">*</span></label>
                <input id="news_date" name="news_date" type="date" required value="{{ old('news_date', $news->news_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" @class(['is-invalid'=>$errors->has('news_date'), 'is-valid'=>!$errors->has('news_date')]) aria-describedby="date-help @error('news_date') news_date-error @enderror" @error('news_date') aria-invalid="true" @enderror>
                @error('news_date')<p class="admin-field-error" id="news_date-error"><x-admin.icon name="alert" />{{ $message }}</p>@enderror
                <p class="admin-help" id="date-help">This date is shown on the public news card.</p>
            </div>
            <div class="admin-field">
                <label for="image">Cover Image @if(!$news->exists)<span class="admin-required">*</span>@else<span class="admin-muted"> — upload to replace</span>@endif</label>
                <div class="admin-upload-grid">
                    <div @class(['admin-drop-zone', 'is-invalid'=>$errors->has('image')]) data-drop-zone>
                        <x-admin.icon name="upload" /><strong>Drag &amp; drop your image here</strong><span>or <button type="button" class="admin-text-button" data-browse>browse files</button></span><small>JPG, PNG or WebP · max 10 MB</small>
                        <input class="admin-visually-hidden" type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" @required(!$news->exists) aria-describedby="image-help @error('image') image-error @enderror" @error('image') aria-invalid="true" @enderror>
                    </div>
                    <div class="admin-image-preview" data-image-preview data-current-src="{{ $news->exists ? $news->image_url : '' }}" data-current-name="{{ $news->exists ? basename($news->image) : '' }}" @if(!$news->exists) hidden @endif>
                        <img @if($news->exists) src="{{ $news->image_url }}" @endif alt="News image preview" data-image>
                        <div class="admin-image-meta"><div><strong data-file-name>{{ $news->exists ? basename($news->image) : '' }}</strong><small data-file-info>{{ $news->exists ? 'Current image · kept unless replaced' : '' }}</small></div><button class="admin-icon-button is-danger" type="button" data-remove-image aria-label="Remove selected image" hidden><x-admin.icon name="trash" /></button></div>
                    </div>
                </div>
                @error('image')<p class="admin-field-error" id="image-error"><x-admin.icon name="alert" />{{ $message }}</p>@enderror
                <p class="admin-field-error" data-file-error role="alert" hidden></p>
                <p class="admin-help" id="image-help" data-file-status role="status">{{ $errors->any() ? 'Please reselect any new image after a failed submission. Your other input has been preserved.' : ($news->exists ? 'Your current image will remain until you save a replacement.' : 'Choose a landscape image. A preview will appear here before saving.') }}</p>
            </div>
            <div class="admin-field">
                <div class="admin-label-row"><label for="url">External URL</label><span class="admin-muted">Optional</span></div>
                <input id="url" name="url" type="url" maxlength="255" value="{{ old('url', $news->url) }}" placeholder="https://www.example.com/news" @class(['is-invalid'=>$errors->has('url')]) aria-describedby="url-help @error('url') url-error @enderror" @error('url') aria-invalid="true" @enderror>
                @error('url')<p class="admin-field-error" id="url-error"><x-admin.icon name="alert" />{{ $message }}</p>@enderror
                <p class="admin-help" id="url-help"><x-admin.icon name="link" />Readers are taken to this link when they open the news item.</p>
            </div>
            <div class="admin-form-actions"><button class="admin-button" type="submit"><x-admin.icon name="check" />{{ $news->exists ? 'Save Changes' : 'Save News' }}</button><button class="admin-button is-soft" type="button" data-preview-news><x-admin.icon name="eye" />Preview</button><a class="admin-cancel" href="{{ route('admin.news.index') }}">Cancel</a></div>
        </form>
    </section>
    <aside class="admin-info-stack" aria-label="Publishing guidance">
        <section class="admin-card admin-info-card"><h2><span class="admin-info-icon"><x-admin.icon name="check" /></span>Publishing Tips</h2><ul class="admin-tips"><li><x-admin.icon name="check" />Use a short, clear headline that summarises the news.</li><li><x-admin.icon name="check" />Set the date to when the news was announced.</li><li><x-admin.icon name="check" />Use Preview to check how it looks before saving.</li><li><x-admin.icon name="check" />Saving publishes your news immediately on the public portal.</li></ul></section>
        <section class="admin-card admin-info-card"><h2><span class="admin-info-icon is-blue"><x-admin.icon name="image" /></span>Recommended Image Size</h2><strong class="admin-image-size">1200 × 630 px</strong><p>Landscape, 16:9 or similar. JPG, PNG or WebP, up to 10 MB. Keep key content away from the edges.</p></section>
        <section class="admin-card admin-info-card"><h2><span class="admin-info-icon"><x-admin.icon name="link" /></span>URL Note</h2><p>Paste the full link, including <strong>https://</strong>. Use a page that is publicly accessible so readers can open it without signing in.</p></section>
    </aside>
</div>
@endsection
@push('dialogs')
<dialog class="admin-dialog admin-preview-dialog" id="news-preview" aria-labelledby="preview-heading"><div class="admin-dialog-heading"><h2 id="preview-heading">News Preview</h2><button type="button" class="admin-icon-button" data-close-dialog aria-label="Close preview"><x-admin.icon name="close" /></button></div><p class="admin-help">Unsaved preview of your news card.</p><article class="admin-preview-card"><img alt="Selected news image" data-preview-image hidden><div><time data-preview-date></time><span class="admin-source-badge" data-preview-source hidden></span><h3 data-preview-title></h3><a class="admin-button is-soft" data-preview-link target="_blank" rel="noopener noreferrer" hidden>Open external URL <x-admin.icon name="external" /></a></div></article></dialog>
@endpush
