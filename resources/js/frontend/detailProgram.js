
(function () {
    function initDetailProgram() {
        document.querySelectorAll('.detail-program-layout').forEach(container => {
            if (container.dataset.initialized === 'true') return;

            container.dataset.initialized = 'true';

            const measure = container.querySelector('.detail-program-measure');
            const row1 = container.querySelector('.detail-program-row1');
            const row2 = container.querySelector('.detail-program-row2');

            let items;

            try {
                items = JSON.parse(container.dataset.details || '[]');
            } catch (error) {
                return;
            }

            if (!items.length || !measure || !row1 || !row2) return;

            function render() {
                const containerWidth = container.getBoundingClientRect().width;

                if (!containerWidth) return;

                const badges = Array.from(measure.children);
                const gap = 4;

                const widths = badges.map(el =>
                    Math.ceil(el.getBoundingClientRect().width)
                );

                const totalWidth =
                    widths.reduce((total, width) => total + width, 0) +
                    gap * (widths.length - 1);

                let splitIndex = items.length;

                if (totalWidth > containerWidth) {
                    splitIndex = 0;
                    let usedWidth = 0;

                    for (let i = 0; i < widths.length; i++) {
                        const needed = widths[i] + (i > 0 ? gap : 0);

                        if (usedWidth + needed <= containerWidth) {
                            usedWidth += needed;
                            splitIndex = i + 1;
                        } else {
                            break;
                        }
                    }

                    splitIndex = Math.max(1, splitIndex);
                }

                const firstRow = items.slice(0, splitIndex);
                const secondRow = items.slice(splitIndex);

                row1.innerHTML = '';
                row2.innerHTML = '';

                row1.style.gridTemplateColumns = firstRow
                    .map(item => `minmax(0, ${Math.max(1, [...item].length)}fr)`)
                    .join(' ');

                firstRow.forEach(item => {
                    const badge = document.createElement('span');

                    badge.className =
                        'flex min-w-0 items-center justify-center overflow-hidden rounded-full border border-[#F5F4D6]/80 bg-transparent px-1.5 py-1 text-[clamp(5px,1.7vw,8px)] font-medium leading-tight text-[#F5F4D6]';

                    badge.title = item;

                    const text = document.createElement('span');

                    text.className = 'block w-full truncate text-center';
                    text.textContent = item;

                    badge.appendChild(text);
                    row1.appendChild(badge);
                });

                secondRow.forEach(item => {
                    const badge = document.createElement('span');

                    badge.className =
                        'inline-flex w-fit shrink-0 items-center justify-center whitespace-nowrap rounded-full border border-[#F5F4D6]/80 bg-transparent px-1.5 py-1 text-center text-[clamp(5px,1.7vw,8px)] font-medium leading-tight text-[#F5F4D6]';

                    badge.textContent = item;
                    badge.title = item;

                    row2.appendChild(badge);
                });
            }

            render();

            if (typeof ResizeObserver !== 'undefined') {
                const observer = new ResizeObserver(render);
                observer.observe(container);
            }

            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(render);
            }

            window.addEventListener('load', render);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDetailProgram);
    } else {
        initDetailProgram();
    }
})();
