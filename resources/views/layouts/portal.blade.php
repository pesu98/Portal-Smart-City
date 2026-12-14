
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script>
    try {
      document.documentElement.dataset.bsTheme = localStorage.getItem('portal-theme') === 'dark' ? 'dark' : 'light';
    } catch (_) {
      document.documentElement.dataset.bsTheme = 'light';
    }
    (() => {
      let requested = new URLSearchParams(window.location.search).get('lang');
      try {
        if (requested !== 'bm' && requested !== 'en') requested = localStorage.getItem('portal-language');
      } catch (_) {}
      const language = requested === 'bm' ? 'bm' : 'en';
      document.documentElement.dataset.portalLanguage = language;
      document.documentElement.lang = language === 'bm' ? 'ms' : 'en';
      try { localStorage.setItem('portal-language', language); } catch (_) {}
    })();
  </script>
  <meta name="description" content="Bandar Pintar Iskandar Puteri smart city portal">
  <title>{!! htmlspecialchars($pageTitle ?? 'Bandar Pintar Iskandar Puteri', ENT_QUOTES, 'UTF-8') !!}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="{{ asset('css/style.css?v=' . (filemtime(public_path('css/style.css')))) }}">
  @foreach($pageStyles ?? [] as $stylesheet)
    <link rel="stylesheet" href="{{ asset((htmlspecialchars($stylesheet, ENT_QUOTES, 'UTF-8')) . '?v=' . (filemtime(public_path($stylesheet)))) }}">
  @endforeach
  @stack('head')
  <link rel="stylesheet" href="{{ asset('css/breadcrumb.css?v=' . (filemtime(public_path('css/breadcrumb.css')))) }}">
  <link rel="stylesheet" href="{{ asset('css/page-heroes.css?v=' . (filemtime(public_path('css/page-heroes.css')))) }}">
  <link rel="stylesheet" href="{{ asset('css/filters.css?v=' . (filemtime(public_path('css/filters.css')))) }}">
  <link rel="stylesheet" href="{{ asset('css/portal-dark.css?v=' . filemtime(public_path('css/portal-dark.css'))) }}">
  <link rel="stylesheet" href="{{ asset('css/navbar-search.css?v=' . filemtime(public_path('css/navbar-search.css'))) }}">
  <link rel="stylesheet" href="{{ asset('css/responsive.css?v=' . filemtime(public_path('css/responsive.css'))) }}">
  @if($managedPageHeaderImageUrl ?? false)
    <style>
      body[data-managed-header-image] :is(main section.portal-page-hero, main .indicator-domain-hero, main .pm-hero, main .its-hero) {
        background-image: linear-gradient(90deg, rgba(5, 41, 65, .88), rgba(5, 41, 65, .58) 65%, rgba(5, 41, 65, .24)), var(--portal-managed-header-image) !important;
        background-size: cover !important;
        background-position: center !important;
        background-repeat: no-repeat !important;
      }
      body[data-managed-header-image] main section.portal-page-hero:is(.ag-hero, .portal-photo-hero)::after {
        background: transparent !important;
      }
      body[data-managed-header-image] main .indicator-domain-hero.domain-photo-hero::before {
        opacity: .14 !important;
        background-image: radial-gradient(rgba(255, 255, 255, .75) 1px, transparent 1.5px) !important;
        background-size: 24px 24px !important;
      }
      body[data-managed-header-image] :is(main section.portal-page-hero, main .indicator-domain-hero, main .pm-hero, main .its-hero) > :is(.portal-hero-photo, .domain-hero-photo, .governance-hero-photo, .its-hero-photo),
      body[data-managed-header-image] main section.portal-page-hero.about-hero > img { display: none !important; }
    </style>
  @endif
</head>

<body @if($managedPageHeaderImageUrl ?? false) data-managed-header-image style="--portal-managed-header-image: url('{{ $managedPageHeaderImageUrl }}')" @endif>
  @include('partials.navbar')

@yield('content')
@include('partials.footer')
@include('partials.scripts')
</body>
</html>
