@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-gallery.css?v='.filemtime(public_path('css/admin-gallery.css'))) }}">
@endpush
@push('scripts')
<script src="{{ asset('js/admin-gallery.js?v='.filemtime(public_path('js/admin-gallery.js'))) }}" defer></script>
@endpush
