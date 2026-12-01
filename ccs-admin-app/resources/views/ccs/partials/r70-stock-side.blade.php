{{-- CCS R70: inventory layout only; preserve the R68 table, row selection and restock logic. --}}
@verbatim
<style id="ccs-r70-stock-side">
@media screen {
#ccsPageContent .r70-inventory{container-name:r70inventory;container-type:inline-size}
#ccsPageContent .r70-inventory .stock-split{display:grid!important;grid-template-columns:minmax(0,1fr)!important;gap:14px!important;align-items:start!important}
#ccsPageContent .r70-inventory .stock-left{display:contents!important}
#ccsPageContent .r70-inventory .r70-stock-table-card{grid-column:1;grid-row:1;min-width:0!important;padding:clamp(10px,1.1vw,16px)!important}
#ccsPageContent .r70-inventory .stock-detail-panel{grid-column:1;grid-row:2;position:static!important;align-self:start;min-width:0!important;padding:14px!important;max-width:100%!important}
#ccsPageContent .r70-inventory .r70-stock-chart-card{grid-column:1/-1;grid-row:3;min-width:0!important}
#ccsPageContent .r70-inventory .stock-detail-list{display:grid!important;grid-template-columns:repeat(auto-fit,minmax(min(100%,205px),1fr));gap:6px!important}
#ccsPageContent .r70-inventory .stock-detail-row{display:flex!important;align-items:baseline!important;justify-content:space-between!important;gap:8px!important;padding:8px!important;min-width:0!important;border:1px solid var(--r68-line);border-radius:8px;box-sizing:border-box;font-size:12px!important;line-height:1.4}
#ccsPageContent .r70-inventory .stock-detail-row>span{min-width:0;flex:1 1 42%;overflow-wrap:anywhere;color:var(--r68-muted)}
#ccsPageContent .r70-inventory .stock-detail-row>b{min-width:0;flex:1 1 58%;text-align:right;overflow-wrap:anywhere;white-space:normal!important;font-size:13px!important;font-variant-numeric:tabular-nums}
#ccsPageContent .r70-inventory #v2SpName{font-size:17px!important;overflow-wrap:anywhere}
#ccsPageContent .r70-inventory .r68-inventory-table .r68-restock-btn{padding:6px 7px!important;gap:4px!important;min-height:32px!important}
#ccsPageContent .r70-inventory .r68-inventory-table .r68-status{padding:4px 6px}
@container r70inventory (min-width:900px){
#ccsPageContent .r70-inventory .stock-split{grid-template-columns:minmax(0,1fr) clamp(235px,20%,300px)!important;grid-template-rows:auto minmax(0,1fr)}
#ccsPageContent .r70-inventory .stock-detail-panel{grid-column:2;grid-row:1 / span 2;position:sticky!important;top:82px!important;max-height:calc(100dvh - 104px);overflow-y:auto}
#ccsPageContent .r70-inventory .stock-detail-list{grid-template-columns:minmax(0,1fr)!important}
#ccsPageContent .r70-inventory .r70-stock-chart-card{grid-column:1;grid-row:2}
}
@container (min-width:1081px){
#ccsPageContent .r70-inventory table.r68-inventory-table :is(th,td){padding:9px 6px!important;font-size:12px!important}
#ccsPageContent .r70-inventory table.r68-inventory-table th{font-size:11px!important}
#ccsPageContent .r70-inventory table.r68-inventory-table :is(th,td):nth-child(2){width:6.5%}
#ccsPageContent .r70-inventory table.r68-inventory-table :is(th,td):nth-child(3),#ccsPageContent .r70-inventory table.r68-inventory-table :is(th,td):nth-child(4){width:8.5%}
#ccsPageContent .r70-inventory table.r68-inventory-table :is(th,td):nth-child(6){width:7.5%}
}
/* Keep the existing R68 card fallback when the TABLE container is narrow. */
#ccsPageContent .r69-stock-report .r70-print-icon{display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:7px!important}
#ccsPageContent .r69-stock-report .r70-print-icon svg{width:17px;height:17px;flex:none;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
}
</style>
@endverbatim
