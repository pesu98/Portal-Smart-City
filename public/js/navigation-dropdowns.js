(() => {
    const hover = matchMedia('(min-width: 1200px) and (hover: hover) and (pointer: fine)');
    const links = [...document.querySelectorAll('#primary-navigation .navbar-nav > .nav-item > .nav-link')];
    // Active indicates the current page, never the dropdown last clicked.
    const currentPageLinks = new Set(links.filter(link => link.classList.contains('active')));
    const updateHighlight = () => {
        links.forEach(link => link.classList.toggle('active', currentPageLinks.has(link)));
    };
    window.addEventListener('pageshow', () => {
        links.filter(link => link.classList.contains('show')).forEach(link => {
            window.bootstrap?.Dropdown.getOrCreateInstance(link).hide();
        });
        updateHighlight();
    });
    window.addEventListener('popstate', updateHighlight);
    if (!window.bootstrap?.Dropdown) return;
    links.forEach(link => link.parentElement.addEventListener('pointerenter', () => {
        if (!hover.matches) return;
        links.filter(other => other !== link && other.classList.contains('show')).forEach(other => {
            bootstrap.Dropdown.getOrCreateInstance(other).hide();
        });
    }));
    document.querySelectorAll('#media-menu, #about-menu, #ratings-menu').forEach(trigger => {
        const item = trigger.closest('.dropdown');
        const dropdown = bootstrap.Dropdown.getOrCreateInstance(trigger);
        let timeout;
        let openedByHover = false;
        item.addEventListener('show.bs.dropdown', () => {
            links.filter(link => link !== trigger && link.classList.contains('show')).forEach(link => {
                bootstrap.Dropdown.getOrCreateInstance(link).hide();
            });
        });
        item.addEventListener('shown.bs.dropdown', updateHighlight);
        item.addEventListener('hidden.bs.dropdown', updateHighlight);
        item.addEventListener('pointerenter', event => {
            if (!hover.matches || event.pointerType === 'touch') return;
            clearTimeout(timeout);
            if (!trigger.classList.contains('show')) {
                openedByHover = true;
                dropdown.show();
            }
        });
        item.addEventListener('pointerleave', () => {
            if (!hover.matches) return;
            timeout = setTimeout(() => {
                if (!item.querySelector('.dropdown-menu').contains(document.activeElement)) dropdown.hide();
            }, 180);
        });
        // A click after hovering keeps the menu open; subsequent clicks toggle it.
        trigger.addEventListener('click', event => {
            if (!openedByHover) return;
            event.preventDefault();
            event.stopPropagation();
            openedByHover = false;
            clearTimeout(timeout);
            dropdown.show();
        });
        item.addEventListener('hidden.bs.dropdown', () => { openedByHover = false; });
        item.addEventListener('focusout', () => {
            setTimeout(() => {
                if (!item.contains(document.activeElement) && !item.matches(':hover')) dropdown.hide();
            }, 0);
        });
    });
})();
