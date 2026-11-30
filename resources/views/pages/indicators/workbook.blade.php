@extends('layouts.portal')
@php
    $preferMalay = request('lang') === 'bm';
    $read = fn ($field) => $preferMalay ? ($indicator->{$field.'_ms'} ?: $indicator->{$field.'_en'}) : ($indicator->{$field.'_en'} ?: $indicator->{$field.'_ms'});
    $title = $read('name');
    $pageTitle = $title.' | Smart Iskandar Puteri';
    $activePage = 'domains';
    $pageStyles = ['css/indicator-detail.css', 'css/workbook-indicator.css'];
    $domainTitle = 'Smart '.ucfirst($indicator->primary_domain);
    $backUrl = $preview ? route('admin.workbook.indicators', ['domain' => $indicator->primary_domain]) : route('smart-'.$indicator->primary_domain, $level === 2 ? ['level' => 2] : []);
    $ratingsUrl = route($preview ? 'admin.workbook.ratings' : 'ratings.index', ['level' => $level]);
    $direct = $indicator->calculation_type === 'direct_percentage';
    $pending = $indicator->measurementValue() === null || $indicator->verification_status === 'data_pending';
    $percentage = $indicator->measurementIsPercentage();
    $measuredLabel = $indicator->measurementLabel();
    $reportedLabel = $indicator->measurementLabel(true);
    $ringValue = $pending || !$percentage ? 0 : max(0, min(100, (float) $indicator->measurementValue()));
    $detailRoute = $preview ? 'admin.workbook.indicator' : 'indicators.show';
    $review = in_array($indicator->verification_status, ['under_verification', 'mismatch'], true);
