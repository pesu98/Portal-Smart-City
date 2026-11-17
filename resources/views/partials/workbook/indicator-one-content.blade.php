<div class="wb-reading-layout its-section">
  <div class="wb-reading-main">
    <section class="its-card" aria-labelledby="wb-measurement-overview">
      <h2 id="wb-measurement-overview"><i class="fa-solid fa-chart-column" aria-hidden="true"></i>Measurement overview</h2>
      <div class="wb-meter-heading"><span>Measured value</span><strong>{{ $pending ? 'Data pending' : $indicator->calculated_percent.'%' }}</strong></div>
      <div class="wb-meter" aria-hidden="true"><span style="--wb-measure:{{ $ringValue }}"></span></div>
      <dl class="wb-missing-targets"><div><dt>Baseline</dt><dd>Not supplied</dd></div><div><dt>Target</dt><dd>Not supplied</dd></div></dl>
      <p class="its-note wb-measure-note">These percentages are measurements, not achievement or completion scores. Targets, achievement status and assessment progress are not supplied by this workbook.</p>
    </section>

    <section class="its-card" aria-labelledby="description-title">
      <h2 id="description-title"><i class="fa-solid fa-file-lines" aria-hidden="true"></i>Indicator overview</h2>
      <p class="wb-overview-text" lang="{{ !$preferMalay && $indicator->meaning_en ? 'en' : 'ms' }}">{{ $read('meaning') ?: 'Data pending' }}</p>
      <p class="its-note">Original Malay source text is retained wherever an English translation is unavailable. No automatic translation is used.</p>
    </section>

    <section class="its-card" aria-labelledby="measurement-title">
      <h2 id="measurement-title"><i class="fa-solid fa-calculator" aria-hidden="true"></i>How it is measured</h2>
      <div class="wb-equation" aria-label="Numerator divided by denominator, multiplied by 100">
        <div class="wb-operand"><span>Numerator</span><strong data-numerator>{{ $indicator->numerator ?? 'Data pending' }}</strong><small lang="{{ !$preferMalay && $indicator->numerator_unit_en ? 'en' : 'ms' }}">{{ $read('numerator_unit') }}</small></div>
        <span class="wb-equation-symbol" aria-hidden="true">&divide;</span>
        <div class="wb-operand wb-operand-denominator"><span>Denominator</span><strong data-denominator>{{ $indicator->denominator ?? 'Data pending' }}</strong><small lang="{{ !$preferMalay && $indicator->denominator_unit_en ? 'en' : 'ms' }}">{{ $read('denominator_unit') }}</small></div>
        <span class="wb-equation-symbol wb-equation-multiplier" aria-hidden="true">&times; 100 =</span>
      </div>
      <div class="wb-equation-result"><span>Calculated result</span><strong>{{ $pending ? 'Data pending' : $indicator->calculated_percent.'%' }}</strong><small>Rounded to two decimal places</small></div>
      <dl class="its-details wb-calculation-details">
        <div><dt>Calculation</dt><dd>(Numerator &divide; denominator) &times; 100, rounded to two decimal places.</dd></div>
        <div><dt>Verification</dt><dd>{{ $pending ? 'Data pending' : ($review ? 'Under verification' : 'Arithmetic matches the reported value; this does not confirm achievement.') }}</dd></div>
      </dl>
    </section>
  </div>

  <aside class="wb-reading-sidebar" aria-label="Indicator references and navigation">
    <section class="its-card" aria-labelledby="wb-standards">
      <h2 id="wb-standards"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i>Standards reference</h2>
      <dl class="its-details">
        <div><dt>ISO reference</dt><dd>{{ $read('iso_reference') ?: 'Data pending' }}</dd></div>
        <div><dt>Indicator ID</dt><dd>IND-{{ str_pad($indicator->number, 2, '0', STR_PAD_LEFT) }}</dd></div>
        <div><dt>Category</dt><dd>ISO {{ $indicator->iso_category }}</dd></div>
        <div><dt>Source department / agency</dt><dd>{{ $read('source_department') ?: 'Data pending' }}</dd></div>
      </dl>
    </section>

    <section class="its-card wb-domain-reference" aria-labelledby="wb-domain-title">
      <span class="wb-reference-label">Primary domain</span>
      <h2 id="wb-domain-title"><i class="fa-solid fa-landmark" aria-hidden="true"></i>{{ $domainTitle }}</h2>
      <p>Secondary domains: {{ $secondaryDomains->isEmpty() ? 'None listed' : $secondaryDomains->map(fn ($domain) => 'Smart '.ucfirst($domain))->implode(', ') }}</p>
      <a class="outline-button" href="{{ $backUrl }}">View domain <span aria-hidden="true">&rarr;</span></a>
    </section>

    <section class="its-card" aria-labelledby="wb-related">
      <h2 id="wb-related"><i class="fa-solid fa-link" aria-hidden="true"></i>Related indicators</h2>
      <ul class="wb-related-list">
        @forelse($related as $item)
          <li><a href="{{ route($detailRoute, ['number' => $item->number, 'lang' => $preferMalay ? 'bm' : 'en']) }}"><span>IND-{{ str_pad($item->number, 2, '0', STR_PAD_LEFT) }}</span><strong>{{ $preferMalay && $item->name_ms ? $item->name_ms : $item->name_en }}</strong><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></li>
        @empty
          <li>No related {{ $preview ? 'workbook' : 'published' }} indicators available.</li>
        @endforelse
      </ul>
      <a class="outline-button wb-all-indicators" href="{{ $ratingsUrl }}#level-{{ $level }}-indicators">All Level {{ $level }} indicators <span aria-hidden="true">&rarr;</span></a>
    </section>
  </aside>
</div>
