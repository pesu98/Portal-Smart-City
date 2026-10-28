@extends('layouts.portal')
@php
    $pageTitle = 'Level '.$level.' – '.$rating['title'].' | Smart Iskandar Puteri';
    $activePage = 'ratings';
    $pageStyles = ['css/domain-themes.css', 'css/ratings.css'];
@endphp
@section('content')
<main class="ratings-page">
    <section class="rating-hero rating-grid-bg" aria-labelledby="rating-title">
        <div class="container">
            @include('partials.breadcrumb', ['items' => [['Ratings', route('ratings.index')], ['Level '.$level, null]], 'includeHome' => true])
            <div class="rating-hero-layout">
                <div>
                    <div class="rating-hero-label"><span class="rating-level-mark" aria-hidden="true">{{ $level }}</span><span class="eyebrow">Level {{ $level }}</span><span class="rating-badge {{ $level === 1 ? 'is-achieved' : 'is-neutral' }}">{{ $rating['status'] }}</span></div>
                    <h1 id="rating-title">@if($level === 1)Smart City<br><span>Early Adopter</span>@else{{ $rating['title'] }}@endif</h1>
                    <p class="rating-introduction">{{ $rating['description'] }}</p>
                    @if($assessment)
                    <nav class="rating-page-links" aria-label="On this page"><small>On this page</small><div>@foreach(['level-progression' => 'Level', 'criteria' => 'Criteria', 'evidence' => 'Evidence', 'indicators' => 'Indicators', 'progress' => 'Progress'] as $anchor => $label)<a href="#{{ $anchor }}"><span>{{ $loop->iteration }}</span>{{ $label }}</a>@endforeach</div></nav>
                    @endif
                </div>
                @if($summary)
                <aside class="rating-card rating-hero-summary" aria-label="{{ $rating['sample'] ? 'Sample assessment' : 'Assessment' }} overview">
                    @if($rating['sample'])<span class="rating-badge is-pending">Sample data</span>@endif
                    <div class="rating-hero-metrics">
                        @include('partials.ratings.ring', ['value' => $summary['progress'], 'label' => 'Overall completion'])
                        <dl><div><dt>Required indicators</dt><dd>{{ $summary['indicators_total'] }}</dd></div><div><dt>Achieved indicators</dt><dd>{{ $summary['indicators_achieved'] }}</dd></div><div><dt>Overall completion</dt><dd>{{ $summary['progress'] }}%</dd></div></dl>
                    </div>
                    @if($rating['sample'])<p class="rating-note">Illustrative assessment figures. The published level status is separate from this sample progress breakdown.</p>@endif
                </aside>
                @endif
            </div>
        </div>
    </section>
    <div class="container">@include('partials.ratings.progression')</div>
    @if($assessment)
    <section class="section-pad rating-criteria-section" id="criteria" aria-labelledby="criteria-title">
        <div class="container">
            <div class="section-heading"><span class="eyebrow">Assessment criteria</span><h2 id="criteria-title">What Level {{ $level }} requires</h2><p>{{ $summary['criteria_total'] }} criteria connect planning, coordination and delivery. Each includes a weight, a target and supporting evidence.</p></div>
            <div class="rating-criteria-grid">@foreach($assessment['criteria'] as $criterion)@include('partials.ratings.criterion')@endforeach</div>
            <div class="rating-evidence-summary" id="evidence"><div><strong>Evidence requirements</strong><p>{{ $summary['evidence_submitted'] }} of {{ $summary['evidence_total'] }} items submitted{{ $rating['sample'] ? ' in this sample' : '' }}; {{ $summary['evidence_total'] - $summary['evidence_submitted'] }} pending. The checklist appears within each criterion above.</p></div>@if($rating['sample'])<span class="rating-badge is-pending">Sample data</span>@endif</div>
            @if($rating['sample'])<p class="rating-note">Criteria, weights, targets and evidence checklists follow the design reference and await confirmation against the programme guidelines. Evidence files are not published here.</p>@endif
        </div>
    </section>
    <section class="section-pad rating-grid-bg" id="indicators" aria-labelledby="indicators-title">
        <div class="container">
            <div class="rating-section-heading"><div class="section-heading"><span class="eyebrow">K4 · Required indicators</span><h2 id="indicators-title">Indicators for Level {{ $level }}</h2><p>{{ $summary['indicators_achieved'] }} of {{ $summary['indicators_total'] }} required indicators achieved{{ $rating['sample'] ? ' in the sample assessment' : '' }}.</p></div><div class="rating-statuses"><span class="rating-badge is-achieved">Achieved · {{ $summary['indicators_achieved'] }}</span><span class="rating-badge is-progress">In Progress · {{ $summary['indicators_in_progress'] }}</span><span class="rating-badge is-pending">Pending · {{ $summary['indicators_pending'] }}</span></div></div>
            <ul class="rating-indicators">
                @foreach($assessment['indicators'] as $indicator)
                <li class="domain-{{ $indicator['domain'] }}"><span class="rating-indicator-id">{{ $indicator['id'] }}</span><span class="rating-indicator-name {{ $indicator['title'] ? '' : 'is-placeholder' }}">{{ $indicator['title'] ?? 'Indicator name to be confirmed' }}</span><span class="rating-badge {{ $indicator['status'] === 'Achieved' ? 'is-achieved' : ($indicator['status'] === 'In Progress' ? 'is-progress' : 'is-pending') }}">{{ $indicator['status'] }}</span></li>
                @endforeach
            </ul>
            <div class="rating-legend" aria-label="Domain accent colours"><strong>Domain colour</strong>@foreach(['governance', 'economy', 'living', 'people', 'mobility', 'environment', 'infrastructure'] as $domain)<span class="domain-{{ $domain }}"><i aria-hidden="true"></i>{{ ucfirst($domain) }}</span>@endforeach</div>
            @if($rating['sample'])<p class="rating-note">Sample indicator names, domain assignments and statuses. IND-04–IND-12 remain unnamed until the required list is confirmed.</p>@endif
        </div>
    </section>
    <section class="section-pad" id="progress" aria-labelledby="progress-title">
        <div class="container">
            <div class="section-heading"><span class="eyebrow">Overall progress@if($rating['sample']) &middot; Sample data@endif</span><h2 id="progress-title">Level {{ $level }} at a glance</h2></div>
            <div class="rating-progress-grid">
                <article class="rating-card rating-progress-card rating-progress-ring">@include('partials.ratings.ring', ['value' => $summary['progress'], 'label' => 'Completion'])<h3>{{ $rating['sample'] ? 'Sample assessment completion' : 'Assessment completion' }}</h3><p>Weighted across {{ implode(', ', array_column($assessment['criteria'], 'id')) }}</p></article>
                @foreach([
                    [$summary['criteria_completed'], $summary['criteria_total'], 'Criteria completed', ($summary['criteria_total'] - $summary['criteria_completed']).' criteria in progress'],
                    [$summary['evidence_submitted'], $summary['evidence_total'], 'Required evidence submitted', ($summary['evidence_total'] - $summary['evidence_submitted']).' evidence item pending'],
                    [$summary['indicators_achieved'], $summary['indicators_total'], 'Indicators achieved', $summary['indicators_in_progress'].' in progress, '.$summary['indicators_pending'].' pending'],
                ] as [$completed, $total, $label, $detail])
                <article class="rating-card rating-progress-card"><div class="rating-total"><strong>{{ $completed }}</strong><span>of {{ $total }}</span></div><h3>{{ $label }}</h3><progress class="rating-progress" max="{{ $total }}" value="{{ $completed }}" aria-label="{{ $label }}{{ $rating['sample'] ? ' (sample)' : '' }}">{{ $completed }} of {{ $total }}</progress><p>{{ $detail }}</p></article>
                @endforeach
            </div>
            @if(isset($levels[$level + 1]))
            <div class="rating-next"><div><span class="eyebrow">Continue the journey</span><h2>Next: Level {{ $level + 1 }} – {{ $levels[$level + 1]['title'] }}</h2><p>Explore the next rating level. Detailed requirements are forthcoming.</p></div><a class="solid-button" href="{{ route('ratings.show', ['level' => $level + 1]) }}">View Level {{ $level + 1 }} <span aria-hidden="true">→</span></a></div>
            @endif
        </div>
    </section>
    @else
    <section class="container section-pad"><div class="rating-card rating-coming-soon"><span class="eyebrow">Level {{ $level }}</span><h2>Assessment details forthcoming</h2><p>This level will use the same criteria, evidence and indicator layout once its assessment data is confirmed.</p><a class="solid-button" href="{{ route('ratings.show', ['level' => 1]) }}">View Level 1 <span aria-hidden="true">→</span></a><a class="outline-button" href="{{ route('domains') }}">Explore domains</a></div></section>
    @endif
</main>
@endsection
