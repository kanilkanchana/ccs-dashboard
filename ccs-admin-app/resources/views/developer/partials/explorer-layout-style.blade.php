<style>
.db-workbench .db-menu{display:flex;flex-wrap:wrap;gap:2px;padding:4px 10px;border-top:1px solid var(--db-line);border-bottom:1px solid var(--db-line)}
.db-menu details{position:relative}
.db-menu summary{padding:4px 9px;cursor:pointer;list-style:none;border-radius:4px}
.db-menu details[open] summary,.db-menu summary:hover{background:#163430;color:#a7f3d0}
.db-menu details>div{position:absolute;z-index:5;top:100%;left:0;min-width:200px;padding:5px;border:1px solid #31514d;border-radius:6px;background:#112523;box-shadow:0 8px 24px #0007}
.db-workbench .db-menu details:is(:nth-child(n+6))>div{left:auto;right:0}
.db-workbench .db-menu button,.db-menu a{display:block;width:100%;padding:5px 9px;background:transparent;color:#e2e8f0;text-decoration:none;text-align:left;font-size:12px;font-weight:500}
.db-menu button:hover,.db-menu a:hover{background:#193c34}
.db-menu-help{width:min(235px,75vw);padding:10px!important;font-size:12px}
.db-layout-controls{display:flex;align-items:center;gap:5px}
.db-layout-controls output{min-width:4ch;text-align:center}
.db-panel-grip,.db-column-grip{touch-action:none;cursor:col-resize;outline-offset:-2px}
.db-objects{position:relative;min-width:0}
.db-panel-grip{position:absolute;inset:0 -4px 0 auto;width:8px;z-index:2}
.db-column-grip{position:absolute;inset:0 0 0 auto;width:9px}
.db-panel-grip:hover,.db-panel-grip:focus-visible,.db-column-grip:hover,.db-column-grip:focus-visible{background:#20c99780}
.db-workbench .db-grid table{font-size:calc(14px * var(--db-zoom,1))}
.db-workbench .db-grid th{font-size:.9em;padding-right:13px}
.db-workbench .db-grid td,.db-workbench .db-grid th{min-width:0;max-width:none}
.db-grid table[data-sized] td,.db-grid table[data-sized] th{overflow-wrap:anywhere;white-space:normal}
.db-activity{border-top:1px solid var(--db-line);padding:5px 10px;font:11px/1.45 ui-monospace,monospace}
.db-activity ol{margin:4px 0 0;padding:0 0 0 24px;max-height:68px;overflow:auto}
.db-activity summary{cursor:pointer;padding:0;color:#a7f3d0}
.db-status-context{display:flex;gap:6px;flex-wrap:wrap}
@media(min-width:761px){.db-workbench{grid-template-columns:min(var(--db-sidebar,280px),40%) minmax(0,1fr)}}
@media(max-width:760px){.db-panel-grip{display:none}}
</style>
