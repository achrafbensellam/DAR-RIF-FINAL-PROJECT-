import { animate } from 'motion';

const work = document.querySelector('[data-approvals]');
if (work) {
    const search = work.querySelector('.oa-search');
    const input = search.elements.q;
    const note = work.querySelector('[data-note]');
    const reveal = el => {
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
            animate(el, {opacity:[0.7,1],y:[7,0]}, {duration:0.2});
        }
    };
    function prepare() {
        const detail = work.querySelector('#oa-detail');
        const modal = detail.querySelector('dialog');
        for (const img of work.querySelectorAll('.da-face img')) {
            img.onerror = () => img.hidden = true;
            if (img.complete && !img.naturalWidth) img.hidden = true;
        }
        const viewer = detail.querySelector('.oa-viewer');
        if (viewer && document.fullscreenEnabled && viewer.requestFullscreen) {
            const link = detail.querySelector('[data-expand]');
            const exit = viewer.querySelector('.oa-exit');
            link.onclick = async event => {
                event.preventDefault();
                try { await viewer.requestFullscreen(); }
                catch { window.open(link.href, '_blank', 'noopener,noreferrer'); }
            };
            viewer.onfullscreenchange = () => exit.hidden = document.fullscreenElement !== viewer;
            exit.onclick = () => document.exitFullscreen();
        }
        if (!modal?.showModal) return;
        detail.querySelectorAll('.oa-choice').forEach(choice => {
            const form = choice.querySelector('form');
            if (!form) return;
            const cancel = form.querySelector('[data-cancel]');
            cancel.hidden = false;
            cancel.onclick = () => modal.close();
            choice.querySelector('summary').onclick = event => {
                event.preventDefault();
                modal.dataset.action = choice.dataset.action;
                modal.append(form);
                modal.onclose = () => {
                    choice.append(form);
                    form.elements.confirm.checked = false;
                };
                modal.showModal();
                (form.querySelector('textarea') || cancel).focus();
                reveal(modal);
            };
            form.addEventListener('submit', () => {
                form.querySelector('[type=submit]').disabled = true;
            });
            const reason = form.querySelector('textarea');
            if (reason) reason.oninput = () => reason.setCustomValidity(
                reason.value.trim() ? '' : 'Please give a reason for the owner.'
            );
        });
    }
    prepare();

    // Keep the search input mounted while fetching filtered server-rendered results.
    let timer, active, revision = 0;
    function refresh(delay) {
        clearTimeout(timer);
        active?.abort();
        const token = ++revision;
        const url = new URL(search.action);
        url.search = new URLSearchParams(new FormData(search));
        url.hash = '';
        const results = work.querySelector('[data-results]');
        const detail = work.querySelector('#oa-detail');
        results.inert = detail.inert = true;
        work.setAttribute('aria-busy','true');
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
                const next = doc.querySelector('#oa-work [data-results]');
                const panel = doc.querySelector('#oa-detail');
                if (!next || !panel) throw new Error();
                results.replaceWith(next);
                detail.replaceWith(panel);
                history.replaceState(history.state,'',url);
                prepare();
                note.textContent = next.dataset.total + ' applications';
                delete search.dataset.retry;
                reveal(next);
            } catch {
                if (token !== revision) return;
                note.className = 'text-sm text-red-800';
                note.textContent = 'Search failed. Press Enter to reload.';
                search.dataset.retry = 'true';
            } finally {
                clearTimeout(limit);
                if (token === revision) work.removeAttribute('aria-busy');
            }
        },delay);
    }
    input.addEventListener('input', e => { if (!e.isComposing) refresh(250); });
    input.addEventListener('compositionend', () => refresh(250));
    search.addEventListener('submit', e => {
        if (!search.dataset.retry) {
            e.preventDefault();
            refresh(0);
        }
    });
}
