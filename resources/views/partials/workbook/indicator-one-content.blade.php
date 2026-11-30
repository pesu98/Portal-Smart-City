<div class="wb-reading-layout its-section">
  <section class="its-card wb-one-measurement" aria-labelledby="wb-measurement-overview">
    <h2 id="wb-measurement-overview"><i class="fa-solid fa-chart-column" aria-hidden="true"></i>Measurement overview</h2>
    <div class="wb-measurement-feature">
      <div class="wb-one-ring" role="img" aria-label="{{ $pending ? 'Measurement not supplied' : 'Measured value: '.$measuredLabel }}">
        <svg viewBox="0 0 180 180" aria-hidden="true"><defs><linearGradient id="wb-one-measurement-gradient"><stop stop-color="#098fe1"/><stop offset="1" stop-color="#24e2c7"/></linearGradient></defs><circle class="wb-one-ring-track" cx="90" cy="90" r="75"/><circle class="wb-one-ring-value" cx="90" cy="90" r="75" pathLength="100" style="--wb-measure:{{ $ringValue }}"/></svg>
        <div><strong>{{ $pending ? '?' : $measuredLabel }}</strong><span>Calculated result</span></div>
      </div>

      <div class="wb-measurement-data">
        <div class="wb-one-how" aria-labelledby="measurement-title">
          <h3 id="measurement-title"><i class="fa-solid fa-calculator" aria-hidden="true"></i>How it is measured</h3>
          <div class="wb-equation" aria-label="Numerator divided by denominator, multiplied by 100">
            <div class="wb-operand"><span>Numerator</span><strong data-numerator>{{ $indicator->numerator ?? 'Data pending' }}</strong><small lang="{{ !$preferMalay && $indicator->numerator_unit_en ? 'en' : 'ms' }}">{{ $read('numerator_unit') }}</small></div>
            <span class="wb-equation-symbol" aria-hidden="true">&divide;</span>
            <div class="wb-operand wb-operand-denominator"><span>Denominator</span><strong data-denominator>{{ $indicator->denominator ?? 'Data pending' }}</strong><small lang="{{ !$preferMalay && $indicator->denominator_unit_en ? 'en' : 'ms' }}">{{ $read('denominator_unit') }}</small></div>
            <span class="wb-equation-symbol wb-equation-multiplier" aria-hidden="true">&times; 100 =</span>
          </div>
        </div>
      </div>
    </div>
    <p class="its-note wb-measure-note">These percentages are measurements, not achievement or completion scores. Targets, achievement status and assessment progress are not supplied by this workbook.</p>
    <div class="wb-measure-calculation"><i class="fa-solid fa-circle-info" aria-hidden="true"></i><span>Calculation: (Numerator &divide; denominator) &times; 100, rounded to two decimal places.</span></div>
  </section>

  <aside class="its-card wb-one-information" aria-labelledby="indicator-information-title">
    <h2 id="indicator-information-title"><i class="fa-solid fa-file-lines" aria-hidden="true"></i>Indicator Information</h2>
    <div class="wb-one-info-block">
      <h3>Indicator overview</h3>
      <p class="wb-overview-text" lang="{{ !$preferMalay && $indicator->meaning_en ? 'en' : 'ms' }}">{{ $read('meaning') ?: 'Data pending' }}</p>
      <p class="its-note">Original Malay source text is retained wherever an English translation is unavailable. No automatic translation is used.</p>
    </div>
    <div class="wb-one-info-block wb-one-verification">
      <h3>Verification status</h3>
      <span class="wb-verification-badge{{ $pending ? ' is-pending' : ($review ? ' is-review' : ' is-confirmed') }}">{{ $pending ? 'Data pending' : ($review ? 'Under verification' : 'Arithmetic matches the reported value; this does not confirm achievement.') }}</span>
    </div>
  </aside>

  <section class="its-card wb-one-standards" aria-labelledby="wb-standards">
    <h2 id="wb-standards"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i>Standards reference</h2>
    <dl class="its-details">
      <div><dt>ISO reference</dt><dd>{{ $read('iso_reference') ?: 'Data pending' }}</dd></div>
      <div><dt>Indicator ID</dt><dd>IND-{{ str_pad($indicator->number, 2, '0', STR_PAD_LEFT) }}</dd></div>
      <div><dt>Category</dt><dd>ISO {{ $indicator->iso_category }}</dd></div>
      <div><dt>Source department / agency</dt><dd>{{ $read('source_department') ?: 'Data pending' }}</dd></div>
    </dl>
  </section>

  <section class="its-card wb-domain-reference wb-one-domain" aria-labelledby="wb-domain-title">
    <span class="wb-reference-label">Primary domain</span>
    <h2 id="wb-domain-title"><i class="fa-solid fa-landmark" aria-hidden="true"></i>{{ $domainTitle }}</h2>
    <p>Secondary domains: {{ $secondaryDomains->isEmpty() ? 'None listed' : $secondaryDomains->map(fn ($domain) => 'Smart '.ucfirst($domain))->implode(', ') }}</p>
    <a class="outline-button" href="{{ $backUrl }}">View domain <span aria-hidden="true">&rarr;</span></a>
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
              @if($initiative['url'])
                <a class="wb-system-open" href="{{ $initiative['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Open {{ $initiative['name_ms'] }} platform"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
              @else
                <span class="wb-system-open is-unavailable" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
              @endif
            </div>
          </div>
          @if($initiative['description_ms'])<p class="wb-system-overview" lang="ms">{{ $initiative['description_ms'] }}</p>@endif
        </div>
      </article>
    @empty
      <p>{{ $preview ? 'No initiative associations supplied for this indicator.' : 'Linked initiatives are pending publication.' }}</p>
    @endforelse
  </div>
  <p class="its-note">Operating status is shown only when confirmed; inclusion does not by itself establish indicator achievement.</p>
</section>
