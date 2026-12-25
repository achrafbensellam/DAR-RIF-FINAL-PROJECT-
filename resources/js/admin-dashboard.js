import { animate, stagger } from 'motion';

const admin = document.querySelector('[data-darrif-admin]');
if (admin) {
    const get = selector => admin.querySelector(selector);
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const compact = matchMedia('(max-width:1199px)');
    const menu = get('[data-menu]');
    const drawer = get('#da-drawer');
    const side = get('.da-side');
    const dock = get('#da-dock');
    const adapt = () => {
        if (!compact.matches && drawer.open) drawer.close();
        (compact.matches ? drawer : dock).append(side);
    };
    compact.addEventListener('change', adapt);
    adapt();
    menu.addEventListener('click', () => {
        drawer.showModal();
        menu.setAttribute('aria-expanded', 'true');
        get('[data-close-menu]').focus();
        if (!reduced.matches) animate(side, {x:[-40,0],opacity:[0.6,1]}, {duration:0.2});
    });
    drawer.addEventListener('close', () => menu.setAttribute('aria-expanded','false'));
    drawer.addEventListener('click', e => {
        if (e.target === drawer || e.target.closest('[data-close-menu], a')) drawer.close();
    });
    const popups = admin.querySelectorAll('.da-popup');
    document.addEventListener('click', e => popups.forEach(el => {
        if (!el.contains(e.target)) el.open = false;
    }));
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') popups.forEach(el => {
            if (el.open) {
                el.open = false;
                el.querySelector('summary').focus();
            }
        });
    });
    admin.querySelectorAll('.da-face img, img[data-fallback]').forEach(img => {
        const fallback = () => {
            if (img.dataset.fallback && img.src !== img.dataset.fallback) img.src = img.dataset.fallback;
            else img.hidden = true;
        };
        img.addEventListener('error', fallback);
        if (img.complete && !img.naturalWidth) fallback();
    });

    const tabs = admin.querySelectorAll('[data-tab]');
    tabs.forEach(tab => tab.addEventListener('click', e => {
        if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
        e.preventDefault();
        tabs.forEach(link => link.removeAttribute('aria-current'));
        tab.setAttribute('aria-current','true');
        get('[data-more]').href = tab.dataset.list;
        admin.querySelectorAll('[data-panel]').forEach(panel => {
            panel.hidden = panel.dataset.panel !== tab.dataset.tab;
            if (!panel.hidden && !reduced.matches) animate(panel,{opacity:[0.5,1],y:[5,0]},{duration:0.18});
        });
        history.replaceState(history.state,'',tab.href);
    }));
    const stats = admin.querySelectorAll('.da-stat');
    if (!reduced.matches && stats.length) {
        animate(stats, {opacity:[0.8,1],y:[9,0]}, {duration:0.22,delay:stagger(0.04)});
    }
    if (get('#da-graph')) renderGraph(get, reduced);
    window.addEventListener('pageshow', event => { if (event.persisted) location.reload(); });
}

async function renderGraph(get, reduced) {
    const period = get('#da-period');
    const list = get('#da-data');
    const canvas = get('#da-graph');
    const rows = Array.from(list.children);
    let chart;
    function draw() {
        const items = rows.slice(-Number(period.value));
        rows.forEach(row => row.hidden = !items.includes(row));
        if (!chart) return;
        chart.data.labels = items.map(row => row.dataset.label);
        chart.data.datasets[0].data = items.map(row => Number(row.querySelector('dd').textContent));
        chart.update();
    }
    period.addEventListener('change', draw);
    draw();
    try {
        const {default: Chart} = await import('chart.js/auto');
        canvas.parentElement.hidden = false;
        list.classList.add('sr-only');
        chart = new Chart(canvas, {
            type: 'line',
            data: {labels:[],datasets:[{
                label:'Bookings',data:[],fill:true,borderColor:'#008a80',borderWidth:3,
                pointBackgroundColor:'#fff',pointBorderWidth:2,pointRadius:4,pointHitRadius:12,
                cubicInterpolationMode:'monotone',
                backgroundColor: ({chart}) => {
                    const color = chart.ctx.createLinearGradient(0,0,0,chart.height || 200);
                    color.addColorStop(0,'rgba(12,185,157,.43)');
                    color.addColorStop(1,'rgba(12,185,157,.02)');
                    return color;
                }
            }]},
            options: {
                responsive:true, maintainAspectRatio:false,
                animation:reduced.matches ? false : {duration:440},
                interaction:{mode:'index',intersect:false},
                plugins:{legend:{display:false},tooltip:{callbacks:{
                    title: points => rows.slice(-Number(period.value))[points[0].dataIndex].querySelector('dt').textContent
                }}},
                scales:{
                    y:{beginAtZero:true,suggestedMax:1,ticks:{precision:0,maxTicksLimit:6},grid:{color:'#e6edf3'}},
                    x:{grid:{display:false},ticks:{maxRotation:0,autoSkip:true}}
                }
            }
        });
        draw();
    } catch (error) {
        canvas.parentElement.hidden = true;
        list.classList.remove('sr-only');
        console.error('Booking chart unavailable', error);
    }
}
