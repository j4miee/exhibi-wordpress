(() => {
  'use strict';
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const revealNodes = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !reduceMotion) {
    const observer = new IntersectionObserver((entries, active) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) { entry.target.classList.add('is-visible'); active.unobserve(entry.target); }
      });
    }, { threshold: 0.12 });
    revealNodes.forEach(node => observer.observe(node));
  } else revealNodes.forEach(node => node.classList.add('is-visible'));

  const intro = document.querySelector('.scroll-intro');
  if (intro) {
    const words = [...intro.querySelectorAll('.scroll-word')];
    const paint = () => {
      const rect = intro.getBoundingClientRect();
      const progress = Math.min(1, Math.max(0, (window.innerHeight * .85 - rect.top) / (rect.height + window.innerHeight * .3)));
      const count = Math.floor(progress * words.length);
      words.forEach((word, index) => word.classList.toggle('is-on', index < count));
    };
    paint(); window.addEventListener('scroll', paint, { passive: true });
  }

  const menuButton = document.querySelector('.mobile-menu-toggle');
  const mobileNav = document.querySelector('.mobile-nav');
  if (menuButton && mobileNav) {
    menuButton.addEventListener('click', () => {
      const open = menuButton.getAttribute('aria-expanded') === 'true';
      menuButton.setAttribute('aria-expanded', String(!open));
      menuButton.textContent = open ? 'Menu +' : 'Close ×';
      mobileNav.hidden = open;
    });
    mobileNav.addEventListener('click', event => {
      if (event.target.closest('a')) { mobileNav.hidden = true; menuButton.setAttribute('aria-expanded', 'false'); menuButton.textContent = 'Menu +'; }
    });
  }

  const cards = [...document.querySelectorAll('.product-card')];
  const filterButtons = [...document.querySelectorAll('[data-category-filter]')];
  const themeButtons = [...document.querySelectorAll('[data-theme-filter], [data-theme-chip]')];
  const clear = document.querySelector('.clear-filters');
  const visibleCount = document.getElementById('visible-count');
  let category = 'all', theme = '';
  const applyFilters = () => {
    let count = 0;
    cards.forEach(card => {
      const tags = (card.dataset.productTags || '').toLowerCase();
      const free = card.dataset.productFree === '1';
      const categoryMatch = category === 'all' || tags.includes(category);
      let themeMatch = true;
      if (theme === 'free') themeMatch = free;
      else if (theme === 'print') themeMatch = /print|paper|stationery|menu/.test(tags);
      else if (theme === 'apparel' || theme === 'lifestyle') themeMatch = /apparel|lifestyle|retail|tote/.test(tags);
      else if (theme === 'hospitality') themeMatch = /hospitality|coffee|packaging|restaurant|bar/.test(tags);
      const show = categoryMatch && themeMatch;
      card.hidden = !show; if (show) count++;
    });
    if (visibleCount) visibleCount.textContent = String(count);
    if (clear) clear.hidden = category === 'all' && !theme;
    filterButtons.forEach(button => button.classList.toggle('is-active', button.dataset.categoryFilter === category));
    themeButtons.forEach(button => button.classList.toggle('is-active', (button.dataset.themeFilter || button.dataset.themeChip) === theme));
  };
  filterButtons.forEach(button => button.addEventListener('click', () => { category = button.dataset.categoryFilter; theme = ''; applyFilters(); }));
  themeButtons.forEach(button => button.addEventListener('click', () => {
    const next = button.dataset.themeFilter || button.dataset.themeChip;
    theme = theme === next ? '' : next; category = 'all'; applyFilters();
    document.getElementById('catalogue')?.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth' });
  }));
  if (clear) clear.addEventListener('click', () => { category = 'all'; theme = ''; applyFilters(); });
  document.querySelectorAll('[data-collection-filter]').forEach(link => link.addEventListener('click', () => {
    category = link.dataset.collectionFilter; theme = ''; applyFilters();
  }));
  applyFilters();

})();
