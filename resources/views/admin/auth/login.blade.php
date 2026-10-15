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
            <h1 id="portal-heading">Portal Admin</h1>
            <p class="login-description">Manage the news and gallery content that appears on the Smart City Iskandar Puteri public portal.</p>
            <ul class="login-benefits">
                <li><span><x-admin.icon name="news" /></span>Add and update news articles</li>
                <li><span><x-admin.icon name="image" /></span>Organise gallery albums and images</li>
                <li><span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18M5 7h14M5 17h14"/></svg></span>Publish changes to the public portal</li>
            </ul>
        </div>
        <svg class="login-city" viewBox="0 0 738 260" preserveAspectRatio="xMidYMax slice" fill="none" aria-hidden="true">
            <path d="M146 52 322 17 477 29 628 64" stroke="#52ddd2" stroke-opacity=".6" stroke-width="1.5"/>
            <g fill="#62e8d7"><circle cx="146" cy="52" r="5"/><circle cx="322" cy="17" r="6"/><circle cx="477" cy="29" r="5.5"/><circle cx="628" cy="64" r="5.5"/></g>
            <g fill="#073964" fill-opacity=".65"><path d="M47 132h61v128H47zM120 75h53v185h-53zM185 155h71v105h-71zM380 98h60v162h-60zM452 52h50v208h-50zM514 132h72v128h-72zM599 87h58v173h-58z"/></g>
            <path d="M134 103h7v7h-7zm0 40h7v7h-7zm332-63h7v7h-7zm0 39h7v7h-7zm148-4h7v7h-7z" fill="#59dcd0" fill-opacity=".85"/>
        </svg>
    </section>
    <section class="login-form-panel" aria-labelledby="login-heading">
        <div class="login-card">
            <div class="login-card-heading">
                <span class="login-shield"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m16 3 10 4v9c0 6-10 12-10 12S6 22 6 16V7l10-4Z"/><circle cx="16" cy="12" r="3.5"/><path d="M10.5 22v-1a5.5 5.5 0 0 1 11 0v1"/></svg></span>
                <div><h2 id="login-heading">Portal Admin Login</h2><p>Sign in to manage News &amp; Gallery</p></div>
            </div>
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
                <div class="login-options"><label><input name="remember" type="checkbox" value="1" @checked(old('remember'))>Remember me</label></div>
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
