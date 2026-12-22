import { animate, stagger } from 'motion';

const root = document.querySelector('[data-client-home]');
if (root) {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const dialog = root.querySelector('dialog');
    const button = root.querySelector('[data-view-trip]');
    if (dialog && button && typeof dialog.showModal === 'function') {
        button.addEventListener('click', e => {
            if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
            const target = document.getElementById(button.dataset.viewTrip);
            if (!target) return;
            e.preventDefault();
            target.showModal();
            if (!reduced.matches) animate(target, {opacity:[0.65,1], y:[10,0]}, {duration:0.2});
        });
        dialog.querySelector('button').addEventListener('click', () => dialog.close());
    }
    root.querySelectorAll('img[data-fallback]').forEach(image => {
        const fallback = () => {
            if (image.src !== image.dataset.fallback) image.src = image.dataset.fallback;
            else image.hidden = true;
        };
        image.addEventListener('error', fallback);
        if (image.complete && !image.naturalWidth) fallback();
    });
    root.querySelectorAll('details').forEach(item => item.addEventListener('toggle', () => {
        if (item.open && !reduced.matches) animate(item.querySelector('p'), {opacity:[0.4,1], y:[-4,0]}, {duration:0.2});
    }));
    if (!reduced.matches) {
        animate(root.querySelectorAll('[data-stat]'), {opacity:[0.75,1], y:[8,0]},
            {duration:0.24, delay:stagger(0.045)});
    }
    window.addEventListener('pageshow', event => { if (event.persisted) location.reload(); });
}
