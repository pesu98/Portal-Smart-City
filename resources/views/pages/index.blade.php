@extends('layouts.portal')
@php
$pageTitle = 'Bandar Pintar Iskandar Puteri';
$activePage = 'home';
$pageStyles = ['css/home-scroll-story.css', 'css/home-partners.css'];
@endphp
@section('content')


<main class="home-page">
  <section class="portal-page-hero portal-image-hero hero reveal" aria-labelledby="hero-title">
    <div class="container hero-layout">
      <div class="hero-content">
        <p class="hero-eyebrow">Towards a smarter, sustainable and liveable city</p>
        <h1 id="hero-title">Smart City<br><span>Iskandar Puteri</span></h1>
        <p class="hero-description">Harnessing technology, innovation and sustainability to build a smarter future for our community.</p>
        <div class="hero-actions">
          <a class="home-hero-link portal-hero-scroll" href="#about">Explore our smart city <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
        </div>
      </div>
    </div>
  </section>



  <section class="intro-section section-pad reveal" id="about" aria-labelledby="smart-city-title">
    <div class="container intro-layout">
      <div class="intro-copy reveal">
        <span class="eyebrow">A better way to live</span>
        <h2 id="smart-city-title">What is a <span>Smart City?</span></h2>
        <p>A smart city uses technology, data and innovation to improve quality of life, public services and urban sustainability. In Iskandar Puteri, this concept is implemented through smart city domains, initiatives and strategic collaborations that support a more connected, efficient and sustainable city.</p>
        <div class="intro-stats" id="kpis" role="group" aria-label="Smart city statistics">
          <article class="card kpi-card intro-stat">
            <strong data-count="7">7</strong>
            <h3>Domains</h3>
          </article>
          <article class="card kpi-card intro-stat">
            <strong data-count="24">24</strong>
            <h3>Initiatives</h3>
          </article>
          <article class="card kpi-card intro-stat">
            <strong data-count="12">12</strong>
            <h3>Partners</h3>
          </article>
        </div>
        <a class="btn solid-button glass-button" href="#journey">Learn More <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
      </div>
      <div class="city-slideshow reveal" role="region" aria-roledescription="carousel" aria-label="Smart city images">
        <div class="city-illustration" id="city-slides">
          <div class="city-slide-track">
            @for($slide = 1; $slide <= 6; $slide++)
              <img class="city-slide{!! $slide === 1 ? ' is-active' : '' !!}" src="{{ asset('images/smart' . ($slide === 1 ? '' : $slide) . '.jpg') }}" alt="Iskandar Puteri smart city view {!! $slide !!}" {!! $slide === 1 ? '' : ' aria-hidden="true"' !!}>
            @endfor
          </div>
        </div>
        <div class="city-slideshow-controls" hidden>
          <div class="city-dots" role="group" aria-label="Choose an image">
            @for($slide = 1; $slide <= 6; $slide++)
              <button class="city-dot{!! $slide === 1 ? ' is-active' : '' !!}" type="button" aria-label="Show image {!! $slide !!} of 6" aria-controls="city-slides" {!! $slide === 1 ? ' aria-current="true"' : '' !!}></button>
            @endfor
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="journey-section section-pad reveal" id="journey" aria-labelledby="journey-title">
    <div class="container journey-layout">
      <div class="journey-copy reveal"><span class="eyebrow">Johor's path forward</span>
        <h2 id="journey-title">Johor Smart City Blueprint Roadmap 2022–2030</h2>
        <p>The roadmap guides smart city development across four phases, from blueprint preparation and planning to implementation, monitoring and continuous improvement.</p><a class="btn solid-button glass-button" href="https://www.mbip.gov.my/en/iskandar-puteri-mampan/smart-city">Learn More <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
      </div>
      <ol class="timeline reveal" aria-label="Johor Smart City Blueprint roadmap phases">
        <li><span class="phase-year">2021–2022</span><span class="timeline-dot"></span><strong>Phase 1</strong><small>Mobilisation and blueprint preparation</small></li>
        <li><span class="phase-year">2022–2023</span><span class="timeline-dot"></span><strong>Phase 2</strong><small>Smart city planning and programme design</small></li>
        <li class="is-current" aria-current="step"><span class="phase-year">2023–2026</span><span class="timeline-dot" aria-hidden="true"></span><strong>Phase 3</strong><small>Implementation, coordination and monitoring</small><span class="phase-current-label">Current phase</span></li>
        <li><span class="phase-year">2026–2030</span><span class="timeline-dot"></span><strong>Phase 4</strong><small>Review, outcome assessment and improvement</small></li>
      </ol>
    </div>
  </section>

  <section class="city-scroll-story" aria-labelledby="city-story-title">
    <div class="city-story-stage">
      <div class="city-story-photos" aria-hidden="true">
        <img class="city-story-second" src="{{ asset('images/Iskandar-Puteri.jpeg') }}" alt="" loading="lazy">
      </div>
      <svg class="city-story-mask" viewBox="0 0 1200 700" preserveAspectRatio="none" aria-hidden="true">
        <defs>
          <mask id="city-word-mask" maskUnits="userSpaceOnUse" x="-18000" y="-18000" width="36000" height="36000">
            <rect x="-18000" y="-18000" width="36000" height="36000" fill="white" />
            <g class="city-story-letters" fill="black" text-anchor="middle" font-family="Arial, sans-serif" font-weight="900" font-size="142">
              <text x="600" y="300" textLength="1050" lengthAdjust="spacingAndGlyphs">ISKANDAR</text>
              <text x="600" y="445" textLength="770" lengthAdjust="spacingAndGlyphs">PUTERI</text>
            </g>
          </mask>
        </defs>
        <rect width="1200" height="700" fill="var(--story-surface)" mask="url(#city-word-mask)" />
      </svg>
      <h2 id="city-story-title">Our city, connected</h2>
      <span class="visually-hidden">Iskandar Puteri</span>
      <div class="city-story-cards">
        <article class="city-story-card"><i class="fa-solid fa-users" aria-hidden="true"></i><strong>647,202</strong>
          <h3>Population</h3>
        </article>
        <article class="city-story-card"><i class="fa-solid fa-map" aria-hidden="true"></i><strong>402 <span class="city-story-unit">km²</span></strong>
          <h3>City Area</h3>
        </article>
      </div>
    </div>
  </section>
  <script src="{{ asset('js/home-scroll-story.js?v=' . (filemtime(public_path('js/home-scroll-story.js')))) }}" defer></script>

  <section class="initiatives-section section-pad reveal" id="initiatives" aria-labelledby="initiatives-title">
    <div class="container section-heading reveal"><span class="eyebrow">Ideas in action</span>
      <h2 id="initiatives-title">Featured Initiatives</h2>
      <p>A closer look at programmes supporting smarter urban services.</p>
    </div>
    <div class="initiative-slider" role="region" aria-label="Featured initiatives carousel">
      <button class="initiative-arrow initiative-prev" type="button" aria-label="Previous initiative" aria-controls="initiative-track" hidden><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
      <div class="initiative-grid initiative-track" id="initiative-track" tabindex="0" aria-label="Initiative cards, scroll horizontally to explore">
        <div class="initiative-slide">
          <article class="card initiative-card h-100">
            <div class="initiative-image-frame">
              <div class="initiative-image initiative-image-one" role="img" aria-label="MBIP city council building"></div>
            </div>
            <div class="initiative-body">
              <div class="initiative-meta"><span>Smart Government</span><span class="status badge rounded-pill">Ongoing</span></div>
              <h3>Iskandar Puteri Command and Control Centre</h3>
              <p>Bringing city information together to support faster, better informed services.</p>
            </div>
          </article>
        </div>
        <div class="initiative-slide">
          <article class="card initiative-card h-100">
            <div class="initiative-image-frame">
              <div class="initiative-image initiative-image-two" role="img" aria-label="City road and traffic"></div>
            </div>
            <div class="initiative-body">
              <div class="initiative-meta"><span>Smart Mobility</span><span class="status badge rounded-pill">Ongoing</span></div>
              <h3>ParkMax@MBIP Smart Parking</h3>
              <p>Making parking more convenient through digital parking payments, e-coupon purchases and balance management.</p>
              <a href="{{ portal_url('parkmax.php') }}" class="stretched-link" aria-label="Explore ParkMax@MBIP Smart Parking">Explore initiative <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
          </article>
        </div>
        <div class="initiative-slide">
          <article class="card initiative-card h-100">
            <div class="initiative-image-frame">
              <img class="initiative-image" src="{{ asset('images/sme.jpg') }}" alt="Illustration of greenery and sustainable technology held in hands" loading="lazy" width="573" height="349">
            </div>
            <div class="initiative-body">
              <div class="initiative-meta"><span>Smart Environment</span><span class="status badge rounded-pill">Featured</span></div>
              <h3>Smart Green Spaces (IPAC)</h3>
              <p>Supporting smarter management of green spaces and urban sustainability in Iskandar Puteri.</p>
            </div>
          </article>
        </div>
        <div class="initiative-slide">
          <article class="card initiative-card h-100">
            <div class="initiative-image-frame">
              <div class="initiative-image initiative-image-economy" role="img" aria-label="Illustration of a waterfront city development"></div>
            </div>
            <div class="initiative-body">
              <div class="initiative-meta"><span>Smart Economy</span><span class="status badge rounded-pill">Featured</span></div>
              <h3>Digital Innovation Hub</h3>
              <p>Supporting innovation, entrepreneurship and emerging technologies to stimulate economic growth in Iskandar Puteri.</p>
            </div>
          </article>
        </div>

        <div class="initiative-slide">
          <article class="card initiative-card h-100">
            <div class="initiative-image-frame"><img class="initiative-image" src="{{ asset('images/people.jpg') }}" alt="Camera drone in flight" loading="lazy" width="738" height="414"></div>
            <div class="initiative-body">
              <div class="initiative-meta"><span>Smart People</span></div>
              <h3>Iskandar Robotics and Drone Zone (DRZ)</h3>
              <p>Empowering the community, especially students, through robotics, drones, coding and hands-on digital learning.</p>
            </div>
          </article>
        </div>
        <div class="initiative-slide">
          <article class="card initiative-card h-100">
            <div class="initiative-image-frame"><img class="initiative-image" src="{{ asset('images/sinf.jpg') }}" alt="Server infrastructure representing digital municipal systems" loading="lazy" width="576" height="427"></div>
            <div class="initiative-body">
              <div class="initiative-meta"><span>Smart Infrastructure</span></div>
              <h3>One Inventory MBIP</h3>
              <p>Digitising municipal asset information to improve operations and infrastructure management.</p>
            </div>
          </article>
        </div>
        <div class="initiative-slide">
          <article class="card initiative-card h-100">
            <div class="initiative-image-frame"><img class="initiative-image" src="{{ asset('images/living.jpg') }}" alt="Rainwater collection tanks beside a building" loading="lazy" width="400" height="280"></div>
            <div class="initiative-body">
              <div class="initiative-meta"><span>Smart Living</span></div>
              <h3>Smart Building Management System</h3>
              <p>Improving building efficiency through solar energy, utility monitoring, rainwater collection and smart lighting sensors.</p>
            </div>
          </article>
        </div>
      </div>
      <button class="initiative-arrow initiative-next" type="button" aria-label="Next initiative" aria-controls="initiative-track" hidden><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
    </div>
  </section>

  <section class="news-section section-pad reveal" id="news" aria-labelledby="news-title">
    <div class="container">
      <div class="section-heading news-heading reveal">
        <div><span class="eyebrow">What's happening</span>
          <h2 id="news-title">Latest News</h2>
          <p>News and developments from Iskandar Puteri Smart City.</p>
        </div><a class="btn solid-button glass-button" href="#news-list">View All News <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
      </div>
      <div class="news-showcase" id="news-list">
        <div class="news-featured reveal">
          <article class="card news-card news-featured-card h-100">
            <div class="news-image-frame"><span class="news-featured-badge"><i class="fa-solid fa-thumbtack" aria-hidden="true"></i> Featured</span>
              <div class="news-image news-image-1" role="img" aria-label="Green public transport in a city"></div>
              <p class="news-date"><i class="fa-regular fa-calendar"></i> 12 Apr 2025</p>
            </div>
            <div class="news-content">
              <h3 class="news-title">Iskandar Puteri Launches New Green Mobility Initiative</h3>
              <div class="news-bottom"><span>The Star</span><i class="fa-solid fa-arrow-right news-open-arrow" aria-hidden="true"></i></div>
            </div>
          </article>
        </div>
        <div class="news-carousel" role="region" aria-label="More news carousel">
          <div class="news-track" id="news-track" tabindex="0" aria-label="News cards, scroll horizontally to explore">
            <div class="news-slide">
              <article class="card news-card h-100">
                <div class="news-image-frame">
                  <div class="news-image news-image-2" role="img" aria-label="Solar panels near a city"></div>
                  <p class="news-date"><i class="fa-regular fa-calendar"></i> 8 Apr 2025</p>
                </div>
                <div class="news-content">
                  <h3 class="news-title">MBIP Partners with Industry for Sustainable Energy Solutions</h3>
                  <div class="news-bottom"><span>Bernama</span><i class="fa-solid fa-arrow-right news-open-arrow" aria-hidden="true"></i></div>
                </div>
              </article>
            </div>
            <div class="news-slide">
              <article class="card news-card h-100">
                <div class="news-image-frame">
                  <div class="news-image news-image-3" role="img" aria-label="Urban park and lake"></div>
                  <p class="news-date"><i class="fa-regular fa-calendar"></i> 2 Apr 2025</p>
                </div>
                <div class="news-content">
                  <h3 class="news-title">New Smart Park to Enhance Community Well-being</h3>
                  <div class="news-bottom"><span>Utusan Malaysia</span><i class="fa-solid fa-arrow-right news-open-arrow" aria-hidden="true"></i></div>
                </div>
              </article>
            </div>
            <div class="news-slide">
              <article class="card news-card h-100">
                <div class="news-image-frame">
                  <div class="news-image news-image-4" role="img" aria-label="Modern city skyline at sunset"></div>
                  <p class="news-date"><i class="fa-regular fa-calendar"></i> 28 Mar 2025</p>
                </div>
                <div class="news-content">
                  <h3 class="news-title">Iskandar Puteri Ranked Among Top Smart Cities in Malaysia</h3>
                  <div class="news-bottom"><span>The Edge Markets</span><i class="fa-solid fa-arrow-right news-open-arrow" aria-hidden="true"></i></div>
                </div>
              </article>
            </div>
          </div>
          <div class="news-carousel-controls" hidden>
            <button class="initiative-arrow news-prev" type="button" aria-label="Previous news" aria-controls="news-track"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
            <div class="city-dots news-dots" role="group" aria-label="Choose news position"></div>
            <button class="initiative-arrow news-next" type="button" aria-label="Next news" aria-controls="news-track"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="partners-section section-pad reveal" id="partners" aria-labelledby="partners-title">
    <div class="container section-heading reveal"><span class="eyebrow">Working together</span>
      <h2 id="partners-title">Strategic Partners</h2>
      <p>Collaboration helps turn a smart city vision into lasting change.</p>
    </div>
    @php
