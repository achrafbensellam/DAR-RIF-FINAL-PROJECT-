import { animate, inView } from 'motion';

const host = document.querySelector('#become-a-host[data-host]');
if (host) {
    const rate = host.querySelector('[data-price]');
    const nights = host.querySelector('[data-nights]');
    const total = host.querySelector('[data-total]');
    const format = new Intl.NumberFormat('en-US', { maximumFractionDigits: 2 });

    function calculate() {
        if (!rate.validity.valid || !nights.validity.valid) {
            total.value = '—';
            total.classList.add('hidden');
            return;
        }
        total.classList.remove('hidden');
        const cents = Math.round(rate.valueAsNumber * 100);
        total.value = format.format(cents * nights.valueAsNumber / 100) + ' MAD';
    }

    const hint = document.createElement('p');
    hint.className = 'text-sm font-semibold text-red-800';
    hint.setAttribute('role', 'status');
    total.after(hint);
    function update() {
        calculate();
        hint.textContent = !rate.validity.valid
            ? 'Enter a rate from 1 to 999,999.99 MAD with up to two decimal places.'
            : !nights.validity.valid ? 'Enter a whole number from 1 to 31 nights.' : '';
    }
    rate.addEventListener('input', update);
    nights.addEventListener('input', update);
    update();
    host.querySelector('[data-estimator]').hidden = false;

    const photo = host.querySelector('[data-host-photo]');
    inView(photo, () => {
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
            animate(photo, {scale: [1.045, 1]}, {duration: 0.8, ease: 'easeOut'});
        }
    });
}
