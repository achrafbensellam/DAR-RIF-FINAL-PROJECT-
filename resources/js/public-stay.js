import { animate } from 'motion';

const root = document.querySelector('#dr-stay');
if (root) {
    const el = selector => root.querySelector(selector);
    const reveal = node => {
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
            animate(node, { opacity: [0.6,1], y: [7,0] }, { duration: .24 });
        }
    };
    const share = el('[data-share]');
    share.hidden = false;
    share.onclick = async () => {
        const url = location.origin + location.pathname.replace(/\/resume$/, '');
        try {
            if (navigator.share) return await navigator.share({title:document.title,url});
            await navigator.clipboard.writeText(url);
            share.querySelector('span').textContent = 'Copied!';
            setTimeout(() => share.querySelector('span').textContent = 'Share',2000);
        } catch (error) {
            if (error.name !== 'AbortError') window.prompt('Copy this link', url);
        }
    };

    const form = el('[data-reserve]');
    const start = form.elements.start_date;
    const end = form.elements.end_date;
    const guests = form.elements.guests;
    const price = el('[data-price]');
    const status = el('[data-feedback]');
    const submit = form.querySelector('button[type=submit]');
    const total = form.elements.quoted_total;
    const resume = el('[data-resume]');
    let sequence = 0;
    let active;
    const params = () => new URLSearchParams({start_date:start.value,end_date:end.value,guests:guests.value});
    let checked = '';
    function row(label, value, style = '') {
        const line = document.createElement('div');
        line.className = 'dr-line ' + style;
        const key = document.createElement('span');
        const amount = document.createElement('span');
        key.textContent = label;
        amount.textContent = Number(value).toLocaleString('en-US',{maximumFractionDigits:2}) + ' MAD';
        line.append(key, amount);
        price.append(line);
    }
    async function update() {
        const id = ++sequence;
        active?.abort();
        checked = total.value = '';
        if (submit) submit.disabled = true;
        price.hidden = true;
        status.style.color = '#475569';
        status.textContent = 'Choose dates to check availability.';
        if (resume) resume.search = params().toString();
        if (start.valueAsDate) {
            const minimum = new Date(start.valueAsNumber + Number(form.dataset.min)*86400000);
            if (!isNaN(minimum)) end.min = minimum.toISOString().slice(0,10);
        } else end.min = start.min;
        if (!start.value || !end.value) return;
        if (!start.validity.valid || !end.validity.valid) {
            status.style.color = '#b42318';
            status.textContent = !start.validity.valid ? 'Choose check-in from tomorrow.' : 'Earliest check-out for this stay is ' + end.min + '.';
            return;
        }
        active = new AbortController();
        const controller = active;
        const timer = setTimeout(() => controller.abort(),12000);
        status.textContent = 'Checking dates…';
        const query = params().toString();
        try {
            const response = await fetch(form.dataset.quote + '?' + query,{
                headers: {Accept:'application/json'}, signal:controller.signal, cache:'no-store'
            });
            const data = await response.json();
            if (id !== sequence) return;
            if (!response.ok) {
                status.style.color = '#b42318';
                status.textContent = Object.values(data.errors || {}).flat()[0] || 'Cannot check dates right now. Please try again.';
                return;
            }
            const a = data.amounts;
            price.replaceChildren();
            data.lines.forEach(([label, amount]) => row(label, amount));
            row('Total',a.total,'border-t border-slate-200 pt-4 font-extrabold');
            row('Deposit (30% of total)',a.deposit,'text-[#087D9B]');
            status.textContent = 'Available · ' + a.nights + (a.nights===1?' night':' nights');
            status.style.color = '#087050';
            price.hidden = false;
            checked = query;
            total.value = a.total;
            if (submit) submit.disabled = false;
            reveal(price);
        } catch {
            if (id !== sequence) return;
            status.textContent = 'Could not check dates. ';
            const retry = document.createElement('button');
            retry.type = 'button';
            retry.textContent = 'Try again';
            retry.className = 'underline';
            retry.onclick = update;
            status.append(retry);
        } finally {
            clearTimeout(timer);
        }
    }
    [start,end,guests].forEach(input => input.addEventListener('input', () => {
        if (submit?.hasAttribute('data-sent')) {
            submit.removeAttribute('data-sent');
            submit.textContent = 'Request to book →';
            form.querySelector('[data-booking-note]').textContent = 'You won’t be charged yet.';
        }
        update();
    }));
    form.addEventListener('submit', event => {
        if (!submit || submit.disabled || checked !== params().toString()) {
            event.preventDefault();
            return;
        }
        submit.disabled = true;
        submit.textContent = 'Sending request…';
    });
    window.addEventListener('pageshow', e => {
        if (e.persisted && !submit?.hasAttribute('data-sent')) {
            if (submit) submit.textContent = 'Request to book →';
            update();
        }
    });
    if (submit?.hasAttribute('data-sent')) {
        status.textContent = '';
        submit.scrollIntoView({block: 'center'});
    } else {
        update();
    }
    reveal(el('.dr-book'));
    const modal = root.querySelector('dialog');
    if (modal?.showModal) {
    const urls = [...root.querySelectorAll('[data-full]')].map(el => el.dataset.full);
    let current = 0;
    function display(index) {
        current = (index + urls.length) % urls.length;
        const text = 'Photo ' + (current + 1) + ' of ' + urls.length;
        modal.querySelector('img').src = urls[current];
        modal.querySelector('img').alt = text;
        modal.querySelector('strong').textContent = text;
    }
    root.querySelectorAll('.dr-grid a').forEach((link,i) => link.addEventListener('click', e => {
        if (e.ctrlKey || e.metaKey || e.shiftKey) return;
        e.preventDefault();
        display(i);
        modal.showModal(); reveal(modal);
    }));
    if (urls.length === 1) modal.querySelector('[data-prev]').parentElement.style.display = 'none';
    modal.querySelector('[data-prev]').onclick = () => display(current - 1);
    modal.querySelector('[data-next]').onclick = () => display(current + 1);
    modal.addEventListener('keydown', e => {
        if (e.key === 'ArrowLeft') display(current - 1);
        if (e.key === 'ArrowRight') display(current + 1);
    });
    }
}
