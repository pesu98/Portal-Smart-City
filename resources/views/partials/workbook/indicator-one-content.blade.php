@php
    $measurementMultiplier = $indicator->result_multiplier ?? ($percentage ? '100' : null);
    $denominatorIsZero = !$direct && $indicator->denominator !== null && (float) $indicator->denominator === 0.0;
    $hasMeasurementInputs = $direct
        ? $indicator->numerator !== null
        : ($indicator->numerator !== null && $indicator->denominator !== null);
    $verificationText = $pending
        ? 'Data pending'
        : ($review
            ? 'Under verification'
            : 'Arithmetic matches the reported value; this does not confirm achievement.');

    if ($pending) {
        $calculationText = 'Calculation details are not available because the measurement is pending.';
    } elseif ($direct) {
        $calculationText = 'Calculation: Coverage value multiplied by 100 = '.$measuredLabel.'.';
    } elseif ($denominatorIsZero) {
        $calculationText = 'The calculated result is shown as supplied by the workbook; the supplied denominator is zero.';
    } elseif ($hasMeasurementInputs && $measurementMultiplier !== null) {
        $calculationText = 'Calculation: (Numerator divided by denominator) multiplied by '.$measurementMultiplier.', rounded to two decimal places.';
    } else {
        $calculationText = 'The calculated result is shown as supplied by the workbook.';
    }
@endphp

<div class="wb-indicator-one-layout its-section">
  @include('partials.workbook.indicator-information')

  <section class="its-card wb-source-classification" aria-labelledby="wb-source-classification-title">
    <h2 id="wb-source-classification-title"><i class="fa-solid fa-layer-group" aria-hidden="true"></i>Source and classification</h2>
    <dl class="its-details">
      <div>
        <dt class="wb-iso-reference-label">
          <span>ISO reference</span>
          <details class="wb-iso-help">
            <summary aria-label="Show information about this indicator"><span aria-hidden="true">i</span></summary>
            <div class="wb-iso-help-popover" role="note">{{ $read('meaning') ?: 'Indicator description is not available.' }}</div>
          </details>
        </dt>
        <dd>
          @if((int) $indicator->number === 1)
            <a class="wb-iso-reference-link" href="https://elibrary.planmalaysia.gov.my/Home/Details_v2/15017" target="_blank" rel="noopener noreferrer" aria-label="Open the MS ISO 37122:2019 reference in the PlanMalaysia eLibrary">{{ $read('iso_reference') ?: 'Data pending' }}<i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
          @else
            {{ $read('iso_reference') ?: 'Data pending' }}
          @endif
        </dd>
      </div>
      <div><dt>Source department / agency</dt><dd>{{ $read('source_department') ?: 'Data pending' }}</dd></div>
      <div><dt>Category</dt><dd>ISO {{ $indicator->iso_category ?: 'Data pending' }}</dd></div>
      <div><dt>Domain</dt><dd><a class="wb-domain-link" data-domain="{{ $indicator->primary_domain }}" href="{{ $backUrl }}"><span aria-hidden="true"></span>{{ $domainTitle }}<i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a></dd></div>
      <div><dt>Evaluation year</dt><dd>{{ $indicator->evaluation_year }}</dd></div>
    </dl>
  </section>

  <section class="its-card wb-one-measurement" aria-labelledby="wb-measurement-overview">
    <h2 id="wb-measurement-overview"><i class="fa-solid fa-chart-column" aria-hidden="true"></i>Measurement overview</h2>
    <div class="wb-measurement-feature">
      <div class="wb-one-ring" role="img" aria-label="{{ $pending ? 'Measurement not supplied' : 'Measured value: '.$measuredLabel }}">
        <svg viewBox="0 0 180 180" aria-hidden="true"><defs><linearGradient id="wb-one-measurement-gradient"><stop stop-color="#098fe1"/><stop offset="1" stop-color="#24e2c7"/></linearGradient></defs><circle class="wb-one-ring-track" cx="90" cy="90" r="75"/><circle class="wb-one-ring-value" cx="90" cy="90" r="75" pathLength="100" style="--wb-measure:{{ $ringValue }}"/></svg>
        <div><strong>{{ $pending ? '?' : $measuredLabel }}</strong><span>{{ $percentage ? 'Calculated result' : 'Measured value' }}</span></div>
      </div>

      <div class="wb-measurement-data">
        <div class="wb-one-how" aria-labelledby="measurement-title">
          <h3 id="measurement-title"><i class="fa-solid fa-calculator" aria-hidden="true"></i>How it is measured</h3>
          <div class="wb-equation{{ $direct ? ' is-direct' : '' }}{{ $denominatorIsZero ? ' is-zero-denominator' : '' }}{{ !$direct && !$denominatorIsZero && $measurementMultiplier === null ? ' is-no-multiplier' : '' }}" aria-label="{{ $direct ? 'Coverage value and contextual denominator; denominator is not used as a divisor' : 'Numerator divided by denominator'.($measurementMultiplier !== null ? ', multiplied by '.$measurementMultiplier : '') }}">
            <div class="wb-operand">
              <span>{{ $direct ? 'Coverage value' : 'Numerator' }}</span>
              <strong data-numerator>{{ $indicator->numerator ?? 'Data pending' }}</strong>
              <small lang="{{ !$preferMalay && $indicator->numerator_unit_en ? 'en' : 'ms' }}">{{ $read('numerator_unit') }}</small>
            </div>
            @if($direct)
              <div class="wb-operand wb-operand-denominator">
                <span>Context (not divisor)</span>
                <strong data-denominator>{{ $indicator->denominator ?? 'Data pending' }}</strong>
                <small lang="{{ !$preferMalay && $indicator->denominator_unit_en ? 'en' : 'ms' }}">{{ $read('denominator_unit') }}</small>
              </div>
            @else
              @if(!$denominatorIsZero)<span class="wb-equation-symbol" aria-hidden="true">&divide;</span>@endif
              <div class="wb-operand wb-operand-denominator">
                <span>Denominator</span>
                <strong data-denominator>{{ $indicator->denominator ?? 'Data pending' }}</strong>
                <small lang="{{ !$preferMalay && $indicator->denominator_unit_en ? 'en' : 'ms' }}">{{ $read('denominator_unit') }}</small>
              </div>
              @if(!$denominatorIsZero && $measurementMultiplier !== null)
                <span class="wb-equation-symbol wb-equation-multiplier" aria-hidden="true">&times; {{ $measurementMultiplier }} =</span>
              @endif
            @endif
          </div>
        </div>
      </div>
    </div>
    <p class="its-note wb-measure-note">{{ $percentage ? 'These percentages are measurements, not achievement or completion scores. Targets, achievement status and assessment progress are not supplied by this workbook.' : 'These values are measurements, not achievement or completion scores. Targets, achievement status and assessment progress are not supplied by this workbook.' }}</p>
    <div class="wb-measure-calculation"><i class="fa-solid fa-circle-info" aria-hidden="true"></i><span>{{ $calculationText }}</span></div>
  </section>

  <section class="its-card wb-one-related" aria-labelledby="wb-related-indicators-title">
    <h2 id="wb-related-indicators-title"><i class="fa-solid fa-link" aria-hidden="true"></i>Related indicators</h2>
    <ul class="wb-related-list">
      @forelse($related as $item)
        <li><a href="{{ route($detailRoute, ['number' => $item->number, 'lang' => $preferMalay ? 'bm' : 'en']) }}"><span>IND-{{ str_pad($item->number, 2, '0', STR_PAD_LEFT) }}</span><strong>{{ $preferMalay && $item->name_ms ? $item->name_ms : $item->name_en }}</strong><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a></li>
      @empty
        <li>No related {{ $preview ? 'workbook' : 'published' }} indicators available.</li>
      @endforelse
    </ul>
  </section>
