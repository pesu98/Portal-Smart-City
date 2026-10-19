<dialog id="admin-session-warning" class="admin-session-warning" aria-labelledby="session-warning-title" aria-describedby="session-warning-description">
    <span class="session-warning-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
    </span>
    <h2 id="session-warning-title">Your Session Is About to Expire</h2>
    <p id="session-warning-description">You have been inactive for a while. For your security, you will be automatically logged out soon.</p>
    <div class="session-warning-countdown">
        <span>Logging out in</span>
        <strong data-session-countdown role="timer" aria-live="off">01:00</strong>
        <div class="session-warning-track" aria-hidden="true"><span data-session-progress></span></div>
    </div>
    <p class="session-warning-error" data-session-error role="alert" hidden></p>
    <div class="session-warning-actions">
        <button type="button" class="session-warning-logout" data-session-logout>Log Out</button>
        <button type="button" class="session-warning-stay" data-session-stay autofocus>Stay Logged In</button>
    </div>
</dialog>
