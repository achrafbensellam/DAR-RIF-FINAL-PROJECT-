import { animate, stagger } from 'motion';

const host = document.querySelector('[data-host]');
if (host) {
    const cards = host.querySelectorAll('[data-listing]');
    if (cards.length && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
        animate(cards, { y: [12, 0], opacity: [0.7, 1] }, {
            duration: 0.28, delay: stagger(0.04)
        });
    }
    const picker = host.querySelector('input[type=file]');
    const preview = host.querySelector('[data-preview]');
    picker?.addEventListener('change', () => {
        preview.replaceChildren();
        const files = Array.from(picker.files);
        const error = files.length > 6 ? 'Select up to six photos.'
            : files.some(f => f.size > 2097152) ? 'Each photo must be 2 MB or smaller.' : '';
        picker.setCustomValidity(error);
        if (error) return picker.reportValidity();
        for (const file of files) {
            const img = new Image();
            img.alt = file.name;
            img.className = 'aspect-video w-full rounded-xl object-cover';
            img.onload = img.onerror = () => URL.revokeObjectURL(img.src);
            img.src = URL.createObjectURL(file);
            preview.append(img);
        }
    });
}
