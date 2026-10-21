@extends('layouts.portal')
@php
$pageTitle = 'About Iskandar Puteri | Smart Iskandar Puteri';
$activePage = 'about';
$pageStyles = ['css/domain-themes.css', 'css/about.css'];
$domains = [
  ['governance', 'Governance', 'fa-landmark', 'Transparent, efficient public services.'],
  ['economy', 'Economy', 'fa-chart-line', 'Innovation and opportunity for business.'],
  ['living', 'Living', 'fa-house', 'A comfortable, safe everyday life.'],
  ['people', 'People', 'fa-users', 'Skills, inclusion and community.'],
  ['mobility', 'Mobility', 'fa-bicycle', 'Easier, cleaner ways to move.'],
  ['environment', 'Environment', 'fa-leaf', 'Protecting nature and resources.'],
  ['infrastructure', 'Infrastructure', 'fa-network-wired', 'Reliable, connected foundations.']
];
// Illustrative UI data only; these are not verified city statistics.
$cityStats = [
  ['value' => '350,000+', 'target' => 350000, 'decimals' => 0, 'suffix' => '+', 'label' => 'Total Population', 'icon' => 'fa-users', 'description' => 'People living in the city'],
  ['value' => '178.5 km²', 'target' => 178.5, 'decimals' => 1, 'suffix' => ' km²', 'label' => 'Land Area', 'icon' => 'fa-map-location-dot', 'description' => 'Total geographical area'],
  ['value' => '25', 'target' => 25, 'decimals' => 0, 'suffix' => '', 'label' => 'Residential Areas', 'icon' => 'fa-house', 'description' => 'Residential areas across the city'],
  ['value' => '7', 'target' => 7, 'decimals' => 0, 'suffix' => '', 'label' => 'Smart City Domains', 'icon' => 'fa-layer-group', 'description' => 'Domains supporting smart city development'],
];
@endphp
@section('content')

