(() => {
 if (!('IntersectionObserver' in window)) return;
 if (window.initializePortalHeroes) { window.initializePortalHeroes(); return; }
 const initialized = new WeakSet();
 const observed = new Set();
 const observer = new IntersectionObserver(entries => {
   entries.forEach(entry => entry.target.classList.toggle('portal-hero-visible', entry.isIntersecting));
 }, { threshold: 0 });
 function initializeHeroes(scope = document) {
   observed.forEach(hero => { if (!hero.isConnected) { observer.unobserve(hero); observed.delete(hero); } });
   const heroes = [...scope.querySelectorAll('section.portal-page-hero, .domain-photo-hero')];
   heroes.forEach(hero => {
   if (initialized.has(hero)) return;
   initialized.add(hero);
   if (hero.classList.contains('portal-image-hero') || hero.classList.contains('domain-photo-hero')) {
     const image = document.createElement('div');
     image.className = 'portal-hero-image-layer';
     image.setAttribute('aria-hidden', 'true');
     if (!hero.classList.contains('domain-photo-hero')) hero.prepend(image);
     hero.classList.add('portal-image-motion');
     hero.querySelectorAll('h1, p, .ag-label, .il-eyebrow, .db-kicker, .about-kicker, .jy-kicker, .aw-kicker, .eyebrow').forEach(element => {
       if (element.closest('[data-mobility-wording], [data-mobility-intro]')) return;
       const visual = document.createElement('b');
       visual.className = 'portal-wave-text';
       visual.setAttribute('aria-hidden', 'true');
       visual.innerHTML = element.innerHTML;
       const accessible = document.createElement('span');
       accessible.className = 'visually-hidden';
       accessible.innerHTML = element.innerHTML;
       const walker = document.createTreeWalker(visual, NodeFilter.SHOW_TEXT);
       const nodes = [];
       while (walker.nextNode()) nodes.push(walker.currentNode);
       let index = 0;
       const length = visual.textContent.length || 1;
       nodes.forEach(node => {
         const fragment = document.createDocumentFragment();
         node.textContent.split(/(\s+)/).forEach(word => {
           if (!word.trim()) { fragment.append(document.createTextNode(word)); return; }
           const group = document.createElement('b');
           group.className = 'portal-wave-word';
           Array.from(word).forEach(letter => {
             const character = document.createElement('i');
             character.className = 'portal-wave-char';
             character.textContent = letter;
             character.style.setProperty('--letter-delay', `${index++ * Math.min(22, 1100 / length)}ms`);
             group.append(character);
           });
           fragment.append(group);
         });
         node.replaceWith(fragment);
       });
       element.replaceChildren(accessible, visual);
       element.classList.add('portal-wave');
     });
   }
   // Fixed timing by content role, even when a page has no eyebrow or actions.
   const stages = [
     ['.portal-breadcrumb, .hero-eyebrow, .about-kicker, .ag-label, .il-eyebrow, .db-kicker, .jy-kicker, .aw-kicker, .eyebrow', 0],
     ['h1', 100],
     ['p:not(.hero-eyebrow)', 200],
     ['.hero-actions, .portal-hero-scroll:not(.home-hero-link), .db-chips, .governance-summary', 300]
   ];
   stages.forEach(([selector, delay]) => {
     hero.querySelectorAll(selector).forEach(element => {
       if (element.closest('[data-mobility-wording], [data-mobility-intro]')) return;
       if (element.classList.contains('portal-hero-reveal')) return;
       element.classList.add('portal-hero-reveal');
       element.style.setProperty('--hero-delay', `${delay}ms`);
     });
   });
   hero.classList.add('portal-hero-motion');
   observer.observe(hero);
   observed.add(hero);
   });
 }
 window.initializePortalHeroes = initializeHeroes;
 initializeHeroes();
})();
