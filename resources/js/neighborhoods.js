import { animate, inView } from 'motion';

const section = document.querySelector('#neighborhoods');
const cards = [...document.querySelectorAll('#neighborhoods [data-area]')];

if (cards.length) {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const filter = section.querySelector('[data-area-filter]');
    const input = filter.querySelector('input');
    const select = document.querySelector('#finder select[name="neighborhood"]');

    function applyFilter() {
        for (const card of cards) {
            const km = card.dataset.km;
            card.hidden = input.checked && !(km !== '' && Number(km) <= 1);
        }
        section.querySelector('[data-area-empty]').hidden = cards.some(card => !card.hidden);
    }

    filter.hidden = false;
    input.addEventListener('change', applyFilter);
    applyFilter();

    cards.forEach(card => {
        inView(card, () => {
            if (!reduced.matches) animate(card, { y: [14, 0] }, { duration: 0.38 });
        });

        if (!select) return;
        const button = card.querySelector('[data-choose]');
        const name = button.dataset.choose;
        if (![...select.options].some(option => option.value === name)) {
            select.add(new Option(name, name));
        }
        button.hidden = false;
        button.addEventListener('click', () => {
            select.value = name;
            select.dispatchEvent(new Event('change', { bubbles: true }));
            select.focus({ preventScroll: true });
            select.scrollIntoView({ behavior: reduced.matches ? 'instant' : 'smooth', block: 'center' });
        });
    });
}
