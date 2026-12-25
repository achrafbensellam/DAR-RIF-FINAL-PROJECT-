<style>
#au-list{display:grid;grid-template-columns:minmax(0,1fr);gap:var(--gap);scroll-margin-top:94px}
#au-list .au-list{padding:clamp(12px,1.2vw,20px)}
#au-list .au-tools{display:grid;grid-template-columns:minmax(0,1fr) 122px 142px;gap:10px}
#au-list .au-tools :is(input,select){height:46px;width:100%;min-width:0;border-radius:11px;border:1px solid #bfccd8;font-size:14px;background-color:white;color:#072237}
#au-list select{padding:0 26px 0 10px}
#au-list .au-search{position:relative;min-width:0}
#au-list .au-search input{padding:0 46px 0 12px}
#au-list .au-search button{position:absolute;right:1px;top:1px;background:#f0fbff;color:#086681;border-radius:10px}
#au-list :is(.au-search button,.au-pages a){display:grid;place-items:center;min-height:44px;min-width:44px}
#au-list .au-columns{display:grid;grid-template-columns:minmax(0,1fr) 16% 100px 18px;gap:8px;align-items:center;padding:13px 10px;font-size:14px}
#au-list .au-head{background:#eff4f8;font-weight:750;border-radius:9px;margin:18px 0 6px}
#au-list .au-row{border-left:4px solid transparent;border-radius:9px;min-height:78px}
#au-list .au-row+.au-row{border-top:1px solid #edf2f7}
#au-list .au-row:hover{background:#f0fbff}
#au-list .au-row[aria-expanded=true]{background:#e2f9ff;border-left-color:var(--sky)}
#au-list .au-identity{display:flex;align-items:center;gap:10px;min-width:0}
#au-list .au-identity strong{font-size:15px}
#au-list .au-badge{display:inline-flex;justify-self:start;gap:6px;align-items:center;font-size:13px;background:#dcfce7;color:#146434;padding:4px 10px;border-radius:99px;font-weight:700}
#au-list .au-badge:before{content:"";width:7px;height:7px;background:currentColor;border-radius:50%}
#au-list .au-red{background:#ffe4e6;color:#a2112e}
#au-list .au-pages,#au-list .au-pages div,#au-list .au-action{display:flex;align-items:center;gap:6px;flex-wrap:wrap}
#au-list .au-pages{border-top:1px solid var(--line);padding-top:13px;margin-top:8px;justify-content:space-between;font-size:14px}
#au-list .au-pages a{border:1px solid var(--line);border-radius:10px;font-weight:700}
#au-list .au-pages a:hover{border-color:var(--sea)}
#au-list .au-pages a[aria-current]{background:var(--sky)}
#au-list .au-details{display:flex;flex-direction:column;scroll-margin-top:88px}
#au-list .au-profile{display:flex;flex-direction:column;flex:1;scroll-margin-top:100px;outline:none;box-shadow:none}
#au-list .au-hero{display:grid;justify-items:center;gap:5px;text-align:center;padding:10px 0 18px}
#au-list .au-hero .da-face{width:96px;height:96px;font-size:34px;margin-bottom:5px}
#au-list .au-hero .au-badge{justify-self:center}
#au-list dl{border-top:1px solid var(--line);padding:13px 0 21px;font-size:14px}
#au-list dl div{display:flex;gap:10px;justify-content:space-between;padding:8px 0}
#au-list dt{display:flex;align-items:center;gap:8px;flex:none;color:#41566a}
#au-list dt svg{width:17px;height:17px}
#au-list dd{text-align:right;font-weight:650}
#au-list .au-action{justify-content:center;background:#ecfdf5;color:#166534;border:1px solid #86d5aa;min-height:48px;padding:10px 16px;border-radius:12px;font-weight:800;gap:9px;margin-top:auto}
#au-list .au-danger{background:#fff1f2;color:#b11132;border-color:#fda4af}
#au-list .au-action:hover{filter:brightness(.96)}
#au-list dialog{margin:auto;max-width:min(92vw,440px);max-height:92dvh;overflow:auto;padding:24px;border-radius:20px;background:white;color:#072237}
#au-list dialog::backdrop{background:#072237a6}
body:has(#au-list dialog[open]){overflow:hidden}
@media(min-width:940px){#au-list:has(.au-details:not([hidden])){grid-template-columns:minmax(0,1.75fr) minmax(310px,1fr)}}
@media(max-width:639px){
 #au-list .au-tools{grid-template-columns:minmax(0,1fr) minmax(0,1.25fr);gap:7px}
 #au-list select{padding-left:7px;font-size:13px}
 #au-list .au-search{grid-column:1/-1}
 #au-list .au-search input{font-size:16px}
 #au-list .au-head{display:none}
 #au-list .au-row{grid-template-columns:1fr auto 20px;gap:6px;padding:12px 8px}
 #au-list .au-identity{grid-column:1/3}
 #au-list .au-role{padding-left:45px;font-size:13px}
 #au-list .au-arrow{grid-column:3;grid-row:1/3}
 #au-list .au-pages{justify-content:center;gap:12px}
 #au-list .au-pages div{gap:4px}
 #au-list .au-details{padding:15px}
}
#au-list .presence-pill{display:inline-flex;align-items:center;gap:5px;border-radius:99px;padding:3px 8px;font-weight:700;background:#edf1f5;color:#475569}
#au-list .presence-pill::before{content:"";width:7px;height:7px;border-radius:50%;background:currentColor}
#au-list [data-online=true] .presence-pill{background:#dcfce7;color:#116843}
#au-list .au-hero [data-presence]{justify-content:center}
</style>
