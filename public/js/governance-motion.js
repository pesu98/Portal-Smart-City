(() => {
  const page = document.querySelector('.ag-page');
  if (!page || page.dataset.governanceInitialized) return;
  page.dataset.governanceInitialized = 'true';
  const motion = matchMedia('(prefers-reduced-motion: no-preference)');
  page.classList.toggle('ag-motion', motion.matches);
  motion.addEventListener('change', () => {
    page.classList.toggle('ag-motion', motion.matches);
    if (!motion.matches) states.forEach((state, detail) => {
      if (state.animation) {
        state.animation.onfinish = null;
        state.animation.cancel();
        state.animation = null;
        detail.open = state.target;
        detail.style.overflow = '';
      }
    });
  });
  const chart = page.querySelector('.ag-chart');
  const nodes = [...chart.querySelectorAll('.ag-node')];
  const reveal = (el, direction = 'up', delay = 0) => {
    el.dataset.agReveal = direction;
    el.style.setProperty('--ag-delay', delay + 'ms');
  };
  reveal(page.querySelector('.ag-overview>div'), 'left');
  reveal(page.querySelector('.ag-overview figure'), 'right');
  page.querySelectorAll('.ag-heading').forEach(el => reveal(el));
  page.querySelectorAll('.ag-roles, .ag-initiatives, .ag-partners').forEach(group => {
    [...group.children].forEach((el, i) => reveal(el, 'up', (i % 3) * 90));
  });
  nodes.forEach((node, i) => node.style.setProperty('--ag-delay', i * 160 + 'ms'));
  const targets = [...page.querySelectorAll('[data-ag-reveal]'), chart, page.querySelector('.ag-partners')];
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('ag-visible');
        observer.unobserve(entry.target);
      }
    }), {threshold: .12});
    targets.forEach(el => observer.observe(el));
    // Ambient motion only runs while its section is actually on screen.
    const ambientObserver = new IntersectionObserver(entries => entries.forEach(entry => {
      entry.target.classList.toggle('ag-in-view', entry.isIntersecting);
    }));
    page.querySelectorAll('.ag-network-surface').forEach(el => ambientObserver.observe(el));
  } else targets.forEach(el => el.classList.add('ag-visible'));
  page.addEventListener('animationend', event => {
    if (event.animationName === 'ag-enter' && event.target.matches('[data-ag-reveal]')) {
      event.target.classList.add('ag-settled');
    }
  });
  const states = new Map();
  function highlight() {
    nodes.forEach(node => node.classList.toggle('ag-path-active', states.get(node)?.target ?? node.open));
    const branchActive = !!chart.querySelector('.ag-chart-branches .ag-path-active');
    chart.querySelector('.ag-chart-branches').classList.toggle('ag-path-active', branchActive);
    chart.querySelectorAll('.ag-chart-tier').forEach((tier, index) => {
      tier.classList.toggle('ag-path-active', branchActive || (index === 0 && nodes[1].classList.contains('ag-path-active')) || tier.querySelector('.ag-path-active') !== null);
    });
  }
  function expand(detail, target) {
    const previous = states.get(detail);
    const start = detail.getBoundingClientRect().height;
    if (previous?.animation) {
      previous.animation.onfinish = null;
      previous.animation.cancel();
    }
    const state = {target, animation:null};
    states.set(detail, state);
    detail.style.height = '';
    detail.style.overflow = '';
    if (!motion.matches || !detail.animate) {
      detail.open = target;
      highlight();
      return;
    }
    detail.open = true;
    const end = target ? detail.getBoundingClientRect().height :
      detail.querySelector('summary').getBoundingClientRect().height +
      parseFloat(getComputedStyle(detail).borderTopWidth) +
      parseFloat(getComputedStyle(detail).borderBottomWidth);
    detail.style.overflow = 'hidden';
    state.animation = detail.animate([{height:start + 'px'}, {height:end + 'px'}],
      {duration:280, easing:'cubic-bezier(.2,.7,.2,1)'});
    state.animation.onfinish = () => {
      detail.open = target;
      detail.style.overflow = '';
      state.animation = null;
    };
    highlight();
  }
  page.querySelectorAll('.ag-node, .ag-partner-details').forEach(detail => {
    detail.querySelector('summary').addEventListener('click', event => {
      event.preventDefault();
      const target = !(states.get(detail)?.target ?? detail.open);
      if (target && detail.classList.contains('ag-node')) {
        nodes.forEach(other => {
          if (other !== detail && (states.get(other)?.target ?? other.open)) expand(other, false);
        });
      }
      expand(detail, target);
    });
  });
  highlight();
})();
