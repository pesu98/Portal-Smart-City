<section class="section-pad rating-criteria-section rating-requirements" id="level-{{ $level }}-criteria" aria-labelledby="level-{{ $level }}-criteria-title" data-rating-requirements="{{ $level }}">
    <div class="container">
        <div class="rating-section-heading">
            <div class="section-heading">
                <span class="eyebrow">Assessment criteria · Reference guidance</span>
                <h2 id="level-{{ $level }}-criteria-title">What Level {{ $level }} requires</h2>
                <p lang="ms">{{ $requirements['name_ms'] }}</p>
            </div>
            <div class="rating-requirement-totals">
                <span><strong data-required-indicators="{{ $requirements['indicators'] }}">{{ $requirements['indicators'] }}</strong> required indicators</span>
                <span><strong>{{ array_sum(array_column($requirements['criteria'], 'weight')) }}%</strong> total weight</span>
            </div>
        </div>
        <aside class="rating-reference-note" id="level-{{ $level }}-evidence">
            <p>Expand each criterion for requirements and supporting evidence. English summaries of the Putrajaya reference are guidance, not confirmed MBIP assessment rules or results. Weights and indicator counts follow the supplied portal matrix.</p>
            <a href="{{ $requirements['source'] }}" target="_blank" rel="noopener noreferrer">Smart Putrajaya · Level {{ $level }} reference <span class="visually-hidden">(opens in a new tab)</span><span aria-hidden="true">↗</span></a>
            <small>Reference checked {{ config('rating_requirements.checked_on') }}</small>
            @foreach($requirements['notes'] as $note)<p class="rating-reference-discrepancy">{{ $note }}</p>@endforeach
        </aside>
        <div class="rating-criteria-grid">
            @foreach($requirements['criteria'] as $code => $requirement)
            <article class="rating-card rating-criterion rating-requirement" id="level-{{ $level }}-criterion-{{ $code }}" data-criterion="{{ $code }}" data-weight="{{ $requirement['weight'] }}">
                <div class="rating-criterion-title">
                    <span class="rating-code">{{ $code }}</span>
                    <div class="rating-requirement-name"><h3 lang="ms">{{ $requirement['name'] }}</h3><span>{{ $requirement['english'] }}</span></div>
                    <div class="rating-weight"><strong>{{ $requirement['weight'] }}%</strong><small>Weightage</small></div>
                </div>
                <p class="rating-requirement-description">{{ $requirement['description'] }}</p>
                @if($requirement['weight'] === 0)<p class="rating-note">Unweighted in the supplied matrix; applicability requires confirmation.</p>@endif
                <details class="rating-requirement-details">
                    <summary>Requirements &amp; evidence <span class="visually-hidden">for Level {{ $level }}, {{ $code }}</span></summary>
                    <div class="rating-requirement-body">
                        @if(!empty($requirement['components']))
                        <h4>Assessment components</h4>
                        <ul>@foreach($requirement['components'] as $component)<li>{{ $component }}</li>@endforeach</ul>
                        @endif
                        @if($requirement['plan_components'] ?? false)
                        <h4>Ten core plan topics</h4>
                        <ol>@foreach(config('rating_requirements.plan_components') as $component)<li>{{ $component }}</li>@endforeach</ol>
                        @endif
                        <h4>Supporting evidence</h4>
                        <ul>@foreach(($requirement['indicator_evidence'] ?? false) ? config('rating_requirements.indicator_evidence') : $requirement['evidence'] as $evidence)<li>{{ $evidence }}</li>@endforeach</ul>
                        @foreach($requirement['notes'] ?? [] as $note)<p class="rating-note">{{ $note }}</p>@endforeach
                        @if(isset($requirement['source']))<a class="rating-requirement-source" href="{{ $requirement['source'] }}" target="_blank" rel="noopener noreferrer">Read {{ $code }} evidence reference <span class="visually-hidden">(opens in a new tab)</span><span aria-hidden="true">↗</span></a>@endif
                        <p class="rating-note">MBIP submission, validation and criterion score: not confirmed by this reference.</p>
                    </div>
                </details>
                @if($level > 2 && $code === 'K4' && isset($workbookAssessment))
                <div class="rating-requirement-records"><strong>MBIP {{ $workbookAssessment['year'] }} measurements</strong><p>{{ $workbookAssessment['measuredCount'] }} of {{ $workbookAssessment['required'] }} indicator measurements {{ $workbookAssessment['preview'] ? 'available for review' : 'published' }}. Availability does not establish compliance.</p><a href="#level-{{ $level }}-indicators">View measurements <span aria-hidden="true">↓</span></a></div>
                @endif
            </article>
            @endforeach
        </div>
    </div>
</section>
