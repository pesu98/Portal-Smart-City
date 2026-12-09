(() => {
    const sidebar = document.getElementById('admin-sidebar');
    const toggle = document.getElementById('admin-menu-toggle');
    const backdrop = document.querySelector('.admin-sidebar-backdrop');
    if (!sidebar || !toggle || !backdrop) return;

    const mobile = window.matchMedia('(max-width: 991.98px)');
    const setOpen = (open) => {
        const shouldOpen = Boolean(open && mobile.matches);
        document.body.classList.toggle('admin-sidebar-open', shouldOpen);
        toggle.setAttribute('aria-expanded', String(shouldOpen));
        toggle.setAttribute('aria-label', shouldOpen ? 'Close admin navigation' : 'Open admin navigation');
        sidebar.setAttribute('aria-hidden', String(mobile.matches && !shouldOpen));
        sidebar.inert = mobile.matches && !shouldOpen;
        backdrop.hidden = !shouldOpen;
    };

    toggle.addEventListener('click', () => {
        const opening = toggle.getAttribute('aria-expanded') !== 'true';
        setOpen(opening);
        if (opening) sidebar.querySelector('a[href], button:not([disabled]), summary')?.focus();
    });
    backdrop.addEventListener('click', () => {
        setOpen(false);
        toggle.focus();
    });
    sidebar.addEventListener('click', (event) => {
        if (event.target.closest('a')) setOpen(false);
    });
    document.addEventListener('keydown', (event) => {
        if (!document.body.classList.contains('admin-sidebar-open')) return;

        if (event.key === 'Escape') {
            setOpen(false);
            toggle.focus();
            return;
        }

        if (event.key === 'Tab') {
            const focusable = [...sidebar.querySelectorAll('a[href], button:not([disabled]), summary, [tabindex]:not([tabindex="-1"])')]
                .filter((element) => element.getClientRects().length > 0);
            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (!first) {
                event.preventDefault();
            } else if (event.shiftKey && (document.activeElement === first || document.activeElement === toggle)) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });

    const syncViewport = () => {
        if (!mobile.matches) {
            document.body.classList.remove('admin-sidebar-open');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Open admin navigation');
            sidebar.setAttribute('aria-hidden', 'false');
            sidebar.inert = false;
            backdrop.hidden = true;
        } else if (!document.body.classList.contains('admin-sidebar-open')) {
            setOpen(false);
        }
    };
    mobile.addEventListener?.('change', syncViewport);
    window.addEventListener('resize', syncViewport, { passive: true });
    syncViewport();
})();
