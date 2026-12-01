// Slider hero: otomatis, panah, titik, keyboard, swipe di HP, + animasi GSAP per slide
(function () {
    const slider = document.getElementById('heroSlider');
    if (!slider) return;

    const track = document.getElementById('heroTrack');
    const dots = Array.from(document.querySelectorAll('#heroDots .hero-dot'));
    const slides = Array.from(track.children);
    const total = slides.length;
    const DELAY = 5500;
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let index = 0;
    let timer = null;

    function animateSlideContent(slideIndex) {
        if (prefersReduced || typeof window.gsap === 'undefined') return;
        const slide = slides[slideIndex];
        if (!slide) return;
        const targets = slide.querySelectorAll('.hero-animate');
        if (!targets.length) return;

        window.gsap.fromTo(
            targets,
            { y: 20, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.65, stagger: 0.09, ease: 'power3.out', overwrite: true, clearProps: 'transform,opacity' }
        );
    }

    function go(i) {
        const nextIndex = (i + total) % total;
        const changed = nextIndex !== index;
        index = nextIndex;
        track.style.transform = 'translateX(-' + (index * 100) + '%)';
        dots.forEach((d, n) => d.classList.toggle('active', n === index));
        if (changed) animateSlideContent(index);
    }

    function start() {
        stop();
        if (total > 1) timer = setInterval(() => go(index + 1), DELAY);
    }

    function stop() {
        if (timer) clearInterval(timer);
        timer = null;
    }

    document.getElementById('heroNext')?.addEventListener('click', () => { go(index + 1); start(); });
    document.getElementById('heroPrev')?.addEventListener('click', () => { go(index - 1); start(); });
    dots.forEach((d) => d.addEventListener('click', () => { go(parseInt(d.dataset.index, 10)); start(); }));

    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);

    // Swipe di layar sentuh
    let startX = 0;
    slider.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; stop(); }, { passive: true });
    slider.addEventListener('touchend', (e) => {
        const diff = e.changedTouches[0].clientX - startX;
        if (Math.abs(diff) > 50) go(diff < 0 ? index + 1 : index - 1);
        start();
    });

    go(0);
    start();
})();