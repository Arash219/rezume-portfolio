/**
 * Rezume GSAP v3 + ScrollTrigger Motion Engine.
 * Compliant with gsap-animation-development:
 * - Modern GSAP v3 syntax only
 * - Scoped via gsap.matchMedia() & gsap.context()
 * - Mandatory prefers-reduced-motion compliance
 * - Persian/RTL-safe line/word masked reveals (never per-character split)
 * - GPU-composited properties only (x, y, scale, autoAlpha, clipPath)
 */
(function () {
	'use strict';

	function initRezumeMotion() {
		if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
			return;
		}

		if (document.body.getAttribute('data-gsap-enabled') !== 'yes') {
			return;
		}

		const gsap = window.gsap;
		const ScrollTrigger = window.ScrollTrigger;
		gsap.registerPlugin(ScrollTrigger);

		if (document.body._rezumeGsapMm) {
			document.body._rezumeGsapMm.revert();
			document.body._rezumeGsapMm = null;
		}

		const isRtl = document.documentElement.dir === 'rtl';
		const mm = gsap.matchMedia();
		document.body._rezumeGsapMm = mm;

		/* 1. Reduced Motion Path — Ensure 100% instant visibility, zero motion */
		mm.add('(prefers-reduced-motion: reduce)', () => {
			const targets = gsap.utils.toArray(
				'[data-hero-line], [data-hero-item], [data-hero-portrait], [data-gsap-reveal], [data-gsap-batch-item]'
			);
			if (targets.length) {
				gsap.set(targets, { autoAlpha: 1, clearProps: 'transform,clipPath' });
			}
		});

		/* 2. Active Motion Path (Desktop + Mobile split cleanly) */
		mm.add(
			{
				isDesktop: '(min-width: 1024px) and (prefers-reduced-motion: no-preference)',
				isMobile: '(max-width: 1023px) and (prefers-reduced-motion: no-preference)',
			},
			(context) => {
				const { isDesktop } = context.conditions;

				// A. Top Scroll Progress Hairline Bar
				const progressBar = document.getElementById('rezume-scroll-progress');
				if (progressBar) {
					gsap.to(progressBar, {
						scaleX: 1,
						ease: 'none',
						scrollTrigger: {
							trigger: document.documentElement,
							start: 'top top',
							end: 'bottom bottom',
							scrub: 0.25,
						},
					});
				}

				// B. Hero Entrance Timeline (Persian-safe masked lines + VisionOS portrait)
				const hero = document.querySelector('[data-gsap-hero]');
				if (hero) {
					const heroLines = gsap.utils.toArray('[data-hero-line]', hero);
					const heroItems = gsap.utils.toArray('[data-hero-item]', hero);
					const portrait = hero.querySelector('[data-hero-portrait]');
					const portraitImg = portrait ? portrait.querySelector('img') : null;
					const floatPills = gsap.utils.toArray('[data-hero-float]', hero);

					const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

					if (heroLines.length) {
						tl.from(heroLines, {
							yPercent: 105,
							autoAlpha: 0,
							duration: 0.8,
							stagger: 0.1,
							clearProps: 'transform',
						});
					}

					if (heroItems.length) {
						tl.from(
							heroItems,
							{
								y: 22,
								autoAlpha: 0,
								duration: 0.6,
								stagger: 0.08,
								clearProps: 'transform',
							},
							'-=0.45'
						);
					}

					if (portrait) {
						tl.from(
							portrait,
							{
								autoAlpha: 0,
								scale: 0.94,
								duration: 0.75,
								clearProps: 'transform',
							},
							'-=0.55'
						);
					}

					if (portraitImg) {
						tl.from(
							portraitImg,
							{
								scale: 1.09,
								duration: 1.0,
								clearProps: 'transform',
							},
							'<'
						);
					}

					if (floatPills.length) {
						tl.from(
							floatPills,
							{
								autoAlpha: 0,
								y: 14,
								scale: 0.92,
								duration: 0.5,
								stagger: 0.1,
								clearProps: 'transform',
							},
							'-=0.45'
						);

						// Subtle organic ambient float on desktop only.
						if (isDesktop) {
							floatPills.forEach((pill, idx) => {
								gsap.to(pill, {
									y: idx % 2 === 0 ? -7 : 7,
									duration: 2.6 + idx * 0.45,
									repeat: -1,
									yoyo: true,
									ease: 'sine.inOut',
								});
							});
						}
					}
				}

				// C. Animated Metric Counters
				const counters = gsap.utils.toArray('[data-gsap-counter]');
				counters.forEach((el) => {
					const target = parseInt(el.getAttribute('data-gsap-counter') || '0', 10);
					if (!target) {
						return;
					}
					const obj = { val: 0 };
					ScrollTrigger.create({
						trigger: el,
						start: 'top 90%',
						once: true,
						onEnter: () => {
							gsap.to(obj, {
								val: target,
								duration: 1.35,
								ease: 'power2.out',
								onUpdate: () => {
									el.textContent = String(Math.round(obj.val));
								},
							});
						},
					});
				});

				// D. RTL-Aware Horizontal Scroll for 4-Step Process (Desktop only when track overflows)
				const processSection = document.querySelector('[data-gsap-process]');
				if (processSection) {
					const viewport = processSection.querySelector('[data-process-viewport]');
					const track = processSection.querySelector('[data-process-track]');
					const cards = gsap.utils.toArray('.rezume-process-card', processSection);

					if (isDesktop && viewport && track && track.scrollWidth > viewport.clientWidth + 24) {
						const getTravel = () => {
							const overflow = Math.max(0, track.scrollWidth - viewport.clientWidth);
							return isRtl ? overflow : -overflow;
						};

						gsap.to(track, {
							x: getTravel,
							ease: 'none',
							scrollTrigger: {
								trigger: processSection,
								pin: true,
								scrub: 0.9,
								anticipatePin: 1,
								start: 'top 14%',
								end: () => '+=' + Math.max(200, track.scrollWidth - viewport.clientWidth),
								invalidateOnRefresh: true,
							},
						});
					} else if (cards.length) {
						gsap.from(cards, {
							autoAlpha: 0,
							y: 24,
							duration: 0.55,
							stagger: 0.08,
							ease: 'power2.out',
							clearProps: 'transform',
							scrollTrigger: {
								trigger: processSection,
								start: 'top 84%',
								once: true,
							},
						});
					}
				}

				// E. Featured Project Subtle Scrub Parallax (Desktop only)
				if (isDesktop) {
					gsap.utils.toArray('[data-gsap-parallax]').forEach((wrap) => {
						const img = wrap.querySelector('img');
						if (!img) {
							return;
						}
						gsap.fromTo(
							img,
							{ yPercent: -6, scale: 1.1 },
							{
								yPercent: 6,
								scale: 1.1,
								ease: 'none',
								scrollTrigger: {
									trigger: wrap,
									start: 'top bottom',
									end: 'bottom top',
									scrub: 0.8,
								},
							}
						);
					});
				}

				// F. Batched Card Grids (Projects, Skills, WhyMe, Case Study, Gallery)
				gsap.utils.toArray('[data-gsap-batch-grid]').forEach((grid) => {
					const items = gsap.utils.toArray('[data-gsap-batch-item]', grid);
					if (!items.length) {
						return;
					}
					gsap.set(items, { autoAlpha: 0, y: isDesktop ? 28 : 18 });
					ScrollTrigger.batch(items, {
						interval: 0.1,
						batchMax: 4,
						start: 'top 88%',
						once: true,
						onEnter: (batch) => {
							gsap.to(batch, {
								autoAlpha: 1,
								y: 0,
								duration: 0.55,
								stagger: 0.07,
								ease: 'power2.out',
								overwrite: 'auto',
								clearProps: 'transform',
							});
						},
					});
				});

				// G. Section Block Reveals
				gsap.utils.toArray('[data-gsap-reveal]').forEach((section) => {
					gsap.from(section, {
						autoAlpha: 0,
						y: isDesktop ? 28 : 16,
						duration: 0.65,
						ease: 'power3.out',
						clearProps: 'transform',
						scrollTrigger: {
							trigger: section,
							start: 'top 86%',
							once: true,
						},
					});
				});
			}
		);

		/* 3. Subtle Magnetic CTA Buttons (Fine pointer desktop + motion enabled only) */
		mm.add('(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)', () => {
			const cleanups = [];
			gsap.utils.toArray('[data-magnetic]').forEach((btn) => {
				const xTo = gsap.quickTo(btn, 'x', { duration: 0.32, ease: 'power3.out' });
				const yTo = gsap.quickTo(btn, 'y', { duration: 0.32, ease: 'power3.out' });

				const onMove = (e) => {
					const rect = btn.getBoundingClientRect();
					const relX = (e.clientX - rect.left - rect.width / 2) * 0.2;
					const relY = (e.clientY - rect.top - rect.height / 2) * 0.2;
					xTo(relX);
					yTo(relY);
				};

				const onLeave = () => {
					xTo(0);
					yTo(0);
				};

				btn.addEventListener('pointermove', onMove);
				btn.addEventListener('pointerleave', onLeave);
				cleanups.push(() => {
					btn.removeEventListener('pointermove', onMove);
					btn.removeEventListener('pointerleave', onLeave);
				});
			});

			return () => {
				cleanups.forEach((fn) => fn());
			};
		});

		/* 4. Re-animate Project Cards after AJAX Filter */
		window.addEventListener('rezume:projectsFiltered', (e) => {
			const grid = e.detail && e.detail.grid;
			if (!grid) {
				return;
			}
			const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			const cards = gsap.utils.toArray('[data-gsap-batch-item]', grid);
			if (!cards.length) {
				return;
			}
			if (reduce) {
				gsap.set(cards, { autoAlpha: 1, clearProps: 'transform' });
			} else {
				gsap.fromTo(
					cards,
					{ autoAlpha: 0, y: 20, scale: 0.98 },
					{
						autoAlpha: 1,
						y: 0,
						scale: 1,
						duration: 0.45,
						stagger: 0.06,
						ease: 'power2.out',
						clearProps: 'transform',
					}
				);
			}
			ScrollTrigger.refresh();
		});

		/* 5. Refresh ScrollTrigger once self-hosted Vazirmatn finishes loading */
		if (document.fonts && document.fonts.ready) {
			document.fonts.ready.then(() => {
				ScrollTrigger.refresh();
			});
		}
	}

	document.addEventListener('DOMContentLoaded', initRezumeMotion);
})();
