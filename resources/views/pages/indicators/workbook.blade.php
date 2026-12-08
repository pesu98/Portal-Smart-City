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
    @include('partials.workbook.indicator-one-content')
  </div>
</main>
@endsection
