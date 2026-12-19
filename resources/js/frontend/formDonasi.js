export function initFormDonasi() {
    const activeClasses = [
        'border-[#2687BB]',
        'bg-white',
        'ring-2',
        'ring-[#2687BB]/35',
        'shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]',
    ];

    const presetActiveClasses = ['border-[#225979]', 'bg-[#225979]', 'text-white'];
    const presetInactiveClasses = ['border-gray-400', 'text-gray-700'];

    const nominalFilledClasses = ['text-lg', 'font-bold', 'tracking-wide', 'text-[#225979]', 'tabular-nums'];
    const nominalEmptyClasses = ['text-xs'];

    const invalidClasses = ['border-red-500', 'ring-1', 'ring-red-500/40'];

    const formatRupiahDigits = (value) => {
        const digits = String(value || '').replace(/\D/g, '');
        if (!digits) return '';
        return Number(digits).toLocaleString('id-ID');
    };

    document.querySelectorAll('[data-donation-form]').forEach((formSection) => {
        const formEl = formSection.querySelector('[data-donation-submit-form]') || formSection.querySelector('form');
        const namaInput = formSection.querySelector('[data-required-nama]');
        const hpInput = formSection.querySelector('[data-required-hp]');
        const inputs = formSection.querySelectorAll('[data-donation-input]');
        const presets = formSection.querySelectorAll('[data-nominal-preset]');
        const customNominal = formSection.querySelector('[data-nominal-custom]');

        const setFieldInvalid = (input, isInvalid) => {
            if (!input) return;
            invalidClasses.forEach((cls) => input.classList.toggle(cls, isInvalid));
            input.setAttribute('aria-invalid', String(Boolean(isInvalid)));
        };

        const syncNominalScale = (hasValue) => {
            if (!customNominal) return;
            nominalFilledClasses.forEach((cls) => customNominal.classList.toggle(cls, hasValue));
            nominalEmptyClasses.forEach((cls) => customNominal.classList.toggle(cls, !hasValue));
        };

        const syncInputVisual = (input) => {
            const hasValue = String(input.value || '').trim().length > 0;
            activeClasses.forEach((cls) => {
                input.classList.toggle(cls, hasValue);
            });
            if (hasValue) {
                setFieldInvalid(input, false);
            }
            if (input === customNominal) {
                syncNominalScale(hasValue);
            }
        };

        const setActivePreset = (activeBtn) => {
            presets.forEach((btn) => {
                const isSelected = Boolean(activeBtn) && btn === activeBtn;
                btn.setAttribute('aria-pressed', String(isSelected));
                presetActiveClasses.forEach((cls) => btn.classList.toggle(cls, isSelected));
                presetInactiveClasses.forEach((cls) => btn.classList.toggle(cls, !isSelected));
            });
        };

        const initialDigits = customNominal ? String(customNominal.value || '').replace(/\D/g, '') : '';
        if (initialDigits) {
            customNominal.value = formatRupiahDigits(initialDigits);
            const matchingPreset = Array.from(presets).find((btn) => btn.dataset.nominalPreset === initialDigits);
            setActivePreset(matchingPreset || null);
            syncNominalScale(true);
        } else {
            setActivePreset(null);
            syncNominalScale(false);
        }

        inputs.forEach((input) => {
            syncInputVisual(input);
            input.addEventListener('input', () => syncInputVisual(input));
            input.addEventListener('change', () => syncInputVisual(input));
        });

        if (hpInput) {
            hpInput.addEventListener('input', () => {
                hpInput.value = String(hpInput.value || '').replace(/\D/g, '');
                syncInputVisual(hpInput);
            });
        }

        presets.forEach((btn) => {
            btn.addEventListener('click', (event) => {
                event.preventDefault();
                const rawNominal = String(btn.dataset.nominalPreset || '').replace(/\D/g, '');
                const isAlreadyActive = btn.getAttribute('aria-pressed') === 'true';

                if (isAlreadyActive) {
                    setActivePreset(null);
                    if (customNominal) {
                        customNominal.value = '';
                        syncInputVisual(customNominal);
                        customNominal.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                    return;
                }

                setActivePreset(btn);
                if (customNominal) {
                    customNominal.value = formatRupiahDigits(rawNominal);
                    syncInputVisual(customNominal);
                    customNominal.dispatchEvent(new Event('input', { bubbles: true }));
                }
            });
        });

        if (customNominal) {
            customNominal.addEventListener('input', () => {
                const digits = String(customNominal.value || '').replace(/\D/g, '');
                customNominal.value = formatRupiahDigits(digits);

                const matchingPreset = Array.from(presets).find((btn) => btn.dataset.nominalPreset === digits);
                setActivePreset(matchingPreset || null);
                syncInputVisual(customNominal);
            });
        }

        if (formEl) {
            formEl.addEventListener('submit', (event) => {
                const nama = String(namaInput?.value || '').trim();
                const hpDigits = String(hpInput?.value || '').replace(/\D/g, '');
                const nominalDigits = String(customNominal?.value || '').replace(/\D/g, '');
                const nominalAngka = Number(nominalDigits || 0);

                const namaInvalid = !nama;
                const hpInvalid = hpDigits.length < 8;
                const nominalInvalid = nominalAngka < 1000;

                setFieldInvalid(namaInput, namaInvalid);
                setFieldInvalid(hpInput, hpInvalid);
                setFieldInvalid(customNominal, nominalInvalid);

                const firstInvalid = [namaInput, hpInput, customNominal].find((_, idx) =>
                    [namaInvalid, hpInvalid, nominalInvalid][idx]
                );

                if (firstInvalid) {
                    event.preventDefault();
                    firstInvalid.focus();
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        }
    });
}