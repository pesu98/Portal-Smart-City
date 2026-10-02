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
  function draw(time = performance.now()) {
    pending = false;
    const delta = Math.min(64, Math.max(0, time - lastFrame) || 16.67);
    lastFrame = time;
    page.classList.toggle('about-motion', motion.matches);
    if (!motion.matches) {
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
    const scrollProgress = clamp(-rect.top / Math.max(1, rect.height - stage.offsetHeight));
    if (rect.top > 0) storyStep = 0;
    else if (scrollProgress > .02 && storyStep === 0) storyStep = 1;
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
    const move = .5 * fill + exit;
    const distance = stage.clientWidth;
    picture.style.opacity = entrance;
    picture.style.transform = `translateX(${-move * distance + entranceOffset}px)`;
    definition.style.opacity = entrance * (1 - fill);
    definition.style.transform = `translate(${-move * distance - entranceOffset}px, -50%)`;
    local.style.opacity = smooth(clamp(exit * 3));
    local.style.transform = `translate(calc(-50% + ${(1.5 - move) * distance}px), -50%)`;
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
  addEventListener('scroll', () => {
    const now = performance.now();
    const direction = Math.sign(scrollY - lastScrollY);
    const newGesture = now - lastScrollTime > 180;
    if (motion.matches && desktop.matches) {
      if (direction > 0 && newGesture && storyStep === 1 && glide >= .399) storyStep = 2;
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
