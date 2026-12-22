import { animate, stagger } from 'motion';

const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)');
const favorites = () => document.getElementById('dr-favorites');
const buttons = () => document.querySelectorAll('form[data-save-home]');

function setupList() {
    const list = favorites();
    if (!list) return;
    const select = list.querySelector('[data-fv-sort]');
    if (select) {
        list.querySelector('[data-fv-apply]').hidden = true;
        select.onchange = () => select.form.requestSubmit();
    }
    list.querySelectorAll('[data-fv-fallback]').forEach(img => {
        const fallback = () => {
            if (img.src !== img.dataset.fvFallback) img.src = img.dataset.fvFallback;
        };
        img.addEventListener('error',fallback,{once:true});
        if (img.complete && !img.naturalWidth) fallback();
    });
    const cards = list.querySelectorAll('[data-fv-card]');
    if (cards.length && !reduceMotion.matches) {
        animate(cards,{opacity:[0.8,1],y:[8,0]},{duration:0.23,delay:stagger(.03)});
    }
}

if (favorites() || buttons().length) {
    setupList();
    const toast = document.createElement('div');
    toast.style.cssText = 'position:fixed;z-index:90;left:50%;bottom:calc(18px + env(safe-area-inset-bottom));transform:translateX(-50%);width:max-content;max-width:94vw;background:#072237;color:white;padding:7px 15px;box-shadow:0 8px 30px #07223730;border-radius:16px;font-size:14px;font-weight:700;align-items:center;gap:14px;display:none';
    const message = document.createElement('span');
    message.setAttribute('role','status');
    const undo = document.createElement('button');
    const close = document.createElement('button');
    undo.type = close.type = 'button';
    undo.textContent = 'Undo';
    undo.style.cssText = 'color:#65dfff;text-decoration:underline;min-height:44px;min-width:44px';
    close.textContent = '×';
    close.setAttribute('aria-label','Dismiss');
    close.style.cssText = 'font-size:22px;min-width:32px;min-height:44px';
    toast.append(message,undo,close);
    document.body.append(toast);
    let timer;
    const hide = () => { toast.style.display = 'none'; clearTimeout(timer); };
    close.onclick = hide;
    function notice(text, callback) {
        clearTimeout(timer);
        toast.style.display = 'flex';
        message.textContent = text;
        undo.style.display = callback ? 'block' : 'none';
        undo.onclick = callback || null;
        if (!callback) timer = setTimeout(hide,5000);
        if (!reduceMotion.matches) animate(toast,{opacity:[.55,1]},{duration:.18});
    }
    function paint(id, saved) {
        for (const form of buttons()) {
            if (form.dataset.saveHome !== id) continue;
            const button = form.querySelector('button');
            button.setAttribute('aria-pressed',String(saved));
            button.title = saved ? 'Remove from favorites' : 'Save to favorites';
            form.elements.saved.value = saved ? '0':'1';
            const icon = button.querySelector('svg');
            icon.setAttribute('fill',saved ? '#ff435b':'none');
            icon.setAttribute('stroke',saved ? '#ed364f':'#072237');
            if (!reduceMotion.matches) animate(icon,{scale:[1,1.2,1]},{duration:.26});
        }
    }
    async function request(url, options) {
        const controller = new AbortController();
        const timer = setTimeout(() => controller.abort(),12000);
        try {
            const response = await fetch(url,{...options,signal:controller.signal,credentials:'same-origin',cache:'no-store'});
            if (!response.ok) throw new Error(String(response.status));
            return response;
        } finally {
            clearTimeout(timer);
        }
    }
    async function refreshList() {
        const response = await request(location.href,{headers:{Accept:'text/html'}});
        const page = new DOMParser().parseFromString(await response.text(),'text/html');
        const list = page.getElementById('dr-favorites');
        if (!list) throw new Error('refresh');
        favorites().replaceWith(list);
        if (response.redirected) history.replaceState(null,'',response.url);
        setupList();
        list.querySelector('#fv-heading')?.focus({preventScroll:true});
    }
    let busy = false;
    async function save(form,saved,undoing=false) {
        if (busy) return;
        busy = true;
        const id = form.dataset.saveHome;
        const body = new FormData(form);
        body.set('saved', saved ? '1':'0');
        const button = form.querySelector('button');
        button.disabled = true;
        undo.disabled = true;
        let committed = false;
        try {
            const response = await request(form.action,{method:'POST',body,headers:{Accept:'application/json'}});
            const data = await response.json();
            if (String(data.id)!==id || data.saved!==saved) throw new Error('response');
            committed = true;
            paint(id,saved);
            if (favorites()) await refreshList();
            notice(undoing ? 'Change undone' : (saved ? 'Home saved to favorites' : 'Home removed from favorites'),
                undoing ? null : () => save(form,!saved,true));
        } catch (e) {
            if (committed) {
                location.reload();
                return;
            }
            const errors = {'419':'Session expired. Reload this page.', '401':'Log in again to save homes.',
                '403':'This account cannot change favorites.', '404':'This home is no longer available.'};
            notice(errors[e.message] || 'Could not verify the change. Refresh to check your favorites.');
        } finally {
            button.disabled = false;
            undo.disabled = false;
            busy = false;
        }
    }
    document.addEventListener('submit',event => {
        const form = event.target;
        if (!form.matches('form[data-save-home]')) return;
        event.preventDefault();
        save(form,form.elements.saved.value==='1');
    });
    window.addEventListener('pageshow', event => {
        if (event.persisted) location.reload();
    });
}
