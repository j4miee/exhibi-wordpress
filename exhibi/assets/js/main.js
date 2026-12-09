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

  // Editorial approach section: scroll parallax and selectable feature rows.
  const parallaxStage = document.querySelector('[data-parallax-stage]');
  const parallaxItems = [...document.querySelectorAll('[data-parallax]')];
  const approachFeatures = [...document.querySelectorAll('[data-approach-feature]')];
  if (parallaxStage && parallaxItems.length && !reduceMotion) {
    let frame = 0;
    const updateParallax = () => {
      frame = 0;
      const rect = parallaxStage.getBoundingClientRect();
      const progress = (window.innerHeight * .5 - (rect.top + rect.height * .5)) / (window.innerHeight + rect.height);
      parallaxItems.forEach(item => {
        const factor = Number(item.dataset.parallax) || 0;
        item.style.transform = 'translate3d(0,' + (progress * factor * 520) + 'px,0)';
      });
    };
    const requestParallax = () => { if (!frame) frame = window.requestAnimationFrame(updateParallax); };
    updateParallax();
    window.addEventListener('scroll', requestParallax, {passive:true});
    window.addEventListener('resize', requestParallax);
  }
  approachFeatures.forEach(button => button.addEventListener('click', () => {
    approachFeatures.forEach(item => item.classList.toggle('is-active', item === button));
  }));

  // Homepage hero carousel.
  document.querySelectorAll('[data-hero-carousel]').forEach(carousel => {
    const slides = [...carousel.querySelectorAll('.hero-carousel-slide')];
    if (slides.length < 2) return;
    let current = 0;
    const status = carousel.querySelector('[data-hero-status]');
    const show = index => {
      slides[current].classList.remove('is-active');
      slides[current].setAttribute('aria-hidden', 'true');
      current = (index + slides.length) % slides.length;
      slides[current].classList.add('is-active');
      slides[current].setAttribute('aria-hidden', 'false');
      if (status) status.textContent = String(current + 1).padStart(2, '0') + ' / ' + String(slides.length).padStart(2, '0');
    };
    carousel.querySelector('[data-hero-prev]')?.addEventListener('click', () => show(current - 1));
    carousel.querySelector('[data-hero-next]')?.addEventListener('click', () => show(current + 1));
    if (!reduceMotion) {
      let timer = window.setInterval(() => show(current + 1), Math.max(2000, Number(carousel.dataset.interval) || 5000));
      carousel.addEventListener('mouseenter', () => window.clearInterval(timer));
      carousel.addEventListener('mouseleave', () => { window.clearInterval(timer); timer = window.setInterval(() => show(current + 1), Math.max(2000, Number(carousel.dataset.interval) || 5000)); });
    }
  });

  // Update Exhibi licence details when a WooCommerce variation is selected.
  document.querySelectorAll('form.variations_form').forEach(form => {
    const panel = document.querySelector('[data-exhibi-licence-panel]');
    if (!panel) return;
    const name = panel.querySelector('[data-exhibi-licence-name]');
    const values = [...panel.querySelectorAll('[data-exhibi-license-value]')];
    const setDetails = variation => {
      const data = variation && variation.exhibi_license_data ? variation.exhibi_license_data : null;
      if (!data) {
        panel.classList.remove('has-selection');
        if (name) name.textContent = 'Select a licence';
        values.forEach(row => { row.textContent = '—'; });
        return;
      }
      const selected = Object.keys(variation.attributes || {}).map(key => {
        const select = form.querySelector('[name="' + key + '"]');
        const option = select && select.options[select.selectedIndex];
        return option ? option.textContent.trim() : variation.attributes[key];
      }).filter(Boolean).join(' / ');
      if (name) name.textContent = selected || 'Selected licence';
      values.forEach(row => { row.textContent = data[row.dataset.exhibiLicenseValue] || 'Not specified'; });
      panel.classList.add('has-selection');
    };
    if (window.jQuery) {
      window.jQuery(form).on('found_variation', (event, variation) => setDetails(variation));
      window.jQuery(form).on('reset_data hide_variation', () => setDetails(null));
    }
  });

})();