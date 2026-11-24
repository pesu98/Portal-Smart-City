@extends('layouts.portal')
@php
$pageTitle = $initiative['nama'].' | Smart City Iskandar Puteri';
$activePage = 'initiatives';
$pageStyles = ['css/parkmax.css'];
$hasPublicLink = $initiative['pautan_akses'] === 'Awam' && $initiative['pautan_url'];
@endphp
@section('content')
<main class="parkmax-page">
  <section class="pm-hero" style="background-image:linear-gradient(90deg,#052941ed,#05294170 65%,#05294120)"><div class="container">
    @include('partials.breadcrumb', ['items' => [['Initiatives', route('initiatives')], [$initiative['nama'], null]], 'includeHome' => false])
    <div class="pm-hero-grid"><div class="pm-hero-copy">
      <span class="pm-kicker">{{ $initiative['kategori'] }}</span><h1>{{ $initiative['nama'] }}</h1>
      @if($initiative['ringkasan'])<p>{{ $initiative['ringkasan'] }}</p>@endif
      <div class="pm-badges"><a href="{{ route('smart-'.$initiative['domain_slug']) }}">{{ $initiative['kategori'] }}</a><span class="pm-status">{{ $initiative['status'] }}</span></div>
      <div class="pm-actions">@if($initiative['kaitan_indikator'])<a class="pm-button" href="#related-indicators">Kaitan indikator <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>@endif<a class="pm-button pm-outline" href="{{ route('initiatives') }}">Kembali ke inisiatif</a></div>
    </div>
    @if($initiative['images'])<div class="pm-hero-art">@foreach($initiative['images'] as $image)<figure><img src="{{ asset($image['path']) }}" alt="{{ $image['caption'] }}" loading="lazy"><figcaption>{{ $image['caption'] }}</figcaption></figure>@endforeach</div>@endif
    </div>
  </div></section>
  <div class="container pm-content">
    <div class="pm-overview-grid">
      @if($initiative['keterangan'] || $initiative['ringkasan'])<section class="pm-card"><span class="pm-kicker">Ringkasan inisiatif</span><h2>{{ $initiative['nama'] }}</h2>@if($initiative['keterangan'])<p>{{ $initiative['keterangan'] }}</p>@elseif($initiative['ringkasan'])<p>{{ $initiative['ringkasan'] }}</p>@endif<div class="pm-tags"><span>{{ $initiative['kategori'] }}</span><span>{{ $initiative['fasa'] }}</span></div></section>@endif
      <section class="pm-card"><span class="pm-kicker">Maklumat pelaksanaan</span><h2 class="visually-hidden">Maklumat pelaksanaan</h2><dl class="pm-details">
        @foreach(['Jabatan / agensi' => $initiative['jabatan'], 'Fasa' => $initiative['fasa'], 'Status' => $initiative['status'], 'Tahun siap' => $initiative['tahun_siap']] as $label => $value)
          @if($value !== null && $value !== '')<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endif
        @endforeach
        {{-- TODO: Verify the DDMS share URL for SG7 before relying on it. --}}
        @if($hasPublicLink)<div><dt>Pautan</dt><dd><a href="{{ $initiative['pautan_url'] }}" target="_blank" rel="noopener noreferrer">{{ $initiative['pautan_akses'] }}</a></dd></div>@endif
      </dl></section>
    </div>
    @if($initiative['ciri_utama'])<section class="pm-section"><span class="pm-kicker">Ciri utama</span><h2>{{ $initiative['nama'] }}</h2><div class="pm-grid four">@foreach($initiative['ciri_utama'] as $feature)<article class="pm-card"><i class="fa-solid fa-check pm-icon" aria-hidden="true"></i><h3>{{ $feature }}</h3></article>@endforeach</div></section>@endif
    @if($initiative['komponen'])
      <section class="pm-section">
        <span class="pm-kicker">Komponen inisiatif</span>
        <h2>Komponen dan maklumat</h2>
        <div class="pm-grid four">
          @foreach($initiative['komponen'] as $component)
            <article class="pm-card">
              <i class="fa-solid fa-layer-group pm-icon" aria-hidden="true"></i>
              @if($component['jenis'])<small>{{ $component['jenis'] }}</small>@endif
              @if($component['nama'])<h3>{{ $component['nama'] }}</h3>@endif
              @if($component['nilai'] !== null && $component['nilai'] !== '')
                <p>{{ $component['nilai'] }}@if($component['unit']) {{ $component['unit'] }}@endif</p>
              @endif
              @if($component['catatan'])<p>{{ $component['catatan'] }}</p>@endif
            </article>
          @endforeach
        </div>
      </section>
    @endif
    @if($initiative['images'])<section class="pm-section pm-preview"><span class="pm-kicker">Gambar bukti</span><h2>{{ $initiative['nama'] }}</h2><div class="pm-preview-stage">@foreach($initiative['images'] as $image)<figure><img src="{{ asset($image['path']) }}" alt="{{ $image['caption'] }}" loading="lazy"><figcaption>{{ $image['caption'] }}</figcaption></figure>@endforeach</div></section>@endif
    @if($initiative['kaitan_indikator'])<section class="pm-section" id="related-indicators"><span class="pm-kicker">Kaitan indikator</span><h2>Indikator berkaitan</h2><div class="pm-card"><p>{{ $initiative['kaitan_indikator'] }}</p></div></section>@endif
    @if($hasPublicLink)<section class="pm-section"><span class="pm-kicker">Pautan awam</span><h2>{{ $initiative['nama'] }}</h2><a class="pm-button" href="{{ $initiative['pautan_url'] }}" target="_blank" rel="noopener noreferrer">{{ $initiative['pautan_akses'] }} <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a></section>@endif
  </div>
</main>
@endsection
