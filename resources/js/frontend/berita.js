const ACTIVE_FILTER_CLASSES = ['bg-[#225979]', 'text-white', 'font-semibold'];
const INACTIVE_FILTER_CLASSES = ['bg-transparent', 'text-gray-700', 'font-medium', 'hover:bg-gray-100'];

function initHeroSlider() {
    const sliderEl = document.querySelector('[data-hero-slider]');
    if (!sliderEl) return;

    const slides = Array.from(sliderEl.querySelectorAll('[data-hero-slide]'));
    const dots = Array.from(sliderEl.querySelectorAll('[data-hero-dot]'));
    if (!slides.length) return;

    let current = 0;

    const showSlide = (index) => {
        current = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {
            const active = i === current;
            slide.classList.toggle('opacity-100', active);
            slide.classList.toggle('opacity-0', !active);
            slide.classList.toggle('pointer-events-none', !active);
            slide.setAttribute('aria-hidden', active ? 'false' : 'true');
        });

        dots.forEach((dot, i) => {
            const active = i === current;
            dot.setAttribute('aria-current', active ? 'true' : 'false');
            dot.classList.toggle('w-5', active);
            dot.classList.toggle('bg-[#225979]', active);
            dot.classList.toggle('w-1.5', !active);
            dot.classList.toggle('bg-gray-300', !active);
        });
    };

    dots.forEach((dot) => {
        dot.addEventListener('click', () => showSlide(Number(dot.dataset.heroDot)));
    });

    if (slides.length > 1) {
        window.setInterval(() => showSlide(current + 1), 4500);
    }
}

export function initBeritaPage() {
    initHeroSlider();

    const pageEl = document.querySelector('[data-berita-page]');
    if (!pageEl) return;

    const searchInput = pageEl.querySelector('[data-berita-search]');
    const toggleBtn = pageEl.querySelector('[data-berita-filter-toggle]');
    const filterPanel = pageEl.querySelector('[data-berita-filter-panel]');
    const filterButtons = Array.from(pageEl.querySelectorAll('[data-berita-filter]'));
    const activeBadge = pageEl.querySelector('[data-berita-active-label]');
    const items = Array.from(pageEl.querySelectorAll('[data-berita-item]'));
    const emptyState = pageEl.querySelector('[data-berita-empty]');

    let activeJenis = 'all';
    let searchQuery = '';

    const setPanelOpen = (open) => {
        if (!filterPanel || !toggleBtn) return;
        filterPanel.classList.toggle('hidden', !open);
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggleBtn.classList.toggle('border-[#225979]', open);
        toggleBtn.classList.toggle('bg-[#225979]', open);
        toggleBtn.classList.toggle('text-white', open);
    };

    const applyFilters = () => {
        let visibleCount = 0;

        items.forEach((item) => {
            const jenisId = item.dataset.jenisId ?? '';
            const searchText = item.dataset.searchText ?? '';

            const matchesJenis = activeJenis === 'all' || jenisId === activeJenis;
            const matchesSearch = searchQuery === '' || searchText.includes(searchQuery);
            const isVisible = matchesJenis && matchesSearch;

            item.classList.toggle('hidden', !isVisible);
            if (isVisible) visibleCount++;
        });

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    };

    if (toggleBtn && filterPanel) {
        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !filterPanel.classList.contains('hidden');
            setPanelOpen(!isOpen);
        });

        document.addEventListener('click', (e) => {
            if (!filterPanel.contains(e.target) && !toggleBtn.contains(e.target)) {
                setPanelOpen(false);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') setPanelOpen(false);
        });
    }

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeJenis = btn.dataset.beritaFilter ?? 'all';
            const label = btn.dataset.beritaFilterLabel ?? 'Semua';

            filterButtons.forEach((b) => {
                const isSelected = b === btn;

                b.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
                ACTIVE_FILTER_CLASSES.forEach((cls) => b.classList.toggle(cls, isSelected));
                INACTIVE_FILTER_CLASSES.forEach((cls) => b.classList.toggle(cls, !isSelected));
            });

            if (activeBadge) {
                if (activeJenis === 'all') {
                    activeBadge.classList.add('hidden');
                    activeBadge.textContent = '';
                } else {
                    activeBadge.textContent = label;
                    activeBadge.classList.remove('hidden');
                }
            }

            applyFilters();
            setPanelOpen(false);
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            searchQuery = searchInput.value.trim().toLowerCase();
            applyFilters();
        });
    }
}

document.addEventListener('DOMContentLoaded', initBeritaPage);