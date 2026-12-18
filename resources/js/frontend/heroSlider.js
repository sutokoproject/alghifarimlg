export function initHeroSliders() {
    document.querySelectorAll('[data-hero-slider]').forEach((slider) => {
        const slides = slider.querySelectorAll('[data-hero-slide]');
        const dots = slider.querySelectorAll('[data-hero-dot]');

        if (slides.length <= 1) return;

        let currentIndex = 0;
        let interval = null;

        const showSlide = (index) => {
            currentIndex = index;

            slides.forEach((slide, i) => {
                const active = i === index;
                slide.classList.toggle('opacity-100', active);
                slide.classList.toggle('opacity-0', !active);
                slide.classList.toggle('pointer-events-none', !active);
                slide.setAttribute('aria-hidden', String(!active));
            });

            dots.forEach((dot, i) => {
                const active = i === index;
                dot.classList.toggle('w-5', active);
                dot.classList.toggle('w-1.5', !active);
                dot.classList.toggle('bg-[#2687BB]', active);
                dot.classList.toggle('bg-gray-300', !active);
                dot.setAttribute('aria-current', String(active));
            });
        };

        const stopAutoplay = () => {
            if (interval) {
                clearInterval(interval);
                interval = null;
            }
        };

        const startAutoplay = () => {
            stopAutoplay();
            interval = setInterval(() => {
                showSlide((currentIndex + 1) % slides.length);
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

        startAutoplay();
    });
}