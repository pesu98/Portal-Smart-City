<section class="rating-hero rating-grid-bg" aria-labelledby="level-{{ $level }}-rating-title" data-workbook-rating>
  <div class="container">
    @if($workbookAssessment['preview'])
      <aside class="rating-card" aria-label="Private workbook preview">
        <strong>Private workbook preview — unpublished assessment data</strong>
        <p>Level {{ $level }} · {{ $workbookAssessment['year'] }}. This review does not publish any records.</p>
        <a href="{{ route('admin.workbook.indicators', ['domain' => 'governance']) }}#indicators-title">Review indicators by domain →</a>
      </aside>
    @endif
    <div class="rating-hero-layout">
      <div>
        <div class="rating-hero-label"><span class="rating-level-mark" aria-hidden="true">{{ $level }}</span><span class="eyebrow">Level {{ $level }} · {{ $workbookAssessment['year'] }}</span></div>
        <h2 id="level-{{ $level }}-rating-title">{{ $level === 1 ? 'Smart City' : 'Bandar Pintar' }}<br><span>{{ $level === 1 ? 'Early Adopter' : 'Membangun' }}</span></h2>
        <p class="rating-introduction">{{ $rating['description'] }}</p>
        <p class="rating-note">@if($level === 1)This Level 1 assessment covers indicators 1–10. Level completion is portal-owner confirmed; measurement availability is shown separately.@elseLevel 2 displays indicators 11–35 only. Indicators 1–10 remain listed under Level 1. Level completion is portal-owner confirmed; measurement availability is shown separately.@endif</p>
        <nav class="rating-page-links" aria-label="On this page"><div>
          <a href="#level-{{ $level }}-criteria">Criteria &amp; evidence</a>
          <a href="#level-{{ $level }}-indicators">Indicators</a>
          <a href="#level-{{ $level }}-progress">Measurement summary</a>
        </div></nav>
      </div>
      <aside class="rating-card rating-hero-summary" id="level-{{ $level }}-progress" aria-labelledby="level-{{ $level }}-progress-title">
        <div class="rating-summary-heading"><h3 id="level-{{ $level }}-progress-title">Level {{ $level }} at a glance</h3></div>
        <div class="rating-hero-metrics">
          @if($level === 1)
            @php($measurementCoverage = $workbookAssessment['required'] > 0 ? round($workbookAssessment['measuredCount'] / $workbookAssessment['required'] * 100) : 0)
            <div class="rating-coverage-chart" role="img" aria-label="{{ $workbookAssessment['measuredCount'] }} of {{ $workbookAssessment['required'] }} required indicators have published measurements for {{ $workbookAssessment['year'] }}">
              <div class="rating-coverage-chart-heading"><span>Measurement availability</span><strong>{{ $workbookAssessment['year'] }}</strong></div>
              <div class="rating-coverage-bar" aria-hidden="true"><span style="width: {{ $measurementCoverage }}%"></span></div>
              <div class="rating-coverage-chart-labels"><span><i class="is-available"></i>Published measurements <strong>{{ $workbookAssessment['measuredCount'] }}</strong></span><span><i class="is-pending"></i>Not published <strong>{{ max(0, $workbookAssessment['required'] - $workbookAssessment['measuredCount']) }}</strong></span></div>
              <p class="rating-note">{{ $workbookAssessment['measuredCount'] }} of {{ $workbookAssessment['required'] }} required indicators have published measurements. Availability does not establish achievement.</p>
            </div>
          @else
            <dl>
              <div><dt>Required indicators</dt><dd>{{ $workbookAssessment['required'] }}</dd></div>
              <div><dt>{{ $workbookAssessment['preview'] ? 'Workbook records available for review' : 'Published measurements available' }}</dt><dd>{{ $workbookAssessment['measuredCount'] }}</dd></div>
              <div><dt>Evaluation year</dt><dd>{{ $workbookAssessment['year'] }}</dd></div>
              <div><dt>Indicators with measured values</dt><dd>{{ $workbookAssessment['measuredCount'] }} <span>of {{ $workbookAssessment['required'] }}</span></dd></div>
            </dl>
          @endif
        </div>
        @if($workbookAssessment['confirmedProgress'] !== null)
          <div class="rating-confirmed-progress" role="group" aria-label="Level {{ $level }} completion: {{ $workbookAssessment['confirmedProgress'] }} percent, {{ $rating['status'] }}">
            <div><span>Level completion</span><strong>{{ $workbookAssessment['confirmedProgress'] }}%</strong></div>
            <div class="rating-confirmed-progress-track" aria-hidden="true"><span style="width: {{ $workbookAssessment['confirmedProgress'] }}%"></span></div>
            <span class="rating-badge is-achieved">{{ $rating['status'] }}</span>
          </div>
        @endif
        <a class="outline-button" href="#level-{{ $level }}-indicators">View indicators <span aria-hidden="true">&darr;</span></a>
        @if($level !== 1)<p class="rating-note">Workbook measurements are shown separately from the portal-owner confirmed Level 2 achievement.</p>@endif
      </aside>
    </div>
  </div>
