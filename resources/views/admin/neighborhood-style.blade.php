<style>
#an-work{display:grid;grid-template-columns:minmax(0,1fr);align-items:start;gap:var(--gap)}
#an-work,#an-detail{scroll-margin-top:90px;overflow-wrap:anywhere}
#an-search{display:grid;grid-template-columns:minmax(0,1fr);gap:8px;margin:14px 0}
#an-search div{grid-column:1/-1}
#an-search :is(input[type=search],select){min-width:0;width:100%;min-height:46px;border:1px solid #cbd5e1;padding:8px 28px 8px 10px;border-radius:10px;font-size:16px;background-color:white;color:#072237}
#an-search input[type=search]{padding-right:40px}
#an-results{container-type:inline-size}
#an-work .an-row{display:grid;align-items:center;grid-template-columns:minmax(0,1fr) 122px 57px 10px;gap:10px;padding:16px 10px;border-bottom:1px solid #e6ecf0;font-size:14px}
#an-work .an-head{font-weight:800;padding-block:10px}
#an-work a.an-row:hover{background:#f1f7fa;border-radius:10px}
#an-work a.an-row[aria-current]{background:#dff8ff;border-radius:10px;border-color:transparent}
#an-work .an-name{display:flex;align-items:center;gap:10px;min-width:0}
#an-work .an-name img{width:clamp(72px,19cqw,125px);aspect-ratio:1.85;object-fit:cover;border-radius:9px;flex:none}
#an-work .an-pages a{border:1px solid #dce5ec;border-radius:9px;display:grid;place-items:center;width:38px;height:40px;font-weight:700}
#an-work .an-pages a[aria-current]{background:#25cdf7;border-color:#25cdf7}
#an-detail summary::-webkit-details-marker{display:none}
#an-work [hidden]{display:none}
#an-work [inert]{opacity:.55}
@container(max-width:490px){
 #an-work .an-head{display:none}
 #an-work a.an-row{grid-template-columns:minmax(0,1fr) auto;gap:4px 6px;padding:13px 6px}
 #an-work .an-name{grid-column:1/-1}
 #an-work .an-row>span:last-child{display:none}
}
@media(min-width:980px){
 #an-work{grid-template-columns:minmax(0,1.25fr) minmax(0,1fr)}
}
@media(min-width:700px) and (max-width:979px),(min-width:1100px) and (max-width:1199px),(min-width:1340px){
 #an-search{grid-template-columns:minmax(0,1fr) 165px}
 #an-search div{grid-column:auto}
 #an-search :is(input[type=search],select){font-size:14px}
}
#an-work .an-head{border-radius:10px;background:#f1f5f9;border:0}
@media(max-width:420px){
 #an-search{grid-template-columns:minmax(0,1fr)}
}
#an-work .an-pages{display:flex;gap:6px;flex-wrap:wrap}
#an-banner{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px;overflow-wrap:anywhere}
#an-banner h1{font-size:clamp(24px,4vw,42px)}
#an-work .an-metric{display:inline-flex;align-items:center;gap:7px}
#an-work .an-metric svg{color:#087D9B}
#an-work .an-mobile{display:none}
#da .an-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:22px;align-items:start}
#da .an-actions>*{flex:1 1 110px;min-width:0}
#da .an-actions>details:first-child{flex:1.5 1 205px}
#da .an-actions>details[open]{flex-basis:100%}
#da :is(.an-primary,.an-secondary,.an-danger){display:flex;align-items:center;justify-content:center;gap:7px;border-radius:12px;padding:12px 15px;min-height:48px;font-size:15px;font-weight:800;line-height:1.4;list-style:none;text-align:center}
#da .an-popup summary::-webkit-details-marker{display:none}
#da .an-primary{background:#25cdf7;color:#072237}
#da .an-primary:hover{background:#65dfff}
#da .an-danger{color:#b91c35;border:1px solid #fb7185}
#da .an-danger:hover{background:#fff1f2}
#da .an-secondary{background:#f1f5f9;color:#334155;border:1px solid #cbd5e1}
#da .an-secondary:disabled{cursor:not-allowed;color:#64748b}
#an-modal{position:fixed;inset:0;margin:auto;width:min(94vw,510px);max-height:91dvh;overflow:auto;border-radius:20px;color:#072237;padding:0;background:white;overscroll-behavior:contain}
#an-modal::backdrop{background:#07223799}
#da .an-form{background:white;color:#072237;border-radius:16px;padding:clamp(16px,3vw,26px);overflow-wrap:anywhere}
#da .an-form label{display:block;font-size:14px;font-weight:700;margin-top:15px}
#da .an-form :is(textarea,input:not([type=hidden],[type=checkbox])){display:block;color:#072237;background:#fff;font-weight:400;font-size:16px;min-width:0;width:100%;padding:10px 12px;margin:5px 0;border-radius:10px;border:1px solid #cbd5e1}
#da .an-form input[type=file]::file-selector-button{color:#075985;background:#ecfeff;padding:6px;border:none;border-radius:8px;font-weight:700;cursor:pointer}
#da .an-form [hidden]{display:none!important}
#da .an-form button:disabled{opacity:.6;cursor:wait}
@container(max-width:490px){
 #an-work .an-mobile{display:inline}
 #an-work a.an-row{gap:10px}
}
@media(max-width:600px){
 #an-banner .an-popup{width:100%}
 #an-banner h1{font-size:clamp(22px,7vw,32px)}
 #an-work .an-actions>*{flex-basis:100%}
}
</style>
