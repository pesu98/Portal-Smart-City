(() => {
  const section = document.querySelector('.city-scroll-story');
  if (!section) return;
  const reduce = matchMedia('(prefers-reduced-motion: reduce)');
  const stage = section.querySelector('.city-story-stage');
  const header = document.querySelector('header');
  const clamp = value => Math.min(1, Math.max(0, value));
  const phase = (value, start, end) => clamp((value - start) / (end - start));
  const ease = value => value * value * (3 - 2 * value);
  let pending = false;
  function render() {
    pending = false;
    if (reduce.matches) return;
    const rect = section.getBoundingClientRect();
    const top = parseFloat(section.style.getPropertyValue('--story-top')) || 0;
    const progress = clamp((top - rect.top) / Math.max(1, section.offsetHeight - stage.offsetHeight));
    // The single photo enters naturally below the blueprint before the word reveal.
    const zoom = ease(phase(progress, .12, .62));
    section.style.setProperty('--mask-opacity', phase(progress, .12, .18));
    section.style.setProperty('--word-scale', Math.exp(Math.log(18) * (1 - zoom)));
    section.style.setProperty('--title-opacity', phase(progress, .56, .66));
    section.style.setProperty('--card-one-rise', `${130 * (1 - ease(phase(progress, .68, .88)))}vh`);
    section.style.setProperty('--card-two-rise', `${130 * (1 - ease(phase(progress, .76, .96)))}vh`);
  }
  function schedule() { if (!pending) { pending = true; requestAnimationFrame(render); } }
  function setup() {
    section.classList.toggle('is-scroll-animated', !reduce.matches);
    section.style.setProperty('--story-top', `${Math.min(header?.offsetHeight || 80, innerHeight * .25)}px`);
    schedule();
  }
  addEventListener('scroll', schedule, { passive: true });
  addEventListener('resize', setup, { passive: true });
  reduce.addEventListener('change', setup);
  if (header && 'ResizeObserver' in window) new ResizeObserver(setup).observe(header);
  setup();
})();
