<style>
#ah-work{display:grid;grid-template-columns:minmax(0,1fr);align-items:start;gap:var(--gap)}
#ah-work,#ah-detail{scroll-margin-top:90px;overflow-wrap:anywhere}
#ah-stats [aria-current]{border-color:#087d9b}
#ah-stats [data-status=live] .da-stat-icon{color:#07744f;background:#dcfce7}
#ah-stats [data-status=pending] .da-stat-icon{color:#a15a00;background:#fff1cc}
#ah-stats [data-status=draft] .da-stat-icon{color:#6543c3;background:#eee9ff}
#ah-search{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;margin:14px 0}
#ah-search div{grid-column:1/-1}
#ah-search :is(input[type=search],select){min-width:0;width:100%;min-height:46px;border:1px solid #cbd5e1;padding:8px 28px 8px 10px;border-radius:10px;font-size:16px;background-color:white;color:#072237}
#ah-search input[type=search]{padding-right:40px}
#ah-results{container-type:inline-size}
#ah-work .ah-row{display:grid;align-items:center;grid-template-columns:minmax(0,1.65fr) minmax(0,1fr) 88px 10px;gap:10px;padding:16px 10px;border-bottom:1px solid #e6ecf0;font-size:14px}
#ah-work .ah-head{font-weight:800;padding-block:10px}
#ah-work a.ah-row:hover{background:#f1f7fa;border-radius:10px}
#ah-work a.ah-row[aria-current]{background:#dff8ff;border-radius:10px;border-color:transparent}
#ah-work .ah-name{display:flex;align-items:center;gap:10px;min-width:0}
#ah-work .ah-name img{width:clamp(58px,16cqw,92px);aspect-ratio:1.4;object-fit:cover;border-radius:9px;flex:none}
#ah-work .ah-pill{font-size:13px;font-weight:750;line-height:1.3;border-radius:10px;padding:5px 9px;width:fit-content;white-space:nowrap}
#ah-work .ah-live{color:#09603b;background:#dcfce7}
#ah-work .ah-pending{color:#884306;background:#fff1c2}
#ah-work .ah-draft{color:#39485a;background:#edf2f7}
#ah-work .ah-pages,#ah-work .ah-actions{display:flex;gap:6px;flex-wrap:wrap}
#ah-work .ah-pages a{border:1px solid #dce5ec;border-radius:9px;display:grid;place-items:center;width:38px;height:40px;font-weight:700}
#ah-work .ah-pages a[aria-current]{background:#25cdf7;border-color:#25cdf7}
#ah-detail [data-thumb][aria-current=true]{outline:2px solid #087d9b;outline-offset:2px;border-radius:8px}
#ah-detail [data-choice]{flex:1 0 125px}
#ah-detail [data-choice][open]{flex-basis:100%}
#ah-detail .ah-btn{display:flex;align-items:center;justify-content:center;border:1px solid #fda4af;color:#ac1535;font-weight:800;font-size:15px;border-radius:11px;min-height:48px;padding:8px;list-style:none;flex:1}
#ah-detail [data-choice=approve] .ah-btn{background:#25cdf7;border-color:#25cdf7;color:#072237}
#ah-detail summary::-webkit-details-marker{display:none}
#ah-detail .ah-btn:hover{box-shadow:inset 0 0 0 2px currentColor}
#ah-detail dialog{position:fixed;inset:0;margin:auto;width:min(92vw,445px);max-height:90dvh;border-radius:20px;background:white;color:#072237;padding:22px;overflow:auto}
#ah-detail dialog::backdrop{background:#07223799}
#ah-detail .ah-form{padding-top:10px}
#ah-work [hidden]{display:none}
#ah-work [inert]{opacity:.55}
@container(max-width:490px){
 #ah-work .ah-head{display:none}
 #ah-work a.ah-row{grid-template-columns:minmax(0,1fr) auto;gap:4px 6px;padding:13px 6px}
 #ah-work .ah-name{grid-column:1/-1}
 #ah-work .ah-host{font-size:13px}
 #ah-work .ah-row>span:last-child{display:none}
}
@media(min-width:980px){
 #ah-work{grid-template-columns:minmax(0,1.25fr) minmax(0,1fr)}
}
@media(min-width:700px) and (max-width:979px),(min-width:1100px) and (max-width:1199px),(min-width:1340px){
 #ah-search{grid-template-columns:minmax(0,1fr) 130px 119px}
 #ah-search div{grid-column:auto}
 #ah-search :is(input[type=search],select){font-size:14px}
}
@media(max-width:420px){#ah-detail .ah-actions{flex-direction:column}#ah-detail details[data-choice]{flex:auto}#ah-search{grid-template-columns:minmax(0,1fr)}}
#ah-detail .ah-btn{text-align:center}
</style>
