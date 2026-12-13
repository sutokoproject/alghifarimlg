
document.addEventListener('DOMContentLoaded', () => {
    // HEADER
    const header = document.getElementById('main-header');
    const toggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('mobile-menu');

    if (header && toggle && menu) {
        const lines = toggle.querySelectorAll('.menu-line');

        let lastScrollY = window.scrollY;
        let ticking = false;

        const closeMenu = () => {
            menu.classList.add('hidden');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Buka menu');

            lines[0]?.classList.remove('translate-y-2', 'rotate-45');
            lines[1]?.classList.remove('opacity-0');
            lines[2]?.classList.remove('-translate-y-2', '-rotate-45');
        };

        toggle.addEventListener('click', () => {
            const isOpen = toggle.getAttribute('aria-expanded') === 'true';

            if (isOpen) {
                closeMenu();
                return;
            }

            menu.classList.remove('hidden');
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Tutup menu');

            lines[0]?.classList.add('translate-y-2', 'rotate-45');
            lines[1]?.classList.add('opacity-0');
            lines[2]?.classList.add('-translate-y-2', '-rotate-45');
        });

        menu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeMenu);
        });

        window.addEventListener('scroll', () => {
            if (ticking) return;

            ticking = true;

            window.requestAnimationFrame(() => {
                const currentScrollY = window.scrollY;
                const isMenuOpen = toggle.getAttribute('aria-expanded') === 'true';

                if (!isMenuOpen) {
                    if (currentScrollY <= 20) {
                        header.classList.remove('-translate-y-full');
                    } else if (currentScrollY > lastScrollY + 5) {
                        header.classList.add('-translate-y-full');
                    } else if (currentScrollY < lastScrollY - 5) {
                        header.classList.remove('-translate-y-full');
                    }
                }

                lastScrollY = currentScrollY;
                ticking = false;
            });
        }, { passive: true });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeMenu();
        });
    }

    // HERO SLIDER
    document.querySelectorAll('[data-hero-slider]').forEach((slider) => {
        const slides = slider.querySelectorAll('[data-hero-slide]');
        const dots = slider.querySelectorAll('[data-hero-dot]');

        if (slides.length <= 1) return;

        let currentIndex = 0;
        let interval;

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
                dot.classList.toggle('bg-[2687BB]', active);
                dot.classList.toggle('bg-gray-300', !active);
                dot.setAttribute('aria-current', String(active));
            });
        };

        const startAutoplay = () => {
            clearInterval(interval);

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

        startAutoplay();
    });

    // AUTO FIT JUDUL KAJIAN
    const fitTitles = document.querySelectorAll('[data-fit-text]');

    const resizeFitTitle = (element) => {
        let fontSize = 28;

        element.style.fontSize = `${fontSize}px`;

        while (element.scrollWidth > element.clientWidth && fontSize > 14) {
            fontSize -= 1;
            element.style.fontSize = `${fontSize}px`;
        }
    };

    fitTitles.forEach((element) => {
        resizeFitTitle(element);

        const observer = new ResizeObserver(() => {
            resizeFitTitle(element);
        });

        observer.observe(element.parentElement);
    });

});
