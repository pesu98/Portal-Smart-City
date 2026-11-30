(() => {
    const root = document.querySelector('.aw-page');
    if (!root || root.dataset.awInitialized) return;
    root.dataset.awInitialized = 'true';
    const data = JSON.parse(root.querySelector('#aw-data').textContent);
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const cards = [...root.querySelectorAll('.aw-item')];
    const search = root.querySelector('#aw-search');
    const year = root.querySelector('#aw-year');
    const category = root.querySelector('#aw-category');
    const level = root.querySelector('#aw-level');
    const more = root.querySelector('#aw-more');
    let limit = 12;

    function render() {
        const terms = search.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
        const matches = cards.filter(card =>
            (year.value === 'all' || card.dataset.year === year.value) &&
            (category.value === 'all' || card.dataset.category === category.value) &&
            (level.value === 'all' || card.dataset.level === level.value) &&
            terms.every(term => card.textContent.toLowerCase().includes(term))
        );
        cards.forEach(card => { card.hidden = true; });
        matches.slice(0, limit).forEach((card, index) => {
            card.hidden = false;
            card.style.setProperty('--aw-delay', `${(index % 3) * 75}ms`);
        });
        const noun = root.dataset.sampleContent === 'true' ? 'sample achievements' : 'achievements';
        root.querySelector('#aw-results').textContent = `Showing ${Math.min(limit, matches.length)} of ${matches.length} ${noun}`;
        more.hidden = matches.length <= limit;
        root.querySelector('.aw-empty').hidden = matches.length > 0;
        scheduleTimeline();
    }
    [search, year, category, level].forEach(el => {
        el.addEventListener(el === search ? 'input' : 'change', () => { limit = 12; render(); });
    });
    root.querySelector('.aw-filters').addEventListener('submit', event => event.preventDefault());
    root.querySelector('#aw-reset').addEventListener('click', () => {
        search.value = '';
        year.value = category.value = level.value = 'all';
        limit = 12;
        render();
    });
    more.addEventListener('click', () => {
        const firstNew = limit;
        limit += 12;
        render();
        // Move focus to the newly exposed content before hiding Load More.
        if (more.hidden) cards.filter(card => !card.hidden)[firstNew]?.querySelector('[data-aw-detail]').focus();
    });
    root.querySelector('.aw-filters').hidden = false;

    const dialog = root.querySelector('.aw-dialog');
    const closeButton = root.querySelector('#aw-close');
    const media = root.querySelector('.aw-dialog-media');
    const image = root.querySelector('#aw-dialog-image');
    const sliderControls = root.querySelector('.aw-slider-controls');
    const dots = root.querySelector('.aw-slide-dots');
    let slides = [], slideIndex = 0;
    function showSlide(index, animate = true) {
        if (!slides.length) return;
        slideIndex = (index + slides.length) % slides.length;
        const photo = slides[slideIndex];
        image.src = photo.image;
        image.alt = photo.alt;
        media.querySelector('.aw-photo-note').hidden = !photo.isSample;
        [...dots.children].forEach((dot, i) => dot.setAttribute('aria-current', String(i === slideIndex)));
        root.querySelector('#aw-slide-status').textContent = `Image ${slideIndex + 1} of ${slides.length}: ${photo.alt}`;
        image.getAnimations().forEach(animation => animation.cancel());
        if (animate && !reduced.matches) image.animate([
            { opacity: .35, transform: 'translateX(8px)' },
            { opacity: 1, transform: 'translateX(0)' }
        ], { duration: 240, easing: 'ease-out' });
    }
    function setSlides(photos) {
        slides = (photos || []).filter(photo => photo && photo.image);
        dots.replaceChildren();
        slides.forEach((photo, index) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.setAttribute('aria-label', `Show image ${index + 1} of ${slides.length}`);
            dot.setAttribute('aria-controls', 'aw-dialog-image');
            dot.addEventListener('click', () => showSlide(index));
            dots.append(dot);
        });
        sliderControls.hidden = slides.length < 2;
        media.hidden = slides.length === 0;
        if (slides.length) showSlide(0, false);
        else {
            image.removeAttribute('src');
            image.alt = '';
            root.querySelector('#aw-slide-status').textContent = 'No achievement images available.';
        }
    }
    root.querySelector('.aw-slide-prev').addEventListener('click', () => showSlide(slideIndex - 1));
    root.querySelector('.aw-slide-next').addEventListener('click', () => showSlide(slideIndex + 1));
    media.addEventListener('keydown', event => {
        if (!['ArrowLeft', 'ArrowRight'].includes(event.key) || slides.length < 2) return;
        event.preventDefault();
        showSlide(slideIndex + (event.key === 'ArrowRight' ? 1 : -1));
    });
    let touchStart;
    media.addEventListener('touchstart', event => {
        touchStart = event.touches.length === 1 ? { x: event.touches[0].clientX, y: event.touches[0].clientY } : null;
    }, { passive: true });
    media.addEventListener('touchend', event => {
        if (!touchStart || slides.length < 2) return;
        const dx = event.changedTouches[0].clientX - touchStart.x;
        const dy = event.changedTouches[0].clientY - touchStart.y;
        touchStart = null;
        if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) showSlide(slideIndex + (dx < 0 ? 1 : -1));
    }, { passive: true });
    media.addEventListener('touchcancel', () => { touchStart = null; });
    let opener;
    let previousOverflow;
    function openDetails(button, gallery = false) {
        if (dialog.open) return;
        const index = Number(gallery ? button.dataset.awGallery : button.dataset.awDetail);
        const photo = gallery ? data.photos[index] : null;
        const award = gallery ? null : data.awards[index];
        setSlides(gallery ? (photo ? [photo] : []) : (award?.photos || []));
        dialog.classList.toggle('aw-gallery-preview', gallery);
        dialog.classList.toggle('aw-details-no-image', !gallery && !(award?.photos || []).length);
        root.querySelector('#aw-dialog-facts').hidden = gallery;
        root.querySelector('#aw-dialog-kicker').textContent = gallery ? 'Recognition gallery preview' : (award.is_sample ? 'Sample achievement' : award.type);
        root.querySelector('#aw-dialog-notice').hidden = gallery ? !photo?.isSample : !award.is_sample;
        root.querySelector('#aw-dialog-notice').textContent = gallery
            ? 'Temporary city context photograph. An official event photograph is still required for this gallery item.'
            : 'Illustrative content awaiting an official award record. This context photograph does not document the sample achievement.';
        if (gallery) {
            root.querySelector('#aw-dialog-title').textContent = button.dataset.caption;
            root.querySelector('#aw-dialog-meta').textContent = 'Sample gallery image';
            root.querySelector('#aw-dialog-description').textContent = photo.alt + '.';
        } else {
            root.querySelector('#aw-dialog-title').textContent = award.title;
            root.querySelector('#aw-dialog-meta').textContent = `${award.category} · ${award.type}`;
            root.querySelector('#aw-dialog-description').textContent = award.description;
            root.querySelector('#aw-dialog-year').textContent = award.year;
            root.querySelector('#aw-dialog-level').textContent = award.level;
            root.querySelector('#aw-dialog-body').textContent = award.awarding_body || '';
            root.querySelector('#aw-dialog-body').parentElement.hidden = !award.awarding_body;
        }
        opener = button;
        previousOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        dialog.showModal();
        dialog.scrollTop = 0;
        closeButton.focus({preventScroll: true});
    }
    root.querySelectorAll('[data-aw-detail]').forEach(button => button.addEventListener('click', () => openDetails(button)));
    root.querySelectorAll('[data-aw-gallery]').forEach(button => button.addEventListener('click', () => openDetails(button, true)));
    closeButton.addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => {
        document.body.style.overflow = previousOverflow;
        opener?.focus({preventScroll: true});
    });
    // Native dialog handles Escape and the inert background. Keep Tab in the
    // card too, including when Close is its only interactive control.
    dialog.addEventListener('keydown', event => {
        if (event.key !== 'Tab') return;
        const controls = [...dialog.querySelectorAll('button:not([disabled]), a[href], input, select, textarea, [tabindex="0"]')]
            .filter(el => el.getClientRects().length);
        const first = controls[0];
        const last = controls.at(-1);
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });
    dialog.addEventListener('click', event => {
        if (event.target !== dialog) return;
        const bounds = dialog.getBoundingClientRect();
        if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) dialog.close();
    });

    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(entries => entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('aw-visible');
            revealObserver.unobserve(entry.target);
        }), {threshold: .08});
        root.querySelectorAll('[data-aw-reveal]').forEach(el => revealObserver.observe(el));
        root.classList.add('aw-motion');
        root.addEventListener('transitionend', event => {
            if (event.propertyName === 'opacity' && event.target.matches('[data-aw-reveal]')) event.target.classList.add('aw-settled');
        });
    }

    // One animation frame loop for all counters. Accessible values remain static.
    const counters = [...root.querySelectorAll('[data-aw-count]')];
    const activeCounters = new Map();
    let counterFrame = 0;
    function finishCounters() {
        cancelAnimationFrame(counterFrame);
        counterFrame = 0;
        activeCounters.clear();
        counters.forEach(el => { el.textContent = `${el.dataset.awCount}${el.dataset.suffix || ''}`; });
    }
    function count(now) {
        activeCounters.forEach((start, el) => {
            const progress = Math.min(1, (now - start) / 1400);
            el.textContent = `${Math.round(Number(el.dataset.awCount) * (1 - (1 - progress) ** 3))}${el.dataset.suffix || ''}`;
            if (progress === 1) activeCounters.delete(el);
        });
        counterFrame = activeCounters.size ? requestAnimationFrame(count) : 0;
    }
    if ('IntersectionObserver' in window) {
        const countObserver = new IntersectionObserver(entries => entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            countObserver.unobserve(entry.target);
            if (reduced.matches) return;
            entry.target.textContent = `0${entry.target.dataset.suffix || ''}`;
            activeCounters.set(entry.target, performance.now());
            if (!counterFrame) counterFrame = requestAnimationFrame(count);
        }), {threshold: .5});
        counters.forEach(el => countObserver.observe(el));
    }

    const timeline = root.querySelector('.aw-timeline');
    const milestones = timeline ? [...timeline.children] : [];
    let timelineFrame = 0;
    function drawTimeline() {
        timelineFrame = 0;
        if (!timeline || milestones.length < 2) return;
        const bounds = timeline.getBoundingClientRect();
        const first = milestones[0].querySelector('.aw-point').getBoundingClientRect();
        const last = milestones.at(-1).querySelector('.aw-point').getBoundingClientRect();
        const vertical = matchMedia('(max-width: 650px)').matches;
        const startX = first.left + first.width / 2;
        const startY = first.top + first.height / 2;
        const length = vertical ? last.top - first.top : last.left - first.left;
        timeline.style.setProperty('--aw-track-x', `${startX - bounds.left - 1}px`);
        timeline.style.setProperty('--aw-track-y', `${startY - bounds.top - 1}px`);
        timeline.style.setProperty('--aw-track-width', vertical ? '3px' : `${length}px`);
        timeline.style.setProperty('--aw-track-height', vertical ? `${length}px` : '3px');
        const distance = vertical ? innerHeight * .78 - startY : innerHeight * .85 - bounds.top;
        const progress = reduced.matches ? 1 : Math.max(0, Math.min(1, distance / Math.max(1, vertical ? length : innerHeight * .35)));
        timeline.style.setProperty('--aw-line', progress);
        milestones.forEach((el, index) => el.classList.toggle('aw-reached', progress > 0 && progress >= index / (milestones.length - 1)));
    }
    function scheduleTimeline() {
        if (!timelineFrame) timelineFrame = requestAnimationFrame(drawTimeline);
    }
    addEventListener('scroll', scheduleTimeline, {passive: true});
    addEventListener('resize', scheduleTimeline, {passive: true});
    if (timeline && 'ResizeObserver' in window) new ResizeObserver(scheduleTimeline).observe(timeline);
    reduced.addEventListener('change', () => {
        if (reduced.matches) finishCounters();
        scheduleTimeline();
    });
    render();
})();
