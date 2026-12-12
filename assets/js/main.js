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

  const sceneButtons = [...document.querySelectorAll('.scene-option')];
  const background = document.getElementById('studio-background');
  const logo = document.getElementById('studio-logo');
  const file = document.getElementById('studio-file');
  const upload = document.getElementById('studio-upload');
  const add = document.getElementById('studio-add-logo');
  const remove = document.getElementById('studio-remove');
  const exportButton = document.getElementById('studio-export');
  const scale = document.getElementById('logo-scale');
  const opacity = document.getElementById('logo-opacity');
  const scaleValue = document.getElementById('scale-value');
  const opacityValue = document.getElementById('opacity-value');
  const selected = document.getElementById('selected-scene');
  let currentScene = { id:'can', title:'Aluminium Can', src:'https://raw.githubusercontent.com/j4miee/watermark-mockup-studio/main/public/scenes/can.jpg', x:41, y:57, w:14 };
  let logoData = null;
  const updateLogo = () => {
    if (!logo) return;
    logo.style.left = currentScene.x + '%'; logo.style.top = currentScene.y + '%';
    logo.style.width = (currentScene.w * Number(scale.value)) + '%'; logo.style.opacity = Number(opacity.value) / 100;
    scaleValue.textContent = Math.round(Number(scale.value) * 100) + '%';
    opacityValue.textContent = opacity.value + '%';
  };
  const chooseFile = () => file?.click();
  upload?.addEventListener('click', chooseFile); add?.addEventListener('click', chooseFile);
  file?.addEventListener('change', () => {
    const f = file.files?.[0]; if (!f) return;
    if (!['image/png','image/svg+xml','image/jpeg'].includes(f.type)) { alert('Please choose a PNG, SVG or JPEG image.'); return; }
    const reader = new FileReader();
    reader.onload = () => {
      logoData = String(reader.result); logo.src = logoData; logo.hidden = false;
      add.hidden = true; remove.hidden = false; exportButton.disabled = false; updateLogo();
    };
    reader.readAsDataURL(f);
  });
  remove?.addEventListener('click', () => {
    logoData = null; logo.hidden = true; logo.removeAttribute('src'); add.hidden = false; remove.hidden = true; exportButton.disabled = true; if (file) file.value = '';
  });
  sceneButtons.forEach(button => button.addEventListener('click', () => {
    try {
      currentScene = JSON.parse(button.dataset.scene);
      background.src = currentScene.src;
      selected.textContent = 'Selected: ' + currentScene.title;
      sceneButtons.forEach(item => item.classList.toggle('is-selected', item === button));
      updateLogo();
    } catch (e) { console.error(e); }
  }));
  scale?.addEventListener('input', updateLogo); opacity?.addEventListener('input', updateLogo);

  const loadImage = src => new Promise((resolve, reject) => { const image = new Image(); image.crossOrigin = 'anonymous'; image.onload = () => resolve(image); image.onerror = reject; image.src = src; });
  exportButton?.addEventListener('click', async () => {
    if (!logoData) return;
    try {
      const [bg, mark] = await Promise.all([loadImage(currentScene.src), loadImage(logoData)]);
      const canvas = document.createElement('canvas'); canvas.width = bg.naturalWidth; canvas.height = bg.naturalHeight;
      const ctx = canvas.getContext('2d'); if (!ctx) return;
      ctx.drawImage(bg,0,0);
      const width = canvas.width * currentScene.w * Number(scale.value) / 100;
      const height = width * mark.naturalHeight / mark.naturalWidth;
      ctx.globalAlpha = Number(opacity.value) / 100; ctx.globalCompositeOperation = 'multiply';
      ctx.drawImage(mark, canvas.width * currentScene.x / 100 - width/2, canvas.height * currentScene.y / 100 - height/2, width, height);
      ctx.globalAlpha = 1; ctx.globalCompositeOperation = 'source-over';
      ctx.save(); ctx.translate(canvas.width/2,canvas.height/2); ctx.rotate(-Math.PI/6);
      ctx.font = '600 ' + Math.round(canvas.width/28) + 'px "Inter Tight",sans-serif'; ctx.fillStyle = 'rgba(20,20,20,.22)'; ctx.textAlign = 'center';
      for (let y=-canvas.height;y<canvas.height;y+=canvas.width/7) for(let x=-canvas.width;x<canvas.width;x+=canvas.width/2.4) ctx.fillText('EXHIBI · PREVIEW',x+((y/10)%200),y);
      ctx.restore();
      const anchor=document.createElement('a'); anchor.download='exhibi-'+currentScene.id+'-preview.jpg'; anchor.href=canvas.toDataURL('image/jpeg',.88); anchor.click();
    } catch(error) { console.error('Could not export the preview',error); alert('This image could not be exported. Try another scene or image.'); }
  });
  sceneButtons[0]?.dispatchEvent(new Event('click'));
})();


/* Sync the licence information with the selected WooCommerce variation.
   Add the relevant explanation to each variation's Description field. */
(function($){
  if(!$) return;
  $(document).on('found_variation','form.variations_form',function(event,variation){
    var $panel=$('.exhibi-product-information').first();
    if(!$panel.length) return;
    var $copy=$panel.find('.exhibi-variation-licence-copy');
    var $terms=$panel.find('.exhibi-licence-list');
    var description=(variation && variation.variation_description || '').trim();
    var selected=[];
    $(this).find('select').each(function(){
      var value=$(this).find('option:selected').text().trim();
      if(value && value.toLowerCase()!=='choose an option') selected.push(value);
    });
    $panel.find('.exhibi-live-licence').text(selected.length ? selected.join(' / ') : 'Selected licence');
    if(description){
      $copy.html(description).prop('hidden',false);
      $terms.hide();
    }else{
      $copy.empty().prop('hidden',true);
      $terms.show();
    }
  });
  $(document).on('reset_data','form.variations_form',function(){
    var $panel=$('.exhibi-product-information').first();
    $panel.find('.exhibi-live-licence').text('Standard licence');
    $panel.find('.exhibi-variation-licence-copy').empty().prop('hidden',true);
    $panel.find('.exhibi-licence-list').show();
  });
})(window.jQuery);
