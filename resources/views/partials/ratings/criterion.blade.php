@php($submitted = collect($criterion['evidence'])->where('submitted', true)->count())
<article class="rating-card rating-criterion" aria-labelledby="level-{{ $level }}-criterion-{{ $criterion['id'] }}">
    <div class="rating-criterion-title"><span class="rating-code">{{ $criterion['id'] }}</span><h3 id="level-{{ $level }}-criterion-{{ $criterion['id'] }}">{{ $criterion['title'] }}</h3><div class="rating-weight"><strong>{{ $criterion['weight'] }}%</strong><small>Weight</small></div></div>
    <div class="rating-between"><span class="rating-badge {{ $criterion['progress'] === 100 ? 'is-achieved' : 'is-progress' }}">{{ $criterion['progress'] === 100 ? 'Completed' : 'In Progress' }}</span><strong>{{ $criterion['progress'] }}%</strong></div>
    <p class="rating-target"><strong>Target</strong> {{ $criterion['target'] }}</p>
    <progress class="rating-progress" max="100" value="{{ $criterion['progress'] }}" aria-label="{{ $criterion['id'] }} {{ $rating['sample'] ? 'sample ' : '' }}completion">{{ $criterion['progress'] }}%</progress>
    @if($criterion['indicator_criterion'] ?? false)
    <div class="rating-mini-stats"><div><small>Required</small><strong>{{ $summary['indicators_total'] }}</strong></div><div><small>Validated</small><strong>{{ $summary['indicators_achieved'] }}</strong></div></div>
    @endif
    <h4 class="rating-evidence-label">Evidence requirements · {{ $submitted }} of {{ count($criterion['evidence']) }}</h4>
    <ul class="rating-evidence-list">
        @foreach($criterion['evidence'] as $evidence)
        <li><span class="rating-check {{ $evidence['submitted'] ? 'is-done' : '' }}" aria-hidden="true">{{ $evidence['submitted'] ? '✓' : '·' }}</span><span>{{ $evidence['title'] }}</span><span class="{{ $evidence['submitted'] ? 'visually-hidden' : 'rating-badge is-pending' }}">{{ $evidence['submitted'] ? 'Submitted' : 'Pending' }}</span></li>
        @endforeach
    </ul>
</article>
