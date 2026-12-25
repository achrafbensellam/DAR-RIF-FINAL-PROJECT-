<style>
#am-work{display:grid;grid-template-columns:minmax(0,1fr);align-items:start;gap:var(--gap)}
#am-work,#am-detail{scroll-margin-top:90px;overflow-wrap:anywhere}
#am-search{display:grid;grid-template-columns:minmax(0,1fr);gap:8px;margin:14px 0}
#am-search div{grid-column:1/-1}
#am-search :is(input[type=search],select){min-width:0;width:100%;min-height:46px;border:1px solid #cbd5e1;padding:8px 28px 8px 10px;border-radius:10px;font-size:16px;background-color:white;color:#072237}
#am-search input[type=search]{padding-right:40px}
#am-results{container-type:inline-size}
#am-work .am-row{display:grid;align-items:center;grid-template-columns:minmax(0,1fr) 68px 10px;gap:10px;padding:16px 10px;border-bottom:1px solid #e6ecf0;font-size:14px}
#am-work .am-head{font-weight:800;padding-block:10px}
#am-work a.am-row:hover{background:#f1f7fa;border-radius:10px}
#am-work a.am-row[aria-current]{background:#dff8ff;border-radius:10px;border-color:transparent}
#am-work .am-name{display:flex;align-items:center;gap:10px;min-width:0}
#am-work .am-pages a{border:1px solid #dce5ec;border-radius:9px;display:grid;place-items:center;width:38px;height:40px;font-weight:700}
#am-work .am-pages a[aria-current]{background:#25cdf7;border-color:#25cdf7}
#am-detail summary::-webkit-details-marker{display:none}
#am-work [hidden]{display:none}
#am-work [inert]{opacity:.55}
@container(max-width:330px){
 #am-work .am-head{display:none}
 #am-work a.am-row{grid-template-columns:minmax(0,1fr) auto;gap:4px 6px;padding:13px 6px}
 #am-work .am-name{grid-column:1/-1}
 #am-work .am-row>span:last-child{display:none}
}
@media(min-width:980px){
 #am-work{grid-template-columns:minmax(0,1.25fr) minmax(0,1fr)}
}
@media(min-width:700px) and (max-width:979px),(min-width:1100px) and (max-width:1199px),(min-width:1340px){
 #am-search{grid-template-columns:minmax(0,1fr) 165px}
 #am-search div{grid-column:auto}
 #am-search :is(input[type=search],select){font-size:14px}
}
#am-work .am-head{border-radius:10px;background:#f1f5f9;border:0}
@media(max-width:420px){
 #am-search{grid-template-columns:minmax(0,1fr)}
}
#am-work .am-pages{display:flex;gap:6px;flex-wrap:wrap}
#am-banner{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px;overflow-wrap:anywhere}
#am-banner h1{font-size:clamp(24px,4vw,42px)}
#am-work .am-metric{display:inline-flex;align-items:center;gap:7px}
#am-work .am-metric svg{color:#087D9B}
#am-work .am-mobile{display:none}
#da .am-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:22px;align-items:start}
#da .am-actions>*{flex:1 1 110px;min-width:0}
#da .am-actions>details:first-child{flex:1.5 1 205px}
#da .am-actions>details[open]{flex-basis:100%}
#da :is(.am-primary,.am-secondary,.am-danger){display:flex;align-items:center;justify-content:center;gap:7px;border-radius:12px;padding:12px 15px;min-height:48px;font-size:15px;font-weight:800;line-height:1.4;list-style:none;text-align:center}
#da .am-popup summary::-webkit-details-marker{display:none}
#da .am-primary{background:#25cdf7;color:#072237}
#da .am-primary:hover{background:#65dfff}
#da .am-danger{color:#b91c35;border:1px solid #fb7185}
#da .am-danger:hover{background:#fff1f2}
#da .am-secondary{background:#f1f5f9;color:#334155;border:1px solid #cbd5e1}
#da .am-secondary:disabled{cursor:not-allowed;color:#64748b}
#am-modal{position:fixed;inset:0;margin:auto;width:min(94vw,510px);max-height:91dvh;overflow:auto;border-radius:20px;color:#072237;padding:0;background:white;overscroll-behavior:contain}
#am-modal::backdrop{background:#07223799}
#da .am-form{background:white;color:#072237;border-radius:16px;padding:clamp(16px,3vw,26px);overflow-wrap:anywhere}
#da .am-form label{display:block;font-size:14px;font-weight:700;margin-top:15px}
#da .am-form :is(input[type=text]){display:block;color:#072237;background:#fff;font-weight:400;font-size:16px;min-width:0;width:100%;padding:10px 12px;margin:5px 0;border-radius:10px;border:1px solid #cbd5e1}
#da .am-form [hidden]{display:none!important}
#da .am-form button:disabled{opacity:.6;cursor:wait}
@container(max-width:330px){
 #am-work .am-mobile{display:inline}
 #am-work a.am-row{gap:10px}
}
@media(max-width:600px){
 #am-banner .am-popup{width:100%}
 #am-banner h1{font-size:clamp(22px,7vw,32px)}
 #am-work .am-actions>*{flex-basis:100%}
}
#da .am-tile{display:grid;place-items:center;width:44px;height:44px;flex:none;color:#087D9B;background:#e6faff;border-radius:12px}
#am-detail .am-tile{width:116px;height:116px;border-radius:26px;background:#d3f7ff;color:#055570}
#da .am-chip{display:inline-flex;max-width:100%;align-items:center;gap:10px;border:1px solid #cbd5e1;padding:12px 16px;border-radius:12px}
#da .am-chip svg{color:#087D9B}
#da .am-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(78px,1fr));gap:6px}
#da .am-grid label{position:relative;margin:0;cursor:pointer;font-size:12px}
#da .am-grid span{display:grid;justify-items:center;padding:8px 2px;gap:5px;border-radius:9px;border:1px solid #dce5ec}
#da .am-grid input:checked+span{color:#075985;background:#dff8ff;border-color:#087d9b}
#da .am-grid input:focus-visible+span{outline:2px solid #072237}
#da .am-popup summary{cursor:pointer}
</style>
