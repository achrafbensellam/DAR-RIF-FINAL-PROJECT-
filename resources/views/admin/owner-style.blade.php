<style>
#oa-work{display:grid;grid-template-columns:minmax(0,1fr);gap:var(--gap);align-items:start}
#oa-work,#oa-detail{scroll-margin-top:90px}
#oa-work .oa-search{margin:16px 0 8px;position:relative}
#oa-work :is(input[type=search],textarea){width:100%;padding:12px;border:1px solid #becdd6;border-radius:12px;background:white;font-size:16px;color:#072237}
#oa-work input[type=search]{padding-right:48px}
#oa-work .oa-search button{position:absolute;right:3px;top:3px;min-height:44px;width:44px;display:grid;place-items:center;color:#087d9b}
#oa-work .oa-tabs{display:flex;gap:clamp(10px,1.4vw,24px);border-bottom:1px solid var(--line);margin-bottom:14px;flex-wrap:wrap}
#oa-work .oa-tabs a{font-size:14px;font-weight:700;border-bottom:3px solid transparent;padding:12px 0}
#oa-work .oa-tabs [aria-current]{color:#087d9b;border-color:#087d9b}
#oa-work .oa-person,#oa-work .oa-summary,#oa-work .oa-missing{display:flex;align-items:center;gap:12px}
#oa-work .oa-person{padding:15px 10px;border-radius:12px;border-left:4px solid transparent}
#oa-work .oa-person+.oa-person{border-top:1px solid #edf2f7}
#oa-work .oa-person[aria-current],#oa-work .oa-person:hover{background:#e5faff;border-left-color:#25cdf7}
#oa-work .oa-missing{margin-top:18px;border-top:1px solid var(--line);padding:20px 0 10px;font-weight:800}
#oa-work .oa-missing:hover{color:var(--sea)}
#oa-work .oa-summary{padding:16px 0 22px;border-bottom:1px solid var(--line);margin-bottom:14px}
#oa-work .oa-summary .da-face{width:76px;height:76px;font-size:28px}
#oa-work .oa-viewer,#oa-work .oa-blank{display:grid;place-items:center;position:relative;min-width:0;background:#eef5f9;border-radius:13px;overflow:hidden}
#oa-work .oa-blank{padding:48px 20px;margin:16px 0;text-align:center;color:#465569}
#oa-work .oa-viewer{height:clamp(250px,32vh,430px);margin-top:8px}
#oa-work .oa-viewer :is(img,iframe){position:absolute;inset:0;width:100%;height:100%;border:none;object-fit:contain}
#oa-work .oa-viewer:fullscreen{height:100%;width:100%;border-radius:0;background:#092335}
#oa-work .oa-exit{position:absolute;bottom:16px;right:16px;background:white;padding:12px;border-radius:12px;font-weight:700}
#oa-work .oa-actions{display:flex;gap:12px;margin-top:16px;flex-wrap:wrap}
#oa-work .oa-choice{flex:1 1 150px;min-width:0}
#oa-work .oa-choice[open]{flex-basis:100%}
#oa-work .oa-btn{display:flex;align-items:center;justify-content:center;border-radius:12px;min-height:48px;font-size:15px;font-weight:800;padding:10px 15px;background:#25cdf7;color:#072237;list-style:none;border:1px solid transparent}
#oa-work summary::-webkit-details-marker{display:none}
#oa-work [data-action=reject] .oa-btn{background:#fff5f6;color:#b41937;border-color:#f293a3}
#oa-work .oa-btn:hover{filter:brightness(.96)}
#oa-work .oa-btn[aria-disabled]{pointer-events:none;background:#f1f5f9;color:#64748b}
#oa-work dialog{width:min(92vw,490px);max-height:90dvh;border:0;border-radius:20px;margin:auto;padding:24px;background:white;color:#072237;overflow:auto}
#oa-work dialog::backdrop{background:#072237a8}
#oa-work .oa-form{margin-top:12px}
#oa-work textarea{resize:vertical;margin-top:8px}
body:has(#oa-work dialog[open]){overflow:hidden}
@media(min-width:920px){#oa-work{grid-template-columns:minmax(345px,41%) minmax(0,1fr)}}
@media(max-width:500px){
 #oa-work .oa-person{padding:12px 4px;gap:7px}
 #oa-work .oa-tabs{justify-content:space-between;gap:4px}
 #oa-work .oa-tabs a{font-size:13px}
 #oa-work .oa-summary .da-face{width:48px;height:48px;font-size:20px}
 #oa-work .oa-missing{gap:6px;font-size:14px}
 #oa-work .oa-actions{gap:8px}
 #oa-work .oa-choice{flex-basis:132px}
}
</style>
