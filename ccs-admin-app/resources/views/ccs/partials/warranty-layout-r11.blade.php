<style>
/* R11: scoped V2 warranty layout; do not modify the shared original stylesheet. */
#ccsPageContent .r11-warranty {--w-bg:var(--v2-bg,var(--bg));--w-panel:var(--v2-panel,var(--panel));--w-line:var(--v2-line,var(--line));--w-ink:var(--v2-ink,var(--ink));--w-muted:var(--v2-muted,var(--muted));--w-accent:#f97316;display:grid;gap:22px;min-width:0;color:var(--w-ink);line-height:1.5}
#ccsPageContent .r11-warranty :is(h1,h2,h3,p){overflow-wrap:anywhere}
#ccsPageContent .r11-warranty .r11-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap}
#ccsPageContent .r11-warranty .r11-head h1{font-size:clamp(23px,2.2vw,31px);font-weight:750;letter-spacing:-.6px;line-height:1.2;margin:5px 0 6px;color:var(--w-ink)}
#ccsPageContent .r11-warranty .r11-kicker{display:block;font-size:11px;font-weight:800;letter-spacing:.12em;color:var(--w-accent);text-transform:uppercase}
#ccsPageContent .r11-warranty :is(.r11-desc,.r11-section-note){color:var(--w-muted);font-size:14px;margin:0;line-height:1.5}
#ccsPageContent .r11-warranty .r11-actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
#ccsPageContent .r11-warranty :is(.r11-actions,.r11-filter-actions,.r11-empty,.r11-section-head) :is(.btn,button){margin:0;min-height:40px;font-size:13px;line-height:1.35;white-space:normal;border-radius:8px;padding:9px 13px}
#ccsPageContent .r11-warranty .r11-primary{background:#f97316!important;border-color:#f97316!important;color:#18110a!important;font-weight:750}
#ccsPageContent .r11-warranty .r11-section-head{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin:0 0 12px}
#ccsPageContent .r11-warranty :is(.r11-section-head,.r11-panel) h2{font-size:17px;line-height:1.3;margin:0 0 3px;font-weight:700;color:var(--w-ink)}
#ccsPageContent .r11-warranty .r11-type-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
#ccsPageContent .r11-warranty .r11-type{min-width:0;display:flex;flex-direction:column;align-items:flex-start;gap:10px;padding:17px;border:1px solid var(--w-line);background:var(--w-panel);border-radius:12px;text-decoration:none;color:var(--w-ink);transition:border-color .15s,background .15s}
#ccsPageContent .r11-warranty .r11-type:hover{border-color:var(--w-accent);background:color-mix(in srgb,var(--w-panel) 96%,var(--w-accent))}
#ccsPageContent .r11-warranty .r11-type:focus-visible{outline:2px solid var(--w-accent);outline-offset:2px}
#ccsPageContent .r11-warranty .r11-type-top{display:flex;align-items:center;justify-content:space-between;width:100%}
#ccsPageContent .r11-warranty .r11-icon{display:grid;place-items:center;width:40px;height:40px;border-radius:10px;background:color-mix(in srgb,var(--w-accent) 12%,var(--w-panel));color:var(--w-accent);flex:none}
#ccsPageContent .r11-warranty svg.r11-svg{display:block;width:21px;height:21px;fill:none;stroke:currentColor;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round}
#ccsPageContent .r11-warranty .r11-type strong{font-size:16px;line-height:1.35}
#ccsPageContent .r11-warranty .r11-type p{font-size:13px;color:var(--w-muted);margin:0;line-height:1.45}
#ccsPageContent .r11-warranty .r11-type .r11-type-link{margin-top:auto;padding-top:5px;font-size:13px;color:var(--w-accent);font-weight:650}
#ccsPageContent .r11-warranty .r11-panel{background:var(--w-panel);border:1px solid var(--w-line);border-radius:12px;padding:clamp(14px,1.8vw,22px);min-width:0}
#ccsPageContent .r11-warranty .warranty-toolbar{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;align-items:start}
#ccsPageContent .r11-warranty .warranty-toolbar>div{min-width:0;width:100%}
#ccsPageContent .r11-warranty .r11-field{min-width:0}
#ccsPageContent .r11-warranty :is(.r11-field,.r10-grid,.r10-target) label{display:block;margin:0 0 6px;font-size:13px;font-weight:650;color:var(--w-ink)}
#ccsPageContent .r11-warranty :is(.r11-field,.r10-grid,.r10-target) :is(input:not([type=hidden]):not([type=checkbox]),select){display:block;width:100%;min-width:0;max-width:100%;height:43px;padding:9px 11px;border:1px solid var(--w-line);border-radius:8px;background:var(--w-bg);color:var(--w-ink);font-size:14px;line-height:1.35;box-shadow:none}
#ccsPageContent .r11-warranty :is(input,select,textarea):focus-visible{outline:2px solid var(--w-accent);outline-offset:2px}
#ccsPageContent .r11-warranty .r11-field-help{display:block;color:var(--w-muted);font-size:12px;margin-top:6px;line-height:1.4}
#ccsPageContent .r11-warranty #warrantyCustomerResults{max-height:240px;overflow:auto;margin-top:8px;border:1px solid var(--w-line);border-radius:8px;padding:6px;background:var(--w-bg)}
#ccsPageContent .r11-warranty #warrantyCustomerResults[hidden]{display:none!important}
#ccsPageContent .r11-warranty #warrantyCustomerResults button{white-space:normal;overflow-wrap:anywhere;font-size:13px}
#ccsPageContent .r11-warranty .r11-filter-actions{display:flex;justify-content:flex-end;gap:8px;align-items:center;flex-wrap:wrap;border-top:1px solid var(--w-line);margin-top:16px;padding-top:14px}
#ccsPageContent .r11-warranty .r11-results{display:grid;gap:12px;min-width:0}
#ccsPageContent .r11-warranty .r11-results .r11-section-head{margin:0}
#ccsPageContent .r11-warranty .r11-count{border-radius:999px;border:1px solid var(--w-line);padding:4px 9px;font-size:12px;font-weight:650;color:var(--w-muted);background:var(--w-panel)}
#ccsPageContent .r11-warranty .warranty-cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,310px),1fr))!important;gap:14px;margin:0;min-width:0}
body.ccs-v2-live #ccsPageContent .r11-warranty .warranty-card{background:var(--w-panel)!important;border:1px solid var(--w-line)!important;border-radius:12px;padding:18px!important;min-width:0;overflow-wrap:anywhere;box-shadow:none}
#ccsPageContent .r11-warranty .warranty-card h2{font-size:18px;margin:10px 0 4px}
#ccsPageContent .r11-warranty .warranty-card p{margin:10px 0;font-size:14px}
#ccsPageContent .r11-warranty .warranty-card .badge{font-size:11px;padding:4px 8px;background:color-mix(in srgb,var(--w-accent) 12%,var(--w-panel));color:var(--w-ink);border:1px solid var(--w-line);white-space:normal}
#ccsPageContent .r11-warranty .warranty-facts{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px!important;margin:14px 0}
#ccsPageContent .r11-warranty .warranty-facts>div{border:1px solid var(--w-line);border-radius:8px;padding:10px;background:var(--w-bg);min-width:0}
#ccsPageContent .r11-warranty .warranty-facts small{display:block;font-size:12px;color:var(--w-muted);margin-bottom:4px}
#ccsPageContent .r11-warranty .warranty-balance{border-color:var(--w-line)}
#ccsPageContent .r11-warranty .warranty-card details{border-top:1px solid var(--w-line);padding-top:10px;margin-top:10px}
#ccsPageContent .r11-warranty .warranty-card summary{font-size:13px;font-weight:650;cursor:pointer}
#ccsPageContent .r11-warranty .r11-empty{grid-column:1/-1;min-width:0;text-align:center;display:flex;flex-direction:column;align-items:center;gap:9px;padding:clamp(25px,4vw,44px) 16px;border:1px dashed var(--w-line);border-radius:12px;background:var(--w-panel)}
#ccsPageContent .r11-warranty .r11-empty h3{font-size:17px;margin:0;font-weight:700}
#ccsPageContent .r11-warranty .r11-empty p{color:var(--w-muted);font-size:14px;margin:0;max-width:440px}
#ccsPageContent .r11-warranty .r11-empty .r11-icon{width:50px;height:50px;margin-bottom:3px}
#ccsPageContent .r11-warranty .r11-pagination{min-width:0;overflow:auto}
/* Native dialogs retain their existing IDs, actions and validation handling. */
body.ccs-v2-live #ccsPageContent .r11-warranty dialog.warranty-dialog[open]{background:var(--w-panel)!important;color:var(--w-ink)!important;border:1px solid var(--w-line)!important;border-radius:14px!important;width:min(720px,calc(100vw - 24px))!important;height:auto!important;max-height:calc(100dvh - 24px)!important;padding:0 20px 18px!important;overflow:auto!important}
body.ccs-v2-live #ccsPageContent .r11-warranty #packagesDialog[open]{width:min(1080px,calc(100vw - 24px))!important}
#ccsPageContent .r11-warranty dialog .dialog-head{position:sticky;top:0;z-index:3;background:var(--w-panel);border-bottom:1px solid var(--w-line);padding:14px 0!important;min-height:0!important;gap:10px}
#ccsPageContent .r11-warranty dialog .dialog-head h2{font-size:19px;margin:0;line-height:1.35}
#ccsPageContent .r11-warranty dialog p{font-size:13px;color:var(--w-muted)}
#ccsPageContent .r11-warranty dialog label{display:block;font-size:13px;font-weight:600;margin:11px 0 5px}
#ccsPageContent .r11-warranty dialog :is(input:not([type=checkbox]):not([type=radio]):not([type=hidden]),select,textarea){display:block;width:100%;min-width:0;max-width:100%;padding:9px 11px;min-height:40px;border-radius:8px;background:var(--w-bg);color:var(--w-ink);border:1px solid var(--w-line)}
#ccsPageContent .r11-warranty dialog input[type=checkbox]{accent-color:var(--w-accent);margin-right:6px;width:auto}
#ccsPageContent .r11-warranty dialog .editor-footer{position:sticky;bottom:0;background:var(--w-panel);border-top:1px solid var(--w-line);padding:12px 0 3px;margin-top:16px;display:flex;justify-content:flex-end;z-index:2}
body.ccs-v2-live #ccsPageContent .r11-warranty #packagesDialog .package-list{grid-template-columns:repeat(auto-fit,minmax(min(100%,245px),1fr))!important;gap:12px!important}
body.ccs-v2-live #ccsPageContent .r11-warranty #packagesDialog .package{background:var(--w-bg)!important;border-color:var(--w-line)!important;color:var(--w-ink)!important;padding:14px!important}
#ccsPageContent .r11-warranty #packagesDialog .package small{color:var(--w-muted)!important;font-size:12px}
#ccsPageContent .r11-warranty #packagesDialog .ccs-package-toolbar button[aria-pressed=true]{background:color-mix(in srgb,var(--w-accent) 16%,var(--w-panel))!important;color:var(--w-ink)!important;border-color:var(--w-accent)!important}
/* Typed-warranty and reminder screen. */
#ccsPageContent .r11-warranty.r10-warranty .r10-card{background:var(--w-panel);border:1px solid var(--w-line);padding:clamp(14px,1.8vw,22px);border-radius:12px}
#ccsPageContent .r11-warranty.r10-warranty .r10-muted{color:var(--w-muted);opacity:1;font-size:13px}
#ccsPageContent .r11-warranty.r10-warranty .r10-grid{grid-template-columns:repeat(auto-fit,minmax(min(100%,205px),1fr));gap:12px}
#ccsPageContent .r11-warranty.r10-warranty .r10-grid>button{justify-self:start;min-height:43px}
#ccsPageContent .r11-warranty.r10-warranty .r10-target{background:var(--w-bg);border-color:var(--w-line);padding:12px;border-radius:9px}
#ccsPageContent .r11-warranty.r10-warranty .r10-target label{font-size:12px}
#ccsPageContent .r11-warranty.r10-warranty .r10-tabs a{background:var(--w-panel);border-color:var(--w-line);font-size:14px;font-weight:650;color:var(--w-ink)}
#ccsPageContent .r11-warranty.r10-warranty .r10-tabs a:hover{border-color:var(--w-accent);color:var(--w-accent)}
#ccsPageContent .r11-warranty.r10-warranty .r10-panel h2{font-size:19px}
#ccsPageContent .r11-warranty.r10-warranty .r10-confirm{border:1px solid var(--w-line);border-radius:8px;padding:12px;font-size:13px;background:var(--w-bg)}
#ccsPageContent .r11-warranty.r10-warranty .r10-confirm input{accent-color:var(--w-accent)}
#ccsPageContent .r11-warranty.r10-warranty .r10-past{border-color:var(--w-line)}
@media(max-width:900px){#ccsPageContent .r11-warranty .warranty-toolbar{grid-template-columns:repeat(2,minmax(0,1fr))}#ccsPageContent .r11-warranty .r11-filter-field{grid-column:1/-1}}
@media(max-width:650px){#ccsPageContent .r11-warranty{gap:16px}#ccsPageContent .r11-warranty .r11-type-grid,#ccsPageContent .r11-warranty .warranty-toolbar{grid-template-columns:minmax(0,1fr)}#ccsPageContent .r11-warranty .r11-type{padding:14px}#ccsPageContent .r11-warranty .r11-type-top{width:100%}#ccsPageContent .r11-warranty .r11-filter-field{grid-column:auto}#ccsPageContent .r11-warranty .r11-actions{width:100%}#ccsPageContent .r11-warranty .r11-actions>*{flex:1 1 135px;text-align:center}#ccsPageContent .r11-warranty .r11-filter-actions>*{flex:1}#ccsPageContent .r11-warranty .r11-filter-actions{justify-content:stretch}}
@media(pointer:coarse){#ccsPageContent .r11-warranty :is(.r11-actions,.r11-filter-actions) :is(.btn,button){min-height:44px}}
@media(prefers-reduced-motion:reduce){#ccsPageContent .r11-warranty .r11-type{transition:none}}
</style>
