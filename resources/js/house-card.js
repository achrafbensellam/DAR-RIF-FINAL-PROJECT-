// import { animate, inView } from 'motion';

// const cards = document.querySelectorAll('[data-house-card]');

// const reducedMotion = window.matchMedia(
//     '(prefers-reduced-motion: reduce)'
// );

// if (!reducedMotion.matches) {

//     cards.forEach((card) => {

//         inView(card, () => {

//             animate(
//                 card,
//                 {
//                     y: [24, 0],
//                 },
//                 {
//                     duration: 0.5,
//                     ease: 'easeOut',
//                 }
//             );

//         });

//     });

// }
import { animate } from 'motion';

const section = document.querySelector('#featured-houses');
if (section?.querySelector('[data-house-card]')) {
    const grid = section.querySelector('[data-grid]');
    const items = [...grid.querySelectorAll('[data-house-card]')];
    const nav = section.querySelector('[data-card-nav]');
    const [prev, next] = nav.querySelectorAll('button');
    let start = 0;

    function render(step = 0) {
        const columns = getComputedStyle(grid).gridTemplateColumns.split(' ').length;
        const last = Math.floor((items.length - 1) / columns) * columns;
        start = Math.min(last, Math.max(0, (Math.floor(start / columns) + step) * columns));
        nav.hidden = items.length <= columns;
        nav.classList.toggle('hidden', nav.hidden);
        prev.disabled = start === 0;
        next.disabled = start === last;
        nav.querySelector('[data-page]').textContent =
            `${start + 1}–${Math.min(start + columns, items.length)} of ${items.length}`;
        items.forEach((item, i) => {
            item.hidden = i < start || i >= start + columns;
            if (step && !item.hidden && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
                animate(item, { x: [step * 12, 0] }, { duration: 0.24 });
            }
        });
    }
    prev.onclick = () => render(-1);
    next.onclick = () => render(1);
    window.addEventListener('resize', () => render());
    render();
}

document.querySelectorAll('[data-house-card]').forEach(card => {
    const dialog = card.querySelector('dialog');
    const button = card.querySelector('[data-open]');
    button.hidden = false;
    button.classList.remove('hidden');
    button.onclick = () => dialog.showModal();
    dialog.querySelector('[data-close]').onclick = () => dialog.close();
    card.querySelectorAll('img').forEach(img => {
        function fallback() {
            if (img.src !== img.dataset.fallback) img.src = img.dataset.fallback;
        }
        img.addEventListener('error', fallback, {once: true});
        if (img.complete && !img.naturalWidth) fallback();
    });
});
