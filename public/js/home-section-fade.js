(() => {
  const sections = [...document.querySelectorAll('.home-page > section')];
  if (!sections.length) return;
  const motion = matchMedia('(prefers-reduced-motion: no-preference)');
  const header = document.querySelector('#top');
  let frame = 0;
  function paint() {
    frame = 0;
    const top = Math.min(header?.offsetHeight || 0, innerHeight * .25);
    const fadeDistance = Math.max(1, (innerHeight - top) * .45);
    sections.forEach(section => {
      if (!motion.matches) {
        section.style.removeProperty('--section-exit-opacity');
        return;
      }
      const rect = section.getBoundingClientRect();
      // Fade only the trailing edge; tall and pinned sections stay visible
      // throughout their content, then return naturally on upward scrolling.
      const progress = Math.min(1, Math.max(0, (rect.bottom - top) / fadeDistance));
      const opacity = section.contains(document.activeElement) ? 1 : progress * progress * (3 - 2 * progress);
      section.style.setProperty('--section-exit-opacity', opacity.toFixed(3));
    });
  }
  function schedule() { if (!frame) frame = requestAnimationFrame(paint); }
  addEventListener('scroll', schedule, {passive:true});
  addEventListener('resize', schedule, {passive:true});
  addEventListener('pageshow', schedule);
  document.addEventListener('focusin', schedule);
  document.addEventListener('focusout', schedule);
  motion.addEventListener('change', schedule);
  paint();
})();
