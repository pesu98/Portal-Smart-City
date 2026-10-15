<nav class="gallery-flow-steps" aria-label="Album steps">
    @if($currentStep === 2)
        <a href="{{ route('admin.gallery.edit', $galleryRouteParameters) }}"><span>1</span>Album Details &amp; Cover</a>
    @else
        <span class="is-current" aria-current="step"><span>1</span>Album Details &amp; Cover</span>
    @endif
    <span class="gallery-flow-arrow" aria-hidden="true">&rarr;</span>
    <span @class(['is-current' => $currentStep === 2]) @if($currentStep === 2) aria-current="step" @endif><span>2</span>Manage Images</span>
</nav>
