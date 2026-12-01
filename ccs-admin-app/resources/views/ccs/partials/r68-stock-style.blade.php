{{-- CCS R68: stock-only responsive layout, independent of global grid decorators --}}
<style id="ccs-r68-stock-style">
#ccsPageContent .r68-page{display:grid;gap:16px;min-width:0;max-width:100%;color:var(--ink,var(--text,#e4e4e7));--r68-line:var(--line,#37373c);--r68-panel:var(--panel,#18181b);--r68-bg:var(--bg,#101012);--r68-muted:var(--muted,#a1a1aa)}
#ccsPageContent .r68-page .card{margin:0;min-width:0;max-width:100%;box-sizing:border-box}
#ccsPageContent .r68-page .stock-split{display:grid!important;grid-template-columns:minmax(0,1fr)!important;gap:16px!important;align-items:start}
#ccsPageContent .r68-page .stock-left{display:grid!important;min-width:0;width:100%!important;gap:16px}
#ccsPageContent .r68-page .stock-detail-panel{position:static!important;min-width:0!important;width:100%!important;max-width:none!important}
#ccsPageContent .r68-page .stock-detail-list{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr));gap:0 16px}
#ccsPageContent .r68-page .stock-detail-row{min-width:0;overflow-wrap:anywhere;gap:8px}
#ccsPageContent .r68-page .stock-detail-row b{min-width:0;overflow-wrap:anywhere;text-align:end}
#ccsPageContent .r68-page .stock-chart-wrap{max-width:100%;overflow-x:auto}
#ccsPageContent .r68-page .r68-table-wrap{width:100%;max-width:100%;min-width:0;box-sizing:border-box;container-type:inline-size;border:1px solid var(--r68-line);border-radius:13px;overflow:hidden;background:var(--r68-panel)}
#ccsPageContent .r68-page table.r68-table{display:table!important;width:100%!important;min-width:0!important;max-width:100%!important;border:0!important;border-collapse:separate!important;border-spacing:0!important;table-layout:fixed!important;font-size:13px!important;line-height:1.4!important;color:inherit}
#ccsPageContent .r68-page table.r68-table :is(thead,tbody){width:auto!important}
#ccsPageContent .r68-page table.r68-table tr{display:table-row!important}
#ccsPageContent .r68-page table.r68-table :is(th,td){display:table-cell!important;vertical-align:middle!important;box-sizing:border-box;min-width:0!important;max-width:none!important;border:0!important;border-inline-end:1px solid var(--r68-line)!important;border-bottom:1px solid var(--r68-line)!important;padding:10px 8px!important;white-space:normal!important;overflow-wrap:anywhere!important;word-break:normal!important;overflow:visible!important;font-size:13px!important;line-height:1.4!important;text-align:start;background:transparent!important}
#ccsPageContent .r68-page table.r68-table :is(th,td):last-child{border-inline-end:0!important}
#ccsPageContent .r68-page table.r68-table tbody tr:last-child td{border-bottom:0!important}
#ccsPageContent .r68-page table.r68-table thead th{background:color-mix(in srgb,var(--r68-panel) 90%,var(--ink,#c4c4c8))!important;color:var(--r68-muted)!important;font-size:12px!important;font-weight:700!important;letter-spacing:0!important;text-transform:none!important}
#ccsPageContent .r68-page table.r68-table tbody tr:nth-child(even) td{background:color-mix(in srgb,var(--r68-panel) 97%,var(--ink,#c4c4c8))!important}
#ccsPageContent .r68-page table.r68-table tbody tr:hover td,#ccsPageContent .r68-page table.r68-table tbody tr.row-selected td{background:color-mix(in srgb,var(--r68-panel) 93%,var(--ink,#c4c4c8))!important}
#ccsPageContent .r68-page table.r68-table td :is(b,strong,small,span){max-width:100%;white-space:normal;overflow-wrap:anywhere}
#ccsPageContent .r68-page table.r68-table td small{display:block;color:var(--r68-muted);font-size:12px!important}
#ccsPageContent .r68-page table.r68-inventory-table :is(th,td):nth-child(1){width:14%}
#ccsPageContent .r68-page table.r68-inventory-table :is(th,td):nth-child(2){width:7%}
#ccsPageContent .r68-page table.r68-inventory-table :is(th,td):nth-child(3){width:9%}
#ccsPageContent .r68-page table.r68-inventory-table :is(th,td):nth-child(4){width:9%}
#ccsPageContent .r68-page table.r68-inventory-table :is(th,td):nth-child(5){width:8%}
#ccsPageContent .r68-page table.r68-inventory-table :is(th,td):nth-child(6){width:6%}
#ccsPageContent .r68-page table.r68-inventory-table :is(th,td):nth-child(7){width:5%}
#ccsPageContent .r68-page table.r68-inventory-table :is(th,td):nth-child(8),#ccsPageContent .r68-page table.r68-inventory-table :is(th,td):nth-child(9){width:11%}
#ccsPageContent .r68-page table.r68-inventory-table :is(th,td):nth-child(10){width:10%}
#ccsPageContent .r68-page table.r68-inventory-table :is(th,td):nth-child(11){width:10%}
#ccsPageContent .r68-page table.r68-table .r68-number{text-align:end;font-variant-numeric:tabular-nums}
#ccsPageContent .r68-page .r68-status{display:inline-flex;align-items:center;gap:5px;max-width:100%;min-width:0;box-sizing:border-box;font-size:12px!important;font-weight:700;line-height:1.3;padding:5px 7px;border-radius:999px;white-space:normal;overflow-wrap:normal!important;border:1px solid transparent}
#ccsPageContent .r68-page .r68-status::before{content:'';width:6px;height:6px;border-radius:50%;background:currentColor;flex:none}
#ccsPageContent .r68-page .r68-status.in{background:rgba(22,163,74,.12);color:#78dba3;border-color:rgba(22,163,74,.25)}
#ccsPageContent .r68-page .r68-status.low{background:rgba(217,119,6,.13);color:#f3bd70;border-color:rgba(217,119,6,.27)}
#ccsPageContent .r68-page .r68-status.out{background:rgba(220,38,38,.13);color:#ffa3a3;border-color:rgba(220,38,38,.27)}
#ccsPageContent .r68-page .r68-status.inactive{background:rgba(128,128,128,.12);color:var(--r68-muted)}
#ccsPageContent .r68-page .r68-restock-btn{display:inline-flex!important;align-items:center;justify-content:center;gap:5px;box-sizing:border-box;min-width:0!important;max-width:100%!important;min-height:34px!important;padding:7px 8px!important;border:1px solid var(--r68-line)!important;background:var(--r68-panel)!important;color:inherit!important;border-radius:9px!important;font-size:12px!important;font-weight:700!important;white-space:normal!important;text-align:center;line-height:1.3!important;box-shadow:none!important;text-decoration:none!important}
#ccsPageContent .r68-page .r68-restock-btn:hover,#ccsPageContent .r68-page .r68-restock-btn:focus-visible{border-color:var(--accent,#f97316)!important;color:var(--accent,#f97316)!important}
#ccsPageContent .r68-page .r68-restock-btn svg{width:14px;height:14px;flex:none;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
#ccsPageContent .r68-page .r68-report,#ccsPageContent .r68-page .r68-receive{padding:clamp(12px,2vw,24px);display:grid;gap:16px}
#ccsPageContent .r68-page .r68-receive{max-width:820px;width:100%}
#ccsPageContent .r68-page .r68-receive-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
#ccsPageContent .r68-page .r68-receive-head h2{margin:0 0 5px}
#ccsPageContent .r68-page .r68-receive form{display:grid;gap:12px;min-width:0}
#ccsPageContent .r68-page .r68-receive :is(input:not([type=checkbox]),textarea){box-sizing:border-box;width:100%;max-width:100%;min-width:0}
#ccsPageContent .r68-page .r68-confirm{display:flex;align-items:flex-start;gap:9px;line-height:1.5}
#ccsPageContent .r68-page .r68-confirm input{width:auto!important;flex:none;margin-top:4px}
#ccsPageContent .r68-page .r68-preview-qty{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:12px;border:1px solid var(--r68-line);border-radius:10px;background:var(--r68-bg)}
#ccsPageContent .r68-page .r68-preview-qty strong{font-size:22px;color:var(--accent,#f97316);font-variant-numeric:tabular-nums}
#ccsPageContent .r68-page .r68-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px}
#ccsPageContent .r68-page .r68-kpis-three{grid-template-columns:repeat(3,minmax(0,1fr))}
#ccsPageContent .r68-page .r68-kpis>div{display:grid;gap:8px;border:1px solid var(--r68-line);border-radius:12px;padding:14px;background:var(--r68-bg);min-width:0;overflow-wrap:anywhere}
#ccsPageContent .r68-page .r68-kpis small{color:var(--r68-muted);font-size:13px}
#ccsPageContent .r68-page .r68-kpis strong{font-size:clamp(18px,2vw,26px);font-variant-numeric:tabular-nums}
#ccsPageContent .r68-page .r68-in-text{color:#67d8a0;font-weight:700}
#ccsPageContent .r68-page .r68-out-text{color:#f49191;font-weight:700}
#ccsPageContent .r68-page .r68-filter{display:grid;grid-template-columns:minmax(120px,1fr) minmax(150px,2fr) minmax(110px,1fr) auto;align-items:end;gap:12px}
#ccsPageContent .r68-page .r68-filter label{display:grid;gap:6px;margin:0;min-width:0}
#ccsPageContent .r68-page .r68-filter :is(input,select){width:100%;max-width:100%;min-width:0;box-sizing:border-box}
#ccsPageContent .r68-page :is(.r68-datebar,.r68-pagination){display:flex;gap:10px;align-items:center;justify-content:space-between;flex-wrap:wrap}
#ccsPageContent .r68-page .r68-warning{padding:12px;border:1px solid #b57937;border-radius:10px;background:rgba(217,119,6,.10);color:inherit}
#ccsPageContent .r68-page .r68-success{padding:12px;border:1px solid #248650;border-radius:10px;background:rgba(22,163,74,.10);color:inherit}
html[data-ccs-theme=light] #ccsPageContent .r68-page :is(.r68-in-text,.r68-status.in){color:#166534}
html[data-ccs-theme=light] #ccsPageContent .r68-page :is(.r68-out-text,.r68-status.out){color:#b91c1c}
html[data-ccs-theme=light] #ccsPageContent .r68-page .r68-status.low{color:#92400e}
@container (max-width:1080px){
#ccsPageContent .r68-page table.r68-inventory-table{display:block!important;table-layout:auto!important}
#ccsPageContent .r68-page table.r68-inventory-table thead{display:none!important}
#ccsPageContent .r68-page table.r68-inventory-table tbody{display:grid!important;gap:0}
#ccsPageContent .r68-page table.r68-inventory-table tbody tr{display:grid!important;grid-template-columns:repeat(4,minmax(0,1fr));padding:10px 12px;border-bottom:1px solid var(--r68-line);gap:4px}
#ccsPageContent .r68-page table.r68-inventory-table tbody tr:last-child{border-bottom:0}
#ccsPageContent .r68-page table.r68-inventory-table tbody td{display:block!important;width:auto!important;min-width:0!important;border:0!important;padding:7px 5px!important;text-align:start!important;background:transparent!important}
#ccsPageContent .r68-page table.r68-inventory-table tbody td[data-label]::before{content:attr(data-label);display:block;color:var(--r68-muted);font-size:11px;font-weight:600;margin-bottom:4px;line-height:1.3}
#ccsPageContent .r68-page table.r68-inventory-table tbody td:first-child{grid-column:span 2}
#ccsPageContent .r68-page table.r68-inventory-table tbody td:last-child{grid-column:span 1}
#ccsPageContent .r68-page table.r68-inventory-table tbody .r68-empty-row td{grid-column:1/-1}
}
@container (max-width:650px){
#ccsPageContent .r68-page table.r68-inventory-table tbody tr{grid-template-columns:repeat(2,minmax(0,1fr))}
#ccsPageContent .r68-page table.r68-inventory-table tbody td:first-child{grid-column:1/-1}
#ccsPageContent .r68-page table.r68-movement-table{display:block!important;table-layout:auto!important}
#ccsPageContent .r68-page table.r68-movement-table thead{display:none!important}
#ccsPageContent .r68-page table.r68-movement-table tbody{display:grid!important}
#ccsPageContent .r68-page table.r68-movement-table tbody tr{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr));gap:4px;padding:10px;border-bottom:1px solid var(--r68-line)}
#ccsPageContent .r68-page table.r68-movement-table tbody td{display:block!important;width:auto!important;border:0!important;background:transparent!important}
#ccsPageContent .r68-page table.r68-movement-table tbody td[data-label]::before{content:attr(data-label);display:block;color:var(--r68-muted);font-size:11px;margin-bottom:4px}
#ccsPageContent .r68-page table.r68-movement-table tbody td:last-child{grid-column:1/-1}
}
@media(max-width:1000px){#ccsPageContent .r68-page .r68-filter{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:650px){#ccsPageContent .r68-page .r68-kpis,#ccsPageContent .r68-page .r68-kpis-three{grid-template-columns:repeat(2,minmax(0,1fr))}#ccsPageContent .r68-page .r68-filter{grid-template-columns:1fr}#ccsPageContent .r68-page .r68-kpis>div{padding:10px}}
@media print{#ccsPageContent .r68-page :is(.r68-filter,.r68-datebar,.r68-restock-btn,.actions){display:none!important}}
</style>
