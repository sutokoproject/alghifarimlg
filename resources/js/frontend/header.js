export function initHeader() {
    const header = document.getElementById('main-header');
    const toggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('mobile-menu');

    if (!header || !toggle || !menu) return;

    const lines = toggle.querySelectorAll('.menu-line');
    let lastScrollY = window.scrollY;
    let ticking = false;

    const closeMenu = () => {
        menu.classList.add(
            'invisible',
            'max-h-0',
            '-translate-y-3',
            'pb-0',
            'opacity-0',
            'border-transparent'
        );

        menu.classList.remove(
            'max-h-[400px]',
            'translate-y-0',
            'pb-5',
            'opacity-100',
            'border-white/20'
        );

        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu');

        lines[0]?.classList.remove('translate-y-2', 'rotate-45');
        lines[1]?.classList.remove('opacity-0');
        lines[2]?.classList.remove('-translate-y-2', '-rotate-45');
    };

    const openMenu = () => {
        menu.classList.remove(
            'invisible',
            'max-h-0',
            '-translate-y-3',
            'pb-0',
            'opacity-0',
            'border-transparent'
        );

        menu.classList.add(
            'max-h-[400px]',
            'translate-y-0',
            'pb-5',
            'opacity-100',
            'border-white/20'
        );

        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Tutup menu');

        lines[0]?.classList.add('translate-y-2', 'rotate-45');
        lines[1]?.classList.add('opacity-0');
        lines[2]?.classList.add('-translate-y-2', '-rotate-45');
    };

    toggle.addEventListener('click', () => {
        const isOpen = toggle.getAttribute('aria-expanded') === 'true';
        if (isOpen) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeMenu();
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
}