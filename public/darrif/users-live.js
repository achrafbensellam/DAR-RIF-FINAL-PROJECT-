(() => {
    const root = document.querySelector('#au-list[data-users]');
    if (!root || root.dataset.live) return;
    root.dataset.live = 'true';
    const form = root.querySelector('.au-tools');
    const search = form.elements.q;
    const note = root.querySelector('[data-live-note]');
    const one = selector => root.querySelector(selector);
    const all = selector => root.querySelectorAll(selector);
    const reveal = node => node.dispatchEvent(new CustomEvent('darrif:users-reveal',{bubbles:true}));
    let timer, controller, revision = 0;

    function prepare() {
        all('[data-hide-person],[data-confirm]').forEach(button => button.hidden = false);
        all('.da-face img').forEach(img => {
            const hide = () => img.hidden = true;
            img.addEventListener('error', hide, {once:true});
            if (img.complete && !img.naturalWidth) hide();
        });
    }
    prepare();

    function urlForFilters() {
        const url = new URL(form.action, location.href);
        url.hash = '';
        url.search = '';
        for (const [name, value] of new FormData(form)) {
            if (value.trim()) url.searchParams.set(name, value.trim());
        }
        return url;
    }

    function refresh(delay = 0, target = urlForFilters()) {
        clearTimeout(timer);
        controller?.abort();
        const current = ++revision;
        target.hash = '';
        root.setAttribute('aria-busy', 'true');
        note.className = 'sr-only';
        note.textContent = 'Searching…';
        for (const el of all('[data-results],.au-details')) el.inert = true;
        timer = setTimeout(async () => {
            controller = new AbortController();
            const timeout = setTimeout(() => controller.abort(), 12000);
            try {
                const response = await fetch(target, {
                    signal: controller.signal, credentials:'same-origin', cache:'no-store',
                    headers:{Accept:'text/html'}
                });
                if (current !== revision) return;
                if (response.redirected || [401,403,419].includes(response.status)) {
                    location.assign(target);
                    return;
                }
                if (!response.ok) throw new Error('Search failed');
                const text = await response.text();
                if (current !== revision) return;
                const doc = new DOMParser().parseFromString(text,'text/html');
                const results = doc.querySelector('#au-list [data-results]');
                const details = doc.querySelector('#au-list .au-details');
                if (!results) throw new Error('Unexpected response');
                one('[data-results]').replaceWith(results);
                one('.au-details')?.remove();
                if (details) root.append(details);
                prepare();
                history.replaceState(history.state,'',target);
                note.textContent = results.dataset.count + ' matching users';
                reveal(results);
            } catch (error) {
                if (current !== revision) return;
                note.className = 'mt-3 text-sm text-red-800';
                note.textContent = 'Could not refresh. Press Enter to reload the list.';
                form.dataset.retry = 'true';
                return;
            } finally {
                clearTimeout(timeout);
                if (current === revision) root.removeAttribute('aria-busy');
            }
            delete form.dataset.retry;
        }, delay);
    }

    search.addEventListener('input', e => { if (!e.isComposing) refresh(250); });
    search.addEventListener('compositionend', () => refresh(250));
    form.addEventListener('change', e => { if (e.target.matches('select')) refresh(); });
    form.addEventListener('submit', e => {
        if (form.dataset.retry) return;
        e.preventDefault();
        refresh();
    });

    root.addEventListener('click', e => {
        if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
        const hit = e.target.closest('a,button');
        if (!hit) return;
        if (hit.matches('[data-clear]')) {
            e.preventDefault();
            for (const field of [search,form.elements.role,form.elements.status]) field.value = '';
            search.focus();
            refresh();
        } else if (hit.matches('.au-pages a')) {
            e.preventDefault();
            refresh(0,new URL(hit.href));
            root.scrollIntoView({block:'start'});
        } else if (hit.matches('[data-account]')) {
            e.preventDefault();
            const panel = document.getElementById(hit.getAttribute('aria-controls'));
            all('[data-account]').forEach(row=>row.setAttribute('aria-expanded',String(row===hit)));
            all('[data-profile]').forEach(item=>item.hidden=item!==panel);
            one('.au-details').hidden = false;
            history.replaceState(history.state,'',hit.href);
            panel.focus({preventScroll:true});
            if (matchMedia('(max-width:939px)').matches) one('.au-details').scrollIntoView({block:'start'});
            reveal(panel);
        } else if (hit.matches('[data-hide-person]')) {
            const active = one('[data-account][aria-expanded=true]');
            one('.au-details').hidden = true;
            active?.setAttribute('aria-expanded','false');
            active?.focus();
        } else if (hit.matches('[data-confirm]')) {
            const dialog = hit.closest('[data-profile]').querySelector('dialog');
            dialog.showModal();
            reveal(dialog);
        } else if (hit.matches('[data-cancel]')) {
            hit.closest('dialog').close();
        }
    });
})();
