(() => {
	'use strict';

	const menuToggle = document.querySelector('.menu-toggle');
	const navigation = document.querySelector('.primary-navigation');

	if (menuToggle && navigation) {
		menuToggle.addEventListener('click', () => {
			const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
			menuToggle.setAttribute('aria-expanded', String(!isOpen));
			navigation.classList.toggle('is-open', !isOpen);
		});

		navigation.addEventListener('click', (event) => {
			if (event.target.closest('a')) {
				menuToggle.setAttribute('aria-expanded', 'false');
				navigation.classList.remove('is-open');
			}
		});
	}

	const revealTargets = document.querySelectorAll('.section-block, .statement-section, .category-card, .woocommerce ul.products li.product');
	if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		const observer = new IntersectionObserver((entries, activeObserver) => {
			entries.forEach((entry) => {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					activeObserver.unobserve(entry.target);
				}
			});
		}, { threshold: 0.08 });

		revealTargets.forEach((target) => {
			target.classList.add('reveal-on-scroll');
			observer.observe(target);
		});
	}
})();
