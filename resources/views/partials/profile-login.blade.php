<dialog class="profile-login-modal" id="profile-login-modal" aria-modal="true" aria-labelledby="profile-login-title" aria-describedby="profile-login-description">
    <button type="button" class="profile-login-close" data-profile-close aria-label="Close login selection"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M6 18 18 6"/></svg></button>
    <h2 id="profile-login-title">Select Login</h2>
    <p id="profile-login-description">Choose how you would like to continue.</p>
    <div class="profile-login-choices" data-profile-selection>
        <a class="profile-login-card profile-login-portal" href="{{ route('login') }}" data-profile-admin>
            <span class="profile-login-icon"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m16 3 10 4v9c0 6-10 12-10 12S6 22 6 16V7l10-4Z"/><circle cx="16" cy="12" r="3.5"/><path d="M10.5 22v-1a5.5 5.5 0 0 1 11 0v1"/></svg></span>
            <span class="profile-login-card-copy"><strong>Portal Admin</strong><span>Manage News &amp; Gallery</span></span>
        </a>
        <button class="profile-login-card profile-login-system" type="button" disabled aria-disabled="true">
            <span class="profile-login-icon"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="6" width="24" height="8" rx="2"/><rect x="4" y="19" width="24" height="8" rx="2"/><path d="M9 10h1m5 0h8M9 23h1m5 0h8"/></svg></span>
            <span class="profile-login-card-copy"><strong>System Admin</strong><span>System Management</span><small class="profile-login-badge">Coming soon</small></span>
        </button>
    </div>
</dialog>
