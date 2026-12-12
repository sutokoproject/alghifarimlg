document.addEventListener('DOMContentLoaded', () => {
    const header = document.getElementById('main-header');
    const toggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('mobile-menu');

    if (!header || !toggle || !menu) return;

    const lines = toggle.querySelectorAll('.menu-line');

    let lastScrollY = window.scrollY;
    let ticking = false;

    const closeMenu = () => {
        menu.classList.add('hidden');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu');

        lines[0].classList.remove('translate-y-2', 'rotate-45');
        lines[1].classList.remove('opacity-0');
        lines[2].classList.remove('-translate-y-2', '-rotate-45');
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

        lines[0].classList.add('translate-y-2', 'rotate-45');
        lines[1].classList.add('opacity-0');
        lines[2].classList.add('-translate-y-2', '-rotate-45');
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
        if (event.key === 'Escape') {
            closeMenu();
        }
    });
});
