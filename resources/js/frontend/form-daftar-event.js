
const initEventDonationForm = () => {
    const formSection = document.querySelector('[data-event-donation-form]');
    if (!formSection) return;

    const donationToggle = formSection.querySelector('[data-donation-toggle]');
    const donationContent = formSection.querySelector('[data-donation-content]');

    if (donationToggle && donationContent) {
        const toggleIndicator = donationToggle.querySelector('span');

        donationToggle.addEventListener('click', () => {
            const isExpanded = donationToggle.getAttribute('aria-expanded') === 'true';

            donationToggle.setAttribute('aria-expanded', String(!isExpanded));
            donationContent.hidden = isExpanded;

            donationToggle.classList.toggle('bg-[#225979]', !isExpanded);
            donationToggle.classList.toggle('bg-gray-300', isExpanded);

            if (toggleIndicator) {
                toggleIndicator.classList.toggle('translate-x-6', !isExpanded);
                toggleIndicator.classList.toggle('translate-x-1', isExpanded);
            }

            if (isExpanded) {
                const customInput = donationContent.querySelector('[data-nominal-custom]');

                if (customInput) {
                    customInput.value = '';
                    customInput.dispatchEvent(new Event('input', { bubbles: true }));
                }
            }
        });
    }

    const waUrl = formSection.dataset.waUrl;

    if (waUrl) {
        setTimeout(() => {
            window.location.replace(waUrl);
        }, 250);
    }

    const form = formSection.querySelector('form[data-event-register-form]');
    const presets = Array.from(formSection.querySelectorAll('[data-nominal-preset]'));
    const customInput = formSection.querySelector('[data-nominal-custom]');

    const activeClasses = ['border-[#225979]', 'bg-[#225979]', 'font-semibold', 'text-white'];
    const inactiveClasses = ['border-gray-400', 'text-gray-700', 'hover:border-[#2687BB]'];
    const numberTextClasses = ['text-base', 'font-bold', 'tracking-wide', 'text-[#225979]'];
    const placeholderTextClasses = ['text-xs', 'font-normal', 'tracking-normal', 'text-gray-700'];

    const errorClasses = [
        'border-red-500',
        'bg-red-50/70',
        'ring-2',
        'ring-red-500/30',
        'animate-[shake_0.35s_ease-in-out]',
    ];

    const formatRupiah = (digits) => digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    const syncInputScale = (hasValue) => {
        if (!customInput) return;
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
        if (!customInput) return;

        const formatted = digits ? formatRupiah(digits) : '';

        customInput.value = formatted;
        syncInputScale(Boolean(formatted));
        syncPresetState(digits);
    };

    if (customInput) {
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
    }

    if (!form) return;

    const requiredInputs = Array.from(form.querySelectorAll('[data-required-field]'));

    const clearFieldError = (input) => {
        errorClasses.forEach((cls) => input.classList.remove(cls));
        input.removeAttribute('aria-invalid');
    };

    const triggerFieldError = (input) => {
        clearFieldError(input);
        void input.offsetWidth;
        errorClasses.forEach((cls) => input.classList.add(cls));
        input.setAttribute('aria-invalid', 'true');
    };

    requiredInputs.forEach((input) => {
        input.addEventListener('input', () => {
            if (input.value.trim() !== '') {
                clearFieldError(input);
            }
        });
    });

    form.addEventListener('submit', (event) => {
        let firstInvalid = null;

        requiredInputs.forEach((input) => {
            const isEmpty = input.value.trim() === '';

            if (isEmpty) {
                triggerFieldError(input);

                if (!firstInvalid) {
                    firstInvalid = input;
                }
            } else {
                clearFieldError(input);
            }
        });

        if (firstInvalid) {
            event.preventDefault();
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstInvalid.focus({ preventScroll: true });
        }
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initEventDonationForm, { once: true });
} else {
    initEventDonationForm();
}
