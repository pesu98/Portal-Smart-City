<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'News') | Smart City Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-news.css?v='.filemtime(public_path('css/admin-news.css'))) }}">
    <script src="{{ asset('js/admin-news.js?v='.filemtime(public_path('js/admin-news.js'))) }}" defer></script>
    @stack('styles')
    @stack('scripts')
</head>
<body class="admin-body">
<a class="admin-skip" href="#admin-content">Skip to content</a>
<aside class="admin-sidebar" aria-label="Admin navigation">
    <a class="admin-brand" href="{{ route('admin.news.index') }}"><span class="admin-brand-icon"><x-admin.icon name="pin" /></span><span>Smart City<strong>Iskandar Puteri</strong><small>ADMIN PORTAL</small></span></a>
    <nav class="admin-nav">
        <span class="admin-nav-link is-disabled" aria-disabled="true" title="Dashboard is not included in this phase"><x-admin.icon name="grid" />Dashboard</span>
        <div class="admin-nav-link is-parent"><x-admin.icon name="news" />News<x-admin.icon name="chevron" /></div>
        <div class="admin-subnav">
            <a href="{{ route('admin.news.index') }}" @class(['is-active'=>request()->routeIs('admin.news.index')]) @if(request()->routeIs('admin.news.index')) aria-current="page" @endif>All News</a>
            <a href="{{ route('admin.news.create') }}" @class(['is-active'=>request()->routeIs('admin.news.create')]) @if(request()->routeIs('admin.news.create')) aria-current="page" @endif><x-admin.icon name="plus" />Add News</a>
            @if(request()->routeIs('admin.news.edit'))<span class="is-active" aria-current="page"><x-admin.icon name="edit" />Edit News</span>@endif
        </div>
        <div class="admin-nav-link is-parent"><x-admin.icon name="image" />Gallery<x-admin.icon name="chevron" /></div>
        <div class="admin-subnav">
            <a href="{{ route('admin.gallery.index') }}" @class(['is-active'=>request()->routeIs('admin.gallery.index')])>Gallery Albums</a>
            <a href="{{ ($addingAlbum ?? false) && isset($album) && $album->exists ? route('admin.gallery.edit', ['album'=>$album, 'flow'=>'add']) : route('admin.gallery.create') }}" @class(['is-active'=>request()->routeIs('admin.gallery.create') || ($addingAlbum ?? false)]) @if(request()->routeIs('admin.gallery.create') || ($addingAlbum ?? false)) aria-current="page" @endif><x-admin.icon name="plus" />Add Album</a>
            @if(!($addingAlbum ?? false) && request()->routeIs('admin.gallery.edit', 'admin.gallery.images.*'))<span class="is-active" aria-current="page">Edit Album</span>@endif
        </div>
    </nav>
    <div class="admin-sidebar-bottom"><a class="admin-nav-link" href="{{ route('home') }}"><x-admin.icon name="external" />View Public Portal</a>
        @auth<form action="{{ route('admin.logout') }}" method="POST">@csrf<button class="admin-nav-link admin-logout" type="submit"><x-admin.icon name="logout" />Logout</button></form>@endauth
    </div>
</aside>
<div class="admin-workspace">
    <header class="admin-header"><div><nav class="admin-breadcrumb" aria-label="Breadcrumb"><span>Admin</span><span>/</span><a href="{{ request()->routeIs('admin.gallery.*') ? route('admin.gallery.index') : route('admin.news.index') }}">{{ request()->routeIs('admin.gallery.*') ? 'Gallery' : 'News' }}</a><span>/</span><strong>@yield('title', 'All News')</strong></nav><h1>@yield('title', 'All News')</h1>@yield('header-subtitle')</div>
        @auth<div class="admin-account">@yield('header-actions')<span class="admin-header-icon" title="Content administration"><x-admin.icon name="bell" /></span><div class="admin-profile"><span class="admin-avatar"><x-admin.icon name="user" /></span><span><strong>{{ auth()->user()->name }}</strong><small>Content Administrator</small></span></div></div>@endauth
    </header>
    <main id="admin-content" class="admin-content">
        @if(session('success'))<div class="admin-notice is-success" role="status"><x-admin.icon name="check" />{{ session('success') }}</div>@endif
        @yield('content')
    </main>
</div>
@stack('dialogs')
</body>
</html>