</div>

<section class="its-card wb-one-delivered its-section" aria-labelledby="wb-delivered-by">
  <header>
    <h2 id="wb-delivered-by"><i class="fa-solid fa-diagram-project" aria-hidden="true"></i>Delivered by</h2>
    <p>Systems and services linked to this indicator.</p>
  </header>
  <div class="wb-one-delivered-list">
    @forelse($initiatives as $initiative)
      <article class="wb-initiative-row" data-initiative-id="{{ $initiative['source_id'] }}" data-system-theme="{{ $initiative['colour_theme'] }}">
        <span class="wb-system-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4M7 8h4m-4 4h10"/></svg></span>
        <div class="wb-system-body">
          <div class="wb-system-heading">
            <h3 lang="ms">{{ $initiative['name_ms'] }}</h3>
            <div class="wb-system-actions">
              <span class="wb-operating-status is-{{ $initiative['operating_status'] }}">{{ ['active' => 'Active', 'inactive' => 'Inactive', 'unconfirmed' => 'Status not confirmed'][$initiative['operating_status']] }}</span>
            </div>
          </div>
          @if($initiative['description_ms'])<p class="wb-system-overview" lang="ms">{{ $initiative['description_ms'] }}</p>@endif
          @if($initiative['url'])
            <a class="wb-system-open" href="{{ $initiative['url'] }}" target="_blank" rel="noopener noreferrer">View initiative <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          @else
            <span class="wb-system-open is-unavailable" aria-disabled="true">View initiative <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
          @endif
        </div>
      </article>
    @empty
      <p>{{ $preview ? 'No initiative associations supplied for this indicator.' : 'Linked initiatives are pending publication.' }}</p>
    @endforelse
  </div>
  <p class="its-note">Operating status is shown only when confirmed; inclusion does not by itself establish indicator achievement.</p>
</section>
