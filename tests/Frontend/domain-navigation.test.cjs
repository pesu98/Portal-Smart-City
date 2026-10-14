const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');
const source = fs.readFileSync(path.join(__dirname, '../../public/js/domain-transition.js'), 'utf8');

function harness(base, domain, fail = false) {
  const events = {};
  const state = { reloads: 0, requests: 0 };
  const location = { href: base + 'domains', reload() { state.reloads++; } };
  const node = () => ({ style: {}, childNodes: [], listeners: {}, hidden: false,
    setAttribute() {}, removeAttribute() {}, append() {}, remove() {}, after() {}, focus() {},
    classList: { add() {}, remove() {}, contains() { return false; } },
    addEventListener(event, listener) { this.listeners[event] = listener; },
    querySelector() { return null; }, querySelectorAll() { return []; }
  });
  const hero = node(), content = node(), card = node(), breadcrumb = node(), heading = node();
  card.href = base + 'smart-' + domain;
  breadcrumb.href = base + 'domains';
  const overview = node();
  overview.querySelector = selector => selector === '.domains-hero' ? hero : content;
  overview.querySelectorAll = () => [card];
  const main = node();
  main.className = 'governance-page';
  const fetched = { title: 'Smart ' + domain, querySelector: selector => selector === 'main' ? main : null, querySelectorAll: () => [] };
  const document = { title: 'Domains', body: node(), head: node(), querySelector: () => overview, querySelectorAll: () => [],
    createElement() { const element = node(); element.querySelector = () => heading; element.querySelectorAll = () => [breadcrumb]; return element; }
  };
  vm.runInNewContext(source, { document, window: { addEventListener: (event, listener) => events[event] = listener }, location, URL,
    matchMedia: () => ({ matches: true }), scrollY: 100, scrollTo() {},
    fetch: async url => { state.requests++; return { ok: !fail, url, text: async () => '' }; },
    DOMParser: class { parseFromString() { return fetched; } },
    history: { pushState(data, title, url) { location.href = url; } }
  });
  return { hero, card, breadcrumb, events, location, state, click: { button: 0, preventDefault() {} } };
}

for (const base of ['http://127.0.0.1:8000/', 'http://localhost/smart-iskandar-puteri/public/']) {
  for (const domain of ['governance', 'economy', 'living', 'people', 'mobility', 'environment', 'infrastructure']) {
    test(base + domain + ': refresh URL, anchors, breadcrumb and history', async () => {
      const h = harness(base, domain);
      await h.card.listeners.click(h.click);
      assert.equal(h.location.href, h.card.href);
      assert.equal(h.hero.hidden, true);
      h.location.href += '#related-governance';
      h.events.popstate();
      assert.equal(h.state.reloads, 0);
      h.breadcrumb.listeners.click(h.click);
      assert.equal(h.location.href, base + 'domains');
      assert.equal(h.hero.hidden, false);
      await h.card.listeners.click(h.click);
      h.location.href = base + 'domains'; h.events.popstate();
      assert.equal(h.hero.hidden, false);
      h.location.href = h.card.href; h.events.popstate();
      assert.equal(h.state.reloads, 1);
    });
  }
}
test('failed fetch keeps the overview URL and content', async () => {
  const h = harness('http://localhost/', 'people', true);
  await h.card.listeners.click(h.click);
  assert.equal(h.location.href, 'http://localhost/domains');
  assert.equal(h.hero.hidden, false);
});
test('modified clicks retain normal new-tab navigation', async () => {
  const h = harness('http://localhost/', 'people');
  await h.card.listeners.click({ button: 0, ctrlKey: true, preventDefault() { throw Error('must not intercept'); } });
  assert.equal(h.state.requests, 0);
});
