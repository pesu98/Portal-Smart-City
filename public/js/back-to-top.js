(() => {
  const button = document.querySelector('.portal-back-top');
  const footer = document.querySelector('footer#contact');
  if (!button || !footer) return;
  let pending = false;
  function update() {
    pending = false;
    button.hidden = scrollY < 40;
    const gap = innerWidth < 650 ? 16 : 24;
    const overlap = Math.max(0, innerHeight - footer.getBoundingClientRect().top);
    button.style.bottom = `${gap + overlap}px`;
  }
  function schedule() {
    if (!pending) { pending = true; requestAnimationFrame(update); }
  }
  button.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
    const top = document.querySelector('#top');
    if (top) {
      top.setAttribute('tabindex', '-1');
      top.focus({ preventScroll: true });
    }
  });
  addEventListener('scroll', schedule, { passive: true });
  addEventListener('resize', schedule, { passive: true });
  addEventListener('pageshow', schedule);
  if ('ResizeObserver' in window) new ResizeObserver(schedule).observe(document.body);
  update();
})();
