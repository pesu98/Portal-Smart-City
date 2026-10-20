<nav @class(['gallery-flow-steps', 'is-complete' => $currentStep === 2]) aria-label="Album steps">
    @if($currentStep === 2)
        <a class="is-done" href="{{ route('admin.gallery.edit', $galleryRouteParameters) }}"><span>1</span>Album details</a>
    @else
        <span class="is-current" aria-current="step"><span>1</span>Album details</span>
    @endif
    <span class="gallery-flow-progress" aria-hidden="true"><span></span></span>
    <span @class(['is-current' => $currentStep === 2]) @if($currentStep === 2) aria-current="step" @endif><span>2</span>Add photos</span>
</nav>
