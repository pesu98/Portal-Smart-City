(() => {
    'use strict';

    const stage = document.querySelector('[data-parkmax-preview]');

    if (!stage || stage.dataset.initialized === 'true') return;

    const slides = Array.from(stage.querySelectorAll('[data-preview-slide]'));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!slides.length) return;

    stage.dataset.initialized = 'true';

    let current = 0;
    let timer = null;
    let isVisible = false;
    let pointerId = null;
    let pointerStartX = 0;
    let pointerStartY = 0;
    let pointerMoved = false;
    let suppressClickUntil = 0;

    const render = (index) => {
        current = (index + slides.length) % slides.length;

        slides.forEach((slide, slideIndex) => {
            let distance = slideIndex - current;
            const half = Math.floor(slides.length / 2);

            if (distance > half) distance -= slides.length;
            if (distance < -half) distance += slides.length;

            const position = distance === 0
                ? 'is-current'
                : distance === 1
                    ? 'is-next'
                    : distance === -1
                        ? 'is-prev'
                        : distance > 0 ? 'is-far-next' : 'is-far-prev';
            const selected = distance === 0;

            slide.classList.remove('is-current', 'is-prev', 'is-next', 'is-far-prev', 'is-far-next');
            slide.classList.add(position);
            slide.setAttribute('aria-pressed', String(selected));
            slide.setAttribute('aria-hidden', String(!selected));
            slide.tabIndex = selected ? 0 : -1;
        });
    };

    const stop = () => {
        if (timer !== null) {
            window.clearInterval(timer);
            timer = null;
        }
    };

    const start = () => {
        stop();

        if (!isVisible || reducedMotion.matches || document.hidden || pointerId !== null || stage.matches(':hover') || stage.contains(document.activeElement)) return;

        timer = window.setInterval(() => render(current + 1), 3800);
    };

    slides.forEach((slide, index) => {
        slide.addEventListener('click', () => {
            render(index);
            stop();
        });
    });

    stage.addEventListener('pointerdown', (event) => {
        if (event.button !== 0 || pointerId !== null) return;

        pointerId = event.pointerId;
        pointerStartX = event.clientX;
        pointerStartY = event.clientY;
        pointerMoved = false;
        stop();

        if (stage.setPointerCapture) stage.setPointerCapture(pointerId);
    });

    stage.addEventListener('pointermove', (event) => {
        if (event.pointerId !== pointerId) return;

        const deltaX = event.clientX - pointerStartX;
        const deltaY = event.clientY - pointerStartY;

        if (!pointerMoved && Math.abs(deltaX) > 8 && Math.abs(deltaX) > Math.abs(deltaY)) {
            pointerMoved = true;
            stage.classList.add('is-dragging');
        }
    });

    const finishPointer = (event, cancelled = false) => {
        if (event.pointerId !== pointerId) return;

        const deltaX = event.clientX - pointerStartX;
        const shouldChangeSlide = pointerMoved && !cancelled && Math.abs(deltaX) > 42;

        if (pointerMoved) suppressClickUntil = Date.now() + 450;
        stage.classList.remove('is-dragging');

        if (shouldChangeSlide) render(current + (deltaX < 0 ? 1 : -1));

        pointerId = null;
        pointerMoved = false;
        start();
    };

    stage.addEventListener('pointerup', (event) => finishPointer(event));
    stage.addEventListener('pointercancel', (event) => finishPointer(event, true));
    stage.addEventListener('lostpointercapture', (event) => finishPointer(event, true));
    stage.addEventListener('click', (event) => {
        if (Date.now() < suppressClickUntil) {
            event.preventDefault();
            event.stopPropagation();
        }
    }, true);

    stage.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowRight') {
            event.preventDefault();
            render(current + 1);
            stop();
        } else if (event.key === 'ArrowLeft') {
            event.preventDefault();
            render(current - 1);
            stop();
        } else if (event.key === 'Enter' || event.key === ' ') {
            if (event.target.matches('[data-preview-slide]')) {
                event.preventDefault();
                render(slides.indexOf(event.target));
                stop();
            }
        }
    });

    stage.addEventListener('pointerenter', stop);
    stage.addEventListener('pointerleave', start);
    stage.addEventListener('focusin', stop);
    stage.addEventListener('focusout', () => window.setTimeout(start, 0));
    document.addEventListener('visibilitychange', start);
    reducedMotion.addEventListener?.('change', start);

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            isVisible = entries.some((entry) => entry.isIntersecting);
            start();
        }, { threshold: 0.25 });

        observer.observe(stage);
    } else {
        isVisible = true;
        start();
    }

    render(0);
})();
