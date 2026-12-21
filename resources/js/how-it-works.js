import { animate, inView } from 'motion';

const steps = document.querySelector('[data-dar-steps]');

if (steps) {
    inView(steps, () => {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const icons = steps.querySelectorAll('[data-dar-icon]');
        const paths = steps.querySelectorAll('[data-dar-line]');

        icons.forEach((icon, i) => {
            animate(icon, { y: [8, 0], scale: [0.94, 1] }, {
                duration: 0.35, delay: i * 0.3, ease: 'easeOut',
            });
        });

        paths.forEach((line, i) => {
            if (!line.getClientRects().length) return;
            const length = line.getTotalLength();
            line.style.strokeDasharray = String(length);
            animate(line, { strokeDashoffset: [length, 0] }, {
                delay: 0.12 + i * 0.3, duration: 0.35, ease: 'easeOut',
            });
        });
    }, { amount: 0.2 });
}
