/**
 * Rezume Theme Frontend Interactions — Dependency-free Vanilla JS (Zero jQuery / Owl Carousel).
 */
(function () {
	'use strict';

	const prefersReducedMotion = () =>
		window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function rezumeI18n(key, fallback) {
		if (typeof window.rezumeAjax !== 'undefined' && window.rezumeAjax.i18n && window.rezumeAjax.i18n[key]) {
			return window.rezumeAjax.i18n[key];
		}
		return fallback;
	}

	/* -----------------------------------------------------------------------
	 * 1. Accessible Mobile Drawer
	 * --------------------------------------------------------------------- */
	function initMobileDrawer() {
		const openBtn = document.getElementById('rezume-mobile-menu-open');
		const drawer = document.getElementById('rezume-mobile-drawer');
		if (!openBtn || !drawer) {
			return;
		}

		const closeTriggers = drawer.querySelectorAll('[data-drawer-close], [data-drawer-link]');

		function setOpen(open) {
			drawer.classList.toggle('is-open', open);
			drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
			openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			document.body.style.overflow = open ? 'hidden' : '';

			if (open) {
				const closeBtn = drawer.querySelector('button[data-drawer-close]');
				if (closeBtn) {
					closeBtn.focus();
				}
			} else {
				openBtn.focus();
			}
		}

		openBtn.addEventListener('click', () => setOpen(true));
		closeTriggers.forEach((el) => {
			el.addEventListener('click', () => setOpen(false));
		});

		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
				setOpen(false);
			}
		});
	}

	/* -----------------------------------------------------------------------
	 * 2. Active Section Spy (IntersectionObserver — no per-frame scroll work)
	 * --------------------------------------------------------------------- */
	function initActiveNavSpy() {
		const navLinks = Array.from(document.querySelectorAll('[data-nav-section]'));
		if (!navLinks.length || typeof IntersectionObserver === 'undefined') {
			return;
		}

		const map = new Map();
		navLinks.forEach((link) => {
			const id = link.getAttribute('data-nav-section');
			const target = id ? document.getElementById(id) : null;
			if (target) {
				map.set(target, link);
			}
		});

		if (!map.size) {
			return;
		}

		const observer = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						const activeLink = map.get(entry.target);
						navLinks.forEach((l) => l.classList.toggle('is-active', l === activeLink));
					}
				});
			},
			{ rootMargin: '-35% 0px -55% 0px', threshold: 0 }
		);

		map.forEach((_, section) => observer.observe(section));
	}

	/* -----------------------------------------------------------------------
	 * 3. Lightweight RTL-Aware Vanilla JS Slider (Testimonials & Project Hero)
	 * --------------------------------------------------------------------- */
	function initRezumeSliders() {
		const sliders = document.querySelectorAll('[data-rezume-slider]');
		if (!sliders.length) {
			return;
		}

		const isRtl = document.documentElement.dir === 'rtl';

		sliders.forEach((slider) => {
			const track = slider.querySelector('[data-slider-track]');
			const slides = track ? Array.from(track.children) : [];
			const dotsWrap = slider.querySelector('[data-slider-dots]');
			if (!track || slides.length <= 1) {
				return;
			}

			const sliderId = slider.id;
			const prevBtns = sliderId
				? document.querySelectorAll('[data-slider-prev="' + sliderId + '"]')
				: [];
			const nextBtns = sliderId
				? document.querySelectorAll('[data-slider-next="' + sliderId + '"]')
				: [];

			let activeIndex = 0;

			function getStepWidth() {
				const first = slides[0];
				if (!first) {
					return track.clientWidth;
				}
				const style = window.getComputedStyle(track);
				const gap = parseFloat(style.columnGap || style.gap || '0') || 0;
				return first.getBoundingClientRect().width + gap;
			}

			function scrollToIndex(idx) {
				const count = slides.length;
				activeIndex = ((idx % count) + count) % count;
				const distance = activeIndex * getStepWidth();
				track.scrollTo({
					left: isRtl ? -distance : distance,
					behavior: prefersReducedMotion() ? 'auto' : 'smooth',
				});
				updateDots();
			}

			function updateDots() {
				if (!dotsWrap) {
					return;
				}
				const dots = dotsWrap.querySelectorAll('.rezume-slider-dot');
				dots.forEach((dot, i) => {
					dot.classList.toggle('is-active', i === activeIndex);
					dot.setAttribute('aria-current', i === activeIndex ? 'true' : 'false');
				});
			}

			if (dotsWrap) {
				dotsWrap.textContent = '';
				slides.forEach((_, idx) => {
					const dot = document.createElement('button');
					dot.type = 'button';
					dot.className = 'rezume-slider-dot' + (idx === 0 ? ' is-active' : '');
					dot.setAttribute('aria-label', (isRtl ? 'اسلاید ' : 'Slide ') + (idx + 1));
					dot.setAttribute('aria-current', idx === 0 ? 'true' : 'false');
					dot.addEventListener('click', () => scrollToIndex(idx));
					dotsWrap.appendChild(dot);
				});
			}

			prevBtns.forEach((btn) => btn.addEventListener('click', () => scrollToIndex(activeIndex - 1)));
			nextBtns.forEach((btn) => btn.addEventListener('click', () => scrollToIndex(activeIndex + 1)));

			// RTL-aware keyboard arrows when slider track has focus.
			track.addEventListener('keydown', (e) => {
				if (e.key === 'ArrowLeft') {
					e.preventDefault();
					scrollToIndex(activeIndex + (isRtl ? 1 : -1));
				} else if (e.key === 'ArrowRight') {
					e.preventDefault();
					scrollToIndex(activeIndex + (isRtl ? -1 : 1));
				}
			});

			// Sync active dot on touch/scroll snap.
			let scrollTimer = null;
			track.addEventListener(
				'scroll',
				() => {
					window.clearTimeout(scrollTimer);
					scrollTimer = window.setTimeout(() => {
						const step = getStepWidth();
						if (step > 0) {
							const offset = Math.abs(track.scrollLeft);
							activeIndex = Math.min(slides.length - 1, Math.round(offset / step));
							updateDots();
						}
					}, 90);
				},
				{ passive: true }
			);
		});
	}

	/* -----------------------------------------------------------------------
	 * 4. Bio / Project Card / Testimonial Expand Toggles (Event Delegation)
	 * --------------------------------------------------------------------- */
	function initTextToggles() {
		document.addEventListener('click', (e) => {
			const bioBtn = e.target.closest('.more');
			if (bioBtn) {
				const container = bioBtn.closest('.custom-btn-of');
				const para = container ? container.querySelector('.mytextINproject') : null;
				if (!para) {
					return;
				}
				const isClamped = para.classList.contains('line-clamp-3');
				para.classList.toggle('line-clamp-3', !isClamped);
				para.classList.toggle('line-clamp-none', isClamped);
				bioBtn.textContent = isClamped
					? bioBtn.dataset.less || rezumeI18n('showLess', 'Show less')
					: bioBtn.dataset.more || rezumeI18n('showMore', 'Show more');
				bioBtn.setAttribute('aria-expanded', isClamped ? 'true' : 'false');
				return;
			}

			const projectToggle = e.target.closest('.project-desc-toggle');
			if (projectToggle) {
				e.preventDefault();
				e.stopPropagation();
				const wrap = projectToggle.closest('.project-desc-wrap');
				if (!wrap) {
					return;
				}
				const desc = wrap.querySelector('.project-desc');
				const textEl = wrap.querySelector('.project-desc-text');
				const expanded = wrap.classList.toggle('is-expanded');

				if (textEl) {
					textEl.textContent = expanded ? wrap.dataset.full : wrap.dataset.short;
				}
				if (desc) {
					desc.classList.toggle('line-clamp-2', !expanded);
					desc.classList.toggle('line-clamp-none', expanded);
				}
				projectToggle.textContent = expanded
					? projectToggle.dataset.collapse || rezumeI18n('collapse', 'Less')
					: projectToggle.dataset.expand || rezumeI18n('expand', 'More');
				projectToggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
				return;
			}

			const commentToggle = e.target.closest('.comment-desc-toggle');
			if (commentToggle) {
				e.preventDefault();
				e.stopPropagation();
				const wrap = commentToggle.closest('.comment-desc-wrap');
				if (!wrap) {
					return;
				}
				const textEl = wrap.querySelector('.comment-desc-text');
				const expanded = wrap.classList.toggle('is-expanded');
				if (textEl) {
					textEl.textContent = expanded ? wrap.dataset.full : wrap.dataset.short;
				}
				commentToggle.textContent = expanded
					? commentToggle.dataset.collapse || rezumeI18n('collapse', 'Less')
					: commentToggle.dataset.expand || rezumeI18n('expand', 'More');
				commentToggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
			}
		});
	}

	/* -----------------------------------------------------------------------
	 * 5. Skills Client-Side Category Filter
	 * --------------------------------------------------------------------- */
	function initSkillsFilter() {
		const filterBtns = document.querySelectorAll('.skill-filter-btn');
		const cards = document.querySelectorAll('.skill-card[data-skill-cat]');
		if (!filterBtns.length || !cards.length) {
			return;
		}

		filterBtns.forEach((btn) => {
			btn.addEventListener('click', () => {
				const selected = btn.getAttribute('data-skill-filter') || 'all';

				filterBtns.forEach((b) => {
					const active = b === btn;
					b.classList.toggle('is-active', active);
					b.setAttribute('aria-pressed', active ? 'true' : 'false');
				});

				cards.forEach((card) => {
					const cat = card.getAttribute('data-skill-cat');
					const show = selected === 'all' || cat === selected;
					card.classList.toggle('hidden', !show);
				});

				if (window.ScrollTrigger) {
					window.ScrollTrigger.refresh();
				}
			});
		});
	}

	/* -----------------------------------------------------------------------
	 * 6. AJAX Project Category Filter (notifies GSAP motion layer)
	 * --------------------------------------------------------------------- */
	function initProjectFilter() {
		const filterBtns = document.querySelectorAll('.project-filter-btn');
		const grid = document.querySelector('.project-grid');

		if (!filterBtns.length || !grid || typeof window.rezumeAjax === 'undefined') {
			return;
		}

		filterBtns.forEach((btn) => {
			btn.addEventListener('click', () => {
				if (btn.classList.contains('is-active') || grid.classList.contains('is-loading')) {
					return;
				}

				const filter = btn.getAttribute('data-filter') || 'all';

				filterBtns.forEach((b) => {
					const active = b === btn;
					b.classList.toggle('is-active', active);
					b.setAttribute('aria-pressed', active ? 'true' : 'false');
				});

				grid.classList.add('is-loading');

				const formData = new FormData();
				formData.append('action', 'filter_projects');
				formData.append('nonce', window.rezumeAjax.nonce);
				formData.append('category', filter);

				fetch(window.rezumeAjax.url, {
					method: 'POST',
					body: formData,
					credentials: 'same-origin',
				})
					.then((res) => res.json())
					.then((data) => {
						if (data && data.success && data.data && typeof data.data.html === 'string') {
							// Trusted server-escaped template HTML from rezume_get_project_cards_html().
							grid.innerHTML = data.data.html;
							window.dispatchEvent(new CustomEvent('rezume:projectsFiltered', { detail: { grid: grid } }));
						}
					})
					.catch(() => {
						// Fail quietly without breaking existing cards.
					})
					.finally(() => {
						grid.classList.remove('is-loading');
					});
			});
		});
	}

	/* -----------------------------------------------------------------------
	 * 7. Smart Project Inquiry Form (AJAX + A11y Validation)
	 * --------------------------------------------------------------------- */
	function initContactForm() {
		document.addEventListener('submit', (e) => {
			const form = e.target.closest('.rezume-contact-form');
			if (!form || typeof window.rezumeAjax === 'undefined') {
				return;
			}

			e.preventDefault();

			const submitBtn = form.querySelector('.rezume-form-submit');
			const submitText = form.querySelector('.rezume-form-submit-text');
			const statusEl = form.querySelector('.rezume-form-status');
			const originalText = submitText ? submitText.textContent : '';

			const nameInput = form.querySelector('[name="name"]');
			const emailInput = form.querySelector('[name="email"]');
			const msgInput = form.querySelector('[name="message"]');

			const showStatus = (message, ok) => {
				if (!statusEl) {
					return;
				}
				statusEl.textContent = message;
				statusEl.classList.remove('hidden');
				statusEl.classList.toggle('border-emerald-400/35', ok);
				statusEl.classList.toggle('bg-emerald-400/12', ok);
				statusEl.classList.toggle('text-emerald-200', ok);
				statusEl.classList.toggle('border-rose-400/35', !ok);
				statusEl.classList.toggle('bg-rose-500/12', !ok);
				statusEl.classList.toggle('text-rose-200', !ok);
			};

			// Client-side accessible validation.
			let valid = true;
			[nameInput, emailInput, msgInput].forEach((field) => {
				if (!field) {
					return;
				}
				const isEmpty = !field.value.trim();
				const badEmail = field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value.trim());
				const invalid = isEmpty || badEmail;
				field.setAttribute('aria-invalid', invalid ? 'true' : 'false');
				if (invalid) {
					field.setAttribute('aria-describedby', 'rezume-contact-status');
					valid = false;
				} else {
					field.removeAttribute('aria-describedby');
				}
			});

			if (!valid) {
				showStatus(rezumeI18n('validationFail', 'Please complete all required fields.'), false);
				return;
			}

			const formData = new FormData(form);
			formData.append('action', 'rezume_send_message');
			formData.append('nonce', window.rezumeAjax.contactNonce);

			if (submitBtn) {
				submitBtn.disabled = true;
			}
			if (submitText) {
				submitText.textContent = rezumeI18n('sending', 'Sending…');
			}

			fetch(window.rezumeAjax.url, {
				method: 'POST',
				body: formData,
				credentials: 'same-origin',
			})
				.then((res) => res.json())
				.then((data) => {
					if (data && data.success) {
						showStatus(data.data.message, true);
						form.reset();
					} else {
						showStatus((data && data.data && data.data.message) || rezumeI18n('sendError', 'Error sending message.'), false);
					}
				})
				.catch(() => {
					showStatus(rezumeI18n('serverError', 'Server error. Please try again.'), false);
				})
				.finally(() => {
					if (submitBtn) {
						submitBtn.disabled = false;
					}
					if (submitText) {
						submitText.textContent = originalText;
					}
				});
		});
	}

	/* -----------------------------------------------------------------------
	 * 8. One-Click Copy Email Button
	 * --------------------------------------------------------------------- */
	function initCopyEmail() {
		document.addEventListener('click', (e) => {
			const btn = e.target.closest('[data-copy-email]');
			if (!btn) {
				return;
			}
			const email = btn.getAttribute('data-copy-email') || '';
			if (!email) {
				return;
			}
			const label = btn.querySelector('[data-copy-label]');
			const original = label ? label.textContent : rezumeI18n('copyEmail', 'Copy');

			const markCopied = () => {
				if (label) {
					label.textContent = rezumeI18n('copied', 'Copied!');
					window.setTimeout(() => {
						label.textContent = original;
					}, 2000);
				}
			};

			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(email).then(markCopied).catch(() => {});
			}
		});
	}

	/* -----------------------------------------------------------------------
	 * 9. Back-to-Top Floating Button
	 * --------------------------------------------------------------------- */
	function initBackToTop() {
		const backToTop = document.getElementById('rezume-back-to-top');
		if (!backToTop) {
			return;
		}

		const threshold = 420;
		let ticking = false;

		function update() {
			backToTop.classList.toggle('is-visible', window.scrollY > threshold);
			ticking = false;
		}

		window.addEventListener(
			'scroll',
			() => {
				if (!ticking) {
					window.requestAnimationFrame(update);
					ticking = true;
				}
			},
			{ passive: true }
		);

		update();

		backToTop.addEventListener('click', () => {
			window.scrollTo({
				top: 0,
				behavior: prefersReducedMotion() ? 'auto' : 'smooth',
			});
		});
	}

	document.addEventListener('DOMContentLoaded', () => {
		initMobileDrawer();
		initActiveNavSpy();
		initRezumeSliders();
		initTextToggles();
		initSkillsFilter();
		initProjectFilter();
		initContactForm();
		initCopyEmail();
		initBackToTop();
	});
})();
