(() => {
    const root = document.querySelector('.ratings-page[data-selected-level]');
    if (!root || root.dataset.initialized) return;
    root.dataset.initialized = 'true';
    const list = root.querySelector('.rating-level-cards');
    const tabs = [...list.querySelectorAll('[data-rating-select]')];
    const panels = [...root.querySelectorAll('[data-rating-panel]')];
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    list.setAttribute('role', 'tablist');
    list.setAttribute('aria-label', 'Rating levels');
    tabs.forEach(tab => tab.setAttribute('role', 'tab'));
    panels.forEach(panel => {
        panel.setAttribute('role', 'tabpanel');
        panel.setAttribute('tabindex', '0');
    });

    function select(level, { push = false, animate = false, announce = false } = {}) {
        const tab = tabs.find(item => item.dataset.ratingSelect === level);
        if (!tab) return;
        if (push && root.dataset.selectedLevel !== level) {
            const url = new URL(location.href);
            url.searchParams.set('level', level);
            url.hash = '';
            history.pushState(null, '', url);
        }
        root.dataset.selectedLevel = level;
        tabs.forEach(item => {
            const active = item === tab;
            item.classList.toggle('is-current', active);
            item.setAttribute('aria-selected', String(active));
            item.tabIndex = active ? 0 : -1;
            item.removeAttribute('aria-current');
        });
        panels.forEach(panel => {
            panel.getAnimations().forEach(animation => animation.cancel());
            panel.hidden = panel.dataset.ratingPanel !== level;
            if (!panel.hidden && animate && !reduced.matches) {
                panel.animate([{ opacity: .35 }, { opacity: 1 }], { duration: 180, easing: 'ease-out' });
            }
        });
        document.title = `Level ${level} - ${tab.dataset.ratingTitle} | Smart Iskandar Puteri`;
        if (announce) root.querySelector('#rating-selection-status').textContent = `Level ${level}: ${tab.dataset.ratingTitle}`;
    }

    root.addEventListener('click', event => {
        const link = event.target.closest('[data-rating-select]');
        if (!link || !root.contains(link) || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        const level = link.dataset.ratingSelect;
        // A link inside the old panel will be hidden; return focus to its new tab.
        if (!list.contains(link)) tabs.find(tab => tab.dataset.ratingSelect === level)?.focus({ preventScroll: true });
        select(level, { push: true, animate: true, announce: true });
    });
    list.addEventListener('keydown', event => {
        const index = tabs.indexOf(event.target);
        if (index < 0) return;
        let target;
        if (event.key === 'ArrowRight') target = tabs[(index + 1) % tabs.length];
        if (event.key === 'ArrowLeft') target = tabs[(index + tabs.length - 1) % tabs.length];
        if (event.key === 'Home') target = tabs[0];
        if (event.key === 'End') target = tabs.at(-1);
        if (target) {
            event.preventDefault();
            target.focus({ preventScroll: true });
        } else if (event.key === ' ') {
            event.preventDefault();
            event.target.click();
        }
    });
    const restore = () => {
        const level = new URL(location.href).searchParams.get('level') || '1';
        const focusWasInPanel = panels.some(panel => panel.contains(document.activeElement));
        select(level);
        if (focusWasInPanel && document.activeElement.closest('[hidden]')) {
            tabs.find(tab => tab.dataset.ratingSelect === level)?.focus({ preventScroll: true });
        }
    };
    addEventListener('popstate', restore);
    addEventListener('pageshow', restore);
    select(root.dataset.selectedLevel);
})();
