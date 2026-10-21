@extends('layouts.portal')
@php
$pageTitle = 'Smart City Governance | Smart Iskandar Puteri';
$activePage = 'governance';
$pageStyles = ['css/about-governance.css'];
@endphp
@section('content')

<main class="ag-page">
  <section class="portal-page-hero portal-image-hero ag-hero">
    <img class="governance-hero-photo" src="{{ asset('images/hero-gov.jpg?v=' . (filemtime(public_path('images/hero-gov.jpg')))) }}" alt="" fetchpriority="high">
    <div class="container">

      <span class="ag-label">Working together for a smarter city</span>
      <h1>Smart City<br><span>Governance</span></h1>
      <p>MBIP's Smart City Unit connects planning, technology and collaboration to address urban challenges and improve residents' quality of life.</p><a class="portal-hero-scroll" href="#page-content">Explore our governance <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
    </div>
  </section>
  <section class="container ag-section ag-overview" aria-labelledby="overview-title" id="page-content">
    <div><span class="ag-label">Governance overview</span>
      <h2 id="overview-title">A shared direction.<br><em>Coordinated action.</em></h2>
      <p>The Unit Bandar Pintar (Smart City Unit) of Majlis Bandaraya Iskandar Puteri guides smart city planning and development under the supervision of the Mayor.</p>
      <p>The unit coordinates, facilitates, implements and monitors initiatives with departments and partners. Its work connects technology with urban needs to support better public services and quality of life.</p>
      <a class="ag-source" href="https://www.mbip.gov.my/pengurusan/jabatan-bahagian-unit?id=38">Read MBIP’s Smart City Unit profile ↗</a>
    </div>
    <figure><img src="{{ asset('images/mbip.jpeg') }}" alt="Majlis Bandaraya Iskandar Puteri" loading="lazy">
      <figcaption><img src="{{ asset('images/logo2.png') }}" alt="MBIP logo">Majlis Bandaraya Iskandar Puteri</figcaption>
    </figure>
  </section>
  <section class="ag-tint ag-section ag-structure-section ag-network-surface" aria-labelledby="structure-title">
    <div class="container">
      <div class="ag-heading"><span class="ag-label">Governance structure</span>
        <h2 id="structure-title">Connected leadership &amp; delivery</h2>
        <p>Select a node to explore its role.</p>
      </div>
      <div class="ag-chart">
        <div class="ag-chart-tier">
          <details class="ag-node ag-lead">
            <summary><i class="fa-solid fa-landmark" aria-hidden="true"></i><span>Mayor / MBIP Leadership<small>Direction &amp; oversight</small></span><span class="ag-plus" aria-hidden="true">+</span></summary>
            <p>Provides oversight of the Smart City Unit and the city’s smart development direction.</p>
          </details>
        </div>
        <div class="ag-chart-tier">
          <details class="ag-node ag-unit" open>
            <summary><i class="fa-solid fa-city" aria-hidden="true"></i><span>Smart City Unit<small>Planning &amp; coordination</small></span><span class="ag-plus" aria-hidden="true">+</span></summary>
            <p>Connects planning, implementation and monitoring across departments and partners, while supporting smart city policies and governance committees.</p>
          </details>
        </div>
        <div class="ag-chart-branches">
          @foreach(
            [
              ['fa-building', 'MBIP departments', 'Internal coordination', 'The unit coordinates with council departments on smart city projects, operations and service digitalisation.'],
              ['fa-landmark', 'Government agencies', 'Policy & project alignment', 'Coordination with public agencies connects local initiatives with wider smart city plans.'],
              ['fa-handshake', 'Private organisations & stakeholders', 'Project collaboration', 'The unit works with external stakeholders to coordinate smart city initiatives and assess suitable solutions.']
            ] as [$icon, $title, $subtitle, $description]
          )
            <details class="ag-node">
              <summary><i class="fa-solid {!! $icon !!}" aria-hidden="true"></i><span>{!! $title !!}<small>{!! $subtitle !!}</small></span><span class="ag-plus" aria-hidden="true">+</span></summary>
              <p>{!! $description !!}</p>
            </details>
          @endforeach
        </div>
      </div>
      <p class="ag-chart-note">Simplified coordination view. The lower nodes show collaboration groups, not formal reporting lines.</p>
    </div>
  </section>
  <section class="container ag-section" aria-labelledby="roles-title">
    <div class="ag-heading"><span class="ag-label">Roles &amp; responsibilities</span>
      <h2 id="roles-title">From direction to delivery</h2>
    </div>
    <div class="ag-roles">
      @foreach(
        [
          ['fa-compass', 'Strategic planning', 'Guide smart city development in line with relevant state and local plans.'],
          ['fa-network-wired', 'Digital infrastructure', 'Facilitate digital infrastructure and technology-enabled services.'],
          ['fa-laptop', 'Digital transformation', 'Support the digitalisation of council operations and public services.'],
          ['fa-chart-line', 'Data & analytics', 'Develop data resources and analytics to support informed planning and decisions.'],
          ['fa-handshake', 'Coordination & collaboration', 'Coordinate projects across council departments, government agencies, private organisations and other stakeholders.'],
          ['fa-list-check', 'Smart city monitoring', 'Coordinate and monitor initiatives and their implementation progress.'],
          ['fa-lightbulb', 'Innovation & technology', 'Study and evaluate technologies and innovative solutions suited to urban challenges.'],
          ['fa-landmark', 'Policies & governance', 'Support smart city policies, planning and the work of relevant governance committees.'],
          ['fa-display', 'Urban operations', 'Plan and manage IPCCC operations to support city monitoring and operational coordination.']
        ] as [$icon, $title, $description]
      )
        <article class="ag-card"><span class="ag-icon"><i class="fa-solid {!! $icon !!}" aria-hidden="true"></i></span>
          <h3>{!! $title !!}</h3>
          <p>{!! $description !!}</p>
        </article>
      @endforeach
    </div>
  </section>
  <section class="ag-section ag-initiative-section" aria-labelledby="initiatives-title">
    <div class="container">
    <div class="ag-heading"><span class="ag-label">Initiatives in focus</span>
      <h2 id="initiatives-title">Connecting governance with practical solutions</h2>
      <p>These examples appear in MBIP's Smart City Unit profile. They illustrate the scope of its work; their inclusion does not confirm current availability or implementation status.</p>
    </div>
    <div class="ag-initiatives">
      @foreach([
        ['fa-display', 'Iskandar Puteri Command and Control Centre (IPCCC)', 'City monitoring and operational coordination, bringing information together to support urban management.'],
        ['fa-mobile-screen-button', 'Super Apps for Greater JB', 'A shared access point for digital services from local authorities and agencies across Greater JB.'],
        ['fa-square-parking', 'Smart Parking', 'Digital parking payments as an example of technology-enabled public services.'],
        ['fa-bullhorn', 'Smart Digital Display', 'Digital displays for municipal information, traffic updates and public announcements.'],
        ['fa-database', 'Open Data Policy', 'Planned guidance for local authority data management, aligned with national and state policies.'],
        ['fa-recycle', 'Smart Deep Collection System (SDCS)', 'A proposed use of connected collection equipment and sensors to support waste monitoring.'],
      ] as [$icon, $title, $description])
        <article class="ag-card {{ $loop->first ? 'ag-initiative-featured' : 'ag-initiative-support' }}">
          @if($loop->first)
            <div class="ag-command-visual" aria-hidden="true">
              <svg viewBox="0 0 400 240" fill="none" focusable="false">
                <rect x="52" y="24" width="296" height="176" rx="18" />
                <path d="M52 58H348M176 200V218M224 200V218M146 218H254" />
                <path class="ag-visual-links" d="M108 102L200 146L294 94M108 166L200 146L280 174M200 146V84" />
                <circle class="ag-visual-hub" cx="200" cy="146" r="25" />
                <circle cx="200" cy="146" r="8" />
                <circle cx="108" cy="102" r="8" /><circle cx="294" cy="94" r="8" />
                <circle cx="108" cy="166" r="6" /><circle cx="280" cy="174" r="6" /><circle cx="200" cy="84" r="6" />
                <path d="M72 41H108M118 41H132M303 41H326" />
              </svg>
            </div>
          @endif
          <span class="ag-icon"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span>
          <h3>{{ $title }}</h3>
          <p>{{ $description }}</p>
        </article>
      @endforeach
    </div>
    <a class="ag-source" href="https://www.mbip.gov.my/pengurusan/jabatan-bahagian-unit?id=38">View the initiative descriptions in MBIP's official unit profile ↗</a>
    </div>
  </section>
  <section class="ag-tint ag-section ag-partner-section ag-network-surface" aria-labelledby="partners-title">
    <div class="container">
      <div class="ag-heading"><span class="ag-label">Strategic collaboration</span>
        <h2 id="partners-title">Progress through partnership</h2>
        <p>State direction and regional collaboration connect Iskandar Puteri to a wider smart city network.</p>
      </div>
      <div class="ag-partners">
        @foreach(
          [
            ['3.png', 'Johor State Government', 'The Johor Smart City Blueprint provides the state-level direction for local smart city development.'],
            ['2.png', 'Iskandar Regional Development Authority', 'Regional collaboration connects local smart city efforts across Iskandar Malaysia.'],
            ['5.jpg', 'Johor Bahru City Council', 'A fellow local authority in the Iskandar Malaysia Smart City network.'],
            ['6.jpg', 'Kulai Municipal Council', 'A fellow local authority contributing to the regional smart city network.']
          ] as [$logo, $name, $description]
        )
          <article class="ag-card">
            <div class="ag-logo"><img src="{{ asset('images/' . ($logo)) }}" alt="{!! $name !!} logo" loading="lazy"></div>
            <h3>{!! $name !!}</h3>
            <details class="ag-partner-details">
              <summary>Explore collaboration <span aria-hidden="true">+</span></summary>
              <div>
                <p>{!! $description !!}</p><a class="ag-source" href="https://www.mbip.gov.my/pengurusan/jabatan-bahagian-unit?id=38">Read MBIP’s collaboration overview ↗</a>
              </div>
            </details>
          </article>
        @endforeach
      </div>
      <a class="ag-source" href="https://www.mbip.gov.my/pengurusan/jabatan-bahagian-unit?id=38">Source: MBIP Smart City Unit · regional coordination ↗</a>
    </div>
  </section>
</main>
<script src="{{ asset('js/governance-motion.js?v=' . (filemtime(public_path('js/governance-motion.js')))) }}" defer></script>


@endsection