@endphp
@section('content')
<main class="its-page wb-detail{{ !$percentage ? ' wb-unit-result' : '' }}" data-workbook-detail="{{ $indicator->number }}">
  <section class="its-hero" aria-labelledby="its-title">
    <svg class="wb-city-lines" viewBox="0 0 520 230" fill="none" aria-hidden="true"><g stroke="currentColor" stroke-width="1.5"><path d="M10 205H510M40 205V147H70V205M86 205V111L108 99L130 111V205M148 205V75H189V205M156 75V61H181V75M205 205V130H241V205M260 205V41L288 24L316 41V205M278 24V10M334 205V90H380V205M400 205V143H440V205M456 205V170H482V205"/><path d="M96 124H120M96 138H120M96 152H120M96 166H120M158 92H179M158 108H179M158 124H179M158 140H179M158 156H179M270 58H306M270 78H306M270 98H306M270 118H306M270 138H306M270 158H306M345 107H370M345 124H370M345 141H370M345 158H370M205 221H342"/><path d="M420 88q18-18 36 0m-29 8q11-10 22 0m-16 8q5-4 10 0"/><circle cx="438" cy="115" r="3"/></g></svg>
    <div class="container its-breadcrumb">@include('partials.breadcrumb', ['items' => [['Domains', 'domains.php'], [$domainTitle, $backUrl], [$title, null]], 'includeHome' => false])</div>
    <div class="container its-hero-layout">
      <div class="its-hero-copy">
        <span class="its-kicker">{{ $domainTitle }} · Level {{ $level }} · {{ $indicator->evaluation_year }}</span>
        <h1 id="its-title" lang="{{ $preferMalay && $indicator->name_ms ? 'ms' : 'en' }}">{{ $title }}</h1>
        <div class="its-badges"><span>Indicator {{ $indicator->number }}</span><span>ISO {{ $indicator->iso_category }}</span>
          @if($pending || $review)<span>{{ $pending ? 'Data pending' : 'Under verification' }}</span>@endif
        </div>
        <p class="wb-hero-description" lang="{{ !$preferMalay && $indicator->meaning_en ? 'en' : 'ms' }}">{{ $read('meaning') ?: 'Data pending' }}</p>
      </div>
      <aside class="wb-hero-summary" aria-label="Indicator measurement summary">
        <div class="wb-ring" role="img" aria-label="{{ $pending ? 'Measurement not supplied' : 'Measured value: '.$measuredLabel }}">
          <svg viewBox="0 0 180 180" aria-hidden="true"><defs><linearGradient id="wb-ring-gradient"><stop stop-color="#098fe1"/><stop offset="1" stop-color="#24e2c7"/></linearGradient></defs><circle class="wb-ring-track" cx="90" cy="90" r="75"/><circle class="wb-ring-value" cx="90" cy="90" r="75" pathLength="100" style="--wb-measure:{{ $ringValue }}"/></svg>
          <div><strong>{{ $pending ? '?' : ($percentage ? $measuredLabel : $indicator->measurementValue()) }}</strong><span>{{ !$percentage ? $indicator->result_unit_ms : ($direct ? 'Coverage' : 'Overall measurement') }}</span></div>
        </div>
        <dl class="wb-hero-facts"><div><dt><i class="fa-solid fa-calendar-days" aria-hidden="true"></i>Evaluation year</dt><dd>{{ $indicator->evaluation_year }}</dd></div><div><dt><i class="fa-solid fa-layer-group" aria-hidden="true"></i>Rating level</dt><dd>{{ $level }}</dd></div></dl>
      </aside>
    </div>
  </section>
  <div class="container its-content">
    @if($preview)
      <aside class="its-card its-section" aria-label="Private workbook preview"><h2>Private workbook preview</h2><p>Unpublished records are included for administrator review. This preview does not publish data. Internal review notes and issues remain in the private review report.</p><a class="outline-button" href="{{ $ratingsUrl }}">Review Level {{ $level }}</a></aside>
    @endif
    <section class="its-kpis" aria-label="Workbook measurements">
      @php
        $measurementMeta = $reportedLabel === null
          ? ($level === 2 ? 'Tiada nilai dilapor' : 'Reported value not supplied')
          : ($reportedLabel === $measuredLabel ? 'Calculated / Reported' : 'Reported: '.$reportedLabel);
      @endphp
      @foreach([
        ['chart-column', $pending ? 'Data pending' : $measuredLabel, $direct ? 'Coverage' : 'Measurement', $measurementMeta],
        ['calendar-days', $indicator->evaluation_year, 'Evaluation year', null],
        ['layer-group', $level, 'Rating level', null],
      ] as [$icon, $value, $label, $meta])
        <article class="its-card"><i class="fa-solid fa-{{ $icon }} its-icon" aria-hidden="true"></i><div class="its-value">{{ $value }}</div><h2>{{ $label }}</h2>@if($meta)<p class="wb-kpi-meta">{{ $meta }}</p>@endif</article>
      @endforeach
    </section>
    @if((int) $indicator->number === 1)
      @include('partials.workbook.indicator-one-content')
    @else
    <p class="its-note">@if($level === 2)Hasil ialah ukuran dengan unit asal workbook, bukan skor pencapaian atau kemajuan.@else These percentages are measurements, not achievement or completion scores. Targets, achievement status and assessment progress are not supplied by this workbook.@endif</p>
    <div class="wb-reading-layout wb-general-layout its-section">
      <section class="its-card wb-general-measurement" aria-labelledby="wb-measurement-overview"><h2 id="wb-measurement-overview"><i class="fa-solid fa-chart-column" aria-hidden="true"></i>Measurement overview</h2>
        <div class="wb-meter-heading"><span>{{ $direct ? 'Coverage' : 'Calculated measurement' }}</span><strong>{{ $pending ? '?' : $measuredLabel }}</strong></div>
        @if($percentage)<div class="wb-meter" aria-hidden="true"><span style="--wb-measure:{{ $ringValue }}"></span></div>@endif
        <dl class="wb-missing-targets"><div><dt>Baseline</dt><dd>Not supplied</dd></div><div><dt>Target</dt><dd>Not supplied</dd></div></dl>
        <p class="its-note">Measurement only; not a target achievement score.</p>
      </section>

      <section class="its-card wb-one-information wb-general-about" aria-labelledby="description-title">
        <h2 id="description-title"><i class="fa-solid fa-file-lines" aria-hidden="true"></i>About this indicator</h2>
        <p class="wb-overview-text" lang="{{ !$preferMalay && $indicator->meaning_en ? 'en' : 'ms' }}">{{ $read('meaning') ?: 'Data pending' }}</p>
        <p class="its-note">Original Malay source text is retained wherever an English translation is unavailable. No automatic translation is used.</p>
      </section>

      <section class="its-card wb-general-how" aria-labelledby="measurement-title"><h2 id="measurement-title"><i class="fa-solid fa-calculator" aria-hidden="true"></i>How it is measured</h2><dl class="its-details">
        <div><dt>{{ $direct ? 'Coverage (percentage)' : 'Numerator' }}</dt><dd data-numerator>{{ $direct ? ($pending ? 'Data pending' : $indicator->calculated_percent.'%') : ($indicator->numerator ?? 'Data pending') }}<br>{{ $read('numerator_unit') }}</dd></div>
        <div><dt>{{ $direct ? 'Population context (not a divisor)' : 'Denominator' }}</dt><dd data-denominator>{{ $indicator->denominator ?? 'Data pending' }}<br>{{ $read('denominator_unit') }}</dd></div>
        <div><dt>Calculation</dt><dd>@if($level === 2){{ $indicator->calculation_type === 'source_zero' ? '0 jam dan 0 insiden; hasil 0 jam dikekalkan seperti workbook.' : ($direct ? 'Liputan langsung: 1 mewakili 100%. Keluasan bukan pembahagi.' : '(Numerator ÷ denominator) × '.$indicator->result_multiplier.', dibundarkan kepada dua tempat perpuluhan.') }}@else{{ $direct ? 'Direct coverage percentage. The worksheet stores a fraction: 1 represents 100%. Population is contextual and is not used as a divisor.' : '(Numerator ÷ denominator) × 100, rounded to two decimal places.' }}@endif</dd></div>
        <div><dt>Verification</dt><dd>{{ $pending ? 'Data pending' : ($review ? 'Under verification' : ($indicator->verification_status === 'not_reported' ? 'Tiada nilai dilapor; hasil dikira digunakan.' : 'Arithmetic matches the reported value; this does not confirm achievement.')) }}</dd></div>
      </dl></section>

      <section class="its-card wb-general-source" aria-labelledby="source-title"><h2 id="source-title"><i class="fa-solid fa-layer-group" aria-hidden="true"></i>Source and classification</h2><dl class="its-details">
        <div><dt>ISO reference</dt><dd>{{ $read('iso_reference') ?: 'Data pending' }}</dd></div>
        <div><dt>Source department / agency</dt><dd>{{ $read('source_department') ?: 'Data pending' }}</dd></div>
        <div><dt>Primary domain</dt><dd>{{ $domainTitle }}</dd></div>
        <div><dt>Secondary domains</dt><dd>{{ $secondaryDomains->isEmpty() ? 'None listed' : $secondaryDomains->map(fn ($domain) => 'Smart '.ucfirst($domain))->implode(', ') }}</dd></div>
        <div><dt>Evaluation year</dt><dd>{{ $indicator->evaluation_year }}</dd></div>
      </dl></section>

      <section class="its-card wb-general-standards" aria-labelledby="wb-standards"><h2 id="wb-standards"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i>Standards reference</h2>
        <dl class="its-details"><div><dt>ISO reference</dt><dd>{{ $read('iso_reference') ?: 'Data pending' }}</dd></div><div><dt>Indicator ID</dt><dd>IND-{{ str_pad($indicator->number, 2, '0', STR_PAD_LEFT) }}</dd></div><div><dt>Category</dt><dd>ISO {{ $indicator->iso_category }}</dd></div></dl>
      </section>

      <section class="its-card wb-general-related" aria-labelledby="wb-related"><h2 id="wb-related"><i class="fa-solid fa-link" aria-hidden="true"></i>Related indicators</h2>
        <ul class="wb-related-list">
          @forelse($related as $item)
            <li><a href="{{ route($detailRoute, ['number' => $item->number, 'lang' => $preferMalay ? 'bm' : 'en']) }}"><span>IND-{{ str_pad($item->number, 2, '0', STR_PAD_LEFT) }}</span><strong>{{ $preferMalay && $item->name_ms ? $item->name_ms : $item->name_en }}</strong><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a></li>
          @empty
            <li>No related {{ $preview ? 'workbook' : 'published' }} indicators available.</li>
          @endforelse
        </ul>
      </section>
    </div>
    @endif
    @if((int) $indicator->number !== 1)
    <section class="its-card wb-one-delivered its-section" aria-labelledby="linked-initiatives-title">
      <header><h2 id="linked-initiatives-title"><i class="fa-solid fa-diagram-project" aria-hidden="true"></i>Delivered by</h2>
      <p>Systems and services linked to this indicator.</p></header>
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
    @endif
  </div>
</main>
@endsection
