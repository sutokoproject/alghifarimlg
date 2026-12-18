export function initFormDonasi() {
    const activeClasses = [
        'border-[#2687BB]',
        'bg-white',
        'ring-2',
        'ring-[#2687BB]/35',
        'shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]',
    ];

    const presetActiveClasses = ['border-[#225979]', 'bg-[#225979]', 'font-semibold', 'text-white'];
    const presetInactiveClasses = ['border-gray-400', 'text-gray-700'];

    const formatRupiahDigits = (value) => {
        const digits = String(value || '').replace(/\D/g, '');
        if (!digits) return '';
        return Number(digits).toLocaleString('id-ID');
    };

    document.querySelectorAll('[data-donation-form]').forEach((form) => {
        const inputs = form.querySelectorAll('[data-donation-input]');
        const presets = form.querySelectorAll('[data-nominal-preset]');
        const customNominal = form.querySelector('[data-nominal-custom]');

        const syncInputVisual = (input) => {
            const hasValue = String(input.value || '').trim().length > 0;
            activeClasses.forEach((cls) => {
                input.classList.toggle(cls, hasValue);
            });
        };

        inputs.forEach((input) => {
            syncInputVisual(input);
            input.addEventListener('input', () => syncInputVisual(input));
            input.addEventListener('change', () => syncInputVisual(input));
        });

        const setActivePreset = (activeBtn) => {
            presets.forEach((btn) => {
                const isSelected = btn === activeBtn;
                btn.setAttribute('aria-pressed', String(isSelected));

                presetActiveClasses.forEach((cls) => btn.classList.toggle(cls, isSelected));
                presetInactiveClasses.forEach((cls) => btn.classList.toggle(cls, !isSelected));
            });
        };

        presets.forEach((btn) => {
            btn.addEventListener('click', () => {
                setActivePreset(btn);
                if (customNominal) {
                    customNominal.value = '';
                    syncInputVisual(customNominal);
                }
            });
        });

        if (customNominal) {
            customNominal.addEventListener('input', () => {
                const formatted = formatRupiahDigits(customNominal.value);
                customNominal.value = formatted;

                if (formatted.length > 0) {
                    setActivePreset(null);
                }
                syncInputVisual(customNominal);
            });
        }
    });
}