@php
    $records = $workbookList['records'];
    $preferMalay = request('lang') === 'bm';
@endphp
<section class="governance-explorer" data-workbook-list aria-labelledby="indicators-title">
  <div class="governance-results">
    @if($workbookList['preview'])
      <aside class="indicator-empty" aria-label="Private workbook preview">
        <h2>Private workbook preview</h2>
        <p>Level 1 · Evaluation year 2025 · Indicators 1–10. Unpublished records are visible only in this authenticated preview. This is a measurement review, not an achievement assessment.</p>
        <nav aria-label="Preview by primary domain">
          <a class="outline-button" href="{{ route('admin.workbook.ratings') }}">Level 1 Ratings</a>
          @foreach($workbookList['domains'] as $domain)
            <a class="outline-button" href="{{ route('admin.workbook.indicators', ['domain' => $domain, 'lang' => $preferMalay ? 'bm' : 'en']) }}#indicators-title" @if($domain === $workbookList['domain']) aria-current="page" @endif>Smart {{ ucfirst($domain) }}</a>
          @endforeach
        </nav>
      </aside>
    @endif
    <div class="governance-results-heading">
      @if(!$workbookList['preview'])
      <nav aria-label="Tahap indikator">
        @foreach([1, 2] as $selection)
          <a class="outline-button" href="{{ route('smart-'.$workbookList['domain'], ['level' => $selection, 'lang' => request('lang') === 'bm' ? 'bm' : 'en']) }}#indicators-title" @if($selection === $workbookList['level']) aria-current="page" @endif>Level {{ $selection }}</a>
        @endforeach
      </nav>
      @endif
      <div>
        <span class="eyebrow">Level {{ $workbookList['level'] }} · {{ $workbookList['year'] }}</span>
        <h2 id="indicators-title">Explore Indicators</h2>
        <p>Indicators grouped by primary domain. Measurements do not indicate achievement or completion.</p>
        <p>Source descriptions are retained in Malay where an English translation is unavailable. No automatic translation is used.</p>
      </div>
      <div class="indicator-category-select">
        <label for="indicator-category">ISO category</label>
        <select id="indicator-category" aria-controls="governance-indicators">
          <option value="all">All categories</option>
          @foreach($workbookList['categories'] as $category)
            <option value="{{ $category }}">{{ $category }}</option>
          @endforeach
        </select>
      </div>
      <div class="governance-search">
        <p id="indicator-count" role="status" aria-live="polite">Showing {{ $records->count() }} of {{ $records->count() }} indicators</p>
        <label for="indicator-search" class="visually-hidden">Search indicators</label>
        <div><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input type="search" id="indicator-search" placeholder="Search indicators…" aria-controls="governance-indicators"></div>
      </div>
    </div>
    <div class="governance-indicators" id="governance-indicators">
      @foreach($records as $indicator)
        @php
          $name = $preferMalay && $indicator->name_ms ? $indicator->name_ms : $indicator->name_en;
          $description = ! $preferMalay && $indicator->meaning_en ? $indicator->meaning_en : $indicator->meaning_ms;
          $descriptionLanguage = ! $preferMalay && $indicator->meaning_en ? 'en' : 'ms';
          $pending = $indicator->measurementValue() === null || $indicator->verification_status === 'data_pending';
          $review = in_array($indicator->verification_status, ['under_verification', 'mismatch'], true);
        @endphp
        <article class="governance-indicator metrics-visible" data-category="{{ $indicator->iso_category }}" data-indicator-number="{{ $indicator->number }}">
          <div class="indicator-card-summary">
            <div class="indicator-title">
              <span class="governance-icon" aria-hidden="true">{{ $indicator->number }}</span>
              <h3 lang="{{ $preferMalay && $indicator->name_ms ? 'ms' : 'en' }}">{{ $name }}</h3>
            </div>
            <span class="indicator-label">ISO category</span><span class="indicator-category">{{ $indicator->iso_category }}</span>
            @if($description)<p lang="{{ $descriptionLanguage }}">{{ $description }}</p>@endif
            <div class="indicator-metrics">
              @if($pending || $review)
                <span class="indicator-status">{{ $pending ? 'Data pending' : 'Under verification' }}</span>
              @endif
              <div class="indicator-progress-label"><span>{{ $indicator->calculation_type === 'direct_percentage' ? 'Coverage' : 'Calculated measurement' }}</span><strong>{{ $pending ? '—' : $indicator->measurementLabel() }}</strong></div>
              @if($indicator->measurementLabel(true) !== null)
                <small>Reported: {{ $indicator->measurementLabel(true) }} · {{ $indicator->evaluation_year }}</small>
              @endif
              @if($workbookList['preview'])<p><small>{{ $indicator->is_published ? 'Published record' : 'Unpublished record' }}</small></p>@endif
            </div>
            @if(!$indicator->detail_withheld && ($workbookList['preview'] || config('workbook.sources.indicator_details') === 'workbook'))
              <a class="indicator-detail-link" href="{{ route($workbookList['preview'] ? 'admin.workbook.indicator' : 'indicators.show', ['number' => $indicator->number, 'lang' => $preferMalay ? 'bm' : 'en']) }}">View indicator details <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            @endif
          </div>
        </article>
      @endforeach
    </div>
    <div id="indicator-empty" class="indicator-empty" @if($records->isNotEmpty()) hidden @endif>
      @if($records->isEmpty())
        <h3>{{ $workbookList['preview'] ? 'No main indicators in this domain' : 'No published indicators available' }}</h3>
        <p>{{ $workbookList['preview'] ? 'This Level 1 assessment has no primary-domain indicators here.' : 'Assessment data will appear once it has been reviewed and published.' }}</p>
      @else
        <h3>No matching indicators</h3><p>Try another keyword or category.</p>
      @endif
      <button class="outline-button" type="button" id="indicator-reset">Show all indicators</button>
    </div>
  </div>
</section>
