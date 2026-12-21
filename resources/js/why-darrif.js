import { animate, inView, stagger } from 'motion';

const about = document.querySelector('[data-why-darrif]');

if (about) {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    const photo = about.querySelector('[data-why-photo]');
    const list = about.querySelector('ul');

    inView(photo, () => {
        if (!reduced.matches) {
            animate(photo, { scale: [1.045, 1] }, { duration: 0.8, ease: 'easeOut' });
        }
    });

    inView(list, () => {
        if (!reduced.matches) {
            animate(list.querySelectorAll('[data-why-item]'), { y: [12, 0] }, {
                duration: 0.38, delay: stagger(0.1), ease: 'easeOut',
            });
        }
    });
}
