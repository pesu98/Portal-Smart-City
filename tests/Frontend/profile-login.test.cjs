const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync(require('node:path').join(__dirname, '../../public/js/profile-login.js'), 'utf8');

function harness() {
  const document = { activeElement: null };
  function element() {
    return { listeners: {}, attrs: {}, hidden: false, value: '', name: '', disabled: false, textContent: '',
      addEventListener(type, listener) { (this.listeners[type] ||= []).push(listener); },
      fire(type, properties = {}) {
        const event = { target: this, prevented: false, preventDefault() { this.prevented = true; }, ...properties };
        event.completion = Promise.all((this.listeners[type] || []).map(listener => listener(event)));
        return event;
      },
      setAttribute(key, value) { this.attrs[key] = value; },
      removeAttribute(key) { delete this.attrs[key]; },
      closest() { return this.hidden ? this : this.parent?.closest() || null; },
      focus() { document.activeElement = this; }
    };
  }
  const trigger = element(), dialog = element(), close = element(), admin = element(), window = element();
  const selection = element(), form = element(), heading = element(), description = element();
  const email = element(), password = element(), toggle = element(), slash = element(), back = element(), submit = element();
  const errors = element(), status = element(), emailError = element(), passwordError = element(), remember = element();
  form.hidden = true; form.action = 'http://localhost/admin/login';
  email.name = 'email'; password.name = 'password'; password.type = 'password';
  [email, password, toggle, back, submit, remember].forEach(el => el.parent = form);
  admin.parent = selection;
  const fields = { '[name="email"]': email, '[name="password"]': password, '[data-profile-password-toggle]': toggle,
    '[data-profile-back]': back, '[data-profile-submit]': submit, '[data-profile-errors]': errors,
    '[data-profile-status]': status, '[data-error-for="email"]': emailError, '[data-error-for="password"]': passwordError };
  form.querySelector = selector => fields[selector];
  form.querySelectorAll = () => [emailError, passwordError];
  toggle.querySelector = () => slash;
  dialog.open = false;
  dialog.showModal = () => { dialog.open = true; };
  dialog.close = () => { dialog.open = false; dialog.fire('close'); };
  dialog.querySelector = selector => ({ '[data-profile-close]': close, '[data-profile-admin]': admin,
    '[data-profile-selection]': selection, '[data-profile-form]': form,
    '#profile-login-title': heading, '#profile-login-description': description })[selector];
  dialog.querySelectorAll = () => [close, admin, email, password, toggle, remember, back, submit].filter(el => !el.disabled);
  dialog.getBoundingClientRect = () => ({ left: 200, right: 720, top: 160, bottom: 520 });
  document.querySelector = selector => selector === '#profile-login-trigger' ? trigger : dialog;
  document.documentElement = { style: { overflow: 'clip' }, clientWidth: 1000 };
  document.body = { style: { position: '', top: '', left: '', right: '', width: '', overflow: '', paddingRight: '8px' } };
  window.innerWidth = 1015; window.scrollX = 0; window.scrollY = 860;
  window.scrollTo = value => { window.restoredPosition = value; };
  window.location = { assign(url) { window.destination = url; } };
  const network = { requests: [], response: { status: 422, errors: { email: ['Incorrect credentials.'] } } };
  vm.runInNewContext(source, { document, window, getComputedStyle: () => ({ paddingRight: '8px' }),
    FormData: class { constructor() { this.email = email.value; this.password = password.value; this._token = 'csrf-token'; this.remember = remember.checked ? '1' : undefined; } },
    fetch: async (url, options) => { network.requests.push({ url, options }); if (network.fail) throw new Error('offline'); return { ok: network.response.status === 200, status: network.response.status, json: async () => network.response }; }
  });
  return { document, window, trigger, dialog, close, admin, selection, form, email, password, toggle, slash, back, submit, errors, heading, remember, network };
}

test('opening focuses Portal Admin and locks scrolling; closing restores position, styles and focus', () => {
  const h = harness();
  h.trigger.fire('click');
  assert.equal(h.dialog.open, true);
  assert.equal(h.trigger.attrs['aria-expanded'], 'true');
  assert.equal(h.document.activeElement, h.admin);
  assert.equal(h.document.body.style.position, 'fixed');
  assert.equal(h.document.body.style.top, '-860px');
  assert.equal(h.document.body.style.paddingRight, '23px');
  h.close.fire('click');
  assert.equal(h.dialog.open, false);
  assert.equal(h.document.body.style.position, '');
  assert.equal(h.document.body.style.paddingRight, '8px');
  assert.equal(h.document.documentElement.style.overflow, 'clip');
  assert.equal(h.window.restoredPosition.top, 860);
  assert.equal(h.document.activeElement, h.trigger);
  assert.equal(h.trigger.attrs['aria-expanded'], 'false');
});

test('Tab and Shift+Tab wrap between the close button and the available login option', () => {
  const h = harness(); h.trigger.fire('click');
  assert.equal(h.dialog.fire('keydown', { key: 'Tab' }).prevented, true);
  assert.equal(h.document.activeElement, h.close);
  assert.equal(h.dialog.fire('keydown', { key: 'Tab', shiftKey: true }).prevented, true);
  assert.equal(h.document.activeElement, h.admin);
});

test('Escape cancellation closes the native modal and returns focus', () => {
  const h = harness(); h.trigger.fire('click');
  assert.equal(h.dialog.fire('cancel').prevented, true);
  assert.equal(h.dialog.open, false);
  assert.equal(h.document.activeElement, h.trigger);
});

test('backdrop clicks close the modal but inside clicks and drags starting inside do not', () => {
  const h = harness(); h.trigger.fire('click');
  const inside = { clientX: 300, clientY: 200 };
  const outside = { clientX: 100, clientY: 100 };
  h.dialog.fire('pointerdown', inside); h.dialog.fire('click', inside);
  assert.equal(h.dialog.open, true);
  h.dialog.fire('pointerdown', inside); h.dialog.fire('click', outside);
  assert.equal(h.dialog.open, true);
  h.dialog.fire('pointerdown', outside); h.dialog.fire('click', outside);
  assert.equal(h.dialog.open, false);
});

test('repeated opening and leaving for Admin never retain scroll locks', () => {
  const h = harness();
  for (let i = 0; i < 3; i++) {
    h.trigger.fire('click'); h.trigger.fire('click'); h.close.fire('click');
    assert.equal(h.document.body.style.position, '');
  }
  h.trigger.fire('click'); h.window.fire('pagehide');
  assert.equal(h.dialog.open, false);
  assert.equal(h.document.body.style.position, '');
  assert.equal(h.trigger.attrs['aria-expanded'], 'false');
});

