const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync(require('node:path').join(__dirname, '../../public/js/admin-login.js'), 'utf8');

test('password visibility toggles accessibly and is concealed when leaving the page', () => {
    const listeners = {};
    const password = { type: 'password' };
    const toggle = { attrs: {}, setAttribute(key, value) { this.attrs[key] = value; }, addEventListener(event, fn) { listeners[event] = fn; } };
    vm.runInNewContext(source, {
        document: { querySelector(selector) { return selector === '#login-password' ? password : toggle; } },
        window: { addEventListener(event, fn) { listeners[event] = fn; } },
    });
    listeners.click();
    assert.equal(password.type, 'text');
    assert.equal(toggle.attrs['aria-label'], 'Hide password');
    assert.equal(toggle.attrs['aria-pressed'], 'true');
    listeners.click();
    assert.equal(password.type, 'password');
    assert.equal(toggle.attrs['aria-pressed'], 'false');
    listeners.click(); listeners.pagehide();
    assert.equal(password.type, 'password');
    assert.equal(toggle.attrs['aria-label'], 'Show password');
});
