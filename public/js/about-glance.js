(() => {
  const section = document.querySelector('.about-glance');
  if (!section || section.dataset.countsInitialized) return;
  section.dataset.countsInitialized = 'true';

  const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
  const counters = [...section.querySelectorAll('[data-glance-count]')].map(element => ({
    element,
    card: element.closest('.about-glance-card'),
    played: false,
    active: false,
    started: null,
    target: Number(element.dataset.glanceCount),
    suffix: element.dataset.suffix || '',
    format: new Intl.NumberFormat('en-US', {
      minimumFractionDigits: Number(element.dataset.decimals || 0),
      maximumFractionDigits: Number(element.dataset.decimals || 0),
    }),
  }));
  const duration = 2000;
  let frame = null;

  function render(counter, progress) {
    counter.element.textContent = counter.format.format(counter.target * progress) + counter.suffix;
  }

  function stop(counter) {
    counter.active = false;
    counter.started = null;
    render(counter, 1);
    if (!counters.some(item => item.active)) {
      cancelAnimationFrame(frame);
      frame = null;
    }
  }

  function onMotionChange() {
    if (reducedMotion.matches) counters.forEach(stop);
  }

  function tick(time) {
    frame = null;
    counters.forEach(counter => {
      if (!counter.active) return;
      counter.started ??= time;
      const progress = Math.min(1, (time - counter.started) / duration);
      render(counter, 1 - Math.pow(1 - progress, 3));
      if (progress === 1) counter.active = false;
    });
    if (counters.some(counter => counter.active)) frame = requestAnimationFrame(tick);
  }

  // The server renders final values for no-JS and assistive-technology users.
  if (!('IntersectionObserver' in window)) return;
  reducedMotion.addEventListener('change', onMotionChange);
  const byCard = new Map(counters.map(counter => [counter.card, counter]));
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      const counter = byCard.get(entry.target);
      if (!entry.isIntersecting) {
        // Re-arm only after the card fully leaves view, avoiding edge flicker.
        counter.played = false;
        stop(counter);
      } else if (entry.intersectionRatio >= .2 && !counter.played) {
        counter.played = true;
        if (reducedMotion.matches) return;
        counter.started = null;
        counter.active = true;
        render(counter, 0);
      }
    });
    if (counters.some(counter => counter.active) && frame === null) {
      frame = requestAnimationFrame(tick);
    }
  }, { threshold: [0, .2] });
  // Observe cards separately so lower cards also animate when reached on mobile.
  counters.forEach(counter => observer.observe(counter.card));
})();
