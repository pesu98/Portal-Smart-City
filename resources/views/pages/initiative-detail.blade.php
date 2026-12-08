@extends('layouts.portal')
@php
$pageTitle = $initiative['nama'].' | Smart City Iskandar Puteri';
$activePage = 'initiatives';
$pageStyles = array_values(array_unique(array_merge(['css/parkmax.css'], $pageStyles ?? [])));
$hasPublicLink = $initiative['pautan_akses'] === 'Awam' && !empty($initiative['pautan_url']);
$hasDownloads = !empty($initiative['download_links']);
$featureItems = collect($initiative['ciri_utama'] ?? [])
    ->filter()
    ->map(fn ($feature) => ['title' => is_array($feature) ? ($feature['nama'] ?? $feature['title'] ?? '') : $feature, 'description' => is_array($feature) ? ($feature['penerangan'] ?? $feature['description'] ?? null) : null])
    ->filter(fn ($feature) => $feature['title'] !== '')
    ->values();
if ($featureItems->isEmpty()) {
    $featureItems = collect($initiative['komponen'] ?? [])
        ->map(fn ($component) => ['title' => $component['nama'] ?? '', 'description' => collect([$component['nilai'] ?? null, $component['unit'] ?? null, $component['catatan'] ?? null])->filter(fn ($value) => $value !== null && $value !== '')->implode(' · ')])
        ->filter(fn ($feature) => $feature['title'] !== '')
        ->values();
}
$initiativeCoverImage = data_get($initiative, 'images.0.path');
$initiativeHeroImage = $managedPageHeaderImageUrl
    ?: (($initiative['header_image'] ?? null) ?: $initiativeCoverImage);
$initiativeHeroImageUrl = $initiativeHeroImage
    ? (str_starts_with($initiativeHeroImage, 'http://') || str_starts_with($initiativeHeroImage, 'https://')
        ? $initiativeHeroImage
        : asset($initiativeHeroImage))
    : null;
