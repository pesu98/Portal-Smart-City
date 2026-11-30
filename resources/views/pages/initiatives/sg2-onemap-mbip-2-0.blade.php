{{-- OneMAP has its own map explorer while retaining the shared initiative page structure. --}}
@extends('pages.initiative-detail')

@php
    $pageStyles = ['css/parkmax.css', 'css/onemap-explorer.css'];
@endphp

@push('head')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="anonymous">
@endpush

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="anonymous" defer></script>
  <script src="{{ asset('js/onemap-explorer-data.js?v=' . filemtime(public_path('js/onemap-explorer-data.js'))) }}" defer></script>
  <script src="{{ asset('js/onemap-explorer.js?v=' . filemtime(public_path('js/onemap-explorer.js'))) }}" defer></script>
@endpush

@section('initiative-before-objectives')
  <section class="pm-section onemap-explorer" aria-labelledby="onemap-explorer-title">
    <div class="onemap-explorer-heading">
      <span class="pm-kicker">Interactive Map Explorer</span>
      <h2 id="onemap-explorer-title">Explore Iskandar Puteri</h2>
      <p>Discover selected locations, public facilities and spatial information across Iskandar Puteri through an interactive map.</p>
    </div>

    <div class="onemap-explorer-layout">
      <aside class="onemap-explorer-panel" aria-label="Map search and filters">
        <form class="onemap-search" id="onemap-search-form" role="search">
          <label for="onemap-location-search">Search locations</label>
          <div class="onemap-search-row">
            <input id="onemap-location-search" name="q" type="search" autocomplete="off" placeholder="Search by location name" aria-controls="onemap-search-results">
            <button type="submit" aria-label="Search locations"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><span>Search</span></button>
          </div>
        </form>

        <div class="onemap-search-results" id="onemap-search-results" aria-live="polite" hidden></div>

        <fieldset class="onemap-category-filters">
          <legend>Categories &amp; map legend</legend>
          <div id="onemap-category-list" class="onemap-category-list"></div>
        </fieldset>
      </aside>

      <div class="onemap-map-column">
        <div class="onemap-map-stage">
          <div id="onemap-map" class="onemap-map" role="application" aria-label="Interactive map of illustrative locations in Iskandar Puteri" tabindex="0"></div>
          <p id="onemap-map-status" class="onemap-map-status" role="status">Loading interactive map…</p>
        </div>
      </div>
    </div>

    <p class="onemap-disclaimer">Map locations and information displayed are for demonstration purposes only and may not represent official MBIP data.</p>
  </section>
@endsection

@section('initiative-page-overrides')
@endsection
