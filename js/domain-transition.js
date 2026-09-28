(() => {
  const overview = document.querySelector('main.domains-page');
  if (!overview) return;
  const hero = overview.querySelector('.domains-hero');
  const domainContent = overview.querySelector('.domains-overview');
  const cards = [...overview.querySelectorAll('a.domain-card')];
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  let busy = false, current = null, selected = null, previousY = 0;
  const title = document.title;
  const notice = document.createElement('p');
  notice.setAttribute('role', 'status');
  notice.className = 'container';
  overview.append(notice);
  const style = document.createElement('style');
  style.textContent = '.domain-transition-active{overflow-x:clip}.domain-indicator-view{animation:domain-arrive .45s ease both}.domain-back{margin:20px max(16px,calc((100% - 1296px)/2));padding:10px 18px;border:1px solid #b8d9ed;border-radius:24px;background:#fff;color:#0867bd}@keyframes domain-arrive{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:none}}@media(prefers-reduced-motion:reduce){.domain-indicator-view{animation:none}}';
  document.head.append(style);
  async function stylesheet(href) {
    if ([...document.querySelectorAll('link[rel="stylesheet"]')].some(link => link.href === href)) return;
    await new Promise((resolve, reject) => {
      const link = document.createElement('link');
      link.rel = 'stylesheet'; link.href = href;
      link.onload = resolve;
      link.onerror = () => { link.remove(); reject(new Error('Styles could not load')); };
      document.head.append(link);
    });
  }
  function back() {
    current?.remove(); current = null;
    domainContent.hidden = false;
    hero.hidden = false;
    document.title = title;
    document.body.classList.remove('domain-transition-active');
    scrollTo({ top: previousY, behavior: 'instant' });
    selected?.focus({ preventScroll: true });
  }
  cards.forEach(card => card.addEventListener('click', async event => {
    if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    if (busy || current) return;
    busy = true; selected = card; previousY = scrollY;
    overview.setAttribute('aria-busy', 'true');
    notice.textContent = 'Loading indicators…';
    const animations = [];

    try {
      const response = await fetch(card.href);
      if (!response.ok) throw new Error('Page could not load');
      const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
      const main = doc.querySelector('main');
      const initializer = doc.querySelector('main + script');
      if (!main) throw new Error('Indicators unavailable');
      await Promise.all([...doc.querySelectorAll('link[rel="stylesheet"]')].map(link => stylesheet(new URL(link.getAttribute('href'), response.url).href)));
      document.body.classList.add('domain-transition-active');
      if (!reduced.matches) {
        cards.forEach((item, index) => {
          if (item === card) {
            animations.push(item.animate([{ opacity: 1, transform: 'translateY(0)' }, { opacity: 0, transform: 'translateY(-24px)' }], { duration: 240, fill: 'forwards' }));
            return;
          }
          const angle = index * (Math.PI * 2 / cards.length) + (Math.random() - .5) * .5;
          const selectedCard = item === card;
          animations.push(item.animate([
            { transform: 'translate(0,0) rotate(0deg)', opacity: 1 },
            { transform: selectedCard ? 'scale(1.05)' : `translate(${Math.cos(angle) * innerWidth}px,${Math.sin(angle) * innerHeight}px) rotate(${(Math.random() - .5) * 35}deg)`, opacity: 0 }
          ], { duration: 480, easing: 'cubic-bezier(.55,0,.3,1)', fill: 'forwards' }));
        });
        await Promise.all(animations.map(animation => animation.finished));
      }
      current = document.createElement('div');
      current.className = 'domain-indicator-view';
      current.style.animation = 'none';
      const panel = document.createElement('div');
      panel.className = main.className;
      panel.append(...main.childNodes);
      current.append(panel);
      domainContent.hidden = true;
      hero.hidden = true;
      domainContent.after(current);
      scrollTo({ top: 0, behavior: 'instant' });
      if (!reduced.matches) {
        panel.animate([{ opacity: 0, transform: 'translateY(12px)' }, { opacity: 1, transform: 'none' }], { duration: 220, easing: 'ease-out' });
      }
      // Run only the fetched page's own inline initializer, not the shared footer scripts.
      if (initializer && !initializer.src) {
        const script = document.createElement('script');
        script.textContent = initializer.textContent;
        current.append(script);
      }
      panel.querySelectorAll('a[href="domains.php"]').forEach(link => link.addEventListener('click', e => { e.preventDefault(); back(); }));
      document.title = doc.title;
      const heading = panel.querySelector('h1');
      if (heading) { heading.tabIndex = -1; heading.focus({ preventScroll: true }); }
    } catch (error) {
      current?.remove(); current = null;
      domainContent.hidden = false;
    hero.hidden = false;
      notice.textContent = 'Unable to load indicators. Please try again.';
      document.body.classList.remove('domain-transition-active');
    } finally {

      animations.forEach(animation => animation.cancel());
      overview.removeAttribute('aria-busy');
      if (current) notice.textContent = '';
      busy = false;
    }
  }));
})();
