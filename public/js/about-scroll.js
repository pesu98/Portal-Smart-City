(() => {
  const page = document.querySelector('.about-page');
  if (!page) return;
  const motion = matchMedia('(prefers-reduced-motion: no-preference)');
  const desktop = matchMedia('(min-width: 992px)');
  const story = page.querySelector('.about-story');
  const stage = page.querySelector('.about-story-stage');
  const definition = page.querySelector('.about-definition');
  const local = page.querySelector('.about-local');
  const picture = page.querySelector('.about-story-picture');
  const gallery = page.querySelector('.about-gallery');
  const photos = [...page.querySelectorAll('.about-photo')];
  const clamp = n => Math.max(0, Math.min(1, n));
  const smooth = n => n * n * (3 - 2 * n);
  let pending = false;
  let glide = null, galleryGlide = null, lastFrame = 0;
  let storyStep = 0, lastScrollY = scrollY, lastScrollTime = 0;
  let entryHeld = false, lastWheelTime = -Infinity;
  let compactHoldY = null;
  const gesturePause = 220;
  function startCompactView(position = scrollY) {
    storyStep = 2;
    compactHoldY = position;
    window.scrollTo({ top: position, behavior: 'instant' });
    schedule();
  }
  function releaseCompactView() {
    compactHoldY = null;
    const rect = story.getBoundingClientRect();
    // Remove unused sticky space without changing the current picture position.
    // The next native scroll can now carry the completed section upwards.
    if (rect.top <= 1 && rect.bottom >= stage.offsetHeight) {
      story.style.setProperty('--about-story-runway', Math.max(0, Math.ceil(-rect.top)) + 'px');
    }
  }
  function holdStoryEntry() {
    entryHeld = true;
    storyStep = 0;
    window.scrollTo({ top: scrollY + story.getBoundingClientRect().top, behavior: 'instant' });
    lastScrollY = scrollY;
  }
  function draw(time = performance.now()) {
    pending = false;
    const delta = Math.min(64, Math.max(0, time - lastFrame) || 16.67);
    lastFrame = time;
    page.classList.toggle('about-motion', motion.matches);
    if (!motion.matches) {
      entryHeld = false;
      compactHoldY = null;
      glide = null;
      galleryGlide = null;
      [definition, local, picture, ...photos].forEach(el => { el.style.removeProperty('transform'); el.style.removeProperty('opacity'); });
      return;
    }
    const rect = story.getBoundingClientRect();
    // Reveal the split section before its existing full-screen photo sequence.
    const entrance = smooth(clamp((innerHeight * .9 - rect.top) / (innerHeight * .85)));
    const entranceOffset = (1 - entrance) * Math.min(140, innerWidth * .12);
    if (!desktop.matches) {
      entryHeld = false;
      compactHoldY = null;
      glide = null;
      galleryGlide = null;
      [local, ...photos].forEach(el => { el.style.removeProperty('transform'); el.style.removeProperty('opacity'); });
      definition.style.opacity = entrance;
      definition.style.transform = `translateX(${-entranceOffset}px)`;
      const imageEntrance = smooth(clamp((innerHeight * .95 - picture.getBoundingClientRect().top) / (innerHeight * .72)));
      picture.style.opacity = imageEntrance;
      picture.style.transform = `translateX(${(1 - imageEntrance) * 70}px)`;
      return;
    }
    if (rect.top > 1) {
      story.style.removeProperty('--about-story-runway');
      storyStep = 0;
      entryHeld = false;
      compactHoldY = null;
    }
    // Complete one glide, then hold the full image until another scroll gesture.
    if (rect.bottom <= stage.offsetHeight) storyStep = 2;
    const target = storyStep === 2 ? 1 : storyStep === 1 ? .4 : 0;
    if (glide === null || rect.bottom <= 0 || rect.top >= innerHeight) glide = target;
    glide += (target - glide) * (1 - Math.exp(-delta / 240));
    if (Math.abs(target - glide) < .0002) glide = target;
    const progress = glide;
    // Split view → full-screen photo → next content sliding in from the right.
    const fill = smooth(clamp(progress / .4));
    const exit = smooth(clamp((progress - .4) / .6));
    const distance = stage.clientWidth;
    // Keep the photo on the left at 42% of its full size after the next scroll.
    const photoScale = 1 - .58 * exit;
    const photoX = (-.5 * fill + .06 * exit) * distance + entranceOffset;
    const photoY = .55 * stage.offsetHeight * (1 - photoScale);
    picture.style.opacity = entrance;
    picture.style.transform = `translate(${photoX}px, ${photoY}px) scale(${photoScale})`;
    definition.style.opacity = entrance * (1 - fill);
    definition.style.transform = `translate(${-(.5 * fill + exit) * distance - entranceOffset}px, -50%)`;
    local.style.opacity = smooth(clamp((exit - .25) / .75));
    local.style.transform = `translate(${(1 - exit) * distance * .55}px, -50%)`;
    const galleryRect = gallery.getBoundingClientRect();
    const galleryTarget = clamp((110 - galleryRect.top) / Math.max(1, galleryRect.height - innerHeight + 110));
    if (galleryGlide === null || galleryRect.bottom <= 0 || galleryRect.top >= innerHeight) galleryGlide = galleryTarget;
    galleryGlide += (galleryTarget - galleryGlide) * (1 - Math.exp(-delta / 200));
    if (Math.abs(galleryTarget - galleryGlide) < .0002) galleryGlide = galleryTarget;
    const travel = galleryGlide;
    photos.forEach((photo, index) => {
      const column = Math.floor(index / 3);
      const phase = clamp((travel - column * .035) / .88) * 2;
      // Each new photo rises over the previous one, which stays in place.
      const layer = index % 3;
      const reveal = layer === 0 ? 1 : smooth(clamp(phase - (layer - 1)));
      photo.style.transform = `translateY(${(1 - reveal) * 100}%)`;
    });
    if (glide !== target || galleryGlide !== galleryTarget) schedule();
  }
  function schedule() { if (!pending) { pending = true; requestAnimationFrame(draw); } }
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting && entry.intersectionRatio >= .12) {
        entry.target.classList.add('about-visible');
      } else if (!entry.isIntersecting) {
        entry.target.classList.remove('about-visible');
      }
    }), { threshold: [0, .12] });
    page.querySelectorAll('[data-about-reveal]').forEach(el => observer.observe(el));
  } else page.querySelectorAll('[data-about-reveal]').forEach(el => el.classList.add('about-visible'));
  // Stop the incoming wheel gesture at the split view, including trackpad
  // momentum. A fresh gesture starts the photo glide from this same position.
  addEventListener('wheel', event => {
    const now = performance.now();
    const newGesture = now - lastWheelTime > gesturePause;
    lastWheelTime = now;
    if (!motion.matches || !desktop.matches || event.ctrlKey || event.defaultPrevented) return;
    if (event.target.closest?.('input, textarea, select, [contenteditable="true"], [role="dialog"]')) return;
    if (event.deltaY <= 0) return;
    if (!event.cancelable) return;
    // Keep the viewport pinned while the full photo shrinks. Even after it
    // settles, consume this gesture's momentum until a fresh downward scroll.
    if (compactHoldY !== null) {
      if (newGesture && glide >= .999) {
        releaseCompactView();
      } else {
        event.preventDefault();
      }
      lastScrollTime = now;
      return;
    }
    const storyRect = story.getBoundingClientRect();
    if (storyStep === 1 && storyRect.top <= 1 && storyRect.bottom >= stage.offsetHeight) {
      event.preventDefault();
      if (newGesture && glide >= .399) startCompactView();
      lastScrollTime = now;
      return;
    }
    if (storyStep !== 0) return;
    const top = story.getBoundingClientRect().top;
    const travel = event.deltaY * (event.deltaMode === 1 ? 16 : event.deltaMode === 2 ? innerHeight : 1);
    if (!entryHeld && (top < -1 || top > travel)) return;
    if (!event.cancelable) return;
    event.preventDefault();
    if (entryHeld && newGesture) {
      entryHeld = false;
      storyStep = 1;
    } else {
      holdStoryEntry();
    }
    lastScrollTime = now;
    schedule();
  }, { passive: false });
  addEventListener('keydown', event => {
    if (!motion.matches || !desktop.matches || event.defaultPrevented) return;
    if (event.target.closest?.('input, textarea, select, button, a, [contenteditable="true"], [role="dialog"]')) return;
    if (!['ArrowDown', 'PageDown', ' '].includes(event.key) || event.shiftKey || event.ctrlKey || event.metaKey || event.altKey) return;
    const rect = story.getBoundingClientRect();
    const photoHeld = storyStep === 1 && rect.top <= 1 && rect.bottom >= stage.offsetHeight;
    if (!entryHeld && !photoHeld && compactHoldY === null) return;
    if (compactHoldY !== null && glide >= .999 && !event.repeat) {
      releaseCompactView();
      return;
    }
    event.preventDefault();
    if (event.repeat) return;
    if (entryHeld) {
      entryHeld = false;
      storyStep = 1;
    } else if (photoHeld && glide >= .399) {
      startCompactView();
    }
    lastScrollTime = performance.now();
    schedule();
  });
  addEventListener('scroll', () => {
    const now = performance.now();
    const direction = Math.sign(scrollY - lastScrollY);
    const newGesture = now - lastScrollTime > gesturePause;
    if (motion.matches && desktop.matches) {
      if (direction < 0) compactHoldY = null;
      // Also stop at the section for keyboard, scrollbar and anchor scrolling.
      if (direction > 0 && compactHoldY !== null) {
        if (newGesture && glide >= .999) releaseCompactView();
        else window.scrollTo({ top: compactHoldY, behavior: 'instant' });
      } else if (direction > 0 && storyStep === 0 && story.getBoundingClientRect().top <= 0) {
        if (entryHeld && newGesture) {
          entryHeld = false;
          storyStep = 1;
        } else {
          holdStoryEntry();
        }
      } else if (direction > 0 && newGesture && storyStep === 1 && glide >= .399) startCompactView(lastScrollY);
      if (direction < 0 && newGesture && storyStep === 2) storyStep = 1;
    }
    lastScrollY = scrollY;
    lastScrollTime = now;
    schedule();
  }, { passive: true });
  addEventListener('resize', schedule, { passive: true });
  motion.addEventListener('change', schedule);
  desktop.addEventListener('change', schedule);
  draw();
})();
