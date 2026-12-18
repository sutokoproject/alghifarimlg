export function initKajianFilter() {
    const searchBox = document.getElementById('search-kajian-box');
    const searchInput = document.getElementById('search-kajian');
    const clearButton = document.getElementById('clear-search-kajian');
    const filterToggle = document.getElementById('filter-toggle');
    const filterPanel = document.getElementById('filter-panel');
    const filterHari = document.getElementById('filter-hari');
    const filterKategori = document.getElementById('filter-kategori');
    const applyFilter = document.getElementById('apply-filter');
    const resetFilter = document.getElementById('reset-filter');
    const days = document.querySelectorAll('.kajian-day');
    const emptySearch = document.getElementById('empty-search');

    if (
        !searchInput ||
        !filterToggle ||
        !filterPanel ||
        !filterHari ||
        !filterKategori ||
        !resetFilter ||
        !emptySearch
    ) {
        return;
    }

    let appliedHari = '';
    let appliedKategori = '';

    const activeClasses = [
        'border-[#2687BB]',
        'bg-white',
        'ring-2',
        'ring-[#2687BB]/35',
        'shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]',
    ];

    const syncSearchVisual = () => {
        const hasValue = searchInput.value.trim().length > 0;

        if (searchBox) {
            activeClasses.forEach((cls) => {
                searchBox.classList.toggle(cls, hasValue);
            });
        }

        if (clearButton) {
            clearButton.classList.toggle('hidden', !hasValue);
            clearButton.classList.toggle('flex', hasValue);
        }
    };

    const filterKajian = () => {
        const keyword = searchInput.value.toLowerCase().trim();
        let totalVisible = 0;

        days.forEach((day) => {
            let visibleItems = 0;

            day.querySelectorAll('.kajian-item').forEach((item) => {
                const matchSearch = (item.dataset.search || '').includes(keyword);
                const matchKategori = !appliedKategori || item.dataset.kategori === appliedKategori;
                const matchHari = !appliedHari || day.dataset.hari === appliedHari;
                const visible = matchSearch && matchKategori && matchHari;

                item.classList.toggle('hidden', !visible);
                if (visible) visibleItems++;
            });

            day.classList.toggle('hidden', visibleItems === 0);
            totalVisible += visibleItems;
        });

        emptySearch.classList.toggle('hidden', totalVisible > 0);
        syncSearchVisual();
    };

    filterToggle.addEventListener('click', (event) => {
        event.stopPropagation();
        const willOpen = filterPanel.classList.contains('hidden');
        if (willOpen) {
            filterHari.value = appliedHari;
            filterKategori.value = appliedKategori;
        }
        filterPanel.classList.toggle('hidden');
    });

    searchInput.addEventListener('input', filterKajian);

    applyFilter?.addEventListener('click', () => {
        appliedHari = filterHari.value;
        appliedKategori = filterKategori.value;
        filterKajian();
        filterPanel.classList.add('hidden');
    });

    clearButton?.addEventListener('click', () => {
        searchInput.value = '';
        filterKajian();
        searchInput.focus();
    });

    resetFilter.addEventListener('click', () => {
        searchInput.value = '';
        filterHari.value = '';
        filterKategori.value = '';
        appliedHari = '';
        appliedKategori = '';
        filterKajian();
        filterPanel.classList.add('hidden');
    });

    document.addEventListener('click', (event) => {
        if (!filterPanel.contains(event.target) && !filterToggle.contains(event.target)) {
            filterPanel.classList.add('hidden');
        }
    });

    syncSearchVisual();
}