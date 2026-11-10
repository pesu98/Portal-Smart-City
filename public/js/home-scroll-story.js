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
  let revealHold = false, lastRevealInput = 0, touchY = null, freshTouch = false;

  function advanceStory(event, direction, freshGesture = null) {
    if (reduce.matches || !event.cancelable || direction === 0) return;
    if (direction < 0) { revealHold = false; return; }
    const rect = section.getBoundingClientRect();
    const top = parseFloat(section.style.getPropertyValue('--story-top')) || 0;
    const pinned = rect.top <= top + 1 && rect.bottom >= top + stage.offsetHeight - 1;
    if (!pinned) { revealHold = false; return; }
    const now = performance.now();
    if (!revealHold && wordProgress === 1 && cardsProgress < 1) {
      // This gesture reveals the statistics without also moving the stage away.
      cardsTarget = 1;
      revealHold = true;
      if (!frame) frame = requestAnimationFrame(animate);
    } else if (revealHold && cardsProgress === 1 && (freshGesture === true || (freshGesture === null && now - lastRevealInput > 180))) {
      // A new gesture after the reveal releases the pin. Ignore the tail of the
      // previous trackpad/touch gesture so the finished cards remain on screen.
      revealHold = false;
      releaseCompletedStage();
      return;
    }
    if (revealHold) {
      event.preventDefault();
      lastRevealInput = now;
    }
  }

  function releaseCompletedStage() {
    if (revealHold || cardsProgress !== 1 || cardsTarget !== 1) return;
    const rect = section.getBoundingClientRect();
    const top = parseFloat(section.style.getPropertyValue('--story-top')) || 0;
    // End the sticky range exactly where the cards finish. The stage stays in
    // place now, then moves normally with the very next scroll (no scroll jump).
    if (rect.top <= top && rect.bottom >= top + stage.offsetHeight) {
      const used = Math.max(0, Math.ceil(top - rect.top));
      section.style.setProperty('--story-runway', used + 'px');
    }
  }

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
    releaseCompletedStage();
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
    if (direction > 0 && wordProgress === 1 && wordTarget === 1) {
      cardsTarget = 1;
      if (cardsProgress < 1 && rect.top <= top && rect.bottom >= top + stage.offsetHeight) revealHold = true;
    }
    if (direction < 0 && target <= .22) cardsTarget = 0;
    if (rect.top >= innerHeight) {
      revealHold = false;
      section.style.removeProperty('--story-runway');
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
    if (reduce.matches) revealHold = false;
    section.classList.toggle('is-scroll-animated', !reduce.matches);
    section.style.setProperty('--story-top', `${Math.min(header?.offsetHeight || 80, innerHeight * .25)}px`);
    schedule();
  }
  addEventListener('wheel', event => {
    if (event.ctrlKey || Math.abs(event.deltaX) > Math.abs(event.deltaY)) return;
    advanceStory(event, Math.sign(event.deltaY));
  }, { passive: false });
  addEventListener('touchstart', event => {
    touchY = event.touches.length === 1 ? event.touches[0].clientY : null;
    freshTouch = true;
  }, { passive: true });
  addEventListener('touchmove', event => {
    if (touchY === null || event.touches.length !== 1) return;
    const y = event.touches[0].clientY;
    advanceStory(event, Math.sign(touchY - y), freshTouch);
    freshTouch = false;
    touchY = y;
  }, { passive: false });
  addEventListener('touchend', () => { touchY = null; }, { passive: true });
  addEventListener('keydown', event => {
    if (event.target.closest('input, textarea, select, button, a, [contenteditable="true"]')) return;
    if (['ArrowDown', 'PageDown', ' '].includes(event.key) && !event.shiftKey) advanceStory(event, 1, !event.repeat);
    if (['ArrowUp', 'PageUp', 'Home', 'End', 'Escape'].includes(event.key) || (event.key === ' ' && event.shiftKey)) revealHold = false;
  });
  addEventListener('scroll', schedule, { passive: true });
  addEventListener('resize', setup, { passive: true });
  addEventListener('pageshow', setup);
  reduce.addEventListener('change', setup);
  if (header && 'ResizeObserver' in window) new ResizeObserver(setup).observe(header);
  setup();
})();
