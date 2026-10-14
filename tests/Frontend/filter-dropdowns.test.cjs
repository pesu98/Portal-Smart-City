const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');
const source = fs.readFileSync(path.join(__dirname, '../../public/js/filter-dropdowns.js'), 'utf8');

// Lightweight DOM fixture: exercise native select events consumed by page filters.
function harness() {
  const created = [], selects = [], observers = [], jobs = [];
  function element(tag = 'div') {
    const el = { tag, children: [], attributes: {}, listeners: {}, style: {}, textContent: '',
      hidden: false, disabled: false, isConnected: true, labels: [], scrollHeight: 260, offsetHeight: 260,
      classList: { toggle() {} },
      setAttribute(key, value) { this.attributes[key] = value; },
      getAttribute(key) { return this.attributes[key] ?? null; },
      removeAttribute(key) { delete this.attributes[key]; },
      addEventListener(key, fn) { (this.listeners[key] ||= []).push(fn); },
      dispatchEvent(event) { this.fire(event.type, event); },
      fire(type, data = {}) { const event = { target: this, preventDefault() {}, ...data }; (this.listeners[type] || []).forEach(fn => fn(event)); },
      append(...nodes) { nodes.forEach(node => { node.parentElement = this; this.children.push(node); }); },
      replaceChildren(...nodes) { this.children = []; this.append(...nodes); },
      before(node) { this.wrapper = node; },
      remove() { this.isConnected = false; },
      contains(node) { return node === this || this.children.some(child => child.contains?.(node)); },
      getBoundingClientRect() { return { left: 30, top: 100, bottom: 140, width: 220 }; },
      scrollIntoView() {}, focus() { document.activeElement = this; }
    };
    created.push(el); return el;
  }
  function addSelect() {
    const select = element('select');
    select.selectedIndex = 0;
    select.options = ['All Domains', 'Smart Mobility', 'Smart People', 'Unavailable'].map((text, index) => {
      const option = element('option'); option.textContent = text; option.value = String(index);
      option.parentElement = select; option.disabled = index === 3; return option;
    });
    Object.defineProperty(select, 'selectedOptions', { get() { return [this.options[this.selectedIndex]]; } });
    Object.defineProperty(select, 'value', {
      get() { return this.options[this.selectedIndex].value; },
      set(value) { this.selectedIndex = this.options.findIndex(option => option.value === value); }
    });
    select.setAttribute('aria-label', 'Domain');
    selects.push(select); return select;
  }
  const document = element('document'); document.body = element('body');
  document.createElement = element;
  document.querySelectorAll = () => selects.filter(select => select.isConnected);
  const window = element('window'); window.innerWidth = 1000; window.innerHeight = 800;
  const select = addSelect();
  vm.runInNewContext(source, { document, window, Event: class { constructor(type) { this.type = type; } },
    MutationObserver: class { constructor(fn) { observers.push(fn); } observe() {} },
    queueMicrotask: fn => jobs.push(fn), setTimeout: fn => jobs.push(fn)
  });
  const flush = () => { while (jobs.length) jobs.shift()(); };
  const button = select.wrapper.children[1];
  const menu = created.find(el => el.className === 'portal-filter-menu');
  return { select, button, menu, document, window, created, addSelect, flush, mutate: () => observers.forEach(fn => fn()) };
}

test('mouse selection updates the native value and applies the existing filter immediately', () => {
  const h = harness(); let changes = 0, inputs = 0, visibleCards = ['0', '1', '2'];
  h.select.addEventListener('change', () => { changes++; visibleCards = visibleCards.filter(value => value === h.select.value); });
  h.select.addEventListener('input', () => inputs++);
  h.button.fire('click'); h.menu.children[1].fire('click');
  assert.equal(h.select.value, '1'); assert.equal(changes, 1); assert.equal(inputs, 1);
  assert.deepEqual(visibleCards, ['1']); assert.equal(h.button.children[0].textContent, 'Smart Mobility');
  assert.equal(h.menu.hidden, true); assert.equal(h.document.activeElement, h.button);
  h.button.fire('click'); h.menu.children[1].fire('click'); assert.equal(changes, 1);
});

test('keyboard selection, Escape, type-ahead and disabled options', () => {
  const h = harness(); const key = key => h.button.fire('keydown', { key });
  key('ArrowDown'); key('ArrowDown'); key('Escape');
  assert.equal(h.select.value, '0'); assert.equal(h.menu.hidden, true);
  key('ArrowDown'); key('End'); key('Enter'); assert.equal(h.select.value, '2');
  key('Home'); key('Enter'); assert.equal(h.select.value, '0');
  key('s'); key('m');
  assert.equal(h.select.value, '0');
  key('Enter');
  assert.equal(h.select.value, '1');
  h.button.fire('click'); h.menu.children[3].fire('click'); assert.equal(h.select.value, '1');
  key('Tab'); assert.equal(h.menu.hidden, true);
});

test('reset button assignments and native form resets refresh the visible label', () => {
  const h = harness(); h.button.fire('click'); h.menu.children[2].fire('click');
  h.select.value = '0'; h.document.fire('click'); h.flush();
  assert.equal(h.button.children[0].textContent, 'All Domains');
  h.select.value = '1'; h.document.fire('reset'); h.flush();
  assert.equal(h.button.children[0].textContent, 'Smart Mobility');
});

test('dynamic domain filters initialize once and removed pages clean up their menus', () => {
  const h = harness(); const added = h.addSelect(); h.mutate(); h.mutate();
  assert.equal(h.created.filter(el => el.className === 'portal-filter-menu').length, 2);
  h.button.fire('click'); added.wrapper.children[1].fire('click'); assert.equal(h.menu.hidden, true);
  h.select.isConnected = false; h.mutate(); assert.equal(h.menu.isConnected, false);
  const newOption = { textContent: 'New category', value: '4', parentElement: added, disabled: false };
  added.options.push(newOption);
  const button = added.wrapper.children[1]; button.fire('click'); button.fire('click');
  const menu = h.created.filter(el => el.className === 'portal-filter-menu')[1];
  assert.equal(menu.children.length, 5);
});

test('outside click closes the menu, and a disabled select cannot open', () => {
  const h = harness(); h.button.fire('click'); h.document.fire('pointerdown');
  assert.equal(h.menu.hidden, true);
  h.select.disabled = true; h.mutate(); h.button.fire('click');
  assert.equal(h.button.disabled, true); assert.equal(h.menu.hidden, true);
});
