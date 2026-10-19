<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Admin Login | Smart City Iskandar Puteri</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-login.css?v='.filemtime(public_path('css/admin-login.css'))) }}">
    <script src="{{ asset('js/admin-login.js?v='.filemtime(public_path('js/admin-login.js'))) }}" defer></script>
</head>
<body class="login-page">
<a class="login-skip" href="#login-email">Skip to sign in</a>
<main class="login-layout">
    <section class="login-brand-panel" aria-labelledby="portal-heading">
        <a class="login-brand" href="{{ route('home') }}" aria-label="Smart City Iskandar Puteri public portal">
            <span class="login-logo"><img src="{{ asset('images/logo2.png') }}" alt="MBIP"></span>
            <span class="login-logo"><img src="{{ asset('images/smartcitylogo.png') }}" alt=""></span>
            <span>SMART CITY<strong>ISKANDAR PUTERI</strong></span>
        </a>
        <div class="login-brand-copy">
            <p class="login-eyebrow">ADMIN PORTAL</p>
            <h1 id="portal-heading">Portal <br>Admin</h1>
            <p class="login-description">Manage the news and gallery content that appears on the Smart City Iskandar Puteri public portal.</p>
        </div>
    </section>
    <section class="login-form-panel" aria-labelledby="login-heading">
        <div class="login-card">
            <div class="login-card-heading">
                <p class="login-welcome" id="login-heading">Welcome back</p>
            </div>
            @if(request()->boolean('expired'))
                <p class="login-notice" role="status">Your admin session has expired. Please sign in again.</p>
            @endif
            @if($errors->any())
                <div class="login-errors" role="alert"><strong>Unable to sign in</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            <form method="POST" action="{{ route('admin.login.store') }}">
                @csrf
                <div class="login-field">
                    <label for="login-email">Email or Username</label>
                    <div class="login-input-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/></svg>
                        <input id="login-email" name="email" type="text" required maxlength="255" autocomplete="username" autocapitalize="none" spellcheck="false" placeholder="name@mbip.gov.my" value="{{ old('email') }}" autofocus @error('email') aria-invalid="true" aria-describedby="login-email-error" @enderror>
                    </div>
                    @error('email')<p class="login-field-error" id="login-email-error">{{ $message }}</p>@enderror
                </div>
                <div class="login-field">
                    <label for="login-password">Password</label>
                    <div class="login-input-wrap login-password-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V6a4 4 0 0 1 8 0v4M12 14v3"/></svg>
                        <input id="login-password" name="password" type="password" required autocomplete="current-password" @error('password') aria-invalid="true" aria-describedby="login-password-error" @enderror>
                        <button class="login-password-toggle" type="button" data-password-toggle aria-label="Show password" aria-controls="login-password" aria-pressed="false"><x-admin.icon name="eye" /></button>
                    </div>
                    @error('password')<p class="login-field-error" id="login-password-error">{{ $message }}</p>@enderror
                </div>
                <p class="login-session-note">For your security, admin sessions end after {{ config('admin.idle_timeout') }} minutes of inactivity.</p>
                <button class="login-submit" type="submit"><x-admin.icon name="logout" />Sign In</button>
            </form>
            <p class="login-notice"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V6a4 4 0 0 1 8 0v4M12 14v3"/></svg><span>Authorised MBIP staff only. Activity may be logged.</span></p>
            <a class="login-back" href="{{ route('home') }}"><span aria-hidden="true">&#8592;</span>Back to public portal</a>
        </div>
        <footer class="login-footer">&copy; 2026 Bandar Pintar Iskandar Puteri. All rights reserved.</footer>
    </section>
</main>
</body>
</html>
