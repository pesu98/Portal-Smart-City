(() => {
  const section = document.querySelector('.city-scroll-story');
  if (!section) return;

  const stage = section.querySelector('.city-story-stage');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const clamp = value => Math.min(1, Math.max(0, value));
  const phase = (value, start, end) => clamp((value - start) / (end - start));
  const ease = value => value * value * (3 - 2 * value);
  let frame = 0;

  function paint() {
    frame = 0;
    if (reducedMotion.matches) return;

    const runway = Math.max(1, section.offsetHeight - stage.offsetHeight);
    const rect = section.getBoundingClientRect();
    const scrollProgress = clamp(-rect.top / runway);

    // Keep the original image-mask transformation: the mask resolves quickly,
    // while the oversized lettering scales down to its original final size.
    // The first 12% holds the pinned full-screen photograph unchanged.
    const wordProgress = phase(scrollProgress, .12, .62);
    const zoom = ease(wordProgress);
    section.style.setProperty('--mask-opacity', phase(wordProgress, 0, .12));
    section.style.setProperty('--word-scale', Math.exp(Math.log(18) * (1 - zoom)));
    section.style.setProperty('--title-opacity', phase(wordProgress, .65, 1));

    // After the word is complete, use the remaining scroll runway for the
    // existing two-card rise. These values now stop and reverse with scrolling.
    const cardsProgress = phase(scrollProgress, .68, 1);
    const cardOneReveal = ease(phase(cardsProgress, 0, .85));
    const cardTwoReveal = ease(phase(cardsProgress, .12, 1));
    section.style.setProperty('--card-one-opacity', cardOneReveal);
    section.style.setProperty('--card-two-opacity', cardTwoReveal);
    section.style.setProperty('--card-one-rise', `${70 * (1 - cardOneReveal)}vh`);
    section.style.setProperty('--card-two-rise', `${70 * (1 - cardTwoReveal)}vh`);
  }

  function schedulePaint() {
    if (!frame) frame = window.requestAnimationFrame(paint);
  }

  function setup() {
    if (frame) {
      window.cancelAnimationFrame(frame);
      frame = 0;
    }

    section.classList.toggle('is-scroll-animated', !reducedMotion.matches);
    if (!reducedMotion.matches) paint();
  }

  window.addEventListener('scroll', schedulePaint, { passive: true });
  window.addEventListener('resize', setup, { passive: true });
  window.addEventListener('pageshow', setup);
  reducedMotion.addEventListener('change', setup);

  setup();
})();
