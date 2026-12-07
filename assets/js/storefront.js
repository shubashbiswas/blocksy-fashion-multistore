/**
 * Sui Suto / Blocksy Fashion Multistore — Frontend JavaScript Runtime
 *
 * Lightweight, dependency-free storefront runtime. Registers progressive
 * enhancements via window.BFMStorefront without duplicating Blocksy's scripts.
 *
 * @package BlocksyFashionMultistore
 * @since   0.1.0
 */

(function (window, document) {
	'use strict';

	const config = window.bfmStorefrontConfig || {
		siteId: 1,
		siteSlug: 'site-1',
		isMultisite: false,
		isWooActive: false,
		i18n: {},
	};

	const modules = [];

	/**
	 * Register a frontend behavior module to run on DOM ready.
	 *
	 * @param {string}   name Module identifier.
	 * @param {Function} init Callback receiving { config, document, window }.
	 */
	function register(name, init) {
		if (typeof name !== 'string' || typeof init !== 'function') {
			return;
		}
		modules.push({ name, init });
	}

	/**
	 * Execute all registered storefront modules safely.
	 */
	function boot() {
		document.documentElement.classList.add('bfm-js-ready');

		for (let i = 0; i < modules.length; i += 1) {
			try {
				modules[i].init({ config, document, window });
			} catch (err) {
				if (window.console && typeof window.console.error === 'function') {
					window.console.error('[BFMStorefront] Module error (' + modules[i].name + '):', err);
				}
			}
		}
	}

	/**
	 * Horizontal left/right swipeable carousel controls for homepage rails.
	 */
	register('carousel', function ({ document: doc, window: win }) {
		const carousels = doc.querySelectorAll('[data-bfm-carousel]');
		if (!carousels.length) {
			return;
		}

		carousels.forEach(function (wrapper) {
			const id = wrapper.getAttribute('data-bfm-carousel');
			const track = id ? doc.getElementById(id) : wrapper.querySelector('.bfm-carousel__track');
			if (!track) {
				return;
			}

			const controls = doc.querySelector('[data-bfm-carousel-controls="' + id + '"]');
			const prevBtn = doc.querySelector('[data-bfm-carousel-prev="' + id + '"]');
			const nextBtn = doc.querySelector('[data-bfm-carousel-next="' + id + '"]');

			const getStep = function () {
				const firstItem = track.querySelector('.bfm-carousel__item');
				if (!firstItem) {
					return Math.max(240, Math.round(track.clientWidth * 0.75));
				}
				const style = win.getComputedStyle(track);
				const gap = parseFloat(style.columnGap || style.gap || '16') || 16;
				const itemWidth = firstItem.getBoundingClientRect().width + gap;
				const visibleCards = Math.max(1, Math.floor(track.clientWidth / itemWidth));
				return Math.round(itemWidth * Math.max(1, Math.min(2, visibleCards)));
			};

			const syncButtons = function () {
				const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
				const hasOverflow = maxScroll > 4;

				if (controls) {
					controls.hidden = !hasOverflow;
				}
				if (prevBtn) {
					prevBtn.disabled = !hasOverflow || track.scrollLeft <= 2;
				}
				if (nextBtn) {
					nextBtn.disabled = !hasOverflow || track.scrollLeft >= maxScroll - 2;
				}
			};

			if (prevBtn) {
				prevBtn.addEventListener('click', function () {
					track.scrollBy({ left: -getStep(), behavior: 'smooth' });
				});
			}

			if (nextBtn) {
				nextBtn.addEventListener('click', function () {
					track.scrollBy({ left: getStep(), behavior: 'smooth' });
				});
			}

			track.addEventListener('keydown', function (event) {
				if (event.key === 'ArrowRight') {
					event.preventDefault();
					track.scrollBy({ left: getStep(), behavior: 'smooth' });
				} else if (event.key === 'ArrowLeft') {
					event.preventDefault();
					track.scrollBy({ left: -getStep(), behavior: 'smooth' });
				}
			});

			let rafId = 0;
			track.addEventListener(
				'scroll',
				function () {
					if (rafId) {
						return;
					}
					rafId = win.requestAnimationFrame(function () {
						rafId = 0;
						syncButtons();
					});
				},
				{ passive: true }
			);

			win.addEventListener('resize', syncButtons, { passive: true });
			syncButtons();
		});
	});

	/**
	 * Add subtle elevation to the sticky header when scrolled past 24px.
	 */
	register('sticky-header-state', function ({ document: doc, window: win }) {
		const header = doc.querySelector('.ct-header');
		if (!header) {
			return;
		}

		const updateState = function () {
			if (win.scrollY > 24) {
				header.classList.add('is-scrolled');
			} else {
				header.classList.remove('is-scrolled');
			}
		};

		updateState();
		win.addEventListener('scroll', updateState, { passive: true });
	});

	/**
	 * Toggle the Shop & Category Archive filter drawer cleanly.
	 */
	register('archive-filters', function ({ document: doc, window: win }) {
		const toggleBtn = doc.querySelector('[data-bfm-filter-toggle]');
		const drawer = doc.getElementById('bfm-filter-drawer');
		if (!toggleBtn || !drawer) {
			return;
		}

		const params = new win.URLSearchParams(win.location.search);
		let hasActiveFilter = params.has('min_price') || params.has('max_price');
		if (!hasActiveFilter) {
			params.forEach(function (val, key) {
				if (key.indexOf('filter_') === 0 && val !== '') {
					hasActiveFilter = true;
				}
			});
		}

		if (hasActiveFilter) {
			drawer.hidden = false;
			toggleBtn.setAttribute('aria-expanded', 'true');
		}

		toggleBtn.addEventListener('click', function () {
			const isOpen = toggleBtn.getAttribute('aria-expanded') === 'true';
			toggleBtn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
			drawer.hidden = isOpen;
		});
	});

	/**
	 * Progressively enhance WooCommerce variable product <select> dropdowns
	 * into accessible clickable swatches while preserving native WooCommerce
	 * variation selection, pricing, images, and stock validation.
	 */
	register('variation-swatches', function ({ document: doc }) {
		const forms = doc.querySelectorAll('form.variations_form');
		if (!forms.length) {
			return;
		}

		forms.forEach(function (form) {
			const selects = form.querySelectorAll('.variations select');
			if (!selects.length) {
				return;
			}

			const syncAll = function () {
				selects.forEach(function (select) {
					const container = select.parentElement ? select.parentElement.querySelector('.bfm-swatches') : null;
					if (!container) {
						return;
					}
					const currentVal = select.value;
					const buttons = container.querySelectorAll('.bfm-swatch');
					buttons.forEach(function (btn) {
						const opt = Array.prototype.find.call(select.options, function (o) {
							return o.value === btn.getAttribute('data-value');
						});
						const isDisabled = !opt || opt.disabled;
						btn.classList.toggle('is-selected', btn.getAttribute('data-value') === currentVal);
						btn.classList.toggle('is-disabled', isDisabled);
						btn.disabled = isDisabled;
						btn.setAttribute('aria-pressed', btn.getAttribute('data-value') === currentVal ? 'true' : 'false');
					});
				});
			};

			selects.forEach(function (select) {
				if (select.dataset.bfmSwatchesReady === '1') {
					return;
				}
				select.dataset.bfmSwatchesReady = '1';

				const swatchGroup = doc.createElement('div');
				swatchGroup.className = 'bfm-swatches';
				swatchGroup.setAttribute('role', 'group');

				Array.prototype.forEach.call(select.options, function (option) {
					if (!option.value) {
						return;
					}
					const btn = doc.createElement('button');
					btn.type = 'button';
					btn.className = 'bfm-swatch';
					btn.textContent = option.textContent;
					btn.setAttribute('data-value', option.value);
					btn.setAttribute('aria-pressed', option.selected ? 'true' : 'false');

					btn.addEventListener('click', function () {
						const nextValue = select.value === option.value ? '' : option.value;
						select.value = nextValue;
						select.dispatchEvent(new Event('change', { bubbles: true }));
						if (window.jQuery) {
							window.jQuery(select).trigger('change');
						}
						syncAll();
					});

					swatchGroup.appendChild(btn);
				});

				if (swatchGroup.children.length > 0) {
					select.classList.add('bfm-swatch-select-hidden');
					select.parentNode.insertBefore(swatchGroup, select.nextSibling);
				}
			});

			selects.forEach(function (select) {
				select.addEventListener('change', syncAll);
			});

			const resetBtn = form.querySelector('.reset_variations');
			if (resetBtn) {
				resetBtn.addEventListener('click', function () {
					window.setTimeout(syncAll, 30);
				});
			}

			if (window.jQuery) {
				window.jQuery(form).on('woocommerce_update_variation_values', syncAll);
			}

			syncAll();
		});
	});

	/**
	 * Handle accessible native <dialog> modals (e.g. Size Guide).
	 */
	register('size-guide-modal', function ({ document: doc }) {
		const openers = doc.querySelectorAll('[data-bfm-open-modal]');
		if (!openers.length) {
			return;
		}

		openers.forEach(function (btn) {
			btn.addEventListener('click', function () {
				const targetId = btn.getAttribute('data-bfm-open-modal');
				const dialog = targetId ? doc.getElementById(targetId) : null;
				if (!dialog) {
					return;
				}
				if (typeof dialog.showModal === 'function') {
					dialog.showModal();
				} else {
					dialog.setAttribute('open', 'open');
				}
			});
		});

		doc.querySelectorAll('[data-bfm-close-modal]').forEach(function (closeBtn) {
			closeBtn.addEventListener('click', function () {
				const dialog = closeBtn.closest('dialog');
				if (!dialog) {
					return;
				}
				if (typeof dialog.close === 'function') {
					dialog.close();
				} else {
					dialog.removeAttribute('open');
				}
			});
		});

		doc.querySelectorAll('dialog.bfm-modal').forEach(function (dialog) {
			dialog.addEventListener('click', function (event) {
				if (event.target === dialog && typeof dialog.close === 'function') {
					dialog.close();
				}
			});
		});
	});

	window.BFMStorefront = {
		version: '0.5.0',
		config,
		register,
	};

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot, { once: true });
	} else {
		boot();
	}
})(window, document);
