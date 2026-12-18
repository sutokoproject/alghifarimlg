export function initTapFeedback() {
    document.querySelectorAll('[data-tap-animate]').forEach((el) => {
        const fromBg = el.dataset.fromBg;
        const toBg = el.dataset.toBg;
        if (!fromBg || !toBg) return;

        el.addEventListener('click', () => {
            el.animate(
                [{ backgroundColor: fromBg }, { backgroundColor: toBg }],
                { duration: 100 }
            );
        });
    });

    document.querySelectorAll('[data-tap-highlight]').forEach((el) => {
        const cls = el.dataset.tapHighlight || 'text-[#2687BB]';

        el.addEventListener('click', () => {
            el.classList.add(cls);
            window.setTimeout(() => el.classList.remove(cls), 350);
        });
    });
}