@endphp
@section('content')
<main class="parkmax-page">
  <section class="pm-hero{{ $initiative['id'] === 'SG1' ? ' pm-hero-ipcc' : ($initiative['id'] === 'SG2' ? ' pm-hero-onemap' : '') }}{{ $initiativeHeroImageUrl ? ' pm-hero-custom-bg' : '' }}" @if($initiativeHeroImageUrl) style="--pm-hero-custom-image: url('{{ $initiativeHeroImageUrl }}')" @endif><div class="container">
    @include('partials.breadcrumb', ['items' => [['Initiatives', route('initiatives')], [$initiative['nama'], null]], 'includeHome' => false])
    <div class="pm-hero-grid">
      <div class="pm-hero-copy">
        <span class="pm-kicker">{{ $initiative['kategori'] }}</span>
        <h1>{{ $initiative['nama'] }}</h1>
        @if($initiative['ringkasan'])<p>{{ $initiative['ringkasan'] }}</p>@endif
        <div class="pm-badges"><a href="{{ route('smart-'.$initiative['domain_slug']) }}">{{ $initiative['kategori'] }}</a><span class="pm-status">{{ $initiative['status'] }}</span></div>
        @if($hasPublicLink)
          <div class="pm-actions"><a class="pm-button" href="{{ $initiative['pautan_url'] }}" target="_blank" rel="noopener noreferrer">Open official platform <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a></div>
        @endif
      </div>
      @if($initiative['images'])
        <div class="pm-hero-art">
          @foreach($initiative['images'] as $image)<figure><img src="{{ asset($image['path']) }}" alt="{{ $image['caption'] }}" loading="lazy"><figcaption>{{ $image['caption'] }}</figcaption></figure>@endforeach
        </div>
      @endif
    </div>
  </div></section>

  <div class="container pm-content">
    <div class="pm-overview-grid">
      <section class="pm-card">
        <span class="pm-kicker">Initiative overview</span>
        <h2>{{ $initiative['nama'] }}</h2>
        <p>{{ $initiative['keterangan'] ?: $initiative['ringkasan'] }}</p>
        @foreach($initiative['maklumat_awam'] ?? [] as $item)
          <p><strong>{{ $item['title'] }}.</strong> {{ $item['description'] }} <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer">{{ $item['source'] }}</a></p>
        @endforeach
        <div class="pm-tags"><span>{{ $initiative['kategori'] }}</span><span>{{ $initiative['fasa'] }}</span></div>
      </section>

      <section class="pm-card">
        <span class="pm-kicker">Initiative details</span>
        <h2 class="visually-hidden">Initiative details</h2>
        <dl class="pm-details">
          @foreach([
            'Status' => $initiative['status'] ?? null,
            'Year' => $initiative['tahun_siap'] ?? null,
            'Domain' => $initiative['kategori_penarafan'] ?? null,
          ] as $label => $value)
            <div><dt>{{ $label }}</dt><dd>{{ filled($value) ? $value : '—' }}</dd></div>
          @endforeach
          @foreach($initiative['butiran_tambahan'] ?? [] as $detail)
            @if(filled($detail['label'] ?? null) && filled($detail['value'] ?? null))
              <div><dt>{{ $detail['label'] }}</dt><dd>{{ $detail['value'] }}</dd></div>
            @endif
          @endforeach
          <div>
            <dt>Related indicators</dt>
            <dd>
              @if(!empty($initiative['related_indicators']))
                <div class="pm-indicator-links">
                  @foreach($initiative['related_indicators'] as $indicator)
                    <a class="pm-indicator-link" href="{{ route('indicators.show', ['number' => $indicator['number']]) }}">
                      <span><strong>{{ $indicator['code'] }}</strong><span>{{ $indicator['name'] }}</span></span>
                      <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                  @endforeach
                </div>
              @else
                <span>—</span>
              @endif
            </dd>
          </div>
        </dl>
      </section>
    </div>

    @if($featureItems->isNotEmpty())
      <section class="pm-section pm-key-features">
        <span class="pm-kicker">Key features and functions</span>
        <h2>{{ $initiative['nama'] }}</h2>
        <div class="pm-grid four">
          @foreach($featureItems as $feature)<article class="pm-card pm-feature-card"><i class="fa-solid fa-check pm-icon" aria-hidden="true"></i><h3>{{ $feature['title'] }}</h3>@if($feature['description'])<p>{{ $feature['description'] }}</p>@endif</article>@endforeach
        </div>
      </section>
    @endif

    @yield('initiative-before-objectives')

    @if($initiative['ringkasan'] || $initiative['keterangan'])
      <section class="pm-section">
        <span class="pm-kicker">Objectives / Benefits</span>
        <h2>Why {{ $initiative['nama'] }} matters</h2>
        @if(!empty($initiative['objectives']))
          <div class="pm-grid four pm-benefits">
            @foreach($initiative['objectives'] as $objective)
              <article class="pm-card"><i class="fa-solid fa-bullseye pm-icon" aria-hidden="true"></i><h3>{{ $objective['title'] }}</h3>@if(filled($objective['description'] ?? null))<p>{{ $objective['description'] }}</p>@endif</article>
            @endforeach
          </div>
        @elseif(View::hasSection('initiative-objectives-content'))
          @yield('initiative-objectives-content')
        @else
          <div class="pm-grid four pm-benefits">
            <article class="pm-card"><i class="fa-solid fa-city pm-icon" aria-hidden="true"></i><h3>Objectives and benefits</h3><p>{{ $initiative['ringkasan'] ?: $initiative['keterangan'] }}</p></article>
          </div>
        @endif
      </section>
    @endif

    @if($initiative['images'] && empty($initiative['admin_managed']))
      <section class="pm-section pm-preview">
        <span class="pm-kicker">Interface preview</span>
        <h2>{{ $initiative['nama'] }}</h2>
        <div class="pm-preview-stage">@foreach($initiative['images'] as $image)<figure><img src="{{ asset($image['path']) }}" alt="{{ $image['caption'] }}" loading="lazy"><figcaption>{{ $image['caption'] }}</figcaption></figure>@endforeach</div>
      </section>
    @endif

    @if($hasDownloads)
      <section class="pm-section pm-download" aria-labelledby="initiative-download-title">
        <span class="pm-kicker">Get the app</span>
        <h2 id="initiative-download-title">Download {{ $initiative['nama'] }}</h2>
        <div class="pm-store-grid">
          @foreach($initiative['download_links'] as $download)
            <a class="pm-store-card" href="{{ $download['url'] }}" target="_blank" rel="noopener noreferrer"><i class="fa-brands {{ $download['icon'] ?? 'fa-app-store' }} pm-store-logo" aria-hidden="true"></i><span class="pm-store-copy"><small>{{ $download['eyebrow'] ?? 'DOWNLOAD ON' }}</small><strong>{{ $download['label'] }}</strong><span>{{ $download['description'] ?? '' }}</span></span><i class="fa-solid fa-arrow-up-right-from-square pm-store-arrow" aria-hidden="true"></i></a>
          @endforeach
        </div>
      </section>
    @endif

    @if($relatedInitiatives->isNotEmpty())
      <section class="pm-section" aria-labelledby="related-initiatives-title">
        <span class="pm-kicker">Related initiatives</span>
        <h2 id="related-initiatives-title">More in {{ $initiative['kategori'] }}</h2>
        <div class="pm-grid three">
          @foreach($relatedInitiatives as $related)
            <a class="pm-card pm-related" href="{{ $related['detail_url'] }}"><i class="fa-solid fa-arrow-up-right-from-square pm-icon" aria-hidden="true"></i><span><h3>{{ $related['nama'] }}</h3><small>Explore {{ $related['kategori_penarafan'] ?? $related['kategori'] }} →</small></span></a>
          @endforeach
        </div>
      </section>
    @endif

    @yield('initiative-page-overrides')
  </div>
</main>
@endsection
