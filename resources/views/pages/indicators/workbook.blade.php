@extends('layouts.portal')
@php
    $preferMalay = request('lang') === 'bm';
    $read = fn ($field) => $preferMalay ? ($indicator->{$field.'_ms'} ?: $indicator->{$field.'_en'}) : ($indicator->{$field.'_en'} ?: $indicator->{$field.'_ms'});
    $title = $read('name');
    $pageTitle = $title.' | Smart Iskandar Puteri';
    $activePage = 'domains';
    $pageStyles = ['css/indicator-detail.css'];
    $domainTitle = 'Smart '.ucfirst($indicator->primary_domain);
    $backUrl = $preview ? route('admin.workbook.indicators', ['domain' => $indicator->primary_domain]) : route('smart-'.$indicator->primary_domain);
    $ratingsUrl = route($preview ? 'admin.workbook.ratings' : 'ratings.index', ['level' => $level]);
    $direct = $indicator->calculation_type === 'direct_percentage';
    $pending = $indicator->calculated_percent === null || $indicator->verification_status === 'data_pending';
    $review = in_array($indicator->verification_status, ['under_verification', 'mismatch'], true);
@endphp
@section('content')
<main class="its-page" data-workbook-detail="{{ $indicator->number }}">
  <section class="its-hero" aria-labelledby="its-title">
    <div class="container its-breadcrumb">@include('partials.breadcrumb', ['items' => [['Domains', 'domains.php'], [$domainTitle, $backUrl], [$title, null]], 'includeHome' => false])</div>
    <div class="container its-hero-layout">
      <div class="its-hero-copy">
        <span class="its-kicker">{{ $domainTitle }} · Level {{ $level }} · {{ $indicator->evaluation_year }}</span>
        <h1 id="its-title" lang="{{ $preferMalay && $indicator->name_ms ? 'ms' : 'en' }}">{{ $title }}</h1>
        <div class="its-badges"><span>Indicator {{ $indicator->number }}</span><span>ISO {{ $indicator->iso_category }}</span>
          @if($pending || $review)<span>{{ $pending ? 'Data pending' : 'Under verification' }}</span>@endif
        </div>
      </div>
    </div>
  </section>
  <div class="container its-content">
    @if($preview)
      <aside class="its-card its-section" aria-label="Private workbook preview"><h2>Private workbook preview</h2><p>Unpublished records are included for administrator review. This preview does not publish data. Internal review notes and issues remain in the private review report.</p><a class="outline-button" href="{{ $ratingsUrl }}">Review Level {{ $level }}</a></aside>
    @endif
    <section class="its-kpis" aria-label="Workbook measurements">
      @foreach([
        ['chart-column', $pending ? 'Data pending' : $indicator->calculated_percent.'%', $direct ? 'Coverage' : 'Calculated measurement'],
        ['file-lines', $indicator->reported_percent === null ? 'Data pending' : $indicator->reported_percent.'%', 'Reported measurement'],
        ['calendar-days', $indicator->evaluation_year, 'Evaluation year'],
        ['layer-group', $level, 'Rating level'],
      ] as [$icon, $value, $label])
        <article class="its-card"><i class="fa-solid fa-{{ $icon }} its-icon" aria-hidden="true"></i><div class="its-value">{{ $value }}</div><h2>{{ $label }}</h2></article>
      @endforeach
    </section>
    <p class="its-note">These percentages are measurements, not achievement or completion scores. Targets, achievement status and assessment progress are not supplied by this workbook.</p>
    <section class="its-section its-card" aria-labelledby="description-title">
      <h2 id="description-title">About this indicator</h2>
      <p lang="{{ !$preferMalay && $indicator->meaning_en ? 'en' : 'ms' }}">{{ $read('meaning') ?: 'Data pending' }}</p>
      <p class="its-note">Original Malay source text is retained wherever an English translation is unavailable. No automatic translation is used.</p>
    </section>
    <div class="its-measure-grid its-section">
      <section class="its-card" aria-labelledby="measurement-title"><h2 id="measurement-title">How it is measured</h2><dl class="its-details">
        <div><dt>{{ $direct ? 'Coverage (percentage)' : 'Numerator' }}</dt><dd data-numerator>{{ $direct ? ($pending ? 'Data pending' : $indicator->calculated_percent.'%') : ($indicator->numerator ?? 'Data pending') }}<br>{{ $read('numerator_unit') }}</dd></div>
        <div><dt>{{ $direct ? 'Population context (not a divisor)' : 'Denominator' }}</dt><dd data-denominator>{{ $indicator->denominator ?? 'Data pending' }}<br>{{ $read('denominator_unit') }}</dd></div>
        <div><dt>Calculation</dt><dd>{{ $direct ? 'Direct coverage percentage. The worksheet stores a fraction: 1 represents 100%. Population is contextual and is not used as a divisor.' : '(Numerator ÷ denominator) × 100, rounded to two decimal places.' }}</dd></div>
        <div><dt>Verification</dt><dd>{{ $pending ? 'Data pending' : ($review ? 'Under verification' : 'Arithmetic matches the reported value; this does not confirm achievement.') }}</dd></div>
      </dl></section>
      <section class="its-card" aria-labelledby="source-title"><h2 id="source-title">Source and classification</h2><dl class="its-details">
        <div><dt>ISO reference</dt><dd>{{ $read('iso_reference') ?: 'Data pending' }}</dd></div>
        <div><dt>Source department / agency</dt><dd>{{ $read('source_department') ?: 'Data pending' }}</dd></div>
        <div><dt>Primary domain</dt><dd>{{ $domainTitle }}</dd></div>
        <div><dt>Secondary domains</dt><dd>{{ $secondaryDomains->isEmpty() ? 'None listed' : $secondaryDomains->map(fn ($domain) => 'Smart '.ucfirst($domain))->implode(', ') }}</dd></div>
        <div><dt>Evaluation year</dt><dd>{{ $indicator->evaluation_year }}</dd></div>
      </dl></section>
    </div>
    <section class="its-section" aria-labelledby="linked-initiatives-title">
      <span class="its-kicker">Workbook associations</span><h2 id="linked-initiatives-title">Linked initiatives and systems</h2>
      <p class="its-note">Roles and descriptions below follow the workbook; inclusion does not establish current operational availability. Named platforms remain text unless a complete URL has been reviewed.</p>
      @forelse($initiatives as $initiative)
        <article class="its-card its-section" data-initiative-id="{{ $initiative['source_id'] }}">
          <span class="its-kicker">{{ $initiative['source_id'] }} · <span lang="ms">{{ $initiative['role'] }}</span></span>
          <h3 lang="ms">{{ $initiative['name_ms'] }}</h3><p lang="ms">{{ $initiative['description_ms'] }}</p>
          <dl class="its-details">
            @foreach(['agency_ms' => 'Department / agency', 'type_ms' => 'Type', 'scale_ms' => '2025 source record'] as $field => $label)
              @if($initiative[$field] !== null)<div><dt>{{ $label }}</dt><dd lang="ms">{{ $initiative[$field] }}</dd></div>@endif
            @endforeach
            <div><dt>Platform</dt><dd lang="ms">
              @if($initiative['url'])<a href="{{ $initiative['url'] }}" target="_blank" rel="noopener noreferrer">{{ $initiative['platform_ms'] ?: $initiative['url'] }} ↗</a>
              @else{{ $initiative['platform_ms'] ?: 'Data pending' }}@endif
            </dd></div>
          </dl>
        </article>
      @empty
        <div class="its-card"><p>{{ $preview ? 'No initiative associations supplied for this indicator.' : 'Linked initiatives are pending publication.' }}</p></div>
      @endforelse
    </section>
    <section class="its-section" aria-labelledby="supporting-title">
      <span class="its-kicker">Measurement sources</span><h2 id="supporting-title">Supporting tables</h2>
      @if($supporting->isNotEmpty())<p class="its-note">Cached worksheet values are shown as stored. Percentage columns may contain fractions (for example, 0.25 means 25%). Original Malay headings are retained; internal notes are omitted.</p>@endif
      @forelse($supporting as $block)
        <section class="its-card its-section its-chart">
          <div class="table-responsive" role="region" aria-label="{{ $block['title_ms'] }}" tabindex="0">
            <table lang="ms"><caption>{{ !$preferMalay && $block['title_en'] ? $block['title_en'] : $block['title_ms'] }}</caption>
              @foreach($block['rows'] as $row)
                @if($loop->first)<thead><tr>@foreach($row as $value)<th scope="col">{{ $value ?? '—' }}</th>@endforeach</tr></thead><tbody>
                @else<tr>@foreach($row as $value)<td>{{ $value === null ? '—' : (is_bool($value) ? ($value ? 'TRUE' : 'FALSE') : $value) }}</td>@endforeach</tr>@endif
              @endforeach
              </tbody>
            </table>
          </div>
        </section>
      @empty
        <div class="its-card"><p>{{ $preview ? 'No supporting table supplied for this indicator.' : 'Supporting tables are pending publication.' }}</p></div>
      @endforelse
    </section>
    <nav class="its-section" aria-label="Indicator navigation">
      <a class="outline-button" href="{{ $backUrl }}#indicators-title">← Back to {{ $domainTitle }}</a>
      <a class="outline-button" href="{{ $ratingsUrl }}">View Level {{ $level }} ratings</a>
    </nav>
  </div>
</main>
@endsection
