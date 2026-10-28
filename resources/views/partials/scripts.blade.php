
  <script>
      document.documentElement.classList.add('has-js');
      document.addEventListener('keydown', event => {
          if (['Tab', 'ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight'].includes(event.key)) {
              document.documentElement.classList.add('keyboard-navigation');
          }
      });
      document.addEventListener('pointerdown', () => document.documentElement.classList.remove('keyboard-navigation'), {
          passive: true
      });
      // Bootstrap loads after this script; initialize hover once it is ready.
      document.addEventListener('DOMContentLoaded', () => {
          if (!window.bootstrap?.Dropdown) return;
          const hoverNavigation = window.matchMedia('(min-width: 1200px) and (hover: hover) and (pointer: fine)');
          const dropdownToggles = [...document.querySelectorAll('#media-menu, #about-menu, #ratings-menu')];
          document.querySelectorAll('#primary-navigation .navbar-nav > .nav-item').forEach(navItem => {
              navItem.addEventListener('mouseenter', () => {
                  if (!hoverNavigation.matches) return;
                  dropdownToggles.forEach(toggle => {
                      if (!navItem.contains(toggle)) bootstrap.Dropdown.getOrCreateInstance(toggle).hide();
                  });
              });
          });
          document.querySelectorAll('#media-menu, #about-menu, #ratings-menu').forEach(toggle => {
              const item = toggle.closest('.dropdown');
              const dropdown = bootstrap.Dropdown.getOrCreateInstance(toggle);
              let closeTimer;
              item.addEventListener('mouseenter', () => {
                  if (!hoverNavigation.matches) return;
                  document.documentElement.classList.remove('keyboard-navigation');
                  clearTimeout(closeTimer);
                  dropdown.show();
              });
              item.addEventListener('mouseleave', () => {
                  if (!hoverNavigation.matches) return;
                  closeTimer = setTimeout(() => {
                      const keyboardFocus = document.documentElement.classList.contains('keyboard-navigation') && item.contains(document.activeElement);
                      if (!item.matches(':hover') && !keyboardFocus) dropdown.hide();
                  }, 150);
              });
              item.addEventListener('focusout', () => {
                  if (!hoverNavigation.matches) return;
                  setTimeout(() => {
                      if (!item.matches(':hover') && !item.contains(document.activeElement)) dropdown.hide();
                  }, 0);
              });
          });
      });
      const themeToggle = document.querySelector('#theme-toggle');
      if (themeToggle) {
          const syncThemeButton = () => {
              const dark = document.documentElement.dataset.bsTheme === 'dark';
              themeToggle.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
              themeToggle.title = dark ? 'Switch to light mode' : 'Switch to dark mode';
              themeToggle.querySelector('i').className = dark ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
          };
          themeToggle.addEventListener('click', () => {
              const theme = document.documentElement.dataset.bsTheme === 'dark' ? 'light' : 'dark';
              document.documentElement.dataset.bsTheme = theme;
              try {
                  localStorage.setItem('portal-theme', theme);
              } catch (_) {}
              syncThemeButton();
          });
          syncThemeButton();
      }
      const citySlideshow = document.querySelector('.city-slideshow');
      if (citySlideshow) {
          const slides = [...citySlideshow.querySelectorAll('.city-slide')];
          const slideTrack = citySlideshow.querySelector('.city-slide-track');
          const dots = [...citySlideshow.querySelectorAll('.city-dot')];
          const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
          let current = 0;
          let hovered = false;
          let timer;
          const showSlide = index => {
              current = (index + slides.length) % slides.length;
              slideTrack.style.transform = `translateX(-${current * 100}%)`;
              slides.forEach((slide, i) => {
                  slide.classList.toggle('is-active', i === current);
                  slide.setAttribute('aria-hidden', String(i !== current));
                  dots[i].classList.toggle('is-active', i === current);
                  if (i === current) dots[i].setAttribute('aria-current', 'true');
                  else dots[i].removeAttribute('aria-current');
              });
          };
          const schedule = () => {
              clearTimeout(timer);
              const keyboardFocused = dots.some(dot => dot.matches(':focus-visible'));
              if (!reducedMotion.matches && !hovered && !document.hidden && !keyboardFocused) {
                  timer = setTimeout(() => {
                      showSlide(current + 1);
                      schedule();
                  }, 2000);
              }
          };
          dots.forEach((dot, index) => dot.addEventListener('click', () => {
              showSlide(index);
              schedule();
          }));
          citySlideshow.addEventListener('mouseenter', () => {
              hovered = true;
              schedule();
          });
          citySlideshow.addEventListener('mouseleave', () => {
              hovered = false;
              schedule();
          });
          citySlideshow.addEventListener('focusin', schedule);
          citySlideshow.addEventListener('focusout', () => setTimeout(schedule, 0));
          document.addEventListener('visibilitychange', schedule);
          reducedMotion.addEventListener('change', schedule);
          citySlideshow.querySelector('.city-slideshow-controls').hidden = false;
          schedule();
      }
      const initiativeTrack = document.querySelector('#initiative-track');
      const newsTrack = document.querySelector('#news-track');
      if (newsTrack) {
          const previous = document.querySelector('.news-prev');
          const next = document.querySelector('.news-next');
          const dotGroup = document.querySelector('.news-dots');
          let positions = [];
          const nearest = () => positions.reduce((best, position, i) => Math.abs(position - newsTrack.scrollLeft) < Math.abs(positions[best] - newsTrack.scrollLeft) ? i : best, 0);
          const sync = () => {
              const active = nearest();
              previous.disabled = newsTrack.scrollLeft <= 2;
              next.disabled = newsTrack.scrollLeft >= newsTrack.scrollWidth - newsTrack.clientWidth - 2;
              [...dotGroup.children].forEach((dot, i) => {
                  dot.classList.toggle('is-active', i === active);
                  if (i === active) dot.setAttribute('aria-current', 'true');
                  else dot.removeAttribute('aria-current');
              });
          };
          const go = index => newsTrack.scrollTo({
              left: positions[Math.max(0, Math.min(index, positions.length - 1))],
              behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'
          });
          const rebuild = () => {
              const slides = [...newsTrack.children];
              const step = slides[0].getBoundingClientRect().width + parseFloat(getComputedStyle(newsTrack).gap);
              const max = Math.max(0, newsTrack.scrollWidth - newsTrack.clientWidth);
              positions = [...new Set(slides.map((_, i) => Math.min(Math.round(i * step), max)))];
              dotGroup.replaceChildren();
              positions.forEach((_, i) => {
                  const dot = document.createElement('button');
                  dot.type = 'button';
                  dot.className = 'city-dot';
                  dot.setAttribute('aria-label', `Show news position ${i + 1} of ${positions.length}`);
                  dot.setAttribute('aria-controls', 'news-track');
                  dot.addEventListener('click', () => go(i));
                  dotGroup.append(dot);
              });
              sync();
          };
          previous.addEventListener('click', () => go(nearest() - 1));
          next.addEventListener('click', () => go(nearest() + 1));
          newsTrack.addEventListener('scroll', sync, {
              passive: true
          });
          newsTrack.addEventListener('keydown', event => {
              if (event.target !== newsTrack || !['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
              event.preventDefault();
              go(nearest() + (event.key === 'ArrowRight' ? 1 : -1));
          });
          let drag = null;
          let suppressNewsClick = false;
          newsTrack.addEventListener('pointerdown', event => {
              if (event.pointerType !== 'mouse' || event.button !== 0) return;
              suppressNewsClick = false;
              drag = {
                  id: event.pointerId,
                  x: event.clientX,
                  left: newsTrack.scrollLeft,
                  moved: false
              };
          });
          newsTrack.addEventListener('pointermove', event => {
              if (!drag) return;
              if (!drag.moved && Math.abs(event.clientX - drag.x) > 6) {
                  drag.moved = true;
                  newsTrack.setPointerCapture(event.pointerId);
                  newsTrack.classList.add('is-dragging');
              }
              if (drag.moved) newsTrack.scrollLeft = drag.left + drag.x - event.clientX;
          });
          const stopDrag = event => {
              if (!drag || event.pointerId !== drag.id) return;
              suppressNewsClick = drag.moved;
              drag = null;
              newsTrack.classList.remove('is-dragging');
              if (newsTrack.hasPointerCapture(event.pointerId)) newsTrack.releasePointerCapture(event.pointerId);
              if (suppressNewsClick) go(nearest());
          };
          newsTrack.addEventListener('dragstart', event => event.preventDefault());
          newsTrack.addEventListener('click', event => {
              if (suppressNewsClick && event.detail !== 0) {
                  event.preventDefault();
                  event.stopPropagation();
                  suppressNewsClick = false;
              }
          }, true);
          ['pointerup', 'pointercancel', 'lostpointercapture'].forEach(name => newsTrack.addEventListener(name, stopDrag));
          window.addEventListener('resize', rebuild);
          document.querySelector('.news-carousel-controls').hidden = false;
          rebuild();
      }
      if (initiativeTrack) {
          const previous = document.querySelector('.initiative-prev');
          const next = document.querySelector('.initiative-next');
          previous.hidden = next.hidden = false;
          const updateArrows = () => {
              previous.disabled = initiativeTrack.scrollLeft <= 2;
              next.disabled = initiativeTrack.scrollLeft >= initiativeTrack.scrollWidth - initiativeTrack.clientWidth - 2;
          };
          const moveInitiatives = direction => {
              const slide = initiativeTrack.querySelector('.initiative-slide');
              const step = slide.getBoundingClientRect().width + parseFloat(getComputedStyle(initiativeTrack).gap);
              const position = Math.round(initiativeTrack.scrollLeft / step);
              initiativeTrack.scrollTo({
                  left: (position + direction) * step,
                  behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'
              });
          };
          previous.addEventListener('click', () => moveInitiatives(-1));
          next.addEventListener('click', () => moveInitiatives(1));
          // Touch and trackpad gestures use native scrolling; add mouse dragging.
          let drag = null;
          initiativeTrack.addEventListener('pointerdown', event => {
              if (event.pointerType !== 'mouse' || event.button !== 0) return;
              drag = {
                  id: event.pointerId,
                  x: event.clientX,
                  scroll: initiativeTrack.scrollLeft
              };
              initiativeTrack.setPointerCapture(event.pointerId);
              initiativeTrack.classList.add('is-dragging');
          });
          initiativeTrack.addEventListener('pointermove', event => {
              if (!drag || event.pointerId !== drag.id) return;
              initiativeTrack.scrollLeft = drag.scroll + drag.x - event.clientX;
          });
          const endDrag = event => {
              if (!drag || event.pointerId !== drag.id) return;
              drag = null;
              initiativeTrack.classList.remove('is-dragging');
              if (initiativeTrack.hasPointerCapture(event.pointerId)) initiativeTrack.releasePointerCapture(event.pointerId);
              moveInitiatives(0);
          };
          initiativeTrack.addEventListener('pointerup', endDrag);
          initiativeTrack.addEventListener('pointercancel', endDrag);
          initiativeTrack.addEventListener('lostpointercapture', endDrag);
          initiativeTrack.addEventListener('keydown', event => {
              if (event.target !== initiativeTrack || !['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
              event.preventDefault();
              moveInitiatives(event.key === 'ArrowRight' ? 1 : -1);
          });
          initiativeTrack.addEventListener('scroll', updateArrows, {
              passive: true
          });
          window.addEventListener('resize', updateArrows);
          updateArrows();
      }
      const portalSearch = document.querySelector('#portal-search');
      const navbarSearch = document.querySelector('#navbar-search');
      navbarSearch?.addEventListener('shown.bs.collapse', () => portalSearch?.querySelector('input').focus());
      if (portalSearch) {
          portalSearch.addEventListener('submit', event => {
              event.preventDefault();
              const query = event.currentTarget.q.value.trim().toLowerCase();
              const result = document.querySelector('.search-feedback');
              if (!query) {
                  result.textContent = 'Enter a keyword to search the portal.';
                  return;
              }
              const match = [...document.querySelectorAll('.kpi-card, .initiative-card, .news-card, .domain-card')].find(item => item.textContent.toLowerCase().includes(query));
              if (match?.classList.contains('domain-card')) {
                  match.hidden = false;
                  match.open = true;
              }
              result.textContent = match ? '' : `No results found for “${query}”.`;
              if (match) match.scrollIntoView({
                  behavior: 'smooth',
                  block: 'center'
              });
          });
      }
      document.querySelector('#year').textContent = new Date().getFullYear();
      const progress = document.querySelector('.scroll-progress');
      const siteHeader = document.querySelector('#top');
      let progressScheduled = false;
      const updateProgress = () => {
          // Separate thresholds avoid flicker as the sticky navbar shrinks.
          const compactThreshold = siteHeader?.classList.contains('is-scrolled') ? 12 : 64;
          siteHeader?.classList.toggle('is-scrolled', window.scrollY > compactThreshold);
          const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
          progress.style.width = (maxScroll > 0 ? window.scrollY / maxScroll * 100 : 0) + '%';
          progressScheduled = false;
      };
      window.addEventListener('scroll', () => {
          if (!progressScheduled) {
              progressScheduled = true;
              requestAnimationFrame(updateProgress);
          }
      }, {
          passive: true
      });
      updateProgress();
      if ('IntersectionObserver' in window) {
          const revealObserver = new IntersectionObserver(entries => {
              entries.forEach(entry => {
                  entry.target.classList.toggle('is-visible', entry.isIntersecting);
              });
          }, {
              threshold: 0,
              rootMargin: '0px 0px -40px 0px'
          });
          document.querySelectorAll('.reveal').forEach(item => revealObserver.observe(item));
      } else {
          document.querySelectorAll('.reveal').forEach(item => item.classList.add('is-visible'));
      }
      const motionAllowed = window.matchMedia('(prefers-reduced-motion: no-preference)').matches;
      if (motionAllowed && 'IntersectionObserver' in window) {
          const countFrames = new WeakMap();
          const countObserver = new IntersectionObserver(entries => {
              entries.forEach(entry => {
                  const number = entry.target;
                  cancelAnimationFrame(countFrames.get(number));
                  if (!entry.isIntersecting) {
                      number.textContent = number.dataset.count;
                      return;
                  }
                  const target = Number(number.dataset.count);
                  const started = performance.now();
                  const animate = now => {
                      const progress = Math.min((now - started) / 1200, 1);
                      number.textContent = String(Math.round(target * (1 - Math.pow(1 - progress, 3))));
                      if (progress < 1) countFrames.set(number, requestAnimationFrame(animate));
                  };
                  countFrames.set(number, requestAnimationFrame(animate));
              });
          }, {
              threshold: 0.6
          });
          document.querySelectorAll('[data-count]').forEach(number => countObserver.observe(number));
      }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="{{ asset('js/navigation-dropdowns.js?v=' . (filemtime(public_path('js/navigation-dropdowns.js')))) }}" defer></script>
<script src="{{ asset('js/page-heroes.js?v=' . (filemtime(public_path('js/page-heroes.js')))) }}" defer></script>
<script src="{{ asset('js/filters.js?v=' . (filemtime(public_path('js/filters.js')))) }}" defer></script>
<script src="{{ asset('js/filter-dropdowns.js?v=' . (filemtime(public_path('js/filter-dropdowns.js')))) }}" defer></script>
<script src="{{ asset('js/profile-login.js?v=' . filemtime(public_path('js/profile-login.js'))) }}" defer></script>
