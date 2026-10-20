const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync(require('node:path').join(__dirname, '../../public/js/admin-session.js'), 'utf8');

function setup(options = {}) {
    let now = 0, nextId = 0;
    const events = {}, timers = new Map(), requests = [], redirects = [], broadcasts = [];
    const state = { status: 200, remaining: options.timeout ?? 1800, defer: null };
    const element = () => ({ events: {}, style: {}, hidden: true, disabled: false, isConnected: true,
        addEventListener(name, fn) { this.events[name] = fn; }, focus() { document.activeElement = this; } });
    const parts = Object.fromEntries(['stay', 'logout', 'countdown', 'progress', 'error'].map(name => [name, element()]));
    const origin = element();
    const dialog = { ...element(), open: false, opens: 0,
        showModal() { this.open = true; this.opens++; }, close() { this.open = false; },
        querySelector: selector => parts[selector.match(/data-session-(.*)\]/)[1]],
    };
    const config = { dataset: { timeout: String(options.timeout ?? 1800), statusUrl: '/admin/session', activityUrl: '/admin/session/activity', logoutUrl: '/admin/logout', logoutRedirectUrl: '/admin/login', loginUrl: '/admin/login?expired=1' } };
    const bodyClasses = new Set();
    const document = { visibilityState: 'visible', activeElement: origin,
        body: { classList: { add: s => bodyClasses.add(s), remove: s => bodyClasses.delete(s) } },
        querySelector: selector => selector.includes('admin-session') ? config : { content: 'csrf' },
        getElementById: () => dialog,
        addEventListener: (name, fn) => { events[name] = fn; },
    };
    class Channel { postMessage(value) { broadcasts.push(value); } addEventListener(name, fn) { events.channel = fn; } }
    const context = vm.createContext({ document, Date: { now: () => now }, AbortController, Event, BroadcastChannel: Channel,
        window: { BroadcastChannel: Channel, addEventListener: (name, fn) => { events[name] = fn; }, dispatchEvent: event => { events.dispatched = event.type; }, location: { replace: url => redirects.push(url) } },
        setTimeout: (fn, delay) => { timers.set(++nextId, { fn, delay }); return nextId; },
        clearTimeout: id => timers.delete(id),
        fetch: async (url, settings) => {
            requests.push({ url, ...settings });
            if (state.defer) await state.defer;
            return { status: state.status, ok: state.status === 200, json: async () => ({ remaining_seconds: state.remaining }) };
        },
    });
    vm.runInContext(source, context);
    const runTick = async () => {
        const [id, timer] = [...timers.entries()].find(([, t]) => t.delay === 1000);
        timers.delete(id); timer.fn(); await flush();
    };
    return { events, document, requests, redirects, timers, state, parts, dialog, origin, bodyClasses, broadcasts,
        tick: runTick, time: value => { now = value; }, rerun: () => vm.runInContext(source, context) };
}
const flush = () => new Promise(resolve => setImmediate(resolve));
const warning = async s => { s.time(1740000); s.state.remaining = 60; await s.tick(); };

