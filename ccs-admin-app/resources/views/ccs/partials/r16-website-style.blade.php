<style id="ccs-r16-website-style">
/* Scoped to the CMS and request pages; inherits the current V2 light/dark palette. */
.ccs-v2-live.ccs-cms-layout #ccsPageContent,.ccs-v2-live.ccs-website-requests #ccsPageContent{min-width:0;--cms-border:var(--line,#303237);--cms-panel:var(--panel,#191a1f);--cms-bg:var(--bg,#101114);--cms-text:var(--ink,#edf0f5);--cms-muted:var(--muted,#a4aab6);--cms-accent:var(--blue,#f97316)}
.ccs-cms-layout .cms-head,.ccs-website-requests .web-intake-head,.ccs-website-requests .web-review-title{margin:0 0 18px;gap:16px;align-items:center}
.ccs-cms-layout .cms-head h1,.ccs-website-requests :is(.web-intake-head,.web-review-title) h1{font-size:clamp(22px,3vw,28px);line-height:1.2;margin:0 0 7px;font-weight:750}
.ccs-cms-layout .cms-head p,.ccs-website-requests .web-intake-head p{color:var(--cms-muted);margin:0;line-height:1.5}
.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-kpis>div,.ccs-v2-live.ccs-website-requests #ccsPageContent .web-intake-stats a{background:var(--cms-panel);border:1px solid var(--cms-border);border-radius:12px;padding:16px 18px;color:var(--cms-text)}
.ccs-cms-layout .cms-kpis strong,.ccs-website-requests .web-intake-stats strong{font-size:26px;font-weight:750;line-height:1.3;margin:5px 0}
.ccs-cms-layout .cms-kpis small{font-size:12px;color:var(--cms-muted)}
.ccs-cms-layout .cms-tabs{gap:8px;padding-bottom:12px;margin:16px 0;border-bottom:1px solid var(--cms-border)}
.ccs-cms-layout .cms-tabs a{border:1px solid var(--cms-border);background:var(--cms-panel);font-size:13px;font-weight:650;padding:10px 16px;border-radius:9px;color:var(--cms-text)}
.ccs-cms-layout .cms-tabs a[aria-current=page]{background:var(--cms-accent);border-color:var(--cms-accent);color:#fff}
.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-editor{padding:clamp(16px,2.8vw,26px)!important;margin:0 0 18px;border-radius:14px;border:1px solid var(--cms-border);background:var(--cms-panel)}
.ccs-cms-layout .cms-editor summary{cursor:pointer;font-weight:750;font-size:18px;display:flex;gap:10px;align-items:baseline;flex-wrap:wrap;padding:0 0 18px;border-bottom:1px solid var(--cms-border);margin-bottom:20px;list-style:none}
.ccs-cms-layout .cms-editor summary::before{content:'▾';color:var(--cms-accent)}
.ccs-cms-layout .cms-editor summary small{font-size:12px;font-weight:400;color:var(--cms-muted)}
.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-fields,.ccs-cms-layout .fb-sync-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 24px;align-items:start}
.ccs-cms-layout .cms-fields>div,.ccs-cms-layout .fb-sync-fields>div{min-width:0;display:flex;flex-direction:column;gap:7px}
.ccs-v2-live.ccs-cms-layout #ccsPageContent :is(.cms-fields,.fb-sync-fields) label,.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.web-intake-filters,.web-review-grid,#booking-vehicle-dialog) label{display:block;font-size:13px;font-weight:650;color:var(--cms-text);line-height:1.45;margin:0 0 5px;white-space:normal}
.ccs-v2-live.ccs-cms-layout #ccsPageContent :is(.cms-fields,.fb-sync-fields,.cms-filter) :is(input,select,textarea):not([type=checkbox]):not([type=hidden]),.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.web-intake-filters,.web-review-grid,#booking-vehicle-dialog) :is(input,select,textarea):not([type=checkbox]):not([type=hidden]):not([type=radio]){display:block;width:100%!important;max-width:none!important;min-width:0;min-height:43px;height:auto;padding:10px 12px;border-radius:9px;border:1px solid var(--cms-border);background:var(--cms-bg);color:var(--cms-text);font:inherit;font-size:14px;box-sizing:border-box;margin:0}
.ccs-v2-live.ccs-website-requests #ccsPageContent :is(.web-intake-filters,.web-review-grid,#booking-vehicle-dialog) label :is(input,select,textarea):not([type=checkbox]):not([type=hidden]):not([type=radio]){margin-top:7px}
.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-fields textarea,.ccs-v2-live.ccs-website-requests #ccsPageContent .web-review-grid textarea{min-height:110px;resize:vertical}
.ccs-cms-layout .cms-fields input[type=file]::file-selector-button{border:0;background:var(--cms-panel);color:var(--cms-text);font-weight:650;padding:7px 12px;border-radius:6px;margin-right:10px;cursor:pointer}
.ccs-v2-live.ccs-cms-layout #ccsPageContent input[type=checkbox],.ccs-v2-live.ccs-website-requests #ccsPageContent input[type=checkbox]{display:inline-block;width:17px!important;height:17px;min-height:0;margin:0 7px 0 0;vertical-align:middle;accent-color:var(--cms-accent)}
.ccs-cms-layout .cms-fields label:has(input[type=checkbox]){background:var(--cms-bg);border:1px solid var(--cms-border);padding:12px;border-radius:9px;cursor:pointer}
.ccs-cms-layout .cms-guide{color:var(--cms-muted);font-size:12px;line-height:1.5;overflow-wrap:anywhere}
.ccs-cms-layout .cms-current-media{padding:8px;background:var(--cms-bg);border-radius:6px}
.ccs-cms-layout .cms-results{padding:16px!important;background:var(--cms-panel);border:1px solid var(--cms-border)}
.ccs-cms-layout .cms-card{background:var(--cms-panel);border:1px solid var(--cms-border);box-shadow:0 4px 12px #0000000c}
.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-card .cms-photo{height:180px;object-fit:contain;background:var(--cms-bg)}
.ccs-cms-layout .cms-card .cms-status{font-weight:650;padding:5px 10px;z-index:1}
.ccs-cms-layout .cms-card-body{padding:16px;gap:5px}
.ccs-cms-layout .cms-card-body .actions{display:flex;flex-wrap:wrap;gap:8px;padding-top:10px;align-items:center;margin-top:auto}
.ccs-cms-layout .cms-card-body .actions form{margin:0;display:inline-flex;min-width:0}
.ccs-cms-layout .cms-card-body :is(.btn,button),.ccs-cms-layout .cms-editor .actions :is(.btn,button){font-size:13px;min-height:38px;display:inline-flex;align-items:center;justify-content:center;padding:9px 13px;border-radius:8px;white-space:nowrap}
.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-delete{color:#e66b73;border:1px solid #b84c535c;background:#b84c5314}
.ccs-v2-live.ccs-cms-layout #ccsPageContent .cms-delete:hover{background:#b84c5329}
.ccs-cms-layout .cms-feedback{border:1px solid #1a9b6b66;background:#1a9b6b15;border-radius:10px;padding:12px 16px;margin:0 0 15px;color:var(--cms-text)}
.ccs-cms-layout .cms-feedback-error{border-color:#df626266;background:#df626211}
.ccs-cms-layout [aria-busy=true]{opacity:.65;cursor:progress}
.ccs-v2-live.ccs-website-requests #ccsPageContent .web-intake-stats{grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:12px;margin:18px 0}
.ccs-website-requests .web-intake-stats a:hover{border-color:var(--cms-accent)!important}
.ccs-v2-live.ccs-website-requests #ccsPageContent .web-intake-filters{gap:14px;align-items:end}
.ccs-website-requests .web-request-split{display:grid;grid-template-columns:minmax(0,2fr) minmax(255px,1fr);gap:14px;align-items:start}
.ccs-v2-live.ccs-website-requests #ccsPageContent .web-intake-table{min-width:0;max-height:none;overflow:auto;padding:0!important;border-radius:12px}
.ccs-website-requests .web-intake-table table{width:100%;min-width:650px;border-collapse:collapse}
.ccs-website-requests .web-intake-table :is(td,th){padding:12px 14px;vertical-align:top;border-bottom:1px solid var(--cms-border);white-space:normal}
.ccs-website-requests .web-intake-table th{background:var(--cms-panel);font-size:12px;color:var(--cms-muted);text-align:left}
.ccs-website-requests .web-status-actions{display:flex;flex-wrap:wrap;align-items:center;gap:6px}
.ccs-website-requests .web-status-actions>span{font-size:12px;color:var(--cms-muted);width:100%;text-transform:capitalize}
.ccs-website-requests .web-request-panel{padding:18px!important;min-width:0;overflow-wrap:anywhere;border-radius:12px}
.ccs-website-requests .web-request-panel h2{margin:0 0 12px;font-size:18px}
.ccs-website-requests .web-request-panel dl{margin:0;display:grid;gap:6px}
.ccs-website-requests .web-request-panel dt{font-size:12px;color:var(--cms-muted);margin-top:9px;font-weight:650}
.ccs-website-requests .web-request-panel dd{margin:0;padding-bottom:10px;border-bottom:1px solid var(--cms-border)}
.ccs-website-requests .web-review-grid{gap:16px;align-items:start}
.ccs-website-requests .web-review-grid .card{padding:18px!important;min-width:0;border-radius:12px}
.ccs-website-requests .web-review-grid form{display:grid;gap:12px;min-width:0}
.ccs-website-requests .web-review-grid .fields{display:grid;gap:14px}
.ccs-website-requests .web-review-grid p{overflow-wrap:anywhere}
@media(max-width:1000px){.ccs-website-requests .web-request-split{grid-template-columns:minmax(0,1fr)}}
@media(max-width:650px){.ccs-v2-live.ccs-cms-layout #ccsPageContent :is(.cms-fields,.fb-sync-fields){grid-template-columns:minmax(0,1fr);gap:15px}.ccs-cms-layout .cms-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}.ccs-cms-layout .cms-editor{padding:14px!important}.ccs-cms-layout .cms-results{padding:10px!important}.ccs-website-requests .web-review-grid{grid-template-columns:minmax(0,1fr)}}
</style>
