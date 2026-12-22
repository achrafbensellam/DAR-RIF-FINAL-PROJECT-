import { animate } from 'motion';

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

for (const button of document.querySelectorAll('[data-recovery-eye]')) {
    button.hidden = false;
    button.addEventListener('click', () => {
        const field = document.getElementById(button.getAttribute('aria-controls'));
        const show = field.type === 'password';
        field.type = show ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(show));
        button.querySelector('[data-slash]').setAttribute('opacity', show ? '1' : '0');
    });
}

async function sendLetter() {
    const get = name => document.querySelector('[data-' + name + ']');
    const lid = get('lid'), flap = get('flap');
    lid.style.transformOrigin = flap.style.transformOrigin = '130px 76px';
    await animate(get('key'), { y: 94 }, { duration: .38, ease: 'easeIn' });
    await animate(lid, { scaleY: [1, 0] }, { duration: .2 });
    await animate(flap, { opacity: 1, scaleY: [0, 1] }, { duration: .22 });
    animate(get('mail-shadow'), { opacity: 0 }, { duration: .3 });
    await animate(get('letter'), { x: [0, -10, 270], y: [0, 3, -135], rotate: [0, -5, 12], opacity: [1, 1, 0] }, { duration: .66 });
    await animate(get('delivered'), { opacity: 1, scale: [.65, 1] }, { duration: .3 });
}

async function unlock(panel) {
    panel.hidden = false;
    panel.style.display = 'flex';
    const close = () => panel.remove();
    const timer = setTimeout(close, 2600);
    try {
        await animate(panel, { opacity: [0, 1] }, { duration: .2 });
        await animate(panel.querySelector('[data-shackle]'), { y: [0,-20,-17], rotate: [0,0,-26] }, { duration: .68 });
        await animate(panel, { opacity: 0 }, { delay: .65, duration: .35 });
    } finally {
        clearTimeout(timer);
        close();
    }
}

if (!reduced && document.querySelector('[data-mail-sent]')) sendLetter();
const panel = document.querySelector('[data-unlocked]');
if (panel && !reduced) unlock(panel);