$partners = [
      ['1.jpg', 'ICT Johor'], ['2.png', 'Iskandar Regional Development Authority'],
      ['3.png', 'Johor'], ['4.png', 'Government of Malaysia'],
      ['logo2.png', 'Majlis Bandaraya Iskandar Puteri'],
      ['smartcitylogo.png', 'Smart City Iskandar Puteri'],
      ['5.jpg', 'Majlis Bandaraya Johor Bahru'], ['6.jpg', 'Majlis Perbandaran Kulai'],
      ['mbpg.png', 'Majlis Bandaraya Pasir Gudang'],
    ];
@endphp
    <div class="partner-carousel" role="region" aria-label="Strategic partner logos" aria-roledescription="carousel">
      <div class="partner-carousel-stage">
        @foreach($partners as [$image, $name])
          <div class="partner-carousel-item">
            <img src="{{ asset('images/' . (htmlspecialchars($image))) }}" alt="{!! htmlspecialchars($name) !!}" loading="lazy" decoding="async">
          </div>
        @endforeach
      </div>
    </div>
  </section>
</main>
<script src="{{ asset('js/home-partners.js?v=' . (filemtime(public_path('js/home-partners.js')))) }}" defer></script>
<script src="{{ asset('js/home-section-fade.js?v=' . (filemtime(public_path('js/home-section-fade.js')))) }}" defer></script>


@endsection
