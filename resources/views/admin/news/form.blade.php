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
                <label for="news_type">News Type <span class="admin-required">*</span></label>
                <select id="news_type" name="news_type" required aria-describedby="news-type-help">
                    <option value="internal" @selected(old('news_type', $news->news_type ?? 'internal') === 'internal')>Portal News</option>
                    <option value="external" @selected(old('news_type', $news->news_type) === 'external')>External News</option>
                </select>
                <p class="admin-help" id="news-type-help">Portal news opens a full article here. External news opens the original publisher's website.</p>
                @error('news_type')<p class="admin-field-error">{{ $message }}</p>@enderror
            </div>
            <div data-external-news-fields>
                <div class="admin-field">
                    <label for="source_name">Source / Publisher <span class="admin-required">*</span></label>
                    <input id="source_name" name="source_name" type="text" maxlength="100" value="{{ old('source_name', $news->source_name) }}" placeholder="e.g. Berita Harian or The Star" aria-describedby="source_name-error" @error('source_name') aria-invalid="true" @enderror>
                    @error('source_name')<p class="admin-field-error" id="source_name-error">{{ $message }}</p>@enderror
                </div>
                <div class="admin-field">
                    <label for="external_url">External URL <span class="admin-required">*</span></label>
                    <input id="external_url" name="external_url" type="url" maxlength="2048" value="{{ old('external_url', $news->external_url) }}" placeholder="https://..." aria-describedby="external-url-help @error('external_url') external_url-error @enderror" @error('external_url') aria-invalid="true" @enderror>
                    <p class="admin-help" id="external-url-help">Required for external news only. Link directly to the original article.</p>
                    @error('external_url')<p class="admin-field-error" id="external_url-error">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="admin-field">
                <div class="admin-label-row"><label for="title">News Title <span class="admin-required">*</span></label><span id="title-counter" class="admin-muted">{{ mb_strlen(old('title', $news->title ?? '')) }} / 120</span></div>
                <input id="title" name="title" type="text" maxlength="120" required value="{{ old('title', $news->title) }}" placeholder="Enter the news headline" @class(['is-invalid'=>$errors->has('title')]) aria-describedby="title-counter @error('title') title-error @enderror" @error('title') aria-invalid="true" @enderror>
                @error('title')<p class="admin-field-error" id="title-error"><x-admin.icon name="alert" />{{ $message }}</p>@enderror
            </div>
            <div class="admin-field">
                <label for="domain">Domain <span class="admin-required">*</span></label>
                <select id="domain" name="domain" required @class(['is-invalid'=>$errors->has('domain')]) aria-describedby="domain-help @error('domain') domain-error @enderror" @error('domain') aria-invalid="true" @enderror>
                    <option value="">Select a domain</option>
                    @foreach(\App\Models\News::DOMAINS as $key => $label)
                    <option value="{{ $key }}" @selected(old('domain', $news->domain) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('domain')<p class="admin-field-error" id="domain-error"><x-admin.icon name="alert" />{{ $message }}</p>@enderror
                <p class="admin-help" id="domain-help">This domain appears as a tag on the public news card.</p>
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
                <div class="admin-label-row"><label for="short_description">Short Description</label><span class="admin-muted">Optional</span></div>
                <textarea id="short_description" name="short_description" rows="3" maxlength="2000" placeholder="A short introduction for the news card" @class(['is-invalid'=>$errors->has('short_description')]) @error('short_description') aria-invalid="true" aria-describedby="short_description-error" @enderror>{{ old('short_description', $news->short_description) }}</textarea>
                @error('short_description')<p class="admin-field-error" id="short_description-error">{{ $message }}</p>@enderror
            </div>
            <div class="admin-field">
                <label for="content">Full News Content <span class="admin-required" data-content-required>*</span></label>
                <textarea id="content" name="content" rows="14" maxlength="200000" placeholder="Write the full news article here" @class(['is-invalid'=>$errors->has('content')]) aria-describedby="content-help @error('content') content-error @enderror" @error('content') aria-invalid="true" @enderror>{{ old('content', $news->content) }}</textarea>
                @error('content')<p class="admin-field-error" id="content-error">{{ $message }}</p>@enderror
                <p class="admin-help" id="content-help">Required for portal news; optional for external news. Use blank lines between paragraphs. For a section heading, start a new line with ## followed by the heading. HTML is not required.</p>
            </div>
            <div class="admin-form-actions"><button class="admin-button" type="submit"><x-admin.icon name="check" />{{ $news->exists ? 'Save Changes' : 'Save News' }}</button><button class="admin-button is-soft" type="submit" formaction="{{ route('admin.news.preview', $news->exists ? $news : []) }}" formtarget="_blank"><x-admin.icon name="eye" />Preview</button><a class="admin-cancel" href="{{ route('admin.news.index') }}">Cancel</a></div>
        </form>
    </section>
    <aside class="admin-info-stack" aria-label="Publishing guidance">
        <section class="admin-card admin-info-card"><h2><span class="admin-info-icon"><x-admin.icon name="check" /></span>Publishing Tips</h2><ul class="admin-tips"><li><x-admin.icon name="check" />Use a short, clear headline that summarises the news.</li><li><x-admin.icon name="check" />Set the date to when the news was announced.</li><li><x-admin.icon name="check" />Use Preview to check how it looks before saving.</li><li><x-admin.icon name="check" />Saving publishes your news immediately on the public portal.</li></ul></section>
        <section class="admin-card admin-info-card"><h2><span class="admin-info-icon is-blue"><x-admin.icon name="image" /></span>Recommended Image Size</h2><strong class="admin-image-size">1200 × 630 px</strong><p>Landscape, 16:9 or similar. JPG, PNG or WebP, up to 10 MB. Keep key content away from the edges.</p></section>
        <section class="admin-card admin-info-card"><h2><span class="admin-info-icon"><x-admin.icon name="link" /></span>Portal News</h2><p>Choose Portal News for your own article, or External News for coverage by another publisher. Preview checks your unsaved details without publishing them.</p></section>
    </aside>
</div>
@endsection
