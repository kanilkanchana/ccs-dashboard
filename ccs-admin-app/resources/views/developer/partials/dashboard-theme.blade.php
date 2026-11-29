<style>
.dev-shell{--ccs-panel:#0b1817;--ccs-line:#193330;--ccs-accent:#20c997;background:#081211;color:#e2e8f0}
.dev-side,.dev-shell .dev-card,.dev-shell .dev-dialog{background:var(--ccs-panel);border-color:var(--ccs-line)}
.dev-side{gap:14px;padding:18px 14px}
.dev-side nav{gap:3px}
.dev-side a{display:inline-block;padding:5px 8px;border-radius:5px}
.dev-side a:hover,.dev-side a:focus-visible{background:#132725;color:#a7f3d0}
.dev-shell .dev-main{padding:clamp(14px,2vw,24px)}
.dev-shell .dev-main:has(.db-workbench){padding:0}
.dev-shell .dev-head{margin-bottom:14px}
.dev-shell .dev-card{padding:16px;margin-bottom:12px}
.dev-shell input,.dev-shell select,.dev-shell textarea{background:#081211;border-color:#2e524c}
.dev-shell th,.dev-shell td{border-color:var(--ccs-line)}
.dev-shell th,.dev-shell .dev-dialog header,.dev-shell .dev-dialog footer{background:#0e1f1d}
.dev-shell button,.dev-shell .dev-btn{padding:7px 12px}
.dev-shell button:focus-visible,.dev-shell a:focus-visible{outline:2px solid #60a5fa;outline-offset:2px}
.ccs-team-table button{white-space:nowrap}
.ccs-team-actions{display:flex;flex-wrap:wrap;gap:6px}
.ccs-team-state{display:inline-block;border-radius:5px;padding:2px 6px;background:#17342d;color:#a7f3d0;font-size:.85em}
.ccs-team-state[data-disabled]{background:#252e38;color:#cbd5e1}
.dev-shell .ccs-remove{background:#451e25;color:#fecaca}
.dev-shell .ccs-compact-dialog{inset:0;margin:auto;width:min(540px,calc(100% - 24px));height:auto;max-height:calc(100dvh - 24px)}
.dev-shell .ccs-compact-dialog form{max-height:calc(100dvh - 28px)}
.ccs-permissions details{padding:10px 0}
.ccs-permissions summary{padding:0}
.ccs-permissions label{margin:3px 0}
.ccs-permissions .dev-actions{margin:10px 0}
</style>
