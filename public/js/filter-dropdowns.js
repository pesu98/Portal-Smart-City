(() => {
  // Keep original select IDs, values and events for the existing page filters.
  const selector = 'main :is(.il-filters,.aw-filters,.db-filters,.gallery-filters,.news-filterbar,.il-sort,.news-page-size,.indicator-category-select,.admin-portal-filters,.initiative-editor-grid) select, body.admin-body main select';
  const controls = new Map();
  let active = null;
  let sequence = 0;

  function close() {
    if (!active) return;
    active.menu.hidden = true;
    active.button.setAttribute('aria-expanded', 'false');
    active.button.removeAttribute('aria-activedescendant');
    active = null;
  }

  function position(control) {
    const rect = control.button.getBoundingClientRect();
    const width = Math.min(Math.max(rect.width, 190), window.innerWidth - 24);
    const below = window.innerHeight - rect.bottom - 20;
    const above = rect.top - 20;
    const upward = below < Math.min(control.menu.scrollHeight, 300) && above > below;
    control.menu.style.width = `${width}px`;
    control.menu.style.maxHeight = `${Math.max(40, Math.min(300, upward ? above : below))}px`;
    control.menu.style.left = `${Math.max(12, Math.min(rect.left, window.innerWidth - width - 12))}px`;
    control.menu.style.top = `${upward ? Math.max(12, rect.top - control.menu.offsetHeight - 6) : rect.bottom + 6}px`;
  }

  function focusOption(control, index) {
    if (!control.items[index] || control.items[index].getAttribute('aria-disabled') === 'true') return;
    control.focused = index;
    control.items.forEach((item, i) => item.classList.toggle('is-focused', i === index));
    control.button.setAttribute('aria-activedescendant', control.items[index].id);
    control.items[index].scrollIntoView({ block: 'nearest' });
  }

  function sync(control) {
    const { select, button, value, items } = control;
    const text = select.selectedOptions[0]?.textContent || 'Select an option';
    if (value.textContent !== text) value.textContent = text;
    button.disabled = select.disabled;
    items.forEach((item, index) => {
      const selected = String(index === select.selectedIndex);
      if (item.getAttribute('aria-selected') !== selected) item.setAttribute('aria-selected', selected);
    });
  }

  function open(control) {
    close();
    if (control.select.disabled) return;
    const { select, menu, button } = control;
    // Rebuild on opening so dynamically added options are included.
    control.items = [...select.options].map((option, index) => {
      const item = document.createElement('div');
      item.id = `${menu.id}-${index}`;
      item.className = 'portal-filter-option';
      item.setAttribute('role', 'option');
      item.setAttribute('aria-disabled', String(option.disabled || option.parentElement.disabled === true));
      item.textContent = option.textContent;
      item.hidden = option.hidden;
      item.addEventListener('click', event => {
        event.preventDefault();
        choose(control, index);
      });
      return item;
    });
    menu.replaceChildren(...control.items);
    sync(control);
    menu.hidden = false;
    active = control;
    button.setAttribute('aria-expanded', 'true');
    position(control);
    const initial = enabled(control).includes(select.selectedIndex) ? select.selectedIndex : enabled(control)[0];
    focusOption(control, initial);
  }

  function enabled(control) {
    return control.items.map((item, index) => !item.hidden && item.getAttribute('aria-disabled') !== 'true' ? index : -1).filter(index => index >= 0);
  }

  function choose(control, index) {
    if (!enabled(control).includes(index)) return;
    const changed = control.select.selectedIndex !== index;
    control.select.selectedIndex = index;
    close();
    if (changed) {
      control.select.dispatchEvent(new Event('input', { bubbles: true }));
      control.select.dispatchEvent(new Event('change', { bubbles: true }));
    }
    sync(control);
    control.button.focus({ preventScroll: true });
  }

  function enhance(select) {
    if (controls.has(select) || select.multiple) return;
    const labels = [...select.labels];
    const labelText = labels.map(label => {
      const copy = label.cloneNode(true);
      copy.querySelectorAll('select').forEach(node => node.remove());
      return copy.textContent.trim();
    }).join(' ').replace(/\s+/g, ' ');
    const name = select.getAttribute('aria-label') || labelText || 'Filter';
    const wrapper = document.createElement('span');
    wrapper.className = 'portal-filter-select';
    const button = document.createElement('button');
    button.type = 'button';
    button.id = `portal-filter-trigger-${++sequence}`;
    button.className = 'portal-filter-trigger';
    button.setAttribute('role', 'combobox');
    button.setAttribute('aria-label', name);
    button.setAttribute('aria-haspopup', 'listbox');
    button.setAttribute('aria-expanded', 'false');
    const value = document.createElement('span');
    button.append(value);
    const menu = document.createElement('div');
    menu.className = 'portal-filter-menu';
    menu.id = `portal-filter-menu-${sequence}`;
    menu.setAttribute('role', 'listbox');
    menu.setAttribute('aria-label', name);
    menu.hidden = true;
    // Keep keyboard focus on the combobox while choosing an option with a mouse.
    menu.addEventListener('mousedown', event => event.preventDefault());
    button.setAttribute('aria-controls', menu.id);
    const control = { select, button, value, menu, items: [], focused: -1, search: '', typedAt: 0 };
    controls.set(select, control);
    select.before(wrapper);
    wrapper.append(select, button);
    select.hidden = true;
    labels.forEach(label => { label.htmlFor = button.id; });
    document.body.append(menu);
    button.addEventListener('click', event => {
      event.preventDefault();
      active === control ? close() : open(control);
    });
    button.addEventListener('keydown', event => {
      if (event.key === 'Tab') { close(); return; }
      if (event.key === 'Escape') { close(); event.preventDefault(); return; }
      if (['Enter', ' '].includes(event.key)) {
        event.preventDefault();
        active === control ? choose(control, control.focused) : open(control);
        return;
      }
      if (['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(event.key)) {
        event.preventDefault();
        if (active !== control) { open(control); if (event.key.startsWith('Arrow')) return; }
        const options = enabled(control);
        const at = options.indexOf(control.focused);
        const next = event.key === 'Home' ? 0 : event.key === 'End' ? options.length - 1 : Math.max(0, Math.min(options.length - 1, at + (event.key === 'ArrowDown' ? 1 : -1)));
        focusOption(control, options[next]);
      } else if (event.key.length === 1 && !event.ctrlKey && !event.metaKey && !event.altKey) {
        event.preventDefault();
        if (active !== control) open(control);
        const now = Date.now();
        control.search = (now - control.typedAt > 700 ? '' : control.search) + event.key.toLowerCase();
        control.typedAt = now;
        const match = enabled(control).find(index => control.items[index].textContent.trim().toLowerCase().startsWith(control.search));
        if (match !== undefined) focusOption(control, match);
      }
    });
    select.addEventListener('change', () => sync(control));
    sync(control);
  }

  function refresh() {
    controls.forEach((control, select) => {
      if (!select.isConnected) {
        if (active === control) close();
        control.menu.remove();
        controls.delete(select);
      } else sync(control);
    });
    document.querySelectorAll(selector).forEach(enhance);
  }
  document.addEventListener('pointerdown', event => {
    if (active && !active.button.contains(event.target) && !active.menu.contains(event.target)) close();
  });
  document.addEventListener('focusin', event => {
    if (active && event.target !== active.button && !active.menu.contains(event.target)) close();
  });
  // Page reset handlers assign select.value directly; sync after they finish.
  document.addEventListener('click', () => queueMicrotask(refresh));
  document.addEventListener('reset', () => setTimeout(refresh, 0));
  window.addEventListener('resize', close);
  window.addEventListener('scroll', event => {
    if (active && !active.menu.contains(event.target)) close();
  }, true);
  refresh();
  new MutationObserver(refresh).observe(document.body, { childList: true, subtree: true });
})();
