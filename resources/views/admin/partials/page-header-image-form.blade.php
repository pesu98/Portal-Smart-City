@once
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/admin-page-settings.css?v='.filemtime(public_path('css/admin-page-settings.css'))) }}">
    @endpush
@endonce

<section class="admin-card admin-page-header-settings" aria-labelledby="page-header-settings-title">
    <div class="admin-page-header-settings-copy">
        <span class="admin-page-header-settings-icon"><x-admin.icon name="image" /></span>
        <div>
            <h2 id="page-header-settings-title">{{ $pageLabel }} page header image</h2>
            <p>Choose the background image shown in the public {{ $pageLabel }} page header. JPG, PNG or WebP, up to 10 MB.</p>
        </div>
    </div>
    <form class="admin-page-header-settings-form" method="POST" action="{{ route('admin.page-settings.header-image.update', ['page' => $pageKey]) }}" enctype="multipart/form-data">
        @csrf
        <label class="admin-page-header-file">
            <span>Header image</span>
            <input type="file" name="header_image" accept="image/jpeg,image/png,image/webp">
        </label>
        @error('header_image')<p class="admin-field-error">{{ $message }}</p>@enderror
        @if($headerImageUrl)
            <div class="admin-page-header-current">
                <img src="{{ $headerImageUrl }}" alt="Current {{ $pageLabel }} header image">
                <label><input type="checkbox" name="remove_header_image" value="1"> Remove image and use the default</label>
            </div>
        @endif
        <button class="admin-button is-soft" type="submit">Save Header Image</button>
    </form>
</section>
