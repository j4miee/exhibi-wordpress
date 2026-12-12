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

})();

/* Display each variation's own licence explanation when its option is chosen.
   Add the text in WooCommerce > Product > Variations > Description. */
(function($){
  if(!$) return;
  $(document).on('found_variation','form.variations_form',function(event,variation){
    var panel=document.querySelector('.exhibi-product-information');
    if(!panel) return;
    var copy=panel.querySelector('.exhibi-variation-licence-copy');
    var terms=panel.querySelector('.exhibi-licence-list');
    var description=(variation && variation.variation_description || '').trim();
    var selected=Array.from(this.querySelectorAll('select')).map(function(select){
      return select.options[select.selectedIndex] ? select.options[select.selectedIndex].text.trim() : '';
    }).filter(function(value){return value && value.toLowerCase()!=='choose an option';});
    var label=panel.querySelector('.exhibi-live-licence');
    if(label) label.textContent=selected.length ? selected.join(' / ') : 'Selected licence';
    if(description){
      copy.innerHTML=description;
      copy.hidden=false;
      terms.hidden=true;
    }else{
      copy.innerHTML='';
      copy.hidden=true;
      terms.hidden=false;
    }
  });
  $(document).on('reset_data','form.variations_form',function(){
    var panel=document.querySelector('.exhibi-product-information');
    if(!panel) return;
    var label=panel.querySelector('.exhibi-live-licence');
    if(label) label.textContent='Standard licence';
    var copy=panel.querySelector('.exhibi-variation-licence-copy');
    var terms=panel.querySelector('.exhibi-licence-list');
    copy.innerHTML='';
    copy.hidden=true;
    terms.hidden=false;
  });
})(window.jQuery);
