<style>
#ab-work{display:grid;grid-template-columns:minmax(0,1fr);align-items:start;gap:var(--gap)}
#ab-work,#ab-detail{scroll-margin-top:90px;overflow-wrap:anywhere}
#ab-stats [aria-current]{border-color:#087d9b}
#ab-stats [data-status=confirmed] .da-stat-icon{color:#07744f;background:#dcfce7}
#ab-stats [data-status=pending] .da-stat-icon{color:#a15a00;background:#fff1cc}
#ab-stats [data-status=cancelled] .da-stat-icon{color:#b42338;background:#ffe4e6}
#ab-search{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;margin:14px 0}
#ab-search>div{grid-column:1/-1}
#ab-search :is(input[type=search],select){min-width:0;width:100%;min-height:46px;border:1px solid #cbd5e1;padding:8px 28px 8px 10px;border-radius:10px;font-size:16px;background-color:white;color:#072237}
#ab-search input[type=search]{padding-right:40px}
#ab-results{container-type:inline-size}
#ab-work .ab-row{display:grid;align-items:center;grid-template-columns:minmax(0,1.45fr) minmax(0,1fr) 94px 10px;gap:10px;padding:16px 10px;border-bottom:1px solid #e6ecf0;font-size:14px}
#ab-work .ab-head{font-weight:800;padding-block:10px}
#ab-work a.ab-row:hover{background:#f1f7fa;border-radius:10px}
#ab-work a.ab-row[aria-current]{background:#dff8ff;border-radius:10px;border-color:transparent}
#ab-work .ab-name{display:flex;align-items:center;gap:10px;min-width:0}
#ab-work .ab-name img{width:clamp(58px,16cqw,92px);aspect-ratio:1.4;object-fit:cover;border-radius:9px;flex:none}
#ab-work .ab-pill{font-size:13px;font-weight:750;line-height:1.3;border-radius:10px;padding:5px 9px;width:fit-content;white-space:nowrap}
#ab-work .ab-confirmed{color:#09603b;background:#dcfce7}
#ab-work .ab-pending{color:#884306;background:#fff1c2}
#ab-work .ab-refused{color:#39485a;background:#edf2f7}
#ab-work .ab-pages,#ab-work .ab-actions{display:flex;gap:6px;flex-wrap:wrap}
#ab-work .ab-pages a{border:1px solid #dce5ec;border-radius:9px;display:grid;place-items:center;width:38px;height:40px;font-weight:700}
#ab-work .ab-pages a[aria-current]{background:#25cdf7;border-color:#25cdf7}
#ab-detail [data-choice]{flex:1 0 125px}
#ab-detail [data-choice][open]{flex-basis:100%}
#ab-detail .ab-btn{display:flex;align-items:center;justify-content:center;border:1px solid #fda4af;color:#ac1535;font-weight:800;font-size:15px;border-radius:11px;min-height:48px;padding:8px;list-style:none;flex:1}
#ab-detail summary::-webkit-details-marker{display:none}
#ab-detail .ab-btn:hover{box-shadow:inset 0 0 0 2px currentColor}
#ab-detail dialog{position:fixed;inset:0;margin:auto;width:min(92vw,445px);max-height:90dvh;border-radius:20px;background:white;color:#072237;padding:22px;overflow:auto}
#ab-detail dialog::backdrop{background:#07223799}
#ab-detail .ab-form{padding-top:10px}
#ab-work [hidden]{display:none}
#ab-work [inert]{opacity:.55}
@container(max-width:505px){
 #ab-work .ab-head{display:none}
 #ab-work a.ab-row{grid-template-columns:minmax(0,1fr) auto;gap:4px 6px;padding:13px 6px}
 #ab-work .ab-name{grid-column:1/-1}
 #ab-work .ab-host{font-size:13px}
 #ab-work .ab-row>span:last-child{display:none}
}
@media(min-width:980px){
 #ab-work{grid-template-columns:minmax(0,1.22fr) minmax(0,1fr)}
}
@media(min-width:700px) and (max-width:979px),(min-width:1100px) and (max-width:1199px),(min-width:1340px){
 #ab-search{grid-template-columns:minmax(0,1fr) 142px 99px}
 #ab-search>div{grid-column:auto}
 #ab-search :is(input[type=search],select){font-size:14px}
}
@media(max-width:420px){#ab-detail .ab-actions{flex-direction:column}#ab-detail details[data-choice]{flex:auto}#ab-search{grid-template-columns:minmax(0,1fr)}}
#ab-detail .ab-btn{text-align:center}
#ab-work .ab-completed{color:#075985;background:#e0f2fe}
#ab-work .ab-cancelled{color:#a51b32;background:#ffe4e6}
#ab-work .ab-dates summary{display:flex;align-items:center;gap:6px;justify-content:center;list-style:none;border:1px solid #cbd5e1;border-radius:10px;font-size:14px;min-height:46px}
#ab-work .ab-dates[open]{grid-column:1/-1}
#ab-work .ab-dates[open] summary{background:#e1f9ff;border-color:#087d9b}
#ab-work .ab-period{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,175px),1fr));gap:10px;font-size:14px;font-weight:700;padding:12px 0}
#ab-work .ab-period input{display:block;min-width:0;width:100%;font-size:16px;border-radius:10px;border:1px solid #cbd5e1;min-height:44px;padding:6px;background:white}
#ab-detail .ab-cost{display:grid;gap:10px;margin:16px 0 22px;font-size:15px}
#ab-detail .ab-cost div{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
#ab-detail .ab-cost dd{margin:0;display:flex;gap:8px;align-items:center;flex-wrap:wrap;font-weight:700}
#ab-work .ab-btn{color:#b91c35;background:#fff}
#ab-work button.ab-btn{background:#be123c;color:white}
#ab-work .ab-host{line-height:1.4}
#ab-work .ab-name img{width:clamp(48px,13cqw,88px)}
#ab-work .ab-period label{min-width:0}
</style>
