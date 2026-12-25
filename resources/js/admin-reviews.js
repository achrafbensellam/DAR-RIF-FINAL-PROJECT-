import { animate } from 'motion';

const root = document.querySelector('#ar-work');
if (root) setup(root);

function setup(root) {
    const search = root.querySelector('#ar-search');
    const note = root.querySelector('#ar-note');
    const reveal = el => {
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
            animate(el, {opacity:[0.65,1],y:[6,0]}, {duration:0.21});
        }
    };
    function prepare() {
        const detail = root.querySelector('#ar-detail');

        const modal = detail.querySelector('dialog');
        for (const img of root.querySelectorAll('img')) {
            img.onerror = () => {
                if (img.dataset.fallback && img.getAttribute('src') !== img.dataset.fallback) {
                    img.src = img.dataset.fallback;
                } else img.hidden = true;
            };
            if (img.complete && !img.naturalWidth) img.onerror();
        }
        if (!modal?.showModal) return;
        detail.querySelectorAll('details[data-choice]').forEach(choice => {
            const form = choice.querySelector('form');
            const cancel = form.querySelector('[data-cancel]');
            cancel.hidden = false;
            cancel.onclick = () => modal.close();
            choice.querySelector('summary').onclick = event => {
                event.preventDefault();
                modal.dataset.choice = choice.dataset.choice;
                modal.append(form);
                modal.onclose = () => {
                    choice.append(form);
                    form.elements.confirm.checked = false;
                };
                modal.showModal();
                (form.querySelector('textarea') || cancel).focus();
                reveal(modal);
            };
            form.onsubmit = () => { form.querySelector('[type=submit]').disabled = true; };
        });
    }
    const toast = document.querySelector('#ar-toast');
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
        const results = root.querySelector('#ar-results');
        const detail = root.querySelector('#ar-detail');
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
                const next = doc.querySelector('#ar-results');
                const panel = doc.querySelector('#ar-detail');
                if (!next || !panel) throw new Error();
                results.replaceWith(next);
                detail.replaceWith(panel);
                history.replaceState(history.state,'',url);
                document.querySelectorAll('#ar-stats a').forEach(a => {
                    if (a.dataset.status===search.elements.reply.value) a.setAttribute('aria-current','true');
                    else a.removeAttribute('aria-current');
                });
                prepare();
                note.textContent = next.dataset.total + ' reviews';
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
