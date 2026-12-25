const meta = document.querySelector('meta[name="presence"]');
if (meta) {
    let lastPing = 0;
    let timer;
    async function touch() {
        if (document.hidden || Date.now() - lastPing < 20000) return;
        lastPing = Date.now();
        try {
            await fetch(meta.content, {method:'POST', headers:{
                'X-CSRF-TOKEN':meta.dataset.token, Accept:'application/json'
            }});
        } catch { /* Retry on the next interaction. */ }
    }
    function activity() {
        if (document.hidden) return;
        clearTimeout(timer);
        if (Date.now() - lastPing >= 20000) touch();
        else timer = setTimeout(touch, 20100 - (Date.now() - lastPing));
    }
    for (const event of ['pointerdown','keydown','wheel','touchmove']) {
        document.addEventListener(event, activity, {passive:true});
    }
    const first = touch();
    if (document.querySelector('#au-list')) {
        let loading = false;
        async function refresh() {
            if (document.hidden || loading) return;
            const rows = [...document.querySelectorAll('[data-presence]')];
            if (!rows.length) return;
            const url = new URL(rows[0].dataset.url);
            new Set(rows.map(row => row.dataset.presence)).forEach(id => url.searchParams.append('ids[]',id));
            loading = true;
            try {
                await first;
                const response = await fetch(url,{headers:{Accept:'application/json'},cache:'no-store'});
                if (!response.ok) throw new Error();
                const result = await response.json();
                for (const row of rows) {
                    const {online,last} = result[row.dataset.presence];
                    row.dataset.online = String(online);
                    row.querySelector('.presence-pill').textContent = online ? 'Online' : 'Offline';
                    const minutes = Math.floor((Date.now()/1000-last)/60);
                    const when = minutes < 1 ? 'Just now' : minutes < 60 ? minutes+' min ago'
                        : minutes < 1440 ? Math.floor(minutes/60)+' h ago' : new Date(last*1000).toLocaleDateString();
                    row.querySelector('[data-last]').textContent = last ? when : 'No recent activity';
                    row.title = last ? 'Last active: '+new Date(last*1000).toLocaleString() : '';
                }
            } catch {
                for (const row of rows) {
                    row.dataset.online = 'false';
                    row.querySelector('.presence-pill').textContent = 'Unavailable';
                    row.querySelector('[data-last]').textContent = '';
                }
            } finally { loading = false; }
        }
        refresh();
        setInterval(refresh,15000);
        document.addEventListener('visibilitychange',refresh);
        new MutationObserver(changes => {
            if (changes.some(change => [...change.addedNodes].some(node => node.querySelector?.('[data-presence]')))) refresh();
        }).observe(document.querySelector('#da-content'),{childList:true,subtree:true});
    }
}
