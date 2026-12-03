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
/* R87 compact explorer */
.db-grid tr.r92-linked-row td{background:#d7a9211a;box-shadow:inset 0 1px #d6aa46,inset 0 -1px #d6aa46}
.db-grid tr.r92-linked-row td.r92-linked-cell{background:#745412;color:#fff!important;outline:2px solid #ffcf40;outline-offset:-2px;box-shadow:inset 0 0 0 1px #ffcf40}

.db-workbench .db-grid table{min-width:0;border-collapse:separate;border-spacing:0}
.db-workbench .db-grid td,.db-workbench .db-grid th{padding:9px 11px;line-height:1.45;vertical-align:middle;white-space:nowrap!important;overflow:hidden;text-overflow:ellipsis;overflow-wrap:normal!important;word-break:normal!important}
.db-workbench .db-grid td{height:42px;border-right:1px solid var(--db-line);border-bottom:1px solid var(--db-line)}
.db-workbench .db-grid th{position:sticky;top:0;z-index:1;white-space:nowrap!important}
.db-workbench .db-grid td .db-cell-edit{white-space:nowrap!important;overflow:hidden;text-overflow:ellipsis;overflow-wrap:normal!important;word-break:normal!important}
.db-grid td:has(.db-cell-editor){overflow:visible;white-space:normal!important}
.db-grid .db-cell-editor{min-width:0!important;max-width:100%;min-height:2em}
.r87-hide-column{font-size:11px;padding:4px 6px;margin-right:4px}.r87-delete-link{display:inline-block;margin-left:5px;color:#fca5a5!important;font-size:11px;text-decoration:underline;cursor:pointer}
.r87-table-tab{display:none}
@media(min-width:801px){
.db-workbench:not(.r87-tables-pinned){position:relative;grid-template-columns:46px minmax(0,1fr)}
.db-workbench:not(.r87-tables-pinned) .db-objects{width:46px;min-width:46px;padding:7px 3px;position:relative;z-index:12;overflow:hidden;box-shadow:5px 0 15px #0003}
.db-workbench:not(.r87-tables-pinned) .db-objects>:not(.r87-table-tab){visibility:hidden}
.db-workbench:not(.r87-tables-pinned) .db-objects:is(:hover,:focus-within){width:clamp(210px,var(--db-sidebar,280px),min(550px,65vw));padding:16px;overflow:visible;background:var(--db-panel);box-shadow:8px 0 30px #0009}
.db-workbench:not(.r87-tables-pinned) .db-objects:is(:hover,:focus-within)>*{visibility:visible}
.r87-table-tab{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px;padding:8px 4px;margin:0 0 10px;background:var(--db-raised);color:#a7f3d0;border:1px solid var(--db-line);font-size:11px;white-space:nowrap;min-width:36px;align-self:flex-start}
.db-workbench:not(.r87-tables-pinned) .db-objects:not(:hover):not(:focus-within) .r87-table-tab span:last-child{writing-mode:vertical-rl}
.db-activity:not(:hover):not(:focus-within) ol{max-height:20px;overflow:hidden;opacity:.65}
.db-activity:hover ol,.db-activity:focus-within ol{max-height:130px;overflow:auto}
}
@media(max-width:800px){.db-workbench .db-grid{max-height:60vh}.db-objects{width:auto}}
</style>
