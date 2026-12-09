<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="admin-session" data-status-url="{{ route('admin.session.status') }}" data-activity-url="{{ route('admin.session.activity') }}" data-logout-url="{{ route('admin.logout') }}" data-logout-redirect-url="{{ route('login') }}" data-login-url="{{ route('login', ['expired' => 1]) }}" data-timeout="{{ max(1, config('admin.idle_timeout')) * 60 }}" data-remaining="{{ max(0, session('admin.last_activity', now()->timestamp) + max(1, config('admin.idle_timeout')) * 60 - now()->timestamp) }}">
    <title>@yield('title', 'News') | Smart City Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-news.css?v='.filemtime(public_path('css/admin-news.css'))) }}">
    <script src="{{ asset('js/admin-news.js?v='.filemtime(public_path('js/admin-news.js'))) }}" defer></script>
    <script src="{{ asset('js/admin-session.js?v='.filemtime(public_path('js/admin-session.js'))) }}" defer></script>
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-layout.css?v='.filemtime(public_path('css/admin-layout.css'))) }}">
    <link rel="stylesheet" href="{{ asset('css/filters.css?v='.filemtime(public_path('css/filters.css'))) }}">
    <link rel="stylesheet" href="{{ asset('css/admin-filters.css?v='.filemtime(public_path('css/admin-filters.css'))) }}">
    <link rel="stylesheet" href="{{ asset('css/admin-session.css?v='.filemtime(public_path('css/admin-session.css'))) }}">
    <link rel="stylesheet" href="{{ asset('css/admin-responsive.css?v='.filemtime(public_path('css/admin-responsive.css'))) }}">
    <script src="{{ asset('js/filter-dropdowns.js?v='.filemtime(public_path('js/filter-dropdowns.js'))) }}" defer></script>
    <script src="{{ asset('js/admin-sidebar.js?v='.filemtime(public_path('js/admin-sidebar.js'))) }}" defer></script>
    @stack('scripts')
</head>
<body class="admin-body">
<a class="admin-skip" href="#admin-content">Skip to content</a>
<aside class="admin-sidebar" id="admin-sidebar" aria-label="Admin navigation" aria-hidden="false">
    <a class="admin-brand" href="{{ route('admin.home') }}"><span class="admin-brand-icon"><img src="{{ asset('images/smartcitylogo.png') }}" alt=""></span><span>Smart City<strong>Iskandar Puteri</strong><small>ADMIN PORTAL</small></span></a>
    <nav class="admin-nav">
        <p class="admin-nav-label">CONTENT MANAGEMENT</p>
        <a href="{{ route('admin.home') }}" @class(['admin-nav-link', 'admin-dashboard-link', 'is-active' => request()->routeIs('admin.home')]) @if(request()->routeIs('admin.home')) aria-current="page" @endif><x-admin.icon name="grid" />Dashboard</a>
        <a href="{{ route('admin.page-headers.index') }}" @class(['admin-nav-link', 'is-active' => request()->routeIs('admin.page-headers.*')]) @if(request()->routeIs('admin.page-headers.*')) aria-current="page" @endif><x-admin.icon name="image" />Manage Headers</a>
        <details class="admin-nav-group {{ request()->routeIs('admin.news.*') ? 'has-child-current' : '' }}" @if(request()->routeIs('admin.news.*')) open @endif>
        <summary class="admin-nav-link"><x-admin.icon name="news" />News<x-admin.icon name="chevron" /></summary>
        <div class="admin-subnav">
            <a href="{{ route('admin.news.index') }}" @class(['is-active'=>request()->routeIs('admin.news.index')]) @if(request()->routeIs('admin.news.index')) aria-current="page" @endif>All News</a>
            <a href="{{ route('admin.news.create') }}" @class(['is-active'=>request()->routeIs('admin.news.create')]) @if(request()->routeIs('admin.news.create')) aria-current="page" @endif><x-admin.icon name="plus" />Add News</a>
            @if(request()->routeIs('admin.news.edit'))<span class="is-active" aria-current="page"><x-admin.icon name="edit" />Edit News</span>@endif
        </div>
        </details>
        <details class="admin-nav-group {{ request()->routeIs('admin.gallery.*') ? 'has-child-current' : '' }}" @if(request()->routeIs('admin.gallery.*')) open @endif>
        <summary class="admin-nav-link"><x-admin.icon name="image" />Gallery<x-admin.icon name="chevron" /></summary>
        <div class="admin-subnav">
            <a href="{{ route('admin.gallery.index') }}" @class(['is-active'=>request()->routeIs('admin.gallery.index')]) @if(request()->routeIs('admin.gallery.index')) aria-current="page" @endif>Gallery Albums</a>
            <a href="{{ ($addingAlbum ?? false) && isset($album) && $album->exists ? route('admin.gallery.edit', ['album'=>$album, 'flow'=>'add']) : route('admin.gallery.create') }}" @class(['is-active'=>request()->routeIs('admin.gallery.create') || ($addingAlbum ?? false)]) @if(request()->routeIs('admin.gallery.create') || ($addingAlbum ?? false)) aria-current="page" @endif><x-admin.icon name="plus" />Add Album</a>
            @if(!($addingAlbum ?? false) && request()->routeIs('admin.gallery.edit', 'admin.gallery.images.*'))<span class="is-active" aria-current="page">Edit Album</span>@endif
        </div>
        </details>
        <details class="admin-nav-group {{ request()->routeIs('admin.initiatives.*') ? 'has-child-current' : '' }}" @if(request()->routeIs('admin.initiatives.*')) open @endif>
        <summary class="admin-nav-link"><x-admin.icon name="external" />Initiatives<x-admin.icon name="chevron" /></summary>
        <div class="admin-subnav">
            <a href="{{ route('admin.initiatives.index') }}" @class(['is-active' => request()->routeIs('admin.initiatives.index')]) @if(request()->routeIs('admin.initiatives.index')) aria-current="page" @endif>All Initiatives</a>
            <a href="{{ route('admin.initiatives.create') }}" @class(['is-active' => request()->routeIs('admin.initiatives.create')]) @if(request()->routeIs('admin.initiatives.create')) aria-current="page" @endif><x-admin.icon name="plus" />Add Initiative</a>
            @if(request()->routeIs('admin.initiatives.edit'))<span class="is-active" aria-current="page"><x-admin.icon name="edit" />Edit Initiative</span>@endif
        </div>
        </details>
        <details class="admin-nav-group {{ request()->routeIs('admin.achievements.*') ? 'has-child-current' : '' }}" @if(request()->routeIs('admin.achievements.*')) open @endif>
        <summary class="admin-nav-link"><x-admin.icon name="star" />Achievements &amp; Awards<x-admin.icon name="chevron" /></summary>
        <div class="admin-subnav">
            <a href="{{ route('admin.achievements.index') }}" @class(['is-active' => request()->routeIs('admin.achievements.index')]) @if(request()->routeIs('admin.achievements.index')) aria-current="page" @endif>All Achievements</a>
            <a href="{{ route('admin.achievements.create') }}" @class(['is-active' => request()->routeIs('admin.achievements.create')]) @if(request()->routeIs('admin.achievements.create')) aria-current="page" @endif><x-admin.icon name="plus" />Add Achievement</a>
            @if(request()->routeIs('admin.achievements.edit'))<span class="is-active" aria-current="page"><x-admin.icon name="edit" />Edit Achievement</span>@endif
        </div>
        </details>
    </nav>
    <div class="admin-sidebar-bottom"><a class="admin-nav-link" href="{{ route('home') }}"><x-admin.icon name="external" />View Public Portal</a>
        @auth<form action="{{ route('admin.logout') }}" method="POST">@csrf<button class="admin-nav-link admin-logout" type="submit"><x-admin.icon name="logout" />Logout</button></form>@endauth
    </div>
