// Lenis smooth scroll + GSAP ScrollTrigger + Motion One micro-interactions + Live Countdowns
(function () {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Live Countdown Engine synced with server timestamp
    const serverNow = window.SERVER_NOW_MS || Date.now();
    const clientOffset = serverNow - Date.now();

    function updateCountdowns() {
        const nowMs = Date.now() + clientOffset;
        document.querySelectorAll('[data-countdown]').forEach((el) => {
            const iso = el.getAttribute('data-countdown');
            if (!iso) return;
            const target = new Date(iso).getTime();
            const diff = target - nowMs;

            if (diff <= 0) {
                el.textContent = el.dataset.endedText || 'BERAKHIR';
                if (el.dataset.reloadOnEnd === 'true' && !el.dataset.reloaded) {
                    el.dataset.reloaded = 'true';
                    setTimeout(() => window.location.reload(), 1200);
                }
                return;
            }

            const d = Math.floor(diff / 86400000);
            const h = Math.floor((diff % 86400000) / 3600000);
            const m = Math.floor((diff % 3600000) / 60000);
            const s = Math.floor((diff % 60000) / 1000);

            el.textContent = d > 0 ? `${d}h ${h}j ${m}m` : `${h}j ${m}m ${s}d`;
        });
    }

    // Ekspos agar live-sync halaman bisa langsung menyegarkan timer setelah update DOM
    window.sultanUpdateCountdowns = updateCountdowns;

    document.addEventListener('DOMContentLoaded', () => {
        updateCountdowns();
        setInterval(updateCountdowns, 1000);

        // 2. Mobile navigation drawer toggle
        const mobileBtn = document.getElementById('mobileMenuToggle');
        const mobileDrawer = document.getElementById('mobileNavDrawer');
        if (mobileBtn && mobileDrawer) {
            mobileBtn.addEventListener('click', () => {
                const isHidden = mobileDrawer.classList.toggle('hidden');
                mobileBtn.setAttribute('aria-expanded', String(!isHidden));
                if (!isHidden && window.Motion && !prefersReducedMotion) {
                    window.Motion.animate(
                        mobileDrawer,
                        { opacity: [0, 1], y: [-10, 0] },
                        { duration: 0.25, easing: [0.22, 1, 0.36, 1] }
                    );
                }
            });
        }

        // 3. Header scroll state
        const header = document.getElementById('mainSiteHeader');
        if (header) {
            const onScroll = () => {
                header.classList.toggle('header-scrolled', window.scrollY > 24);
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        }

        if (prefersReducedMotion) return;

        // 4. Lenis Smooth Scroll synced with GSAP ticker
        let lenis = null;
        if (typeof window.Lenis !== 'undefined') {
            lenis = new window.Lenis({
                duration: 1.05,
                easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                smoothWheel: true,
                touchMultiplier: 1.5,
            });
            window.sultanLenis = lenis;

            if (typeof window.gsap !== 'undefined') {
                if (typeof window.ScrollTrigger !== 'undefined') {
                    window.gsap.registerPlugin(window.ScrollTrigger);
                    lenis.on('scroll', window.ScrollTrigger.update);
                }
                window.gsap.ticker.add((time) => {
                    lenis.raf(time * 1000);
                });
                window.gsap.ticker.lagSmoothing(0);
            } else {
                const raf = (time) => {
                    lenis.raf(time);
                    requestAnimationFrame(raf);
                };
                requestAnimationFrame(raf);
            }
        }

        // 5. GSAP + ScrollTrigger Entrance & Stagger Reveals
        if (typeof window.gsap !== 'undefined') {
            const gsap = window.gsap;
            if (typeof window.ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(window.ScrollTrigger);
            }

            // Initial hero reveal
            const activeHeroEls = document.querySelectorAll('.hero-slide:first-child .hero-animate');
            if (activeHeroEls.length) {
                gsap.fromTo(
                    activeHeroEls,
                    { y: 24, opacity: 0 },
                    { y: 0, opacity: 1, duration: 0.75, stagger: 0.1, ease: 'power3.out', clearProps: 'transform,opacity' }
                );
            }

            // Scroll reveal blocks
            document.querySelectorAll('.gsap-reveal').forEach((el) => {
                gsap.from(el, {
                    y: 26,
                    opacity: 0,
                    duration: 0.65,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 88%',
                        once: true,
                    },
                });
            });

            // Staggered grid cards
            document.querySelectorAll('.gsap-card-grid').forEach((grid) => {
                const cards = grid.querySelectorAll('.gsap-card');
                if (!cards.length) return;

                gsap.from(cards, {
                    y: 28,
                    opacity: 0,
                    scale: 0.98,
                    duration: 0.55,
                    stagger: 0.06,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: grid,
                        start: 'top 88%',
                        once: true,
                    },
                });
            });
        }

        // 6. Motion One tactile micro-interactions (event delegation agar tetap jalan setelah live-update)
        if (typeof window.Motion !== 'undefined') {
            const { animate } = window.Motion;
            let activeMotionBtn = null;

            document.addEventListener('pointerdown', (e) => {
                const btn = e.target.closest('.motion-btn');
                if (!btn) return;
                activeMotionBtn = btn;
                animate(btn, { scale: 0.96 }, { duration: 0.1 });
            }, { passive: true });

            const resetMotionBtn = () => {
                if (!activeMotionBtn) return;
                animate(activeMotionBtn, { scale: 1 }, { duration: 0.2, easing: [0.22, 1, 0.36, 1] });
                activeMotionBtn = null;
            };
            window.addEventListener('pointerup', resetMotionBtn, { passive: true });
            window.addEventListener('pointercancel', resetMotionBtn, { passive: true });

            document.querySelectorAll('.motion-pill').forEach((pill) => {
                pill.addEventListener('mouseenter', () => {
                    animate(pill, { y: -2 }, { duration: 0.18 });
                });
                pill.addEventListener('mouseleave', () => {
                    animate(pill, { y: 0 }, { duration: 0.18 });
                });
            });
        }
    });
})();