<main class="about-page">
  <section class="portal-page-hero portal-image-hero about-hero">
    <img src="{{ asset('images/iskandarputeri.png') }}" alt="Iskandar Puteri cityscape" fetchpriority="high">
    <div class="container about-hero-copy">
      
      <h1>Discover Smart<br><em>Iskandar Puteri</em></h1>
      <p>Building a smarter, more sustainable and liveable city through innovation, technology and community collaboration.</p>
      <a href="#smart-city" class="about-scroll portal-hero-scroll">Discover our city <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
    </div>
  </section>

  <div class="about-story" id="smart-city">
    <div class="about-story-stage container">
      <section class="about-definition" aria-labelledby="city-definition">
        <span class="about-kicker">Connected by possibility</span>
        <h2 id="city-definition">What is a<br><em>Smart City?</em></h2>
        <p>A smart city brings technology, data and people together to solve everyday urban challenges. Connected services help a city use resources wisely, protect its environment and improve quality of life.</p>
        <p>From easier access to public services to more efficient transport, the purpose is simple: a better place to live, work and grow.</p>
        <a class="about-source" href="https://www.mbip.gov.my/iskandar-puteri-mampan/smart-city">MBIP · Understanding smart cities ↗</a>
      </section>
      <div class="about-story-picture"><img src="{{ asset('images/smartcity.jpg') }}" alt="Smart city concept"></div>
      <section class="about-local" aria-labelledby="city-local">
        <span class="about-kicker">Our city, moving forward</span>
        <h2 id="city-local">Smart<br><em>Iskandar Puteri</em></h2>
        <p>Majlis Bandaraya Iskandar Puteri (MBIP) connects urban development with digital services, environmental responsibility and community participation.</p>
        <p>Seven smart city domains bring these priorities together—from governance and economic opportunity to everyday living, people, mobility, the environment and infrastructure.</p>
        <a href="{{ portal_url('domains.php') }}" class="about-link">Explore the seven domains <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
      </section>
    </div>
  </div>

  <section class="about-glance" aria-labelledby="glance-title" aria-describedby="glance-note">
    <div class="container">
      <div class="about-glance-heading">
        <span class="about-kicker">Our city in numbers</span>
        <h2 id="glance-title">Iskandar Puteri at a Glance</h2>
        <p>Discover key facts about Iskandar Puteri, from its population and urban landscape to its smart city development. These figures provide a simple overview of the city and its development priorities.</p>
      </div>
      <div class="about-glance-grid">
        @foreach($cityStats as $stat)
          <article class="about-glance-card">
            <i class="fa-solid {{ $stat['icon'] }}" aria-hidden="true"></i>
            <p class="about-glance-value">
              <span class="visually-hidden">{{ $stat['value'] }}</span>
              <span aria-hidden="true" data-glance-count="{{ $stat['target'] }}" data-decimals="{{ $stat['decimals'] }}" data-suffix="{{ $stat['suffix'] }}">{{ $stat['value'] }}</span>
            </p>
            <h3>{{ $stat['label'] }}</h3>
            <p class="about-glance-description">{{ $stat['description'] }}</p>
          </article>
        @endforeach
      </div>
      <p class="about-glance-note" id="glance-note">Note: Figures shown are illustrative dummy data for demonstration purposes only.</p>
    </div>
  </section>

  <section class="about-gallery" aria-labelledby="gallery-title">
    <div class="about-gallery-stage container">
      <div class="about-gallery-heading" data-about-reveal="up"><span class="about-kicker">Smart Iskandar Puteri / In everyday life</span>
        <h2 id="gallery-title">Connect. Participate. <em>Thrive.</em></h2>
        <p>Technology creates possibilities. People and places give them purpose.</p>
      </div>
      <div class="about-gallery-grid">
        @foreach(
          [
            [['smart.jpg', 'City architecture'], ['sinf.jpg', 'Digital infrastructure'], ['Iskandar-Puteri.jpeg', 'Iskandar Puteri cityscape']],
            [['people.jpg', 'Drone technology'], ['spp.jpg', 'Smart People illustration'], ['living.jpg', 'Rainwater collection system']],
            [['sme.jpg', 'Sustainability illustration'], ['sm.webp', 'Smart mobility'], ['sliv.jpg', 'Smart Living illustration']]
          ] as $column => $photos
        )
          <div class="about-photo-column">
            <div class="about-photo-window">
              @foreach($photos as $photoIndex => [$file, $alt])<img src="{{ asset('images/' . ($file)) }}" alt="{!! $alt !!}" loading="lazy" class="about-photo" data-photo-index="{{ $photoIndex }}">@endforeach
            </div><span>{!! ['Connected city', 'Empowered communities', 'Sustainable living'][$column] !!}</span>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <section class="about-vision about-vision-location" aria-labelledby="vision-title">
    <div class="container about-vision-inner">
      <div class="about-vision-content">
        <div data-about-reveal="left"><span class="about-kicker">Vision &amp; objectives</span>
          <h2 id="vision-title">A smarter city.<br><em>A shared future.</em></h2>
          <blockquote lang="ms">“Bandar Raya Pintar, Mampan dan Sejahtera”</blockquote>
        </div>
        <div class="about-objectives">
          @foreach([['fa-city', 'Liveable communities', 'Support a peaceful, welcoming and competitive environment for residents.'], ['fa-leaf', 'Sustainable development', 'Bring planning and city services together to meet community needs.'], ['fa-laptop', 'Better public services', 'Apply technology to make municipal services more efficient and responsive.'], ['fa-handshake', 'Opportunity & trust', 'Encourage investment and strengthen integrity in city management.']] as [$icon, $title, $copy])
            <article data-about-reveal="up"><i class="fa-solid {!! $icon !!}" aria-hidden="true"></i>
              <div>
                <h3>{!! $title !!}</h3>
                <p>{!! $copy !!}</p>
              </div>
            </article>
          @endforeach
        </div>
      </div>
      <div class="about-vision-image about-vision-map" data-about-reveal="right" role="region" aria-label="Map of Iskandar Puteri">
        <iframe title="Iskandar Puteri, Johor, Malaysia — interactive location map" src="https://www.openstreetmap.org/export/embed.html?bbox=103.54%2C1.38%2C103.69%2C1.53&amp;layer=mapnik&amp;marker=1.4523%2C103.6145" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
        <div class="about-map-label"><span class="about-map-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><div><strong>Iskandar Puteri</strong><small>Johor, Malaysia</small></div></div>
        <nav class="about-map-domains" aria-label="Explore smart city domains">
          <a href="{{ portal_url('smart-mobility.php') }}"><span class="about-map-dot about-map-dot-mobility" aria-hidden="true"></span>Smart Mobility</a>
          <a href="{{ portal_url('smart-environment.php') }}"><span class="about-map-dot about-map-dot-environment" aria-hidden="true"></span>Environment</a>
          <a href="{{ portal_url('smart-infrastructure.php') }}"><span class="about-map-dot" aria-hidden="true"></span>Infrastructure</a>
        </nav>
        <a class="about-map-open" href="https://www.openstreetmap.org/?mlat=1.4523&amp;mlon=103.6145#map=12/1.4523/103.6145" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>Open in Maps<span class="visually-hidden"> (opens in a new tab)</span></a>
      </div>
    </div>
  </section>

  <section class="about-framework" aria-labelledby="framework-title">
    <div class="container">
      <div class="about-framework-heading" data-about-reveal="up"><span class="about-kicker">One connected framework</span>
        <h2 id="framework-title">Seven domains. <em>One shared direction.</em></h2>
        <p>Explore how the portal connects city priorities with measures and action.</p>
      </div>
      <div class="about-domain-grid" data-about-reveal="up">
        @foreach($domains as [$key, $name, $icon, $description])
          <article class="about-domain-card domain-theme domain-{{ $key }}" aria-labelledby="about-domain-{{ $key }}">
            <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
            <h3 id="about-domain-{{ $key }}">Smart {{ $name }}</h3>
            <p>{{ $description }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>
</main>
<script src="{{ asset('js/about-scroll.js?v=' . (filemtime(public_path('js/about-scroll.js')))) }}" defer></script>
<script src="{{ asset('js/about-glance.js?v=' . filemtime(public_path('js/about-glance.js'))) }}" defer></script>

@endsection