</aside>
<button class="admin-sidebar-backdrop" type="button" aria-label="Close navigation" hidden></button>
<div class="admin-workspace">
    <header class="admin-header">
        <button class="admin-menu-toggle" id="admin-menu-toggle" type="button" aria-controls="admin-sidebar" aria-expanded="false" aria-label="Open admin navigation"><span></span><span></span><span></span></button>
        <div class="admin-header-identity">
            <img class="admin-header-crest" src="{{ asset('images/logo2.png') }}" alt="Majlis Bandaraya Iskandar Puteri">
            <div class="admin-header-copy">
                <p class="admin-header-eyebrow">SMART CITY ISKANDAR PUTERI &middot; PORTAL ADMIN</p>
                <h1>@yield('title', 'All News')</h1>
                <p class="admin-header-description">@yield('header-description', request()->routeIs('admin.achievements.*') ? 'Manage achievements and awards shown on the public portal.' : (request()->routeIs('admin.gallery.*') ? 'Organise the albums and images shared on your public portal.' : (request()->routeIs('admin.initiatives.*') ? 'Manage initiatives and their public detail pages.' : (request()->routeIs('admin.page-headers.*') ? 'Choose background images for public portal page headers.' : 'Manage the news and updates shared on your public portal.'))))</p>
                @yield('header-subtitle')
            </div>
        </div>
        @auth<div class="admin-account">@yield('header-actions')<div class="admin-profile"><span class="admin-avatar"><x-admin.icon name="user" /></span><span><strong>{{ auth()->user()->name }}</strong><small>Portal Administrator</small></span></div></div>@endauth
    </header>
    <main id="admin-content" class="admin-content">
        <nav class="admin-breadcrumb" aria-label="Breadcrumb">@if(request()->routeIs('admin.home'))<span>Admin</span><span>/</span><strong>Dashboard</strong>@elseif(request()->routeIs('admin.page-headers.*'))<span>Admin</span><span>/</span><strong>Manage Headers</strong>@else<span>Admin</span><span>/</span><a href="{{ request()->routeIs('admin.achievements.*') ? route('admin.achievements.index') : (request()->routeIs('admin.gallery.*') ? route('admin.gallery.index') : (request()->routeIs('admin.initiatives.*') ? route('admin.initiatives.index') : route('admin.news.index'))) }}">{{ request()->routeIs('admin.achievements.*') ? 'Achievements & Awards' : (request()->routeIs('admin.gallery.*') ? 'Gallery' : (request()->routeIs('admin.initiatives.*') ? 'Initiatives' : 'News')) }}</a><span>/</span><strong>@yield('title', 'All News')</strong>@endif</nav>
        @if(session('success'))<div class="admin-notice is-success" role="status"><x-admin.icon name="check" />{{ session('success') }}</div>@endif
        @yield('content')
        <footer class="admin-workspace-footer"><span>&copy; {{ now()->year }} Bandar Pintar Iskandar Puteri</span><span>Portal Content Management</span></footer>
    </main>
</div>
@stack('dialogs')
@include('admin.partials.session-warning')
</body>
</html>
