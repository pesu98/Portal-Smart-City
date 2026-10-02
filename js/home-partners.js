(() => {
    const carousel = document.querySelector('.partner-carousel');
    if (!carousel) return;
    const stage = carousel.querySelector('.partner-carousel-stage');
    const items = [...stage.children];
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    let centre = 4;
    let visible = true;
    let timer;
    const slots = new Map();

    function render() {
        const width = stage.clientWidth;
        const mobile = width < 600;
        const scales = [1, .76, .56, .40, .28];
        const visibleSteps = mobile ? 2 : 4;
        const gap = mobile ? 14 : Math.min(36, width * .022);
        const totalScale = 1 + 2 * scales.slice(1, visibleSteps + 1).reduce((sum, scale) => sum + scale, 0);
        const logoWidth = Math.min(mobile ? 180 : 300, (width - gap * (visibleSteps * 2 + 2)) / totalScale);
        // Space by the scaled logo widths, keeping a real gap at every size.
        const offsets = [0];
        for (let step = 1; step < scales.length; step++) {
            offsets[step] = offsets[step - 1] + logoWidth * (scales[step - 1] + scales[step]) / 2 + gap;
        }
        stage.style.setProperty('--logo-width', `${logoWidth}px`);
        items.forEach((item, index) => {
            const slot = ((index - centre + items.length + 4) % items.length) - 4;
            const distance = Math.abs(slot);
            item.classList.toggle('is-centre', distance === 0);
            const wrapped = slots.has(item) && Math.abs(slots.get(item) - slot) > 1;
            item.classList.toggle('is-wrapping', wrapped);
            item.style.setProperty('--logo-x', `${Math.sign(slot) * offsets[distance]}px`);
            item.style.setProperty('--logo-scale', scales[distance] * .8);
            item.style.setProperty('--logo-opacity', mobile && distance > 2 ? '0' : '1');
            item.style.zIndex = String(5 - distance);
            slots.set(item, slot);
        });
    }
    function schedule() {
        clearInterval(timer);
        if (reduced.matches || !visible || document.hidden) return;
        timer = setInterval(() => {
            centre = (centre + 1) % items.length;
            render();
        }, 2200);
    }
    carousel.classList.add('is-ready');
    document.addEventListener('visibilitychange', schedule);
    reduced.addEventListener('change', schedule);
    new ResizeObserver(render).observe(stage);
    if ('IntersectionObserver' in window) new IntersectionObserver(entries => {
        visible = entries[0].isIntersecting;
        schedule();
    }).observe(carousel);
    render();
    schedule();
})();
