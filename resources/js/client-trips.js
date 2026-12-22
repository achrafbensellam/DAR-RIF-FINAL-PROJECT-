import { animate, stagger } from 'motion';

const trips = document.getElementById('dr-trips');

if (trips) {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    trips.querySelectorAll('.dr-review').forEach(dialog => {
        const group = dialog.querySelector('[data-stars]');
        const stars = [...group.querySelectorAll('input[name="rating"]')];
        const summary = dialog.querySelector('[data-rating-text]');
        const textarea = dialog.querySelector('textarea');
        const paint = (star = group.querySelector(':checked')) => {
            const value = Number(star?.value || 0);
            stars.forEach(input => input.parentElement.classList.toggle('lit', Number(input.value) <= value));
            summary.textContent = star?.dataset.word || 'Select a rating';
        };
        stars.forEach(input => {
            input.parentElement.addEventListener('pointerenter', event => {
                if (event.pointerType === 'mouse') paint(input);
            });
            input.addEventListener('change', () => {
                paint();
                if (!reduced.matches) animate(input.nextElementSibling, {scale:[1,1.19,1]}, {duration:0.24});
            });
        });
        group.addEventListener('pointerleave', () => paint());
        dialog.addEventListener('close', () => paint());
        textarea.addEventListener('input', () => {
            textarea.setCustomValidity(textarea.value && !textarea.value.trim() ? 'Please write a review.' : '');
        });
        paint();
    });
    const cards = trips.querySelectorAll('.dt-card');
    const open = dialog => {
        if (!dialog || dialog.open) return;
        dialog.style.opacity = "1";
        dialog.style.transform = "none";
        dialog.showModal();
        if (!reduced.matches) {
            animate(dialog, {opacity:[0.7,1],y:[12,0]}, {duration:0.2});
        }
    };
    trips.querySelectorAll('[data-open-trip]').forEach(button => {
        button.addEventListener('click', () => {
            button.closest('dialog')?.close();
            open(document.getElementById(button.dataset.openTrip));
        });
    });
    const closeDialog = async dialog => {
        if (dialog.dataset.closing) return;
        if (!dialog.matches('.dr-review') || reduced.matches) return dialog.close();
        dialog.dataset.closing = 'true';
        try {
            await animate(dialog, {opacity:[1,0], y:[0,10]}, {duration:0.14});
        } finally {
            dialog.close();
            delete dialog.dataset.closing;
        }
    };
    trips.querySelectorAll('.dr-review').forEach(dialog => {
        dialog.addEventListener('cancel', event => {
            event.preventDefault();
            closeDialog(dialog);
        });
    });
    trips.querySelectorAll('[data-close-trip]').forEach(button => {
        button.addEventListener('click', () => closeDialog(button.closest('dialog')));
    });
    trips.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', event => {
            const button = form.querySelector('button[type=submit]');
            if (button.disabled) return event.preventDefault();
            button.disabled = true;
        });
    });
    trips.querySelectorAll('img[data-default]').forEach(img => {
        const fallback = () => {
            if (img.src !== img.dataset.default) img.src = img.dataset.default;
        };
        img.addEventListener('error',fallback,{once:true});
        if (img.complete && !img.naturalWidth) fallback();
    });
    addEventListener('pageshow', e => { if (e.persisted) location.reload(); });
    open(trips.querySelector('[data-reopen]'));
    if (cards.length && !reduced.matches) {
        animate(cards,{opacity:[0.75,1],y:[10,0]},{duration:0.26,delay:stagger(0.045)});
    }
}