</section>
@if($workbookAssessment['preview'] && $workbookAssessment['review'] !== null)
  @include('partials.workbook.rating-review')
@endif
@include('partials.ratings.requirements')
<section class="section-pad rating-grid-bg" id="level-{{ $level }}-indicators" aria-labelledby="level-{{ $level }}-indicators-title">
  <div class="container">
    <div class="section-heading"><span class="eyebrow">Required indicators</span><h2 id="level-{{ $level }}-indicators-title">Indicators for Level {{ $level }}</h2><p>@if($level === 2)Showing {{ $workbookAssessment['records']->count() }} new indicators (11–35); indicators 1–10 remain under Level 1. {{ $workbookAssessment['required'] }} indicators are required in total.@else{{ $workbookAssessment['required'] }} required indicators · Evaluation year {{ $workbookAssessment['year'] }}.@endif No achievement status is inferred from the measurements.</p></div>
    <ul class="rating-indicator-links" aria-label="Indicator detail pages">
      @foreach($workbookAssessment['records'] as $record)
        <li class="domain-{{ $record->primary_domain }}" data-workbook-indicator="{{ $record->number }}">
          @php($detailAvailable = !$record->detail_withheld && ($workbookAssessment['preview'] || config('workbook.sources.indicator_details') === 'workbook'))
          @php($indicatorStatus = $workbookAssessment['indicatorStatuses'][$record->number] ?? 'unconfirmed')
          <a class="rating-indicator-link{{ $detailAvailable ? '' : ' is-unavailable' }}"
             @if($detailAvailable) href="{{ route($workbookAssessment['preview'] ? 'admin.workbook.indicator' : 'indicators.show', ['number' => $record->number, 'lang' => request('lang') === 'bm' ? 'bm' : 'en']) }}" @else aria-disabled="true" @endif>
            <span class="rating-indicator-code">IND-{{ str_pad($record->number, 2, '0', STR_PAD_LEFT) }}</span>
            <span class="rating-indicator-link-name">{{ request('lang') === 'bm' && $record->name_ms ? $record->name_ms : $record->name_en }}</span>
            @include('partials.ratings.indicator-status', ['status' => $indicatorStatus])
            <span class="visually-hidden">{{ $detailAvailable ? 'View indicator details' : 'Detail page not available' }}</span>
          </a>
        </li>
      @endforeach
    </ul>
    @if($workbookAssessment['records']->isNotEmpty())
      <div class="rating-status-legend" aria-label="{{ request('lang') === 'bm' ? 'Legenda status' : 'Status legend' }}">
        <strong>{{ request('lang') === 'bm' ? 'Legenda Status:' : 'Status legend:' }}</strong>
        @foreach(['achieved', 'development', 'implementation', 'ongoing', 'concept', 'planned'] as $legendStatus)
          <span class="rating-status-legend-item">@include('partials.ratings.indicator-status', ['status' => $legendStatus, 'showLabel' => true])</span>
        @endforeach
        @if($workbookAssessment['records']->contains(fn ($item) => !isset($workbookAssessment['indicatorStatuses'][$item->number])))
          <span class="rating-status-legend-item">@include('partials.ratings.indicator-status', ['status' => 'unconfirmed', 'showLabel' => true])</span>
        @endif
      </div>
      <p class="rating-note">{{ request('lang') === 'bm' ? 'Status pencapaian Level 1 disahkan oleh pemilik portal. Status ini berasingan daripada semakan dan penerbitan nilai pengukuran.' : 'Level 1 achievement statuses confirmed by the portal owner. These are separate from measurement verification and publication.' }}</p>
    @endif
    @if(!$workbookAssessment['preview'] && $workbookAssessment['records']->isNotEmpty() && $workbookAssessment['measuredCount'] < $workbookAssessment['required'])
      <p class="rating-note">{{ $workbookAssessment['required'] - $workbookAssessment['measuredCount'] }} required indicator measurement(s) are awaiting publication. Published values under verification remain available for reference and are not achievement scores.</p>
    @endif
    @if($workbookAssessment['records']->isEmpty())<div class="rating-card"><h3>No published measurements available</h3><p>Data pending review and publication.</p></div>@endif
  </div>
</section>
