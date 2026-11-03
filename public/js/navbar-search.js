(() => {
    const panel = document.getElementById('navbar-search');
    const trigger = document.getElementById('portal-search-trigger');
    const header = document.getElementById('top');
    const navigation = document.getElementById('primary-navigation');
    if (!panel || !trigger || !header) return;
    let pending = false, frame = 0;
    const position = () => {
        frame = 0;
        if (!panel.hidden) document.documentElement.style.setProperty('--search-height', `${panel.offsetHeight}px`);
    };
    const schedule = () => { if (!panel.hidden && !frame) frame = requestAnimationFrame(position); };
    const close = (restoreFocus = false) => {
        pending = false;
        panel.hidden = true;
        document.documentElement.classList.remove('portal-search-open');
        document.documentElement.style.removeProperty('--search-height');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.setAttribute('aria-label', 'Open search');
        if (restoreFocus) {
            const target = trigger.getClientRects().length ? trigger : header.querySelector('.navbar-toggler');
            target?.focus({ preventScroll: true });
        }
    };
    const open = () => {
        pending = false;
        panel.hidden = false;
        document.documentElement.classList.add('portal-search-open');
        trigger.setAttribute('aria-expanded', 'true');
        trigger.setAttribute('aria-label', 'Search');
        position();
        panel.querySelector('input').focus({ preventScroll: true });
    };
    trigger.addEventListener('click', () => {
        if (!panel.hidden || pending) return;
        if (navigation?.classList.contains('show') && matchMedia('(max-width: 1199.98px)').matches && window.bootstrap?.Collapse) {
            pending = true;
            bootstrap.Collapse.getOrCreateInstance(navigation, { toggle: false }).hide();
        } else open();
    });
    navigation?.addEventListener('hidden.bs.collapse', () => { if (pending) open(); });
    panel.querySelector('.navbar-search-close').addEventListener('click', () => close(true));
    addEventListener('resize', schedule, { passive: true });
    if ('ResizeObserver' in window) new ResizeObserver(schedule).observe(panel);
    addEventListener('pageshow', () => close());
    addEventListener('popstate', () => close());
})();
