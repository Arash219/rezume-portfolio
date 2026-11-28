/**
 * Single Project Showcase Interactions (Conditionally loaded ONLY on is_singular('project')).
 * - Interactive Desktop / Mobile Viewport Frame Switcher
 * - Accessible Lightbox with Focus Trap, Keyboard RTL Nav, Zoom & Pan
 */
(function () {
	'use strict';

	/* -----------------------------------------------------------------------
	 * 1. Interactive Desktop / Mobile Viewport Switcher
	 * --------------------------------------------------------------------- */
	function initViewportSwitcher() {
		const buttons = document.querySelectorAll('[data-viewport-mode]');
		const frame = document.getElementById('rezume-device-frame');
		const desktopView = document.getElementById('rezume-desktop-preview');
		const mobileView = document.getElementById('rezume-mobile-preview');
		const sliderControls = document.querySelector('[data-desktop-slider-controls]');

		if (!buttons.length || !frame) {
			return;
		}

		buttons.forEach((btn) => {
			btn.addEventListener('click', () => {
				const mode = btn.getAttribute('data-viewport-mode') === 'mobile' ? 'mobile' : 'desktop';

				buttons.forEach((b) => {
					const active = b === btn;
					b.setAttribute('aria-pressed', active ? 'true' : 'false');
					b.classList.toggle('bg-bn', active);
					b.classList.toggle('text-white', active);
					b.classList.toggle('text-white/70', !active);
				});

				frame.classList.toggle('rezume-device-frame--mobile', mode === 'mobile');
				frame.classList.toggle('rezume-device-frame--desktop', mode === 'desktop');

				if (desktopView && mobileView) {
					desktopView.classList.toggle('hidden', mode === 'mobile');
					mobileView.classList.toggle('hidden', mode !== 'mobile');
				}
				if (sliderControls) {
					sliderControls.classList.toggle('hidden', mode === 'mobile' && Boolean(mobileView));
				}

				if (window.ScrollTrigger) {
					window.setTimeout(() => window.ScrollTrigger.refresh(), 360);
				}
			});
		});
	}

	/* -----------------------------------------------------------------------
	 * 2. Accessible Image Lightbox (Focus Trap + Return Focus + Zoom/Pan)
	 * --------------------------------------------------------------------- */
	function initLightbox() {
		const box = document.getElementById('project-lightbox');
		const stage = document.getElementById('lightbox-stage');
		const img = document.getElementById('lightbox-image');
		if (!box || !stage || !img) {
			return;
		}

		let data = { slider: [], gallery: [] };
		try {
			const raw = box.getAttribute('data-lightbox-images');
			if (raw) {
				const parsed = JSON.parse(raw);
				if (parsed && typeof parsed === 'object') {
					data = parsed;
				}
			}
		} catch (e) {
			return;
		}

		const isRtl = box.getAttribute('data-is-rtl') === '1';
		const prevBtn = box.querySelector('[data-lightbox-prev]');
		const nextBtn = box.querySelector('[data-lightbox-next]');
		const closeBtn = box.querySelector('button[data-lightbox-close]');
		let lastOpener = null;

		const state = {
			group: 'slider',
			index: 0,
			scale: 1,
			x: 0,
			y: 0,
			dragging: false,
			startX: 0,
			startY: 0,
		};
		const minScale = 1;
		const maxScale = 4;

		function currentList() {
			return state.group === 'gallery' ? data.gallery || [] : data.slider || [];
		}

		function applyTransform() {
			img.style.transform = 'translate(' + state.x + 'px,' + state.y + 'px) scale(' + state.scale + ')';
			img.style.cursor = state.scale > 1 ? (state.dragging ? 'grabbing' : 'grab') : 'zoom-in';
		}

		function resetTransform() {
			state.scale = 1;
			state.x = 0;
			state.y = 0;
			applyTransform();
		}

		function showAt(index) {
			const list = currentList();
			if (!list.length) {
				return;
			}
			state.index = ((index % list.length) + list.length) % list.length;
			img.src = list[state.index];
			resetTransform();
			const showNav = list.length > 1;
			if (prevBtn) {
				prevBtn.style.display = showNav ? 'flex' : 'none';
			}
			if (nextBtn) {
				nextBtn.style.display = showNav ? 'flex' : 'none';
			}
		}

		function open(group, index, openerEl) {
			lastOpener = openerEl || document.activeElement;
			state.group = group;
			box.classList.remove('hidden');
			box.setAttribute('aria-hidden', 'false');
			document.body.style.overflow = 'hidden';
			showAt(index);
			if (closeBtn) {
				closeBtn.focus();
			}
		}

		function close() {
			box.classList.add('hidden');
			box.setAttribute('aria-hidden', 'true');
			document.body.style.overflow = '';
			img.src = '';
			resetTransform();
			if (lastOpener && typeof lastOpener.focus === 'function') {
				lastOpener.focus();
			}
		}

		function zoomBy(delta) {
			state.scale = Math.min(maxScale, Math.max(minScale, state.scale + delta));
			if (state.scale === 1) {
				state.x = 0;
				state.y = 0;
			}
			applyTransform();
		}

		document.querySelectorAll('.lightbox-trigger').forEach((el) => {
			el.addEventListener('click', (e) => {
				e.preventDefault();
				e.stopPropagation();
				const grp = el.getAttribute('data-lightbox-group') || 'slider';
				const idx = parseInt(el.getAttribute('data-lightbox-index') || '0', 10);
				open(grp, idx, el);
			});
		});

		box.querySelectorAll('[data-lightbox-close]').forEach((el) => el.addEventListener('click', close));
		if (prevBtn) {
			prevBtn.addEventListener('click', () => showAt(state.index - 1));
		}
		if (nextBtn) {
			nextBtn.addEventListener('click', () => showAt(state.index + 1));
		}

		const zoomInBtn = box.querySelector('[data-lightbox-zoom-in]');
		const zoomOutBtn = box.querySelector('[data-lightbox-zoom-out]');
		const resetBtn = box.querySelector('[data-lightbox-reset]');
		if (zoomInBtn) {
			zoomInBtn.addEventListener('click', () => zoomBy(0.35));
		}
		if (zoomOutBtn) {
			zoomOutBtn.addEventListener('click', () => zoomBy(-0.35));
		}
		if (resetBtn) {
			resetBtn.addEventListener('click', resetTransform);
		}

		stage.addEventListener('click', (e) => {
			if (e.target === stage) {
				close();
			}
		});
		img.addEventListener('click', (e) => e.stopPropagation());

		stage.addEventListener(
			'wheel',
			(e) => {
				if (box.classList.contains('hidden')) {
					return;
				}
				e.preventDefault();
				zoomBy(e.deltaY < 0 ? 0.15 : -0.15);
			},
			{ passive: false }
		);

		function onMouseMove(e) {
			if (!state.dragging) {
				return;
			}
			state.x = e.clientX - state.startX;
			state.y = e.clientY - state.startY;
			applyTransform();
		}

		function onMouseUp() {
			state.dragging = false;
			applyTransform();
			window.removeEventListener('mousemove', onMouseMove);
			window.removeEventListener('mouseup', onMouseUp);
		}

		img.addEventListener('mousedown', (e) => {
			if (state.scale <= 1) {
				return;
			}
			state.dragging = true;
			state.startX = e.clientX - state.x;
			state.startY = e.clientY - state.y;
			applyTransform();
			window.addEventListener('mousemove', onMouseMove);
			window.addEventListener('mouseup', onMouseUp);
		});

		let touchStartDist = 0;
		let touchStartScale = 1;

		stage.addEventListener(
			'touchstart',
			(e) => {
				if (e.touches.length === 2) {
					touchStartDist = Math.hypot(
						e.touches[0].clientX - e.touches[1].clientX,
						e.touches[0].clientY - e.touches[1].clientY
					);
					touchStartScale = state.scale;
				} else if (e.touches.length === 1 && state.scale > 1) {
					state.dragging = true;
					state.startX = e.touches[0].clientX - state.x;
					state.startY = e.touches[0].clientY - state.y;
				}
			},
			{ passive: true }
		);

		stage.addEventListener(
			'touchmove',
			(e) => {
				if (e.touches.length === 2 && touchStartDist > 0) {
					const dist = Math.hypot(
						e.touches[0].clientX - e.touches[1].clientX,
						e.touches[0].clientY - e.touches[1].clientY
					);
					state.scale = Math.min(maxScale, Math.max(minScale, touchStartScale * (dist / touchStartDist)));
					applyTransform();
				} else if (e.touches.length === 1 && state.dragging) {
					state.x = e.touches[0].clientX - state.startX;
					state.y = e.touches[0].clientY - state.startY;
					applyTransform();
				}
			},
			{ passive: true }
		);

		stage.addEventListener('touchend', () => {
			state.dragging = false;
			touchStartDist = 0;
		});

		// Keyboard navigation & focus trap inside dialog.
		document.addEventListener('keydown', (e) => {
			if (box.classList.contains('hidden')) {
				return;
			}
			if (e.key === 'Escape') {
				close();
				return;
			}
			if (e.key === 'ArrowRight') {
				showAt(state.index + (isRtl ? -1 : 1));
				return;
			}
			if (e.key === 'ArrowLeft') {
				showAt(state.index + (isRtl ? 1 : -1));
				return;
			}
			if (e.key === 'Tab') {
				const focusables = Array.from(box.querySelectorAll('button')).filter(
					(b) => b.style.display !== 'none'
				);
				if (!focusables.length) {
					return;
				}
				const first = focusables[0];
				const last = focusables[focusables.length - 1];
				if (e.shiftKey && document.activeElement === first) {
					e.preventDefault();
					last.focus();
				} else if (!e.shiftKey && document.activeElement === last) {
					e.preventDefault();
					first.focus();
				}
			}
		});
	}

	document.addEventListener('DOMContentLoaded', () => {
		initViewportSwitcher();
		initLightbox();
	});
})();
