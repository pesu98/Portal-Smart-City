@extends('layouts.portal')
@php
$pageTitle = 'ParkMax@MBIP Smart Parking | Smart Iskandar Puteri';
$activePage = 'parkmax';
$pageStyles = ['css/parkmax.css'];
$parkmaxIndicator = config('workbook_indicators.records')[8] ?? null;
@endphp
@push('scripts')
<script src="{{ asset('js/parkmax-preview.js?v=' . filemtime(public_path('js/parkmax-preview.js'))) }}" defer></script>
@endpush
@section('content')

<main class="parkmax-page">
<section class="pm-hero"><div class="container">
@include('partials.breadcrumb', ['items' => [['Initiatives', 'initiatives.php'], ['ParkMax@MBIP', null]], 'includeHome' => false])
<div class="pm-hero-grid"><div class="pm-hero-copy"><span class="pm-kicker">Smart Mobility Initiative</span><h1>ParkMax@MBIP<br>Smart Parking</h1><p>A digital smart parking solution that makes parking payment, e-coupon purchase and balance checking easier, faster and more convenient for users in Iskandar Puteri.</p><div class="pm-badges"><a href="{{ portal_url('smart-mobility.php') }}">Smart Mobility</a><span class="pm-status">● Ongoing</span></div></div>
<div class="pm-hero-art">@include('partials.parkmax-phone', ['screen' => 'Dashboard'])@include('partials.parkmax-parking')<div class="pm-payment-toast" role="status" aria-live="polite" aria-atomic="true"><i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i><span><strong>Payment successful</strong><small>Parking paid via app · Preview</small></span></div></div>
</div></div></section>
<div class="container pm-content">
<div class="pm-overview-grid"><section class="pm-card"><span class="pm-kicker">Initiative overview</span><h2>Parking made digital</h2><p>ParkMax@MBIP is a digital parking application that supports smart mobility in Iskandar Puteri. It lets users pay parking charges online, buy e-coupons and check their parking balance conveniently from a mobile device, making everyday parking simpler and more accessible.</p><div class="pm-tags"><span>Smart Mobility</span><span>Digital Services</span><span>Mobile App</span></div></section>
<section class="pm-card"><span class="pm-kicker">Initiative details</span><h2 class="visually-hidden">Initiative details</h2><dl class="pm-details"><div><dt>Status</dt><dd>Operating</dd></div><div><dt>Year</dt><dd>2024</dd></div><div><dt>Domain</dt><dd>Smart Mobility</dd></div><div><dt>Related indicators</dt><dd><div class="pm-indicator-links"><a class="pm-indicator-link" href="{{ route('indicators.show', ['number' => 8]) }}"><span><strong>IND-08</strong><span>{{ $parkmaxIndicator['name_en'] ?? 'Indicator 8' }}</span></span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div></dd></div></dl></section></div>
<section class="pm-section pm-key-features"><span class="pm-kicker">Key features</span><h2>Everything parking, in one app</h2><div class="pm-grid four">@foreach([['credit-card','Digital Parking Payment','Pay parking charges digitally through your mobile device.'],['ticket','E-Coupon Purchase','Buy e-coupons and use them for parking when needed.'],['wallet','Balance Check','Check your parking balance conveniently from your phone.'],['mobile-screen-button','User-Friendly Mobile Access','Access everyday parking services wherever you are.']] as [$icon,$name,$text])<article class="pm-card pm-feature-card"><i class="fa-solid fa-{!! $icon !!} pm-icon" aria-hidden="true"></i><h3>{!! $name !!}</h3><p>{!! $text !!}</p></article>@endforeach</div></section>
<section class="pm-section"><span class="pm-kicker">Objectives / Benefits</span><h2>Why ParkMax@MBIP matters</h2><div class="pm-grid four pm-benefits">@foreach([['user-check','Improve user convenience','Make parking payments and balance checks easier to manage.'],['layer-group','Reduce manual parking processes','Move payment and coupon handling from paper to digital.'],['city','Support digital city services','Bring practical digital services into everyday city life.'],['route','Encourage efficient urban mobility','Help drivers manage parking with fewer manual steps.']] as [$icon,$name,$text])<article class="pm-card"><i class="fa-solid fa-{!! $icon !!} pm-icon" aria-hidden="true"></i><h3>{!! $name !!}</h3><p>{!! $text !!}</p></article>@endforeach</div></section>
<section class="pm-section pm-preview"><span class="pm-kicker">Interface preview</span><h2 id="pm-app-preview-title">App Preview</h2><p>ParkMax app screens showing the available services and parking journey.</p><div class="pm-preview-stage pm-preview-carousel" data-parkmax-preview role="region" aria-roledescription="carousel" aria-labelledby="pm-app-preview-title" tabindex="0">@php($previewScreens = [['Home', 'photo_1_2026-11-27_15-21-11.jpg'], ['Manage Vehicles', 'photo_2_2026-11-27_15-21-11.jpg'], ['Parking', 'photo_3_2026-11-27_15-21-11.jpg'], ['Other Services', 'photo_4_2026-11-27_15-21-11.jpg'], ['Account Settings', 'photo_5_2026-11-27_15-21-11.jpg']])@foreach($previewScreens as [$screen, $image])<figure class="pm-preview-slide {{ $loop->first ? 'is-current' : ($loop->iteration === 2 ? 'is-next' : ($loop->last ? 'is-prev' : ($loop->iteration === 3 ? 'is-far-next' : 'is-far-prev'))) }}" data-preview-slide role="button" aria-label="Show {{ $screen }} screen" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-hidden="{{ $loop->first ? 'false' : 'true' }}" tabindex="{{ $loop->first ? '0' : '-1' }}"><div class="pm-phone pm-preview-real-screen"><img src="{{ asset('images/' . $image) }}" alt="ParkMax {{ $screen }} app screen" loading="lazy"></div><figcaption>{{ $screen }}</figcaption></figure>@endforeach</div></section>
<section class="pm-section pm-download" aria-labelledby="pm-download-title">
    <span class="pm-kicker">Get the app</span>
    <h2 id="pm-download-title">Download ParkMax</h2>
    <p>Choose your app store. Listed as ParkMax @ JOHOR.</p>
    <div class="pm-store-grid">
        <a class="pm-store-card" href="https://play.google.com/store/apps/details?id=my.com.southmax.parkmax" target="_blank" rel="noopener noreferrer" aria-label="Download ParkMax on Google Play (opens in a new tab)">
            <svg class="pm-store-logo" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><path fill="#32bbff" d="M7 5 27 24 7 43Z"/><path fill="#00d26a" d="M7 5c1-1 2-1 4 0l25 14-9 5Z"/><path fill="#ffce00" d="m27 24 9-5 6 3c2 1 2 3 0 4l-6 3Z"/><path fill="#ff474c" d="m7 43 20-19 9 5-25 14c-2 1-3 1-4 0Z"/></svg>
            <span class="pm-store-copy"><small>GET IT ON</small><strong>Google Play</strong><span>For Android</span></span>
            <svg class="pm-store-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M6 6h12v12"/></svg>
        </a>
        <a class="pm-store-card" href="https://apps.apple.com/my/app/parkmax-johor/id6474522003" target="_blank" rel="noopener noreferrer" aria-label="Download ParkMax on the App Store (opens in a new tab)">
            <svg class="pm-store-logo" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M17.05 12.04c.03 3.16 2.77 4.21 2.8 4.22-.02.07-.44 1.5-1.45 2.98-.88 1.28-1.8 2.55-3.24 2.58-1.42.03-1.88-.84-3.5-.84s-2.13.81-3.47.87c-1.39.05-2.45-1.39-3.34-2.66C3.04 16.6 1.66 11.87 3.52 8.65a5.17 5.17 0 0 1 4.37-2.66c1.36-.03 2.65.92 3.49.92.83 0 2.39-1.14 4.02-.97.68.03 2.6.27 3.83 2.06-.1.06-2.29 1.33-2.27 4.04M14.4 4.2c.74-.9 1.24-2.15 1.1-3.4-1.06.04-2.35.7-3.11 1.6-.68.79-1.28 2.06-1.12 3.27 1.18.09 2.38-.6 3.13-1.47"/></svg>
            <span class="pm-store-copy"><small>Download on the</small><strong>App Store</strong><span>For iPhone &amp; iPad</span></span>
            <svg class="pm-store-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18 18 6M6 6h12v12"/></svg>
        </a>
    </div>
</section>
<section class="pm-section"><span class="pm-kicker">Related initiatives</span><h2>More in Smart Mobility</h2><div class="pm-grid three">@foreach([['traffic-light','Intelligent Traffic Light System'],['charging-station','EV Charging Stations'],['bicycle','Bicycle Lane Lighting']] as [$icon,$name])<a class="pm-card pm-related" href="{{ portal_url('smart-mobility.php') }}"><i class="fa-solid fa-{!! $icon !!} pm-icon" aria-hidden="true"></i><span><h3>{!! $name !!}</h3><small>Explore Smart Mobility →</small></span></a>@endforeach</div></section>
</div></main>


@endsection
