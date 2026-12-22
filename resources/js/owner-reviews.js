import { animate } from 'motion';

const root = document.getElementById('dr-feedback');
if (root) {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const reveal = el => {
        if (!reduced.matches) animate(el, {opacity: [0.6, 1], y: [7, 0]}, {duration: 0.18});
    };
    const homes = root.querySelector('[data-home]');
    homes.addEventListener('change', () => homes.form.requestSubmit());
    root.querySelector('[data-apply]').hidden = true;

    root.querySelectorAll('img[data-avatar],img[data-cover]').forEach(img => {
        const fallback = () => {
            if (img.dataset.cover && img.src !== img.dataset.cover) img.src = img.dataset.cover;
            else img.hidden = true;
        };
        img.addEventListener('error', fallback);
        if (img.complete && !img.naturalWidth) fallback();
    });

    root.querySelectorAll('[data-review]').forEach(card => {
        const find = selector => card.querySelector(selector);
        const editor = find('[data-editor]');
        const actions = find('[data-actions]');
        const edit = find('[data-edit]');
        const cancel = find('[data-cancel]');
        const field = find('textarea');
        const dialog = find('dialog');
        edit.hidden = cancel.hidden = false;
        const toggle = show => {
            actions.hidden = show;
            editor.hidden = !show;
            edit.setAttribute('aria-expanded', String(show));
            if (show) {
                reveal(editor);
                field.focus();
            }
        };
        toggle(editor.hasAttribute('data-restore'));
        edit.addEventListener('click', () => toggle(true));
        cancel.addEventListener('click', () => {
            editor.reset();
            field.setCustomValidity('');
            toggle(false);
            edit.focus();
        });
        field.addEventListener('input', () => {
            field.setCustomValidity(field.value && !field.value.trim() ? 'Please write a reply.' : '');
        });
        if (dialog) {
            const remove = find('[data-remove]');
            remove.hidden = false;
            remove.addEventListener('click', () => {
                dialog.showModal();
                reveal(dialog);
            });
            find('[data-keep]').addEventListener('click', () => dialog.close());
        }
    });
    if (!reduced.matches) {
        root.querySelectorAll('[data-meter]').forEach(bar =>
            animate(bar, {scaleX:[0, 1]}, {duration:0.45, ease:'easeOut'}));
    }
}
