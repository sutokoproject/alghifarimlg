(() => {
    const ACTIVE_CLASSES = [
        'border-[#2687BB]',
        'bg-white',
        'ring-2',
        'ring-[#2687BB]/35',
        'shadow-[0_8px_24px_-6px_rgba(38,135,187,0.35)]',
    ];
    const PRESET_ACTIVE = ['border-[#225979]', 'bg-[#225979]', 'text-white'];
    const PRESET_INACTIVE = ['border-gray-400', 'text-gray-700'];
    const NOMINAL_FILLED = ['text-lg', 'font-bold', 'tracking-wide', 'text-[#225979]', 'tabular-nums'];
    const NOMINAL_EMPTY = ['text-xs'];
    const INVALID_CLASSES = ['border-red-500', 'ring-1', 'ring-red-500/40'];

    const formatId = (val) => {
        const digits = String(val || '').replace(/\D/g, '');
        if (!digits) return '';
        return Number(digits).toLocaleString('id-ID');
    };

    const initPendaftarDonaturTetap = () => {
        document.querySelectorAll('[data-pendaftar-donatur-tetap-form]').forEach((section) => {
            if (section.dataset.dtReady === '1') return;
            section.dataset.dtReady = '1';

            const form = section.querySelector('[data-pendaftar-submit-form]') || section.querySelector('form');
            const nama = section.querySelector('[data-required-nama]');
            const hp = section.querySelector('[data-required-hp]');
            const inputs = Array.from(section.querySelectorAll('[data-pendaftar-input]'));
            const presets = Array.from(section.querySelectorAll('[data-nominal-preset]'));
            const customNominal = section.querySelector('[data-nominal-custom]');

            const setInvalid = (el, bad) => {
                if (!el) return;
                INVALID_CLASSES.forEach((c) => el.classList.toggle(c, bad));
                el.setAttribute('aria-invalid', String(Boolean(bad)));
            };

            const syncScale = (hasVal) => {
                if (!customNominal) return;
                NOMINAL_FILLED.forEach((c) => customNominal.classList.toggle(c, hasVal));
                NOMINAL_EMPTY.forEach((c) => customNominal.classList.toggle(c, !hasVal));
            };

            const syncInput = (el) => {
                if (!el) return;
                const hasVal = String(el.value || '').trim().length > 0;
                ACTIVE_CLASSES.forEach((c) => el.classList.toggle(c, hasVal));
                if (hasVal) setInvalid(el, false);
                if (el === customNominal) syncScale(hasVal);
            };

            const setPreset = (activeBtn) => {
                presets.forEach((btn) => {
                    const on = Boolean(activeBtn) && btn === activeBtn;
                    btn.setAttribute('aria-pressed', String(on));
                    PRESET_ACTIVE.forEach((c) => btn.classList.toggle(c, on));
                    PRESET_INACTIVE.forEach((c) => btn.classList.toggle(c, !on));
                    btn.style.backgroundColor = on ? '#225979' : '';
                    btn.style.borderColor = on ? '#225979' : '';
                    btn.style.color = on ? '#ffffff' : '';
                });
            };

            const matchPreset = (digits) =>
                presets.find((b) => String(b.dataset.nominalPreset || '').replace(/\D/g, '') === digits) || null;

            const setNominal = (digits) => {
                const clean = String(digits || '').replace(/\D/g, '');
                if (customNominal) {
                    customNominal.value = clean ? formatId(clean) : '';
                    syncInput(customNominal);
                }
                setPreset(matchPreset(clean));
            };

            const initDigits = customNominal ? String(customNominal.value || '').replace(/\D/g, '') : '';
            setNominal(initDigits);

            inputs.forEach((el) => {
                syncInput(el);
                el.addEventListener('input', () => syncInput(el));
                el.addEventListener('change', () => syncInput(el));
            });

            if (hp) {
                hp.addEventListener('input', () => {
                    hp.value = String(hp.value || '').replace(/\D/g, '');
                    syncInput(hp);
                });
            }

            presets.forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const raw = String(btn.dataset.nominalPreset || '').replace(/\D/g, '');
                    const isActive = btn.getAttribute('aria-pressed') === 'true';
                    setNominal(isActive ? '' : raw);
                });
            });

            if (customNominal) {
                customNominal.addEventListener('input', () => {
                    const digits = String(customNominal.value || '').replace(/\D/g, '');
                    setNominal(digits);
                });
            }

            const waUrl = section.dataset.waUrl;
            if (waUrl) {
                const popup = window.open(waUrl, '_blank', 'noopener,noreferrer');
                if (!popup) window.location.href = waUrl;
            }

            if (form) {
                form.addEventListener('submit', (e) => {
                    const n = String(nama?.value || '').trim();
                    const h = String(hp?.value || '').replace(/\D/g, '');
                    const d = String(customNominal?.value || '').replace(/\D/g, '');
                    const badN = !n;
                    const badH = h.length < 8;
                    const badD = Number(d || 0) < 1000;

                    setInvalid(nama, badN);
                    setInvalid(hp, badH);
                    setInvalid(customNominal, badD);

                    const first = [nama, hp, customNominal].find((_, i) => [badN, badH, badD][i]);
                    if (first) {
                        e.preventDefault();
                        first.focus();
                        first.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                });
            }
        });
    };

    window.initPendaftarDonaturTetap = initPendaftarDonaturTetap;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPendaftarDonaturTetap);
    } else {
        initPendaftarDonaturTetap();
    }
})();