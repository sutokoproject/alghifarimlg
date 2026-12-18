export function initFitText() {
    const fitTitles = document.querySelectorAll('[data-fit-text]');
    if (!fitTitles.length) return;

    const resizeFitTitle = (element) => {
        let fontSize = 28;
        element.style.fontSize = `${fontSize}px`;

        while (element.scrollWidth > element.clientWidth && fontSize > 14) {
            fontSize -= 1;
            element.style.fontSize = `${fontSize}px`;
        }
    };

    fitTitles.forEach((element) => {
        resizeFitTitle(element);

        if (!element.parentElement) return;

        const observer = new ResizeObserver(() => {
            resizeFitTitle(element);
        });

        observer.observe(element.parentElement);
    });
}