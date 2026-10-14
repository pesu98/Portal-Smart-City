@extends('layouts.portal')
@php
$pageTitle = 'Smart City Domains | Smart Iskandar Puteri';
$activePage = 'domains';
$pageStyles = ['css/domains.css', 'css/domain-themes.css'];
$domains = [
  ['governance', 'Smart Governance', 'fa-landmark', 'Transparent, efficient and responsive governance for a better tomorrow.', ['Digital public services', 'Open data and transparency', 'Community participation']],
  ['economy', 'Smart Economy', 'fa-chart-line', 'A vibrant, innovative and inclusive economy that creates opportunities.', ['Digital innovation', 'Entrepreneurship', 'Business and industry collaboration']],
  ['living', 'Smart Living', 'fa-house-chimney', 'Safe, healthy and inclusive communities with a high quality of life.', ['Building efficiency', 'Community well-being', 'Safe and accessible neighbourhoods']],
  ['people', 'Smart People', 'fa-graduation-cap', 'Empowered, skilled and connected communities driving positive change.', ['Digital literacy', 'Robotics and drone learning', 'Inclusive community engagement']],
  ['mobility', 'Smart Mobility', 'fa-train-subway', 'Seamless, safe and sustainable mobility for a more connected city.', ['Smart parking', 'Connected transport', 'Accessible and sustainable travel']],
  ['environment', 'Smart Environment', 'fa-leaf', 'A cleaner, greener and more resilient environment for future generations.', ['Clean energy', 'Resource efficiency', 'Environmental resilience']],
  ['infrastructure', 'Smart Infrastructure', 'fa-gears', 'Robust and intelligent infrastructure for a sustainable, future-ready city.', ['Connected city systems', 'Intelligent traffic management', 'Utility monitoring']],
];
@endphp
@section('content')


<main class="domains-page">
  <section class="portal-page-hero portal-image-hero domains-hero reveal" aria-labelledby="domains-title">
    <div class="container domains-hero-layout">
      <div class="domains-hero-copy">
        @include('partials.breadcrumb', ['items' => [['Domains', null]], 'includeHome' => false])
        <p class="hero-eyebrow">Our focus areas</p>
        <h1 id="domains-title">Smart City<br><span>Domains</span></h1>
        <p>Explore the key areas shaping a smarter, more sustainable and liveable Iskandar Puteri, from innovation and connectivity to sustainability and community well-being.</p><a class="portal-hero-scroll" href="#page-content">Explore smart city domains <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
      </div>
    </div>
  </section>

  <section class="domains-overview reveal" aria-labelledby="domains-overview-title" id="page-content">
    <div class="container">
      <div class="domains-intro">
        <div class="section-heading">
          <span class="eyebrow">Seven domains. One connected city.</span>
          <h2 id="domains-overview-title">What are Smart City Domains?</h2>
          <p>Smart City Domains organise the development of Smart Iskandar Puteri into key focus areas. Together, they help us measure progress, identify opportunities and guide initiatives towards a smarter, more sustainable and liveable city.</p>
        </div>
        <div class="domains-illustration" aria-hidden="true">
          <img src="{{ asset('images/domains-illustration.png') }}" alt="">
        </div>
      </div>
      <div class="domain-grid" id="domain-grid">
        @foreach($domains as [$key, $name, $icon, $description, $areas])
          <a class="domain-card domain-{!! $key !!}" href="{{ portal_url((in_array($key, ['governance', 'economy', 'living', 'people', 'mobility', 'environment', 'infrastructure'], true) ? 'smart-' . $key . '.php' : 'domain-indicators.php?domain=' . $key)) }}">
            <div class="domain-card-content">
              <span class="domain-icon"><i class="fa-solid {!! $icon !!}" aria-hidden="true"></i></span>
              <h3>{!! $name !!}</h3>
              <p>{!! $description !!}</p>
              <span class="domain-card-action"><span>Discover domain indicators</span><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></span>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </section>
</main>
<script src="{{ asset('js/domain-transition.js?v=' . (filemtime(public_path('js/domain-transition.js')))) }}" defer></script>


@endsection
