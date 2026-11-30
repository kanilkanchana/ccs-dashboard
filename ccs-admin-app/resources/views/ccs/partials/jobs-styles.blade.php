<style>
body.ccs-jobs-page { background:#101824; }
html body.ccs-jobs-page .wrap > main { background:#101824!important; }
.ccs-jobs-page .ccs-pipeline,.ccs-jobs-page dialog.ccs-intake,.ccs-jobs-page .ccs-job-review {
    --paper:#172334; --panel:#1d2b3e; --edge:#36475c; --accent:#8ee6c7; --ink:#edf4fb; --sub:#b3c4d5;
    color:var(--ink); color-scheme:dark;
}
.ccs-pipeline [hidden],.ccs-intake [hidden],.ccs-job-review[hidden]{display:none!important}
.ccs-pipeline{position:relative}
.ccs-board-heading{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:25px 24px;margin-block:10px 18px;background:linear-gradient(112deg,#223850,#172536 68%);border:1px solid #42566b;border-radius:16px}
.ccs-board-heading h1,.ccs-intake-head h1{color:var(--ink);font-size:clamp(26px,3vw,40px);margin:3px 0 5px;letter-spacing:-.035em;line-height:1.12}
.ccs-board-heading p,.ccs-board-guide,.ccs-intake p{color:var(--sub);margin:0}
.ccs-pipeline .ccs-kicker,.ccs-intake .ccs-kicker{font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:var(--accent);font-weight:800}
.ccs-pipeline .ccs-action,.ccs-pipeline button:not(.ccs-quiet),.ccs-intake-actions button:not(.ccs-quiet){
    display:inline-flex;align-items:center;justify-content:center;white-space:nowrap;color:#10271f!important;background:var(--accent)!important;
    border:1px solid transparent!important;border-radius:8px;padding:10px 15px;font-weight:800;text-decoration:none;min-height:44px;box-shadow:none!important
}
.ccs-pipeline .ccs-quiet,.ccs-intake .ccs-quiet,.ccs-intake .ccs-steps button{
    color:var(--ink)!important;background:var(--paper)!important;border:1px solid var(--edge)!important;box-shadow:none!important;border-radius:8px;padding:8px 12px
}
.ccs-board-filters{display:grid;grid-template-columns:minmax(0,1fr) auto auto;gap:12px;align-items:end;margin-bottom:22px}
.ccs-board-filters label,.ccs-intake label{display:block;color:var(--sub)!important;font-size:13px;font-weight:650;margin:0 0 5px}
.ccs-board-filters input,.ccs-board-filters select,.ccs-intake input:not([type=checkbox]),.ccs-intake select,.ccs-intake textarea{
    color:var(--ink)!important;background:#101d2c!important;border:1px solid var(--edge)!important;border-radius:8px;width:100%;min-height:44px;margin-top:4px;box-shadow:none!important
}
.ccs-board-filters .ccs-search{margin:0}
.ccs-board-filters details{display:contents}
.ccs-board-filters summary{cursor:pointer;list-style:none;padding:11px 14px;border:1px solid var(--edge);border-radius:8px;background:var(--paper);min-height:44px}
.ccs-board-filters summary::after{content:' +';color:var(--accent)}
.ccs-board-filters details[open] summary::after{content:' −'}
.ccs-filter-fields{grid-column:1/-1;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;background:var(--paper);border:1px solid var(--edge);padding:14px;border-radius:12px}
.ccs-filter-fields a,.ccs-order-foot a,.ccs-intake a{color:var(--accent)!important}
.ccs-board-controls{display:flex;gap:10px;align-items:start;justify-content:space-between}
.ccs-board-controls nav{display:flex;gap:8px;overflow:auto;padding-bottom:8px}
.ccs-board-controls button{white-space:nowrap;font-size:12px;min-height:37px}
.ccs-board-controls nav button::before{content:'';display:inline-block;width:8px;height:8px;margin-right:7px;background:var(--lane);border-radius:50%}
.ccs-board-controls strong{margin-left:4px;color:var(--lane)}
.ccs-board-guide{font-size:13px;margin-block:5px 12px}
.ccs-lanes{display:grid;grid-auto-flow:column;grid-auto-columns:clamp(246px,26vw,315px);gap:14px;align-items:start;overflow-x:auto;padding:0 0 15px;scroll-snap-type:x proximity;position:relative}
.ccs-lane{min-width:0;background:#142031;border:1px solid var(--edge);border-radius:12px;padding:12px;scroll-snap-align:start}
.ccs-lane.is-drop-target{outline:2px dashed var(--lane);outline-offset:-4px}
.ccs-lane h2{display:flex;justify-content:space-between;align-items:center;gap:8px;font-size:14px;margin:2px 0 12px;color:var(--lane)}
.ccs-lane h2 span:last-child{background:#26364a;padding:2px 8px;border-radius:10px}
.ccs-work-order{border:1px solid var(--edge);border-left:3px solid var(--lane);background:var(--panel);border-radius:9px;padding:13px;cursor:grab;overflow-wrap:anywhere}
.ccs-work-order + .ccs-work-order{margin-top:9px}
.ccs-work-order p{font-size:13px;color:var(--sub);margin:5px 0}
.ccs-order-top,.ccs-order-foot{display:flex;justify-content:space-between;gap:8px;align-items:center}
.ccs-order-top{margin-bottom:8px}
.ccs-order-top a{font-weight:800;color:#fff;text-decoration:underline;text-underline-offset:3px}
.ccs-order-top span{color:var(--sub)}
.ccs-order-foot{font-size:11px;border-top:1px solid var(--edge);margin-top:12px;padding-top:9px}
.ccs-lane-empty{border:1px dashed var(--edge);border-radius:8px;text-align:center;padding:20px 10px;color:var(--sub);font-size:13px}
.ccs-job-review .job-side{max-width:760px;max-height:none;position:static;border-color:var(--edge);background:var(--paper)}
html body.ccs-jobs-page dialog.ccs-intake{
    width:min(1260px,calc(100vw - 36px))!important;height:min(850px,calc(100dvh - 36px))!important;max-width:none;max-height:none;
    padding:0!important;overflow:hidden!important;background:#142031!important;border:1px solid #526b83;border-radius:16px;
}
.ccs-intake form{height:100%;margin:0;display:grid;grid-template-rows:auto auto minmax(0,1fr) auto}
.ccs-intake-head,.ccs-intake-actions{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:16px 24px;background:var(--paper)}
.ccs-intake-head h1{font-size:28px}
.ccs-steps{display:flex;gap:8px;overflow:auto;background:var(--paper);padding:0 24px 14px;border-bottom:1px solid var(--edge)}
.ccs-intake .ccs-steps button{flex:1;white-space:nowrap;text-align:left;min-height:44px}
.ccs-intake .ccs-steps button span{display:inline-grid;place-items:center;min-width:24px;height:24px;margin-right:5px;background:#27394d;border-radius:50%}
.ccs-intake .ccs-steps button[aria-current="step"]{border-color:var(--accent)!important;color:var(--accent)!important}
.ccs-intake .ccs-steps button[aria-current="step"] span{background:var(--accent);color:#10271f}
.ccs-intake-body{padding:20px 24px;overflow:auto;overscroll-behavior:contain}
.ccs-intake .ccs-intake-mode{margin-bottom:13px}
.ccs-intake-columns{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.ccs-intake-box{padding:17px;background:var(--panel);border:1px solid var(--edge);border-radius:12px;min-width:0}
.ccs-intake-box h2{margin:0 0 15px;padding-bottom:10px;border-bottom:1px solid var(--edge);font-size:17px;color:var(--ink)}
.ccs-intake .ccs-intake-box :is(label,details){margin-top:12px}
.ccs-intake textarea{min-height:80px;resize:vertical}
.ccs-intake-actions{border-top:1px solid var(--edge)}
.ccs-intake-actions small{display:block;text-align:center;color:var(--sub);font-size:11px}
.ccs-intake dl{display:grid;grid-template-columns:minmax(95px,1fr) 2fr;gap:9px 14px;margin:0 0 20px}
.ccs-intake dt{color:var(--sub)}.ccs-intake dd{margin:0;white-space:pre-wrap;overflow-wrap:anywhere}
@media(max-width:650px){
    .ccs-board-heading{padding:16px}
    .ccs-board-filters{grid-template-columns:minmax(0,1fr) auto}
    .ccs-board-filters summary{grid-column:1/-1}
    .ccs-filter-fields{grid-template-columns:repeat(2,minmax(0,1fr))}
    .ccs-board-controls{flex-direction:column}.ccs-board-controls nav{width:100%}
    .ccs-lanes{grid-auto-columns:min(84vw,310px)}
    html body.ccs-jobs-page dialog.ccs-intake{width:calc(100vw - 12px)!important;height:calc(100dvh - 12px)!important}
    .ccs-intake-columns{grid-template-columns:1fr}
    .ccs-intake-head,.ccs-intake-actions,.ccs-intake-body{padding:12px}
    .ccs-steps{padding-inline:12px}
}
</style>
