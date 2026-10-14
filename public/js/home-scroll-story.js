(() => {
  const section = document.querySelector('.city-scroll-story');
  if (!section) return;
  const reduce = matchMedia('(prefers-reduced-motion: reduce)');
  const stage = section.querySelector('.city-story-stage');
  const header = document.querySelector('#top');
  const clamp = value => Math.min(1, Math.max(0, value));
  const phase = (value, start, end) => clamp((value - start) / (end - start));
  const ease = value => value * value * (3 - 2 * value);
  let target = 0, current = 0, frame = 0, previousTime = 0, initialized = false;
  let wordProgress = 0, wordTarget = 0, lastScroll = scrollY;
  let cardsProgress = 0, cardsTarget = 0;

  function paint(progress) {
    const zoom = ease(wordProgress);
    section.style.setProperty('--mask-opacity', phase(wordProgress, 0, .12));
    section.style.setProperty('--word-scale', Math.exp(Math.log(18) * (1 - zoom)));
    section.style.setProperty('--title-opacity', phase(wordProgress, .65, 1));
    section.style.setProperty('--card-one-rise', `${70 * (1 - ease(phase(cardsProgress, 0, .85)))}vh`);
    section.style.setProperty('--card-two-rise', `${70 * (1 - ease(phase(cardsProgress, .12, 1)))}vh`);
  }

  function animate(time) {
    frame = 0;
    if (reduce.matches) return;
    // Time-based damping keeps wheel steps gliding after the input stops,
    // with the same response on 60 Hz and high-refresh displays.
    const delta = previousTime ? Math.min(time - previousTime, 64) : 16.67;
    previousTime = time;
    current += (target - current) * (1 - Math.exp(-delta / 150));
    if (Math.abs(target - current) < .0001) current = target;
    // Advance or reverse from the current position, including mid-animation turns.
    const step = delta / 450;
    wordProgress = wordTarget > wordProgress
      ? Math.min(wordTarget, wordProgress + step)
      : Math.max(wordTarget, wordProgress - step);
    const cardStep = delta / 400;
    cardsProgress = cardsTarget > cardsProgress
      ? Math.min(cardsTarget, cardsProgress + cardStep)
      : Math.max(cardsTarget, cardsProgress - cardStep);
    paint(current);
    if (current !== target || wordProgress !== wordTarget || cardsProgress !== cardsTarget) frame = requestAnimationFrame(animate);
    else previousTime = 0;
  }

  function schedule() {
    if (reduce.matches) return;
    const rect = section.getBoundingClientRect();
    const top = parseFloat(section.style.getPropertyValue('--story-top')) || 0;
    const direction = Math.sign(scrollY - lastScroll);
    lastScroll = scrollY;
    target = clamp((top - rect.top) / Math.max(1, section.offsetHeight - stage.offsetHeight));
    if (!initialized) {
      wordTarget = rect.top <= top + 8 ? 1 : 0;
      wordProgress = wordTarget;
      cardsProgress = cardsTarget = target > .2 ? 1 : 0;
    } else if (direction > 0 && rect.top <= top + 8) {
      wordTarget = 1;
    } else if (direction < 0 && target <= .16) {
      // Reverse the word reveal while the stage is still pinned on the way up.
      wordTarget = 0;
      cardsTarget = 0;
    }
    if (direction > 0 && wordProgress === 1 && wordTarget === 1) cardsTarget = 1;
    if (direction < 0 && target <= .22) cardsTarget = 0;
    if (rect.top >= innerHeight) {
      wordProgress = wordTarget = cardsProgress = cardsTarget = 0;
    }
    if (rect.bottom <= top) {
      wordProgress = wordTarget = cardsProgress = cardsTarget = 1;
    }
    // Restore directly at the correct state on load or after leaving the story.
    if (!initialized || rect.bottom <= top || rect.top >= innerHeight) {
      current = target;
      initialized = true;
      paint(current);
    }
    if (!frame) frame = requestAnimationFrame(animate);
  }

  function setup() {
    cancelAnimationFrame(frame);
    frame = 0;
    previousTime = 0;
    section.classList.toggle('is-scroll-animated', !reduce.matches);
    section.style.setProperty('--story-top', `${Math.min(header?.offsetHeight || 80, innerHeight * .25)}px`);
    initialized = false;
    schedule();
  }
  addEventListener('scroll', schedule, { passive: true });
  addEventListener('resize', setup, { passive: true });
  addEventListener('pageshow', setup);
  reduce.addEventListener('change', setup);
  if (header && 'ResizeObserver' in window) new ResizeObserver(setup).observe(header);
  setup();
})();
