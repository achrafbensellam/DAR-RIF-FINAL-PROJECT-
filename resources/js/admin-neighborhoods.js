import { animate } from 'motion';

const root = document.querySelector('#an-work');
if (root) setup(root);

function setup(root) {
    const search = root.querySelector('#an-search');
    const note = root.querySelector('#an-note');
    const reveal = el => {
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
            animate(el, {opacity:[0.65,1],y:[6,0]}, {duration:0.21});
        }
    };
    function prepare() {
        const detail = root.querySelector('#an-detail');

        for (const img of root.querySelectorAll('img')) {
            img.onerror = () => {
                if (img.dataset.fallback && img.getAttribute('src') !== img.dataset.fallback) {
                    img.src = img.dataset.fallback;
                } else img.hidden = true;
            };
            if (img.complete && !img.naturalWidth) img.onerror();
        }
        bindForms(detail);
    }
    bindForms(document.querySelector('#an-banner'));
    const toast = document.querySelector('#an-toast');
    if (toast) {
        reveal(toast);
        toast.querySelector('button').onclick = () => toast.remove();
        setTimeout(() => { if (!toast.matches(':focus-within')) toast.remove(); }, 5500);
    }
    prepare();
    let timer, active, revision = 0;
    function refresh(delay) {
        clearTimeout(timer);
        active?.abort();
        const token = ++revision;
        const url = new URL(search.action);
        url.search = new URLSearchParams(new FormData(search));
        url.hash = '';
        const results = root.querySelector('#an-results');
        const detail = root.querySelector('#an-detail');
        results.inert = detail.inert = true;
        root.setAttribute('aria-busy','true');
        note.className = 'sr-only';
        note.textContent = 'Searching…';
        timer = setTimeout(async () => {
            const controller = new AbortController();
            active = controller;
            const limit = setTimeout(() => controller.abort(),12000);
            try {
                const res = await fetch(url,{signal:controller.signal,cache:'no-store',headers:{Accept:'text/html'}});
                if (token !== revision) return;
                if (res.redirected || [401,403,419].includes(res.status)) {
                    location.assign(url);
                    return;
                }
                if (!res.ok) throw new Error();
                const html = await res.text();
                if (token !== revision) return;
                const doc = new DOMParser().parseFromString(html,'text/html');
                const next = doc.querySelector('#an-results');
                const panel = doc.querySelector('#an-detail');
                if (!next || !panel) throw new Error();
                results.replaceWith(next);
                detail.replaceWith(panel);
                history.replaceState(history.state,'',url);
                document.querySelector('#an-count').textContent = next.dataset.total;
                prepare();
                note.textContent = next.dataset.total + ' neighborhoods';
                delete search.dataset.retry;
                reveal(next);
            } catch {
                if (token !== revision) return;
                note.className = 'text-sm text-red-800';
                note.textContent = 'Search failed. Press Enter to reload.';
                search.dataset.retry = 'true';
            } finally {
                clearTimeout(limit);
                if (token === revision) root.removeAttribute('aria-busy');
            }
        },delay);
    }
    search.elements.q.addEventListener('input', e => { if (!e.isComposing) refresh(250); });
    search.elements.q.addEventListener('compositionend', () => refresh(250));
    search.querySelectorAll('select').forEach(el => el.onchange = () => refresh(0));
    search.onsubmit = e => {
        if (!search.dataset.retry) {
            e.preventDefault();
            refresh(0);
        }
    };
}

function bindForms(container) {
    const modal = document.querySelector('#an-modal');
    if (!modal?.showModal) return;
    for (const panel of container.querySelectorAll('details.an-popup')) {
        const form = panel.querySelector('form');
        const cancel = form.querySelector('[data-cancel]');
        const submit = form.querySelector('button[type=submit]');
        const file = form.querySelector('input[type=file]');
        const img = form.querySelector('[data-preview]');
        const original = img?.getAttribute('src');
        let preview;
        function resetPreview() {
            if (preview) URL.revokeObjectURL(preview);
            preview = null;
            if (img) {
                if (original) img.src = original;
                else img.removeAttribute('src');
                img.hidden = !original;
            }
        }
        if (file) file.onchange = () => {
            resetPreview();
            file.setCustomValidity('');
            const image = file.files[0];
            if (!image) return;
            if (!['image/jpeg','image/png','image/webp'].includes(image.type) || image.size>2097152) {
                file.setCustomValidity('Select a JPG, PNG or WebP image up to 2 MB.');
                file.reportValidity();
                return;
            }
            preview = URL.createObjectURL(image);
            img.src = preview;
            img.hidden = false;
        };
        function open() {
            if (modal.open) return;
            panel.open = false;
            modal.append(form);
            modal.setAttribute('aria-label', form.querySelector('h2').textContent);
            modal.onclose = () => {
                resetPreview();
                form.reset();
                file?.setCustomValidity('');
                submit.disabled = false;
                panel.append(form);
            };
            modal.showModal();
            modal.scrollTop = 0;
            if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
                animate(form, {opacity:[0.75,1],y:[10,0]}, {duration:0.2});
            }
        }
        cancel.hidden = false;
        cancel.onclick = () => modal.close();
        panel.querySelector('summary').onclick = event => {
            event.preventDefault();
            open();
        };
        form.onsubmit = () => { submit.disabled = true; };
        if (panel.open) open();
    }
}
