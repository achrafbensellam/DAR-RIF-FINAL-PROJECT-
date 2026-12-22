import { animate } from 'motion';

const page = document.querySelector('#dr-availability');
if (page?.querySelector('[data-calendar]')) setup(page);

function setup(root) {
    const find = selector => root.querySelector(selector);
    const calendar = find('[data-calendar]');
    const ranges = JSON.parse(calendar.dataset.ranges);
    const today = calendar.dataset.today;
    const firstMonth = today.slice(0,7);
    let month = calendar.dataset.month;
    let choosingLast = false;
    const grid = find('[data-days]');
    const form = find('.av-form');
    const start = form.elements.start_date;
    const end = form.elements.end_date;
    const submit = form.querySelector('[type=submit]');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const reveal = element => {
        if (!reduced.matches) animate(element, {opacity:[.65,1],y:[6,0]}, {duration:.2});
    };
    const switcher = find('.av-switch');
    switcher.querySelector('[data-switch]').hidden = true;
    switcher.elements.house.onchange = () => switcher.requestSubmit();

    // UTC arithmetic keeps each calendar day exactly one day apart across clock changes.
    const day = 86400000;
    const asDate = iso => new Date(iso+'T00:00:00Z');
    const iso = date => date.toISOString().slice(0,10);
    const tomorrow = value => iso(new Date(asDate(value).getTime()+day));
    const format = (value,options) => asDate(value).toLocaleDateString('en-GB',{...options,timeZone:'UTC'});
    const full = value => format(value,{day:'numeric',month:'long',year:'numeric'});
    const active = ([a,b,state,expires]) => state !== 'pending' || Date.now() < expires*1000;
    const conflict = (a,b) => ranges.find(r=>active(r) && r[0] < b && r[1] > a);
    const labels = {confirmed:'Booked',pending:'Pending',blocked:'Blocked',available:'Available',past:'Past',selected:'Selected'};
    function move(step) {
        const date = asDate(month+'-01');
        date.setUTCMonth(date.getUTCMonth()+step);
        month = iso(date).slice(0,7);
        render(true);
    }
    find('[data-prev]').onclick = () => move(-1);
    find('[data-next]').onclick = () => move(1);
    find('[data-today-button]').onclick = () => {month = firstMonth;render(true);};

    function render(transition=false) {
        const first = asDate(month+'-01');
        const last = asDate(month+'-01');
        last.setUTCMonth(last.getUTCMonth()+1,0);
        find('[data-heading]').textContent = format(month+'-01',{month:'long',year:'numeric'});
        switcher.elements.month.value = month;
        find('[data-prev]').disabled = month <= firstMonth;
        find('[data-next]').disabled = month >= '9999-12';
        const a = start.value, b = end.value;
        const validStart = a && a>=today && a<='9999-12-30' && a.length===10;
        end.min = validStart ? tomorrow(a) : today;
        let error = '';
        if (a && !validStart) error = 'Choose today or a future night.';
        else if (a && b && (b<=a || b.length!==10)) error = 'The reopening date must follow the first night.';
        else if (a && b) {
            const busy = conflict(a,b);
            if (busy) error = labels[busy[2]]+' nights overlap this selection. Choose another range.';
        }
        const ready = Boolean(validStart && b && !error);
        const n = ready ? (asDate(b)-asDate(a))/day : 0;
        const text = n + (n===1?' night':' nights');
        submit.disabled = !ready;
        find('[data-submit]').textContent = ready ? 'Block '+text : 'Block dates';
        find('[data-summary]').textContent = error || (ready ? text+' selected' : 'Select your dates');
        find('.av-summary').toggleAttribute('data-invalid', Boolean(error));
        find('[data-instructions]').textContent = choosingLast
            ? 'One night selected. Pick the last night to extend, or block just this night.'
            : 'Pick the first night, then the last night to block.';
        const nodes = document.createDocumentFragment();
        for (let d=1;d<=last.getUTCDate();d++) {
            const value = month+'-'+String(d).padStart(2,'0');
            const busy = value<'9999-12-31' ? conflict(value,tomorrow(value)) : null;
            const selected = a && value>=a && value<b;
            const state = value<today ? 'past' : busy?.[2] || (selected?'selected':'available');
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'av-day';
            button.dataset.date = value;
            button.dataset.state = state;
            button.textContent = d;
            if (d===1) button.style.gridColumnStart = first.getUTCDay() || 7;
            if (value===today) button.setAttribute('aria-current','date');
            button.setAttribute('aria-label', full(value)+', '+labels[state]);
            button.title = labels[state];
            button.disabled = !!busy || value<today || value==='9999-12-31';
            if (!button.disabled) button.setAttribute('aria-pressed',String(state==='selected'));
            if (busy && value>=today) {
                const badge = document.createElement('small');
                badge.setAttribute('aria-hidden','true');
                badge.textContent = {confirmed:'✓',pending:'◷',blocked:'×'}[state];
                button.append(badge);
            }
            nodes.append(button);
        }
        grid.replaceChildren(nodes);
        if (transition) reveal(grid);
    }

    grid.addEventListener('click', event => {
        const button = event.target.closest('button[data-date]');
        if (!button || button.disabled) return;
        const value = button.dataset.date;
        if (!choosingLast || value<start.value) {
            start.value = value;
            choosingLast = true;
        } else choosingLast = false;
        end.value = tomorrow(value);
        render();
        const chosen = grid.querySelector('[data-date="'+value+'"]');
        chosen.focus({preventScroll:true});
        if (!reduced.matches) animate(chosen,{scale:[.94,1]},{duration:.16});
    });
    for (const field of [start,end]) {
        field.addEventListener('change', () => {
            choosingLast = false;
            if (field===start && start.value && start.value.length===10 && start.value<='9999-12-30' && end.value<=start.value) {
                end.value = tomorrow(start.value);
            }
            if (field.value.length===10 && field.value>=today) month = field.value.slice(0,7);
            render();
        });
    }
    form.addEventListener('submit',event => {
        render();
        if (submit.disabled) event.preventDefault();
        else submit.disabled = true;
    });
    const modal = find('dialog');
    let current;
    root.querySelectorAll('form[data-release]').forEach(item => {
        item.addEventListener('submit',event => {
            if (!modal.showModal) {
                if (!window.confirm('Unblock '+item.dataset.release+'?')) event.preventDefault();
                return;
            }
            event.preventDefault();
            current = item;
            find('[data-period]').textContent = item.dataset.release;
            modal.showModal();
            reveal(modal);
        });
    });
    find('[data-keep]').onclick = () => modal.close();
    find('[data-confirm]').onclick = () => {
        if (!current) return;
        modal.close();
        current.querySelector('button').disabled = true;
        current.submit();
        current = null;
    };
    window.addEventListener('pageshow',event=>{if(event.persisted) location.reload();});
    if (start.value.length===10 && start.value>=today) month = start.value.slice(0,7);
    render();
    // Expired pending holds disappear locally; the server always rechecks on save.
    let count = ranges.filter(active).length;
    setInterval(() => {
        const fresh = ranges.filter(active).length;
        if (fresh!==count) {count=fresh;render();}
    },15000);
}
