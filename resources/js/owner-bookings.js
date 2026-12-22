import { animate } from 'motion';

const inbox = document.getElementById('dr-inbox');
if (inbox) {
    const find = selector => inbox.querySelector(selector);
    const all = selector => [...inbox.querySelectorAll(selector)];
    const rows = all('[data-row]');
    const detail = find('#booking-detail');
    const query = find('#ib-query');
    const toggle = find('[data-find]');
    const dialog = find('dialog');
    const proceed = find('[data-proceed]');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const reveal = node => {
        if (!reduced.matches) animate(node, { opacity:[.75,1], y:[7,0] }, {duration:.2});
    };
    query.hidden = !query.elements.q.value;
    toggle.setAttribute('aria-expanded', String(!query.hidden));
    toggle.onclick = () => {
        query.hidden = !query.hidden;
        toggle.setAttribute('aria-expanded', String(!query.hidden));
        if (!query.hidden) query.elements.q.focus();
    };

    rows.forEach(row => row.addEventListener('click', e => {
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        e.preventDefault();
        rows.forEach(item => item.removeAttribute('aria-current'));
        row.setAttribute('aria-current','true');
        const selected = row.dataset.row;
        all('[data-panel]').forEach(item => item.hidden = item.dataset.panel !== selected);
        history.replaceState(null,'',row.href.split('#')[0]);
        if (matchMedia('(max-width:970px)').matches || detail.getBoundingClientRect().top < 0) {
            detail.scrollIntoView({behavior:reduced.matches?'instant':'smooth',block:'start'});
        }
        detail.focus({preventScroll:true});
        reveal(detail);
    }));

    let pending;
    let sending = false;
    function send() {
        if (!pending || pending.disabled || sending) return;
        sending = true;
        const form = pending.form;
        all('[data-action]').forEach(button => button.disabled = true);
        pending.textContent = 'Saving…';
        form.submit();
    }
    all('[data-action]').forEach(button => {
        button.disabled = false;
        button.form.onsubmit = event => {
            event.preventDefault();
            if (button.disabled || sending) return;
            pending = button;
            if (!dialog.showModal) {
                if (window.confirm(button.dataset.question)) send();
                return;
            }
            find('#ib-dialog-title').textContent = button.dataset.title;
            find('#ib-question').textContent = button.dataset.question;
            proceed.textContent = button.dataset.title;
            proceed.className = 'ib-button ' + (button.dataset.action === 'refuse' ? 'ib-danger' : 'ib-primary');
            dialog.showModal();
            reveal(dialog);
        };
    });
    find('[data-cancel]').onclick = () => dialog.close();
    proceed.onclick = () => { dialog.close(); send(); };

    function tick() {
        for (const span of all('[data-deadline]')) {
            const seconds = Number(span.dataset.deadline) - Date.now()/1000;
            const minutes = Math.ceil(seconds/60);
            const h = Math.floor(minutes/60), m = minutes%60;
            span.textContent = seconds <= 0 ? 'Expired · refresh' : (h ? h+'h ' : '') + (m ? m+'m ' : '') + 'left';
            if (seconds <= 0) {
                span.closest('[data-panel]')?.querySelectorAll('[data-action]').forEach(btn => btn.disabled = true);
                if (dialog.open && pending?.disabled) dialog.close();
            }
        }
    }
    tick();
    setInterval(tick,15000);
    window.addEventListener('pageshow', event => { if (event.persisted) location.reload(); });
    if (detail) reveal(detail);
}
