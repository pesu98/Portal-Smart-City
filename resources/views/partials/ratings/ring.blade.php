<div class="rating-ring" role="img" aria-label="{{ $value }} percent {{ ($rating['sample'] ?? true) ? 'sample ' : '' }}assessment completion" style="--rating-progress:{{ $value }}%">
    <div><strong>{{ $value }}%</strong><small>{{ $label ?? 'Overall completion' }}</small></div>
</div>
