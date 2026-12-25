<style>
#da{--ink:#0a213a;--sea:#006f71;--sky:#25cdf7;--line:#dce5ec;--rail:248px;--gap:clamp(16px,1.6vw,26px);background:linear-gradient(140deg,#e4f2fb,#f6fafc 80%) fixed;color:var(--ink);margin:0;overflow-wrap:anywhere}
#da *{box-sizing:border-box}
#da [hidden]{display:none!important}
#da svg:not([width]){width:22px;height:22px;flex:none}
#da :is(a,button,summary,select){cursor:pointer}
#da :focus-visible{outline:3px solid var(--sea);outline-offset:3px;box-shadow:0 0 0 3px white}
#da .da-side{display:flex;flex-direction:column;gap:28px;padding:24px 14px;background:linear-gradient(175deg,#071e40,#0a2d49);color:white;height:100vh;height:100dvh;overflow:auto}
#da-dock{position:fixed;inset:0 auto 0 0;width:var(--rail);z-index:10}
#da .da-brand{display:flex;align-items:center;gap:10px;font-weight:800;letter-spacing:-.05em;font-size:30px;margin-left:8px}
#da .da-side nav,#da .da-bottom{display:grid;gap:6px}
#da .da-bottom{margin-top:auto;padding-top:14px;border-top:1px solid #ffffff30}
#da .da-side :is(nav a,.da-bottom a,.da-bottom button){display:flex;align-items:center;gap:12px;width:100%;border-radius:12px;padding:12px;min-height:48px;font-weight:650;font-size:15px}
#da .da-side :is(nav a,.da-bottom a,.da-bottom button):hover{background:#ffffff14}
#da .da-side nav a[aria-current]{background:#008477;color:white;font-weight:800}
#da .da-count{background:#a9f0ff;color:var(--ink);border-radius:100px;padding:2px 8px;font-size:13px;font-weight:800}
#da .da-shell{margin-left:var(--rail)}
#da .da-top,#da .da-title,#da .da-person,#da .da-cell,#da .da-stat,#da .da-popup summary{display:flex;align-items:center;gap:12px}
#da .da-top{height:74px;padding:0 var(--gap);border-bottom:1px solid var(--line);background:white;font-weight:650;position:sticky;top:0;z-index:5}
#da .da-square{display:grid;place-items:center;width:44px;height:44px;border-radius:50%;flex:none}
#da .da-square:hover{background:#087d9b14}
#da .da-mobile{display:none}
#da .da-popup{position:relative;flex:none}
#da .da-popup summary{list-style:none;min-height:44px;justify-content:center;gap:9px}
#da summary::-webkit-details-marker{display:none}
#da .da-popup>div{position:absolute;top:calc(100% + 10px);right:0;background:white;border-radius:16px;border:1px solid var(--line);padding:10px;box-shadow:0 10px 30px #0722371a;width:min(245px,90vw);font-size:14px}
#da .da-popup :is(strong,a,button){display:flex;align-items:center;justify-content:space-between;padding:12px;width:100%;border-radius:10px}
#da .da-popup :is(a,button):hover{background:#ecfeff}
#da .da-dot{position:absolute;width:10px;height:10px;border:1px solid white;background:#ef4444;border-radius:50%;top:7px;right:9px}
#da .da-face{display:grid;place-items:center;flex:none;position:relative;border-radius:50%;background:#dff8fd;color:var(--sea);width:42px;height:42px;font-weight:800;overflow:hidden}
#da .da-face img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
#da-content{max-width:1550px;margin:0 auto;padding:var(--gap) var(--gap) 54px;display:grid;grid-template-columns:minmax(0,1fr);gap:var(--gap)}
#da h1,#da h2{letter-spacing:-.04em;font-weight:800;line-height:1.2}
#da h1{font-size:clamp(26px,3vw,44px)}
#da h2{font-size:clamp(20px,1.6vw,26px)}
#da .da-banner{padding:clamp(26px,2.7vw,42px);background-color:var(--ink)}
#da .da-box{min-width:0;background:white;border:1px solid var(--line);box-shadow:0 4px 16px #082e4c0a;border-radius:16px;padding:clamp(16px,1.5vw,24px)}
#da .da-stats,#da .da-middle{display:grid;gap:var(--gap);grid-template-columns:repeat(4,minmax(0,1fr))}
#da .da-stat{font-size:14px;font-weight:600;line-height:1.35;transition:border-color .2s}
#da .da-stat:hover{border-color:var(--sea)}
#da .da-stat b{font-size:clamp(25px,2.3vw,36px);display:block;font-weight:800;letter-spacing:-.04em}
#da .da-stat-icon{display:grid;place-items:center;flex:none;width:clamp(44px,4vw,62px);aspect-ratio:1;border-radius:14px;background:#d6f8ef;color:#007767}
#da .da-stat-icon svg{width:28px;height:28px}
#da .da-middle{grid-template-columns:repeat(2,minmax(0,1fr))}
#da .da-title{justify-content:space-between;flex-wrap:wrap;gap:6px;min-height:42px}
#da .da-link{color:var(--sea);font-size:14px;font-weight:800;padding:10px 0}
#da .da-link:hover,#da .da-link[aria-current]{text-decoration:underline}
#da .da-tabs{display:flex;gap:24px;border-bottom:1px solid var(--line);margin:6px 0}
#da .da-tabs a{display:flex;align-items:center;gap:8px;border-bottom:3px solid transparent;min-height:44px;font-size:15px;font-weight:700}
#da .da-tabs a:not([aria-current]) span{background:#edf2f7}
#da .da-tabs a[aria-current]{border-color:var(--sea);color:var(--sea)}
#da .da-person{padding:14px 0;scroll-margin-top:100px}
#da .da-person+.da-person{border-top:1px solid var(--line)}
#da .da-person:target{background:#ecfeff}
#da .da-record{flex-wrap:wrap}
#da .da-button{background:#00766e;color:white;padding:11px 16px;border-radius:11px;display:inline-flex;justify-content:center;align-items:center;font-weight:800;font-size:14px;min-height:44px}
#da .da-button:hover{background:#005f59}
#da .da-empty{padding:30px 0;color:#526376}
#da .da-activity{display:flex;flex-direction:column;gap:10px}
#da .da-activity select{background-color:white;border:1px solid #cbd5e1;border-radius:10px;padding:8px 34px 8px 10px;min-height:42px;font-size:14px;font-weight:600;max-width:100%}
#da .da-chart{position:relative;min-height:215px;flex:1}
#da .da-data:not(.sr-only){display:grid;grid-template-columns:1fr 1fr;gap:8px}
#da .da-data div{display:flex;justify-content:space-between;gap:5px}
#da .da-data dd{font-weight:700}
#da .da-table{margin-top:12px}
#da table{width:100%;text-align:left;table-layout:fixed;font-size:14px;border-collapse:collapse}
#da th,#da td{padding:14px 10px}
#da tr+tr{border-top:1px solid var(--line)}
#da th{background:#f1f5f9;color:#475569}
#da th:first-child{width:24%;border-radius:12px 0 0 12px}
#da th:nth-child(2){width:21%}
#da th:nth-child(3){width:17%}
#da th:last-child{border-radius:0 12px 12px 0}
#da .da-thumb{width:70px;height:46px;object-fit:cover;border-radius:9px;flex:none}
#da .da-cell .da-face{width:34px;height:34px}
#da .da-status{display:inline-block;border-radius:9px;padding:5px 10px;background:#edf2f7;font-size:13px;font-weight:750}
#da [data-state=confirmed]{background:#dcfce7;color:#166534}
#da [data-state=pending]{background:#fef3c7;color:#92400e}
#da [data-state=completed]{background:#cffafe;color:#155e75}
#da [data-state=refused]{background:#ffe4e6;color:#9f1239}
#da-drawer{position:fixed;inset:0 auto 0 0;margin:0;padding:0;border:0;width:min(300px,92vw);max-width:100vw;max-height:100dvh;height:100dvh;background:var(--ink)}
#da-drawer::backdrop{background:#041e32aa}
body:has(#da-drawer[open]){overflow:hidden}
@media(max-width:1199px){
 #da-dock{display:none}
 #da .da-mobile{display:grid}
 #da .da-shell{margin-left:0}
}
@media(max-width:900px){
 #da .da-stats{grid-template-columns:repeat(2,minmax(0,1fr))}
 #da .da-middle{grid-template-columns:minmax(0,1fr)}
 #da .da-chart{min-height:248px}
 #da .da-table table,#da tbody,#da tr{display:block}
 #da thead{position:absolute;clip-path:inset(50%);width:1px;height:1px;overflow:hidden}
 #da tr{padding:10px 0}
 #da td{display:flex;align-items:center;justify-content:space-between;gap:14px;text-align:right;padding:7px 0}
 #da td[data-label]::before{content:attr(data-label);color:#526376;font-weight:600;font-size:13px;flex:none}
 #da .da-cell{flex-direction:row-reverse;gap:8px}
 #da .da-thumb{width:48px;height:36px}
}
@media(max-width:600px){
 #da{--gap:14px}
 #da .da-top{gap:4px;height:64px;padding:0 10px;font-size:14px}
 #da .da-popup>div{position:fixed;top:62px;right:12px}
 #da .da-stats{gap:10px}
 #da .da-stat{align-items:start;flex-direction:column;gap:7px;font-size:13px;padding:13px}
 #da .da-stat-icon{width:40px}
 #da .da-stat-icon svg{width:22px;height:22px}
 #da .da-banner{padding:24px 16px}
 #da .da-person{gap:8px;font-size:14px}
 #da .da-face{width:35px;height:35px}
 #da .da-button{padding:10px;font-size:13px}
 #da .da-tabs{gap:16px}
 #da .da-person span.text-sm{font-size:12px}
 #da .da-record>div{flex-basis:62%}
 #da .da-chart{min-height:200px}
 #da .da-activity select{font-size:16px}
}
/* Shared dashboard navigation and content hierarchy */
#da .da-top{box-shadow:0 2px 12px #102d4708}
#da .da-heading{font-size:clamp(16px,1.8vw,26px);letter-spacing:-.035em;font-weight:800}
#da .da-back{display:flex;align-items:center;gap:8px;padding:5px;border-radius:99px;background:white;border:1px solid #d1dfea;font-size:14px;box-shadow:0 2px 6px #0722370a}
#da .da-back span{display:grid;place-items:center;width:32px;height:32px;background:#d9f6f6;border-radius:50%;font-size:20px;color:var(--sea)}
#da .da-back b{margin-right:10px}
#da .da-back:hover{border-color:var(--sea)}
#da .da-side nav a{font-size:14px;gap:9px}
#da .da-side .da-count{background:#cf354b;color:white;padding:1px 7px}
#da .da-popup b:not(summary b){background:#dcf7f1;color:#00685f;border-radius:12px;padding:2px 8px}
#da .da-popup>div{width:min(285px,90vw)}
#da .da-popup>div a{gap:10px}
#da .da-banner{box-shadow:0 5px 16px #082e4c10}
#da .da-banner img{object-position:50% 55%}
#da .da-stat[aria-current]{outline:1px solid var(--sea)}
#da .da-stat:hover{box-shadow:0 5px 20px #00776d18}
#da .da-stat:not([data-status]):nth-child(2) .da-stat-icon{background:#e4f2ff;color:#1465be}
#da .da-stat:not([data-status]):nth-child(3) .da-stat-icon{background:#f1e7ff;color:#7938bb}
#da .da-stat:not([data-status]):nth-child(4) .da-stat-icon{background:#fff2d6;color:#b56800}
#da .da-stat b{font-variant-numeric:tabular-nums}
#da .da-tabs{border:0;gap:8px;margin:8px 0}
#da .da-tabs a{border:1px solid var(--line);border-radius:10px;justify-content:center;flex:1;padding:6px}
#da .da-tabs a[aria-current]{background:#e3faf4;border-color:#00857b}
#da .da-tabs .da-count{background:#b3f0dd;color:#085c50}
#da .da-middle .da-button{background:#def6f1;color:#006358}
#da .da-middle .da-button:hover{background:#bcebdd}
#da .da-person{padding-block:11px}
#da .da-status{border-radius:99px}
#da .da-status::before{content:"";display:inline-block;width:7px;height:7px;border-radius:50%;background:currentColor;margin-right:6px;vertical-align:middle}
#da [data-state=completed]{color:#2057a1;background:#e1efff}
#da :is([data-state=cancelled],[data-state=refused]){background:#ffe8ec;color:#a01d3b}
#da .da-table tbody tr:hover{background:#f4fcfb}
#da .da-table th:nth-child(4){width:9%}
#da .da-table th:last-child{width:16%}
#da .da-table td[data-label=Total]{font-weight:700}
#da .da-table .da-cell b{min-width:0}
#da .da-table .da-thumb{width:56px;height:40px}
#da .da-table .da-cell{gap:8px}
#da .da-table th{background:#edf4fa;color:#304760}
#da #da-content :is(input[type=search],select,textarea){border-color:#cddce6;border-radius:12px}
#da #da-content :is(input,select,textarea):focus-visible{outline:2px solid var(--sea);outline-offset:2px}
#da #da-content input[type=checkbox]{accent-color:var(--sea);color:var(--sea)}
#da #da-content :is(.am-row,.an-row,.ah-row,.ab-row,.ar-row,.oa-person)[aria-current]{background:#e6f8f5;box-shadow:inset 3px 0 #008477}
#da #da-content :is(.am-head,.an-head,.ah-head,.ab-head,.ar-head){background:#eff5fa;color:#334c63;border-radius:9px}
#da #da-content :is(.am-primary,.an-primary,[data-choice=approve] .ah-btn,[data-action=approve] .oa-btn):not([aria-disabled]){background:#00776e;color:white;border-color:#00776e}
#da #da-content dialog{border:1px solid #e2eaf2;border-radius:24px;box-shadow:0 18px 70px #03193440}
#da #da-content dialog::backdrop{background:#061d38a6;backdrop-filter:blur(4px)}
#da #da-content dialog :is(button[type=submit],button[data-cancel]){border-radius:99px;min-height:44px}
#da #da-content dialog button[data-cancel]{border:1px solid #d2dce7;background:white;color:var(--ink)}
#da #da-content dialog form:has(input[name=decision][value=reject]) button[type=submit]{color:white;background:#bc2942}
#da #da-content dialog h3{letter-spacing:-.025em}
@media(min-width:901px){
 #da .da-middle{grid-template-columns:minmax(0, .9fr) minmax(0,1.1fr)}
 #da .da-table :is(td,th){padding-inline:7px}
 #da .da-table td[data-label=Status]{padding-inline:3px}
}
@media(max-width:600px){
 #da .da-banner .bg-gradient-to-r{background:linear-gradient(90deg,#041e38f5,#0828448c)}
 #da .da-tabs a{font-size:13px;gap:4px}
 #da .da-heading{font-size:15px}
 #da .da-top>div{gap:6px}
 #da .da-popup>div{right:4vw}
}
@media(prefers-reduced-motion:no-preference){
 #da :is(.da-back,.da-side nav a,.da-box,.da-button){transition:background-color .18s,border-color .18s,box-shadow .18s}
}

</style>
