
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
  <link rel="stylesheet" href="{{ asset('css/breadcrumb.css?v=' . (filemtime(public_path('css/breadcrumb.css')))) }}">
  <link rel="stylesheet" href="{{ asset('css/page-heroes.css?v=' . (filemtime(public_path('css/page-heroes.css')))) }}">
  <link rel="stylesheet" href="{{ asset('css/filters.css?v=' . (filemtime(public_path('css/filters.css')))) }}">
  <link rel="stylesheet" href="{{ asset('css/profile-login.css?v=' . filemtime(public_path('css/profile-login.css'))) }}">
  <link rel="stylesheet" href="{{ asset('css/portal-dark.css?v=' . filemtime(public_path('css/portal-dark.css'))) }}">
  <link rel="stylesheet" href="{{ asset('css/navbar-search.css?v=' . filemtime(public_path('css/navbar-search.css'))) }}">
</head>

<body>
  @include('partials.navbar')

@yield('content')
@include('partials.footer')
@include('partials.profile-login')
@include('partials.scripts')
</body>
</html>
