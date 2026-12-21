import { animate, inView } from 'motion';

const section = document.querySelector('[data-reviews]');
if (section?.querySelector('[data-review]')) setupReviews(section);

function setupReviews(root) {
    const track = root.querySelector('#guest-list');
    const cards = [...track.querySelectorAll('[data-review]')];
    const controls = root.querySelector('[data-controls]');
    const previous = root.querySelector('[data-prev]');
    const next = root.querySelector('[data-next]');
    const counter = root.querySelector('[data-counter]');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');

    cards.forEach(card => {
        const photo = card.querySelector('img');
        if (photo) {
            photo.addEventListener('error', () => photo.remove(), { once: true });
            if (photo.complete && !photo.naturalWidth) photo.remove();
        }

        const comment = card.querySelector('[data-comment]');
        const button = card.querySelector('[data-expand]');
        const full = comment.textContent.trim();
        const chars = Array.from(full);
        if (chars.length > 170) {
            const brief = chars.slice(0, 165).join('').trimEnd() + '…';
            comment.textContent = brief;
            button.hidden = false;
            button.addEventListener('click', () => {
                const open = button.getAttribute('aria-expanded') === 'true';
                comment.textContent = open ? brief : full;
                button.textContent = open ? 'Read more' : 'Show less';
                button.setAttribute('aria-expanded', String(!open));
            });
        }
        inView(card, () => {
            if (!reduced.matches) animate(card, { y: [10, 0] }, { duration: 0.32 });
        });
    });

    function stride() {
        return cards[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap);
    }
    function update() {
        const limit = track.scrollWidth - track.clientWidth;
        controls.hidden = limit <= 1;
        previous.disabled = track.scrollLeft <= 1;
        next.disabled = track.scrollLeft >= limit - 1;
        const first = Math.round(track.scrollLeft / stride()) + 1;
        const last = Math.min(cards.length, first + Math.round(track.clientWidth / stride()) - 1);
        counter.textContent = (first === last ? first : first + '–' + last) + ' of ' + cards.length;
    }
    function move(direction) {
        track.scrollBy({left: direction * stride(), behavior: reduced.matches ? 'instant' : 'smooth'});
    }
    previous.addEventListener('click', () => move(-1));
    next.addEventListener('click', () => move(1));
    track.addEventListener('scroll', update, { passive: true });
    new ResizeObserver(update).observe(track);
    update();
}
