# Admin session timeout

Admin access expires after **30 minutes without admin activity**. Public portal
requests do not renew that deadline. The timeout is enforced by
`EnsureAdminSessionIsActive` on the server, including mutations and the login
page. Missing timestamps from older sessions and persistent remember-me logins
require fresh credentials. Remember me is no longer offered or accepted.

Normal admin navigation saves the last activity time. On admin pages only,
`public/js/admin-session.js` also reports real typing, clicks and scrolling,
at most once per minute, so editing a form counts as activity. Background tabs
do not send activity. Status checks on return and at the deadline never renew
access; they account for activity in other admin tabs. An expired open admin
page redirects to login. Unsaved edits should be saved before leaving the page.

The middleware invalidates the session and regenerates the CSRF token on expiry.
News and Gallery remain protected even with JavaScript disabled. Without JS,
only admin requests count as activity and expiry is detected on the next request.

To change the default, set `ADMIN_IDLE_TIMEOUT=30` in `.env` (minutes), then run
`php artisan config:clear`. The default is in `config/admin.php`; the general
Laravel `SESSION_LIFETIME` is separate and can still expire a session sooner.
No database migration or new admin account is required. Existing sessions
without an admin timestamp will need to sign in once after this update.

Routes:
- `GET /admin/session`: authenticated status check, no renewal.
- `POST /admin/session/activity`: authenticated, CSRF-protected activity report.

Tests:
```text
php artisan test --filter="AdminSessionExpiryTest|PortalAdminLoginTest|ModalAuthenticationTest|NewsAdminTest|GalleryAdminTest"
node --test tests/Frontend/admin-session.test.cjs
```

## Warning modal

All authenticated admin pages include one shared native dialog from
`resources/views/admin/partials/session-warning.blade.php`, styled by
`public/css/admin-session.css`. The existing `admin-session.js` owns both the
warning and expiry checks; there is no second inactivity timer or new route.

- The warning appears 60 seconds before the server deadline, with a live MM:SS
  display. For a one-minute timeout, it appears in the final 59 seconds.
- Read-only status checks verify the deadline before showing the warning and
  again at zero. Activity in another tab can postpone or dismiss it.
- Stay Logged In uses the existing CSRF-protected POST activity endpoint. Only a
  successful server response renews the deadline. Errors leave the warning open
  and retryable; 401/419 responses return to login.
- While the warning is open, only Stay Logged In renews access. Tab/Shift+Tab stay
  inside the dialog. Escape focuses Log Out without dismissing or renewing it.
- Log Out uses the existing POST logout endpoint, which invalidates the session
  and regenerates its CSRF token, then returns to the normal login page. Automatic
  expiry returns to login with the existing expired-session message.
- BroadcastChannel (or a storage-event fallback) tells other visible tabs to
  verify their own session. Messages never grant additional time by themselves.
- Requests time out after eight seconds. Network failures do not extend access;
  at expiry the page leaves for login even if the server cannot be reached. A
  server logout cannot complete while offline; the server still enforces expiry
  when connectivity returns. The Gallery unsaved-change prompt yields to the
  session-ended event, so it cannot prevent the expiry redirect.

### Local manual check

1. Temporarily set `ADMIN_IDLE_TIMEOUT=2` in `.env`, then run
   `php artisan config:clear`. If using `php artisan serve`, restart it after the
   environment change. Sign in again and open `/admin`.
2. Leave the admin page untouched for one minute. The warning should display
   approximately 01:00. Check desktop/mobile widths and keyboard navigation.
3. Click Stay Logged In. The warning closes; another minute of inactivity should
   show it again. Verify that unsaved form fields remain intact.
4. Let the countdown reach zero. Confirm the login page appears and `/admin`
   requires fresh credentials. Repeat using Log Out for immediate logout.
5. Open two admin tabs. Renew in one and confirm the other dismisses its warning;
   log out in one and confirm the other redirects when visible. Browsing public
   pages should not renew admin access. Test returning from a suspended tab.
6. For a failure check, use browser DevTools Offline during the warning. Stay
   Logged In must show a connection error, not a successful renewal. Restore the
   connection before trying to log in again.
7. Restore `ADMIN_IDLE_TIMEOUT=30` (or remove the temporary value to use the
   existing 30-minute default), clear configuration and restart the local server.

No migration, dependency installation or asset build is needed. General Laravel
session expiry can still end access earlier; the current SESSION_LIFETIME is 120
minutes, longer than the 30-minute admin inactivity limit.
