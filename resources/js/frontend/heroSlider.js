
export function initHeroSliders() {
    document.querySelectorAll('[data-hero-slider]').forEach((slider) => {
        if (slider.dataset.heroInit === '1') return;
        slider.dataset.heroInit = '1';

        const slides = Array.from(slider.querySelectorAll('[data-hero-slide]'));
        const dots = Array.from(slider.querySelectorAll('[data-hero-dot]'));

        if (slides.length <= 1) return;

        let currentIndex = 0;
        let interval = null;

        const showSlide = (index) => {
            currentIndex = (index + slides.length) % slides.length;

            slides.forEach((slide, i) => {
                const active = i === currentIndex;

                slide.classList.toggle('opacity-100', active);
                slide.classList.toggle('opacity-0', !active);
                slide.classList.toggle('pointer-events-none', !active);
                slide.setAttribute('aria-hidden', String(!active));
            });

            dots.forEach((dot, i) => {
                const active = i === currentIndex;

                dot.classList.toggle('w-5', active);
                dot.classList.toggle('w-1.5', !active);

                dot.setAttribute('aria-current', String(active));
            });
        };

        const stopAutoplay = () => {
            if (interval !== null) {
                clearInterval(interval);
                interval = null;
            }
        };

        const startAutoplay = () => {
            stopAutoplay();

            interval = setInterval(() => {
                showSlide(currentIndex + 1);
            }, 5000);
        };

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                showSlide(index);
                startAutoplay();
            });
        });

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                stopAutoplay();
            } else {
                startAutoplay();
            }
        });

        showSlide(0);
        startAutoplay();
    });
}
