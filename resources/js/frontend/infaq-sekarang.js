document.addEventListener('DOMContentLoaded', () => {
    // Hero Slider
    const sliderEl = document.querySelector('[data-hero-slider]');
    if (sliderEl) {
        const slides = Array.from(sliderEl.querySelectorAll('[data-hero-slide]'));
        const dots = Array.from(sliderEl.querySelectorAll('[data-hero-dot]'));
        let current = 0;

        const showSlide = (index) => {
            if (!slides.length) return;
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
                dot.classList.toggle('bg-[#2687BB]', active);
                dot.classList.toggle('w-1.5', !active);
                dot.classList.toggle('bg-gray-300', !active);
            });
        };

        dots.forEach((dot) => {
            dot.addEventListener('click', () => showSlide(Number(dot.dataset.heroDot)));
        });

        if (slides.length > 1) {
            setInterval(() => showSlide(current + 1), 4500);
        }
    }

    // Preset & Format Rupiah Infaq (mendukung component [data-donation-form] & [data-infaq-form])
    const formSection = document.querySelector('[data-donation-form], [data-infaq-form]');
    if (!formSection) return;

    const presets = Array.from(formSection.querySelectorAll('[data-nominal-preset]'));
    const customInput = formSection.querySelector('[data-nominal-custom]');
    if (!customInput) return;

    const activeClasses = ['border-[#225979]', 'bg-[#225979]', 'font-semibold', 'text-white'];
    const inactiveClasses = ['border-gray-400', 'text-gray-700', 'hover:border-[#2687BB]'];
    const numberTextClasses = ['text-base', 'font-bold', 'tracking-wide', 'text-[#225979]'];
    const placeholderTextClasses = ['text-xs', 'font-normal', 'tracking-normal', 'text-gray-700'];

    const formatRupiah = (digits) => digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    const syncInputScale = (hasValue) => {
        numberTextClasses.forEach((cls) => customInput.classList.toggle(cls, hasValue));
        placeholderTextClasses.forEach((cls) => customInput.classList.toggle(cls, !hasValue));
    };

    const syncPresetState = (activeValue) => {
        presets.forEach((btn) => {
            const isMatch = activeValue !== '' && btn.dataset.nominalPreset === activeValue;
            btn.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
            activeClasses.forEach((cls) => btn.classList.toggle(cls, isMatch));
            inactiveClasses.forEach((cls) => btn.classList.toggle(cls, !isMatch));
        });
    };

    const applyValue = (digits) => {
        const formatted = digits ? formatRupiah(digits) : '';
        customInput.value = formatted;
        syncInputScale(Boolean(formatted));
        syncPresetState(digits);
    };

    presets.forEach((btn) => {
        btn.addEventListener('click', () => {
            const rawValue = btn.dataset.nominalPreset || '';
            const isAlreadyActive = btn.getAttribute('aria-pressed') === 'true';
            applyValue(isAlreadyActive ? '' : rawValue);
        });
    });

    customInput.addEventListener('input', () => {
        applyValue(customInput.value.replace(/\D/g, ''));
    });

    applyValue(customInput.value.replace(/\D/g, ''));
});