test('real visible activity renews at most once per minute, with CSRF', async () => {
    const s = setup(); s.time(61000);
    s.events.input({ isTrusted: false }); s.document.visibilityState = 'hidden'; s.events.keydown({ isTrusted: true });
    assert.equal(s.requests.length, 0);
    s.document.visibilityState = 'visible'; s.events.input({ isTrusted: true }); await flush();
    assert.equal(s.requests[0].url, '/admin/session/activity');
    assert.equal(s.requests[0].headers['X-CSRF-TOKEN'], 'csrf');
    s.events.scroll({ isTrusted: true }); assert.equal(s.requests.length, 1);
});
test('warning verifies server at 60 seconds; live countdown and scroll lock', async () => {
    const s = setup(); await warning(s);
    assert.equal(s.requests[0].method, 'GET'); assert.equal(s.dialog.open, true);
    assert.equal(s.parts.countdown.textContent, '01:00'); assert.equal(s.document.activeElement, s.parts.stay);
    assert.equal(s.bodyClasses.has('admin-session-warning-open'), true);
    s.time(1755000); await s.tick(); assert.equal(s.parts.countdown.textContent, '00:45');
    assert.equal(s.parts.progress.style.transform, 'scaleX(0.75)'); assert.equal(s.requests.length, 1);
});
test('Stay Logged In renews via existing endpoint, closes and restores focus', async () => {
    const s = setup(); await warning(s); s.state.remaining = 1800;
    await s.parts.stay.events.click();
    assert.equal(s.requests.at(-1).url, '/admin/session/activity'); assert.equal(s.requests.at(-1).method, 'POST');
    assert.equal(s.dialog.open, false); assert.equal(s.document.activeElement, s.origin);
    assert.equal(s.bodyClasses.size, 0); assert.equal(s.broadcasts.length, 1);
});
test('warning interaction and logout clicks never renew implicitly', async () => {
    const s = setup(); await warning(s);
    s.events.pointerdown({ isTrusted: true }); s.events.keydown({ isTrusted: true });
    assert.equal(s.requests.length, 1);
    await s.parts.logout.events.click(); assert.equal(s.requests.at(-1).url, '/admin/logout');
    assert.equal(s.requests.at(-1).method, 'POST'); assert.equal(s.events.dispatched, 'admin:session-ended');
    assert.deepEqual(s.redirects, ['/admin/login']);
});
test('expired backend renewal returns to login without pretending success', async () => {
    for (const status of [401, 419]) {
        const s = setup(); await warning(s); s.state.status = status;
        await s.parts.stay.events.click(); assert.equal(s.redirects.length, 1);
        assert.equal(s.dialog.open, true);
    }
});
test('at zero read-only check enforces expiry without renewal', async () => {
    const s = setup(); await warning(s); s.time(1800000); s.state.status = 401; await s.tick();
    assert.equal(s.requests.at(-1).method, 'GET'); assert.equal(s.redirects.length, 1);
});
test('zero remaining uses existing POST logout if server has not already invalidated', async () => {
    const s = setup(); await warning(s); s.time(1800000); s.state.remaining = 0; await s.tick();
    assert.equal(s.requests.at(-1).url, '/admin/logout'); assert.equal(s.redirects.length, 1);
});
test('other tab activity rechecks server and dismisses outdated warning', async () => {
    const s = setup(); await warning(s); s.state.remaining = 900;
    s.events.channel(); await flush(); assert.equal(s.requests.at(-1).method, 'GET');
    assert.equal(s.dialog.open, false); assert.equal(s.broadcasts.length, 0);
});
test('resume from suspended tab verifies expiry instead of renewing', async () => {
    const s = setup(); s.time(3600000); s.state.status = 401;
    s.events.visibilitychange(); await flush(); assert.equal(s.requests[0].method, 'GET'); assert.equal(s.redirects.length, 1);
});
test('failed renewal keeps warning actionable; offline expiry cannot trap user', async () => {
    const s = setup(); await warning(s); s.state.status = 503;
    await s.parts.stay.events.click(); assert.equal(s.dialog.open, true); assert.equal(s.parts.error.hidden, false);
    assert.equal(s.parts.stay.disabled, false); assert.equal(s.redirects.length, 0);
    s.time(1800000); await s.tick(); assert.equal(s.redirects.length, 1);
});
test('failed explicit logout before expiry reports error instead of claiming success', async () => {
    const s = setup(); await warning(s); s.state.status = 503;
    await s.parts.logout.events.click(); assert.equal(s.parts.logout.disabled, false); assert.equal(s.redirects.length, 0);
    assert.match(s.parts.error.textContent, /Unable to log out/);
});
test('duplicate script and overlapping status checks cannot create duplicate timers or modal', async () => {
    const s = setup(); s.rerun(); assert.equal(s.timers.size, 1); await warning(s);
    let finish; s.state.defer = new Promise(resolve => { finish = resolve; });
    s.events.focus(); s.events.pageshow(); s.events.channel(); assert.equal(s.requests.length, 2);
    const renewal = s.parts.stay.events.click(); s.state.remaining = 1800; finish(); await renewal;
    assert.equal(s.requests.length, 3); assert.equal(s.requests.at(-1).method, 'POST'); assert.equal(s.dialog.opens, 1);
});
test('warning follows configured duration instead of a hardcoded idle timeout', async () => {
    const s = setup({ timeout: 120 }); s.time(60000); s.state.remaining = 60; await s.tick();
    assert.equal(s.dialog.open, true);
});

test('document scroll events count as activity without assuming an Element target', async () => {
    const s = setup(); s.time(61000);
    s.events.scroll({ isTrusted: true, target: s.document });
    await flush();
    assert.equal(s.requests[0].url, '/admin/session/activity');
});
