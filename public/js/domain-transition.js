(() => {
  const overview = document.querySelector('main.domains-page');
  if (!overview) return;
  const hero = overview.querySelector('.domains-hero');
  const domainContent = overview.querySelector('.domains-overview');
  const cards = [...overview.querySelectorAll('a.domain-card')];
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  let busy = false, current = null, selected = null, previousY = 0;
  const title = document.title;
  const overviewUrl = new URL(location.href);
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
  // Restore the overview on Back; Forward can load the real domain PHP page.
  // Hash navigation within the displayed domain should keep its current content.
  window.addEventListener('popstate', () => {
    const url = new URL(location.href);
    if (url.pathname === overviewUrl.pathname && url.search === overviewUrl.search) {
      if (current) back();
      return;
    }
    const selectedUrl = selected ? new URL(selected.href) : null;
    if (!current || !selectedUrl || url.pathname !== selectedUrl.pathname || url.search !== selectedUrl.search) {
      location.reload();
    }
  });
  cards.forEach(card => card.addEventListener('click', async event => {
    if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    if (busy || current) return;
    busy = true; selected = card; previousY = scrollY;
    overview.setAttribute('aria-busy', 'true');
    notice.textContent = 'Loading indicators…';
    const animations = [];
    let expandingCard = null;
    const expandGovernance = card.classList.contains('domain-governance') && !reduced.matches;

    try {
      const response = await fetch(card.href);
      if (!response.ok) throw new Error('Page could not load');
      const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
      const main = doc.querySelector('main');
      const initializer = doc.querySelector('main + script');
      if (!main) throw new Error('Indicators unavailable');
      await Promise.all([...doc.querySelectorAll('link[rel="stylesheet"]')].map(link => stylesheet(new URL(link.getAttribute('href'), response.url).href)));
      document.body.classList.add('domain-transition-active');
      if (expandGovernance) {
        const rect = card.getBoundingClientRect();
        expandingCard = card.cloneNode(true);
        expandingCard.removeAttribute('href');
        expandingCard.setAttribute('aria-hidden', 'true');
        expandingCard.style.cssText = `position:fixed;left:0;top:0;width:100vw;height:100vh;margin:0;max-width:none;max-height:none;box-sizing:border-box;z-index:10000;pointer-events:none;overflow:hidden;transform-origin:top left;will-change:transform,opacity;`;
        document.body.append(expandingCard);
        const surface = expandingCard.animate([
          { transform: `translate(${rect.left}px, ${rect.top}px) scale(${rect.width / innerWidth}, ${rect.height / innerHeight})`, borderRadius: getComputedStyle(card).borderRadius, background: 'rgba(45, 60, 113, 0.08)' },
          { transform: 'translate(0, 0) scale(1)', borderRadius: '0px', background: 'rgba(45, 60, 113, 0.08)', borderColor: 'transparent', boxShadow: 'none' }
        ], { duration: 800, easing: 'cubic-bezier(.22,.75,.25,1)', fill: 'forwards' });
        animations.push(surface);
        const copy = expandingCard.querySelector('.domain-card-content');
        // Keep the real card's text undistorted while only its surface expands.
        if (copy) copy.style.visibility = 'hidden';
      }
      if (!reduced.matches) {
        cards.forEach((item, index) => {
          if (item === card) {
            if (expandGovernance) {
              animations.push(item.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 300, fill: 'forwards' }));
              return;
            }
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
        if (expandGovernance) await new Promise(resolve => setTimeout(resolve, 380));
        else await Promise.all(animations.map(animation => animation.finished));
      }
      current = document.createElement('div');
      current.className = 'domain-indicator-view';
      current.style.animation = 'none';
      const panel = document.createElement('div');
      panel.className = main.className;
      panel.append(...main.childNodes);
      // Keep the Domains scroll position behind the car, house and logo introductions.
      panel.querySelectorAll('[data-domain-intro-background]').forEach(backdrop => {
        backdrop.dataset.backgroundScroll = String(previousY);
      });
      current.append(panel);
      domainContent.hidden = true;
      hero.hidden = true;
      domainContent.after(current);
      window.initializePortalHeroes?.(panel);
      scrollTo({ top: 0, behavior: 'instant' });
      if (!reduced.matches) {
        const arrival = panel.animate([{ opacity: 0, transform: 'translateY(8px)' }, { opacity: 1, transform: 'none' }], { duration: expandGovernance ? 450 : 220, easing: 'cubic-bezier(.22,.75,.25,1)' });
        if (expandingCard) {
          const dissolve = expandingCard.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 450, easing: 'ease-out', fill: 'forwards' });
          await Promise.all([arrival.finished, dissolve.finished, ...animations.map(animation => animation.finished)]);
          expandingCard.remove();
          expandingCard = null;
        }
      }
      // Run only the fetched page's own inline initializer, not the shared footer scripts.
      if (initializer && !initializer.src) {
        const script = document.createElement('script');
        script.textContent = initializer.textContent;
        current.append(script);
      }
      [...panel.querySelectorAll('a[href]')].filter(link => { const url = new URL(link.href); return url.pathname === overviewUrl.pathname && url.search === overviewUrl.search; }).forEach(link => link.addEventListener('click', e => {
        if (e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
        e.preventDefault();
        history.pushState({ domainOverview: true }, '', overviewUrl.href);
        back();
      }));
      document.title = doc.title;
      const heading = panel.querySelector('h1');
      if (heading) { heading.tabIndex = -1; heading.focus({ preventScroll: true }); }
      // Commit the URL only once the destination has loaded successfully.
      history.pushState({ domainIndicator: true }, '', response.url);
    } catch (error) {
      current?.remove(); current = null;
      domainContent.hidden = false;
      hero.hidden = false;
      notice.textContent = 'Unable to load indicators. Please try again.';
      document.body.classList.remove('domain-transition-active');
    } finally {
      expandingCard?.remove();
      animations.forEach(animation => animation.cancel());
      overview.removeAttribute('aria-busy');
      if (current) notice.textContent = '';
      busy = false;
    }
  }));
})();
