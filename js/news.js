(() => {
 const root = document.querySelector('.news-page');
 if (!root) return;
 const slides = [...root.querySelectorAll('.news-feature-slide')];
 const controls = root.querySelector('.news-feature-controls');
 const dots = [...controls.querySelectorAll('[data-slide]')];
 const sideList = root.querySelector('.news-side-list');
 const sideStories = [...sideList.querySelectorAll('[data-story]')];
 let selected = 0;
 function showSlide(index) {
   selected = (index + slides.length) % slides.length;
   slides.forEach((slide,i) => { slide.hidden = i !== selected; });
   dots.forEach((dot,i) => dot.setAttribute('aria-pressed', String(i === selected)));
   sideStories.forEach(item => { item.hidden = true; });
   for (let offset = 1; offset <= Math.min(3, slides.length - 1); offset++) {
     const nextIndex = (selected + offset) % slides.length;
     const item = sideStories.find(story => Number(story.dataset.story) === nextIndex);
     if (item) { item.hidden = false; sideList.append(item); }
   }
   controls.querySelectorAll('[data-step]').forEach(button => { button.disabled = slides.length < 2; });
   root.querySelector('#news-feature-status').textContent = 'Featured news ' + (selected + 1) + ' of ' + slides.length;
 }
 dots.forEach((dot,i) => dot.addEventListener('click', () => showSlide(i)));
 controls.querySelectorAll('[data-step]').forEach(button => button.addEventListener('click', () => showSlide(selected + Number(button.dataset.step))));
 controls.hidden = false;
 showSlide(0);
 const section = root.querySelector('.news-browse');
 const cards = [...section.querySelectorAll('.news-tile')];
 const years = [...section.querySelectorAll('button[data-year]')];
 const search = section.querySelector('#news-keyword');
 const size = section.querySelector('#news-page-size');
 const pagination = section.querySelector('.news-pagination');
 let year = 'all', page = 1;
 function render(focusPage = false) {
   const words = search.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
   const matches = cards.filter(card => (year === 'all' || card.dataset.year === year) && words.every(word => card.dataset.keywords.toLowerCase().includes(word)));
   const perPage = Number(size.value);
   const totalPages = Math.max(1, Math.ceil(matches.length / perPage));
   page = Math.min(page, totalPages);
   const start = (page - 1) * perPage;
   const visible = new Set(matches.slice(start,start + perPage));
   cards.forEach(card => { card.hidden = !visible.has(card); });
   years.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.year === year)));
   section.querySelector('#news-results').textContent = matches.length ? 'Showing ' + (start + 1) + '–' + Math.min(start + perPage,matches.length) + ' of ' + matches.length + ' news' : 'Showing 0 news';
   section.querySelector('.news-no-results').hidden = matches.length > 0;
   pagination.replaceChildren();
   if (matches.length) {
     const addButton = (text, target, disabled, label) => {
       const button = document.createElement('button');
       button.type = 'button'; button.textContent = text; button.disabled = disabled;
       button.setAttribute('aria-label',label);
       if (text === String(page)) button.setAttribute('aria-current','page');
       button.addEventListener('click', () => { page = target; render(true); });
       pagination.append(button);
     };
     addButton('←',page-1,page===1,'Previous news page');
     for (let i=1;i<=totalPages;i++) addButton(String(i),i,false,'News page '+i);
     addButton('→',page+1,page===totalPages,'Next news page');
   }
   if (focusPage) {
     pagination.querySelector('[aria-current="page"]')?.focus({preventScroll:true});
     section.scrollIntoView({behavior:'instant',block:'start'});
   }
 }
 years.forEach(button => button.addEventListener('click', () => { year = button.dataset.year; page = 1; render(); }));
 search.addEventListener('input', () => { page=1; render(); });
 size.addEventListener('change', () => { page=1; render(); });
 section.querySelector('#news-reset').addEventListener('click', () => { year='all'; page=1; search.value=''; render(); search.focus(); });
 section.querySelector('.news-filterbar').hidden = false;
 section.querySelector('.news-page-size').hidden = false;
 render();
})();
