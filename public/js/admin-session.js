(() => {
    'use strict';
    const config = document.querySelector('meta[name="admin-session"]');
    const dialog = document.getElementById('admin-session-warning');
    if (!config || !dialog || config.dataset.initialized) return;
    config.dataset.initialized = 'true';
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const stay = dialog.querySelector('[data-session-stay]');
    const logout = dialog.querySelector('[data-session-logout]');
    const countdown = dialog.querySelector('[data-session-countdown]');
    const progress = dialog.querySelector('[data-session-progress]');
    const error = dialog.querySelector('[data-session-error]');
    const timeout = Number(config.dataset.timeout);
    const warningSeconds = Math.min(60, Math.max(1, timeout - 1));
    let deadline = Date.now() + Number(config.dataset.remaining ?? timeout) * 1000;
    let nextCheck = deadline - warningSeconds * 1000;
    let lastSent = Date.now();
    let pending = null, timer, controller, previousFocus;
    let ending = false;

    // Messages are hints only. Each tab verifies its own session with Laravel.
    let channel;
    try {
        if ('BroadcastChannel' in window) channel = new BroadcastChannel('portal-admin-session');
    } catch (_) { /* Private browsing can restrict cross-tab messaging. */ }
    const notifyTabs = () => {
        if (channel) channel.postMessage('changed');
        else {
            try { localStorage.setItem('portal-admin-session-change', String(Date.now())); } catch (_) { /* Optional. */ }
        }
    };
    const hideWarning = () => {
        if (!dialog.open) return;
        dialog.close();
        document.body.classList.remove('admin-session-warning-open');
        if (previousFocus?.isConnected) previousFocus.focus({ preventScroll: true });
    };
    const showWarning = () => {
        if (dialog.open || ending) return;
        previousFocus = document.activeElement;
        dialog.showModal();
        document.body.classList.add('admin-session-warning-open');
        stay.focus({ preventScroll: true });
    };
    const render = () => {
        const seconds = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
        countdown.textContent = `${String(Math.floor(seconds / 60)).padStart(2, '0')}:${String(seconds % 60).padStart(2, '0')}`;
        progress.style.transform = `scaleX(${Math.min(1, seconds / warningSeconds)})`;
    };
    const redirect = (expired = true) => {
        ending = true;
        clearTimeout(timer);
        window.dispatchEvent(new Event('admin:session-ended'));
        window.location.replace(expired ? config.dataset.loginUrl : config.dataset.logoutRedirectUrl);
    };
    const request = async (url, method, readStatus = false) => {
        const requestController = new AbortController();
        controller = requestController;
        const abortTimer = setTimeout(() => requestController.abort(), 8000);
        try {
            const response = await fetch(url, {
                method, credentials: 'same-origin', cache: 'no-store', signal: requestController.signal,
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
            });
            const data = readStatus && response.ok && !response.redirected ? await response.json() : null;
            return { response, data };
        } finally { clearTimeout(abortTimer); }
    };
    const endSession = async (expired = false) => {
        if (ending) return;
        ending = true;
        clearTimeout(timer);
        controller?.abort();
        stay.disabled = true;
        logout.disabled = true;
        // The existing controller (or idle middleware if expired) invalidates
        // the session and regenerates the CSRF token. Never use a GET logout.
        try {
            const { response } = await request(config.dataset.logoutUrl, 'POST');
            if (!response.ok && ![401, 419].includes(response.status)) throw new Error('Logout unavailable');
            notifyTabs();
            redirect(expired || [401, 419].includes(response.status));
        } catch (_) {
            if (Date.now() >= deadline) { redirect(); return; }
            ending = false;
            stay.disabled = false;
            logout.disabled = false;
            showWarning();
            error.textContent = 'Unable to log out. Please check your connection and try again.';
            error.hidden = false;
            tick();
        }
    };
    const check = (activity = false) => {
        if (ending) return Promise.resolve();
        if (pending) return pending;
        const started = Date.now();
        pending = (async () => {
            try {
                const { response, data } = await request(activity ? config.dataset.activityUrl : config.dataset.statusUrl, activity ? 'POST' : 'GET', true);
                if (ending) return;
                if ([401, 419].includes(response.status)) { notifyTabs(); redirect(); return; }
                if (!response.ok || response.redirected) throw new Error('Session check unavailable');
                if (!Number.isFinite(data.remaining_seconds)) throw new Error('Invalid session response');
                // Anchor to request start so network latency cannot extend access.
                deadline = started + Math.max(0, data.remaining_seconds) * 1000;
                if (activity) { lastSent = Date.now(); notifyTabs(); }
                error.hidden = true;
                render();
                if (deadline <= Date.now()) { await endSession(true); return; }
                if (deadline - Date.now() <= warningSeconds * 1000) {
                    showWarning();
                    nextCheck = deadline;
                } else {
                    hideWarning();
                    nextCheck = deadline - warningSeconds * 1000;
                }
            } catch (_) {
                if (ending) return;
                // A failed request never renews the deadline. Do not strand the
                // administrator in a disabled modal when offline or suspended.
                if (Date.now() >= deadline) { await endSession(true); return; }
                nextCheck = Math.min(deadline, Date.now() + 15000);
                if (deadline - Date.now() <= warningSeconds * 1000) showWarning();
                error.textContent = 'Unable to confirm your session. Please check your connection and try again.';
                error.hidden = false;
            } finally { pending = null; }
        })();
        return pending;
    };
    const tick = () => {
        if (ending) return;
        render();
        if (Date.now() >= nextCheck) check(false);
        clearTimeout(timer);
        timer = setTimeout(tick, 1000);
    };
    const active = event => {
        if (!event.isTrusted || document.visibilityState !== 'visible' || dialog.open || ending) return;
        // Choosing any logout control must not first send an activity renewal.
        if (event.target?.closest?.('.admin-logout')) return;
        if (Date.now() >= deadline) check(false);
        else if (Date.now() - lastSent >= 60000) check(true);
    };
    ['pointerdown', 'keydown', 'input', 'scroll'].forEach(event => {
        document.addEventListener(event, active, { passive: true, capture: true });
    });
    stay.addEventListener('click', async () => {
        if (ending || stay.disabled) return;
        stay.disabled = true;
        stay.textContent = 'Checking session...';
        // Finish any status check first; never silently drop an explicit renewal.
        await pending;
        if (!ending) await check(Date.now() < deadline);
        if (!ending) { stay.disabled = false; stay.textContent = 'Stay Logged In'; }
    });
    logout.addEventListener('click', () => endSession(false));
    dialog.addEventListener('keydown', event => {
        if (event.key !== 'Tab') return;
        const buttons = [logout, stay].filter(button => !button.disabled);
        const first = buttons[0], last = buttons[buttons.length - 1];
        if (!first) { event.preventDefault(); return; }
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault(); last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault(); first.focus();
        }
    });
    dialog.addEventListener('cancel', event => {
        // Escape must not dismiss a security warning or silently renew access.
        event.preventDefault();
        logout.focus();
    });
    const verify = () => { if (document.visibilityState === 'visible') check(false); };
    document.addEventListener('visibilitychange', verify);
    window.addEventListener('focus', verify);
    window.addEventListener('pageshow', verify);
    if (channel) channel.addEventListener('message', verify);
    else window.addEventListener('storage', event => { if (event.key === 'portal-admin-session-change') verify(); });
    tick();
})();
