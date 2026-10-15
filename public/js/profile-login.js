(() => {
  const trigger = document.querySelector('#profile-login-trigger');
  const dialog = document.querySelector('#profile-login-modal');
  if (!trigger || !dialog) return;
  const closeButton = dialog.querySelector('[data-profile-close]');
  const admin = dialog.querySelector('[data-profile-admin]');
  let saved = null;
  let outsideStart = false;
  function open() {
    if (dialog.open) return;
    outsideStart = false;
    const body = document.body;
    const root = document.documentElement;
    const scrollbar = window.innerWidth - root.clientWidth;
    saved = { x: window.scrollX, y: window.scrollY, overflow: root.style.overflow, styles: {} };
    ['position', 'top', 'left', 'right', 'width', 'overflow', 'paddingRight'].forEach(name => { saved.styles[name] = body.style[name]; });
    const padding = parseFloat(getComputedStyle(body).paddingRight) || 0;
    Object.assign(body.style, { position: 'fixed', top: `-${saved.y}px`, left: '0', right: '0', width: '100%', overflow: 'hidden', paddingRight: `${padding + scrollbar}px` });
    root.style.overflow = 'hidden';
    dialog.showModal();
    trigger.setAttribute('aria-expanded', 'true');
    admin.focus({ preventScroll: true });
  }

  function restore() {
    if (!saved) return;
    const previous = saved;
    saved = null;
    Object.assign(document.body.style, previous.styles);
    document.documentElement.style.overflow = previous.overflow;
    window.scrollTo({ left: previous.x, top: previous.y, behavior: 'instant' });
    trigger.setAttribute('aria-expanded', 'false');
    trigger.focus({ preventScroll: true });
  }

  function close() { if (dialog.open) dialog.close(); }
  trigger.addEventListener('click', open);
  closeButton.addEventListener('click', close);
  dialog.addEventListener('close', restore);
  dialog.addEventListener('cancel', event => { event.preventDefault(); close(); });
  const outside = event => {
    const box = dialog.getBoundingClientRect();
    return event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom;
  };
  dialog.addEventListener('pointerdown', event => { outsideStart = event.target === dialog && outside(event); });
  dialog.addEventListener('click', event => {
    if (outsideStart && event.target === dialog && outside(event)) close();
    outsideStart = false;
  });
  dialog.addEventListener('keydown', event => {
    if (event.key !== 'Tab') return;
    const focusable = [...dialog.querySelectorAll('a[href], button:not([disabled]), input:not([type="hidden"]):not([disabled])')]
      .filter(element => !element.closest('[hidden]'));
    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    if (!focusable.includes(document.activeElement)) { event.preventDefault(); (event.shiftKey ? last : first).focus(); }
    else if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
    else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
  });
  // Avoid restoring a locked page when returning from Admin with browser Back.
  window.addEventListener('pagehide', () => { close(); restore(); });
})();
