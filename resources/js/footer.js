import { animate, inView } from 'motion';

const footer = document.querySelector('[data-dar-footer]');
if (footer) {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const sea = footer.querySelector('[data-sea]');
    inView(footer, () => {
        if (!reduced.matches) {
            animate(sea, { pathLength: [0, 1] }, { duration: 1.1, ease: 'easeOut' });
        }
    });
    footer.querySelector('[data-back-top]').addEventListener('click', event => {
        event.preventDefault();
        const target = document.querySelector('#top') || document.body;
        if (!target.hasAttribute('tabindex')) target.tabIndex = -1;
        target.focus({ preventScroll: true });
        window.scrollTo({ top: 0, behavior: reduced.matches ? 'instant' : 'smooth' });
    });
}
