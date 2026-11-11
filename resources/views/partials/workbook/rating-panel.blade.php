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
        <h2 id="level-{{ $level }}-rating-title">Smart City<br><span>Early Adopter</span></h2>
        <p class="rating-introduction">{{ $rating['description'] }}</p>
        <p class="rating-note">This Level 1 assessment covers indicators 1–10. The workbook provides measurements, not an assessment decision.</p>
        <nav class="rating-page-links" aria-label="On this page"><div>
          <a href="#level-{{ $level }}-criteria">Criteria &amp; evidence</a>
          <a href="#level-{{ $level }}-indicators">Indicators</a>
          <a href="#level-{{ $level }}-progress">Overall progress</a>
        </div></nav>
      </div>
      <aside class="rating-card rating-hero-summary" id="level-{{ $level }}-progress" aria-labelledby="level-{{ $level }}-progress-title">
        <div class="rating-summary-heading"><h3 id="level-{{ $level }}-progress-title">Level {{ $level }} at a glance</h3></div>
        <dl>
          <div><dt>Required indicators</dt><dd>{{ $workbookAssessment['required'] }}</dd></div>
          <div><dt>{{ $workbookAssessment['preview'] ? 'Workbook records available for review' : 'Published measurements available' }}</dt><dd>{{ $workbookAssessment['records']->count() }}</dd></div>
          <div><dt>Overall completion</dt><dd>Data pending</dd></div>
          <div><dt>Assessment decision</dt><dd>Data pending</dd></div>
        </dl>
        <p class="rating-note">Measurement percentages are not completion scores. Achievement statuses, targets and an overall assessment percentage are not supplied by this workbook.</p>
      </aside>
    </div>
  </div>
</section>
<section class="section-pad rating-criteria-section" id="level-{{ $level }}-criteria" aria-labelledby="level-{{ $level }}-criteria-title">
  <div class="container">
    <div class="section-heading"><span class="eyebrow">Assessment criteria</span><h2 id="level-{{ $level }}-criteria-title">What Level {{ $level }} requires</h2><p>Criterion headings are retained from the portal. Confirmed weights, targets and evidence results are pending.</p></div>
    <div class="rating-criteria-grid">
      @foreach(config('ratings.assessments.1.criteria') as $criterion)
        <article class="rating-card">
          <span class="rating-badge is-neutral">{{ $criterion['id'] }}</span>
          <h3>{{ $criterion['title'] }}</h3>
          <p>Data pending</p>
          <p class="rating-note">{{ $criterion['id'] === 'K4' ? 'Workbook measurements are listed below. They do not establish compliance or achievement without confirmed assessment targets and validation.' : 'This workbook does not contain the criterion evidence or completion result.' }}</p>
        </article>
      @endforeach
    </div>
    <div class="rating-evidence-summary" id="level-{{ $level }}-evidence"><div><strong>Evidence requirements</strong><p>Data pending. Supporting measurement tables are available within each indicator; these are not a confirmed K1–K3 evidence submission checklist.</p></div></div>
  </div>
</section>
<section class="section-pad rating-grid-bg" id="level-{{ $level }}-indicators" aria-labelledby="level-{{ $level }}-indicators-title">
  <div class="container">
    <div class="section-heading"><span class="eyebrow">Required indicators</span><h2 id="level-{{ $level }}-indicators-title">Indicators for Level {{ $level }}</h2><p>{{ $workbookAssessment['required'] }} required indicators · Evaluation year {{ $workbookAssessment['year'] }}. No achievement status is inferred from the measurements.</p></div>
    <ul class="rating-indicators">
      @foreach($workbookAssessment['records'] as $record)
        <li class="domain-{{ $record->primary_domain }}" data-workbook-indicator="{{ $record->number }}">
          <span class="rating-indicator-id">IND-{{ str_pad($record->number, 2, '0', STR_PAD_LEFT) }}</span>
          <span class="rating-indicator-name">
            @if($workbookAssessment['preview'] || config('workbook.sources.indicator_details') === 'workbook')
              <a href="{{ route($workbookAssessment['preview'] ? 'admin.workbook.indicator' : 'indicators.show', ['number' => $record->number, 'lang' => request('lang') === 'bm' ? 'bm' : 'en']) }}">{{ request('lang') === 'bm' && $record->name_ms ? $record->name_ms : $record->name_en }}</a>
            @else
              {{ $record->name_en }}
            @endif
          </span>
          <span class="rating-badge is-neutral">{{ $record->verification_status === 'data_pending' ? 'Data pending' : (in_array($record->verification_status, ['mismatch', 'under_verification'], true) ? 'Under verification' : 'Measurement available') }}</span>
        </li>
      @endforeach
    </ul>
    @if($workbookAssessment['records']->isEmpty())<div class="rating-card"><h3>No published measurements available</h3><p>Data pending review and publication.</p></div>@endif
  </div>
</section>
