export function initDonationSliders() {
    document.querySelectorAll('[data-donation-slider]').forEach((slider) => {
        const slides = slider.querySelectorAll('[data-donation-slide]');

        if (slides.length <= 1) return;

        let currentIndex = 0;
        let interval = null;

        const startAutoplay = () => {
            if (interval) clearInterval(interval);

            interval = setInterval(() => {
                const currentSlide = slides[currentIndex];
                currentIndex = (currentIndex + 1) % slides.length;
                const nextSlide = slides[currentIndex];

                currentSlide.classList.remove('opacity-100');
                currentSlide.classList.add('opacity-0');
                currentSlide.setAttribute('aria-hidden', 'true');

                nextSlide.classList.remove('opacity-0');
                nextSlide.classList.add('opacity-100');
                nextSlide.setAttribute('aria-hidden', 'false');
            }, 5000);
        };

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                clearInterval(interval);
                interval = null;
            } else {
                startAutoplay();
            }
        });

        startAutoplay();
    });
}