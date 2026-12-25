<style>
#ar-work{display:grid;grid-template-columns:minmax(0,1fr);align-items:start;gap:var(--gap)}
#ar-work,#ar-detail{scroll-margin-top:90px;overflow-wrap:anywhere}
#ar-stats [aria-current]{border-color:#087d9b}
#ar-stats [data-status=yes] .da-stat-icon{color:#07744f;background:#dcfce7}
#ar-stats [data-status=avg] .da-stat-icon{color:#a15a00;background:#fff1cc}
#ar-stats [data-status=no] .da-stat-icon{color:#6543c3;background:#eee9ff}
#ar-search{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;margin:14px 0}
#ar-search div{grid-column:1/-1}
#ar-search :is(input[type=search],select){min-width:0;width:100%;min-height:46px;border:1px solid #cbd5e1;padding:8px 28px 8px 10px;border-radius:10px;font-size:16px;background-color:white;color:#072237}
#ar-search input[type=search]{padding-right:40px}
#ar-results{container-type:inline-size}
#ar-work .ar-row{display:grid;align-items:center;grid-template-columns:minmax(0,1fr) 92px 84px 10px;gap:10px;padding:16px 10px;border-bottom:1px solid #e6ecf0;font-size:14px}
#ar-work .ar-head{font-weight:800;padding-block:10px}
#ar-work a.ar-row:hover{background:#f1f7fa;border-radius:10px}
#ar-work a.ar-row[aria-current]{background:#dff8ff;border-radius:10px;border-color:transparent}
#ar-work .ar-name{display:flex;align-items:center;gap:10px;min-width:0}
#ar-work .ar-name img{width:clamp(58px,16cqw,92px);aspect-ratio:1.4;object-fit:cover;border-radius:9px;flex:none}
#ar-work .ar-pill{font-size:13px;font-weight:750;line-height:1.3;border-radius:10px;padding:5px 9px;width:fit-content;white-space:nowrap}
#ar-work .ar-live{color:#09603b;background:#dcfce7}
#ar-work .ar-draft{color:#39485a;background:#edf2f7}
#ar-work .ar-pages a{border:1px solid #dce5ec;border-radius:9px;display:grid;place-items:center;width:38px;height:40px;font-weight:700}
#ar-work .ar-pages a[aria-current]{background:#25cdf7;border-color:#25cdf7}
#ar-detail .ar-btn{display:flex;align-items:center;justify-content:center;border:1px solid #fda4af;color:#ac1535;font-weight:800;font-size:15px;border-radius:11px;min-height:48px;padding:8px;list-style:none;flex:1}
#ar-detail summary::-webkit-details-marker{display:none}
#ar-detail .ar-btn:hover{box-shadow:inset 0 0 0 2px currentColor}
#ar-detail dialog{position:fixed;inset:0;margin:auto;width:min(92vw,445px);max-height:90dvh;border-radius:20px;background:white;color:#072237;padding:22px;overflow:auto}
#ar-detail dialog::backdrop{background:#07223799}
#ar-detail .ar-form{padding-top:10px}
#ar-work [hidden]{display:none}
#ar-work [inert]{opacity:.55}
@container(max-width:490px){
 #ar-work .ar-head{display:none}
 #ar-work a.ar-row{grid-template-columns:minmax(0,1fr) auto;gap:4px 6px;padding:13px 6px}
 #ar-work .ar-name{grid-column:1/-1}
 #ar-work .ar-row>span:last-child{display:none}
}
@media(min-width:980px){
 #ar-work{grid-template-columns:minmax(0,1.25fr) minmax(0,1fr)}
}
@media(min-width:700px) and (max-width:979px),(min-width:1100px) and (max-width:1199px),(min-width:1340px){
 #ar-search{grid-template-columns:minmax(0,1fr) 121px 121px}
 #ar-search div{grid-column:auto}
 #ar-search :is(input[type=search],select){font-size:14px}
}
#ar-detail .ar-btn{text-align:center}
#ar-work .ar-head{border-radius:10px;background:#f1f5f9;border:0}
#ar-work .ar-stars{display:inline-flex;align-items:center;flex:none}
#ar-detail .ar-person{display:flex;gap:12px;align-items:flex-start}
#ar-detail .ar-text{white-space:pre-line;line-height:1.6;margin-top:7px;max-height:16rem;overflow:auto}
#ar-detail button.ar-btn{background:#be123c;color:white;border-color:#be123c}
#ar-rating{scroll-margin-top:115px}
@media(max-width:420px){
 #ar-search{grid-template-columns:minmax(0,1fr)}
 #ar-detail .ar-person{flex-direction:column;gap:7px}
 #ar-detail .ar-person>div{max-width:100%}
 #ar-stats .da-stat b{font-size:21px}
}
#ar-work .ar-pages{display:flex;gap:6px;flex-wrap:wrap}
</style>
