    <section class="rating-hero rating-grid-bg" aria-labelledby="level-{{ $level }}-rating-title">
        <div class="container">
            <div class="rating-hero-layout">
                <div>
                    <div class="rating-hero-label"><span class="rating-level-mark" aria-hidden="true">{{ $level }}</span><span class="eyebrow">Level {{ $level }}</span>@if($level === 2)<span class="rating-badge is-target">Target 2026</span>@endif<span class="rating-badge {{ $level === 1 ? 'is-achieved' : 'is-neutral' }}">{{ $rating['status'] }}</span></div>
                    <h2 id="level-{{ $level }}-rating-title">@if($level === 1)Smart City<br><span>Early Adopter</span>@else{{ $rating['title'] }}@endif</h2>
                    <p class="rating-introduction">{{ $rating['description'] }}</p>
                    @if($assessment)
                    <nav class="rating-page-links" aria-label="On this page"><small>On this page</small><div>@foreach(['level-progression' => 'Level', 'criteria' => 'Criteria', 'evidence' => 'Evidence', 'indicators' => 'Indicators', 'progress' => 'Progress'] as $anchor => $label)<a href="{{ $anchor === 'level-progression' ? '#level-progression' : '#level-'.$level.'-'.$anchor }}"><span>{{ $loop->iteration }}</span>{{ $label }}</a>@endforeach</div></nav>
                    @endif
                </div>
                @if($summary)
                <aside class="rating-card rating-hero-summary" id="level-{{ $level }}-progress" aria-labelledby="level-{{ $level }}-progress-title">
                    <div class="rating-summary-heading">
                        <h3 id="level-{{ $level }}-progress-title">Level {{ $level }} at a glance</h3>
                        @if($rating['sample'])<span class="rating-badge is-pending">Sample data</span>@endif
                    </div>
                    <div class="rating-hero-metrics">
                        <div class="rating-summary-completion">
                            @include('partials.ratings.ring', ['value' => $summary['progress'], 'label' => 'Overall completion'])
                            <p class="rating-note">Weighted across {{ implode(', ', array_column($assessment['criteria'], 'id')) }}</p>
                        </div>
                        <dl>
                            <div><dt>Criteria completed</dt><dd>{{ $summary['criteria_completed'] }}<span> / {{ $summary['criteria_total'] }}</span></dd></div>
                            <div><dt>Required evidence submitted</dt><dd>{{ $summary['evidence_submitted'] }}<span> / {{ $summary['evidence_total'] }}</span></dd></div>
                            <div><dt>Indicators achieved</dt><dd>{{ $summary['indicators_achieved'] }}<span> / {{ $summary['indicators_total'] }}</span></dd></div>
                        </dl>
                    </div>
                    @if($rating['sample'])<p class="rating-note">Illustrative assessment figures. The published level status is separate from this sample progress breakdown.</p>@endif
                </aside>
                @endif
            </div>
        </div>
    </section>
    @if($assessment)
    <section class="section-pad rating-criteria-section" id="level-{{ $level }}-criteria" aria-labelledby="level-{{ $level }}-criteria-title">
        <div class="container">
            <div class="section-heading"><span class="eyebrow">Assessment criteria</span><h2 id="level-{{ $level }}-criteria-title">What Level {{ $level }} requires</h2><p>{{ $summary['criteria_total'] }} criteria connect planning, coordination and delivery. Each includes a weight, a target and supporting evidence.</p></div>
            <div class="rating-criteria-grid">@foreach($assessment['criteria'] as $criterion)@include('partials.ratings.criterion')@endforeach</div>
            <div class="rating-evidence-summary" id="level-{{ $level }}-evidence"><div><strong>Evidence requirements</strong><p>{{ $summary['evidence_submitted'] }} of {{ $summary['evidence_total'] }} items submitted{{ $rating['sample'] ? ' in this sample' : '' }}; {{ $summary['evidence_total'] - $summary['evidence_submitted'] }} pending. The checklist appears within each criterion above.</p></div>@if($rating['sample'])<span class="rating-badge is-pending">Sample data</span>@endif</div>
            @if($rating['sample'])<p class="rating-note">Criteria, weights, targets and evidence checklists follow the design reference and await confirmation against the programme guidelines. Evidence files are not published here.</p>@endif
        </div>
    </section>
    <section class="section-pad rating-grid-bg" id="level-{{ $level }}-indicators" aria-labelledby="level-{{ $level }}-indicators-title">
        <div class="container">
            <div class="rating-section-heading"><div class="section-heading"><span class="eyebrow">K4 · Required indicators</span><h2 id="level-{{ $level }}-indicators-title">Indicators for Level {{ $level }}</h2><p>{{ $summary['indicators_achieved'] }} of {{ $summary['indicators_total'] }} required indicators achieved{{ $rating['sample'] ? ' in the sample assessment' : '' }}.</p></div><div class="rating-statuses"><span class="rating-badge is-achieved">Achieved · {{ $summary['indicators_achieved'] }}</span><span class="rating-badge is-progress">In Progress · {{ $summary['indicators_in_progress'] }}</span><span class="rating-badge is-pending">Pending · {{ $summary['indicators_pending'] }}</span></div></div>
            <ul class="rating-indicators">
                @foreach($assessment['indicators'] as $indicator)
                <li class="domain-{{ $indicator['domain'] }}"><span class="rating-indicator-id">{{ $indicator['id'] }}</span><span class="rating-indicator-name {{ $indicator['title'] ? '' : 'is-placeholder' }}">{{ $indicator['title'] ?? 'Indicator name to be confirmed' }}</span><span class="rating-badge {{ $indicator['status'] === 'Achieved' ? 'is-achieved' : ($indicator['status'] === 'In Progress' ? 'is-progress' : 'is-pending') }}">{{ $indicator['status'] }}</span></li>
                @endforeach
            </ul>
            <div class="rating-legend" aria-label="Domain accent colours"><strong>Domain colour</strong>@foreach(['governance', 'economy', 'living', 'people', 'mobility', 'environment', 'infrastructure'] as $domain)<span class="domain-{{ $domain }}"><i aria-hidden="true"></i>{{ ucfirst($domain) }}</span>@endforeach</div>
            @if($rating['sample'])<p class="rating-note">Sample indicator names, domain assignments and statuses. IND-04–IND-12 remain unnamed until the required list is confirmed.</p>@endif
        </div>
    </section>
    @else
    <section class="container section-pad"><div class="rating-card rating-coming-soon"><span class="eyebrow">Level {{ $level }}</span><h2>Assessment details forthcoming</h2><p>This level will use the same criteria, evidence and indicator layout once its assessment data is confirmed.</p><a class="solid-button" href="{{ route($ratingsRoute ?? 'ratings.index', ['level' => 1]) }}" data-rating-select="1">View Level 1 <span aria-hidden="true">→</span></a><a class="outline-button" href="{{ route('domains') }}">Explore domains</a></div></section>
    @endif
