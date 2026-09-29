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
  function draw() {
    pending = false;
    page.classList.toggle('about-motion', motion.matches);
    if (!motion.matches || !desktop.matches) {
      [definition, local, picture, ...photos].forEach(el => { el.style.removeProperty('transform'); el.style.removeProperty('opacity'); });
      return;
    }
    const rect = story.getBoundingClientRect();
    const progress = clamp(-rect.top / Math.max(1, rect.height - stage.offsetHeight));
    // Split view → full-screen photo → next content sliding in from the right.
    const fill = smooth(clamp((progress - .12) / .28));
    const exit = smooth(clamp((progress - .48) / .4));
    const move = .5 * fill + exit;
    const distance = stage.clientWidth;
    picture.style.transform = `translateX(${-move * distance}px)`;
    definition.style.opacity = 1 - fill;
    definition.style.transform = `translate(${-move * distance}px, -50%)`;
    local.style.opacity = smooth(clamp(exit * 3));
    local.style.transform = `translate(calc(-50% + ${(1.5 - move) * distance}px), -50%)`;
    const galleryRect = gallery.getBoundingClientRect();
    const travel = clamp((110 - galleryRect.top) / Math.max(1, galleryRect.height - innerHeight + 110));
    photos.forEach((photo, index) => {
      const column = Math.floor(index / 3);
      const phase = clamp((travel - column * .035) / .88) * 2;
      photo.style.transform = `translateY(${(index % 3 - phase) * 100}%)`;
    });
  }
  function schedule() { if (!pending) { pending = true; requestAnimationFrame(draw); } }
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) { entry.target.classList.add('about-visible'); observer.unobserve(entry.target); }
    }), {threshold: .12});
    page.querySelectorAll('[data-about-reveal]').forEach(el => observer.observe(el));
  } else page.querySelectorAll('[data-about-reveal]').forEach(el => el.classList.add('about-visible'));
  addEventListener('scroll', schedule, {passive:true});
  addEventListener('resize', schedule, {passive:true});
  motion.addEventListener('change', schedule);
  desktop.addEventListener('change', schedule);
  draw();
})();
