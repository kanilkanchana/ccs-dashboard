<style>
@media screen {
    [data-ccs-workshop-display] {
        --ws-sidebar: clamp(170px, 15vw, 248px);
        --ws-gutter: clamp(12px, 1.35vw, 30px);
        --ws-gap: clamp(9px, 1vw, 20px);
    }

    [data-ccs-workshop-display] > .wrap > main {
        min-inline-size: 0;
        max-inline-size: none;
    }

    [data-ccs-workshop-display] #ccsPageContent,
    [data-ccs-workshop-display] #ccsPageContent :is(.card, .stock-panel, .finance-table-card) {
        min-inline-size: 0;
    }

    [data-ccs-workshop-display] #ccsPageContent :is(.table-wrap, .directory-scroll, .stock-scroll, .finance-records-scroll) {
        max-inline-size: 100%;
        overflow: auto;
        scrollbar-width: thin;
    }

    [data-ccs-workshop-display] > .wrap > main .v70-toolbar,
    [data-ccs-workshop-display] > .wrap > main .v70-language-controls {
        min-inline-size: 0;
        flex-wrap: wrap;
        row-gap: 6px;
    }

    [data-ccs-workshop-display] #ccsPageContent :is(.directory-table, .finance-records) {
        inline-size: 100%;
    }
}

@media screen and (min-width: 761px) {
    [data-ccs-workshop-display] > .wrap > aside.ccs-sidebar {
        width: var(--ws-sidebar);
        height: 100dvh;
        min-height: 0;
    }

    [data-ccs-workshop-display]:not(.ccs-pos-page) > .wrap > main {
        width: auto;
        padding: var(--ws-gutter);
    }

    [data-ccs-workshop-display] .ccs-sidebar-content {
        min-height: 0;
    }

    [data-ccs-workshop-display] #ccsPageContent :is(.stock-scroll, .directory-scroll, .finance-records-scroll) {
        max-block-size: clamp(250px, 68dvh, 1000px);
    }

    [data-ccs-workshop-display].ccs-pos-page > .wrap > main > #ccsPageContent {
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    [data-ccs-workshop-display].ccs-pos-page #posForm {
        grid-template-columns: minmax(170px, 0.78fr) minmax(0, 1.65fr) minmax(288px, 1.1fr);
        gap: 0;
        min-height: 0;
    }

    [data-ccs-workshop-display].ccs-pos-page #posForm > :is(.v70-job-queue, .v70-items-workspace, .pos-summary) {
        min-width: 0;
        min-height: 0;
        overflow: auto;
    }

    [data-ccs-workshop-display].ccs-pos-page #posForm .pos-catalog-body {
        padding: var(--ws-gap);
    }

    [data-ccs-workshop-display].ccs-pos-page #posForm .pos-product-grid {
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 142px), 1fr));
        gap: var(--ws-gap);
    }

    [data-ccs-workshop-display].ccs-pos-page #posForm .pos-cart-footer {
        padding-inline: var(--ws-gap);
    }
}

@media screen and (min-width: 1500px) {
    [data-ccs-workshop-display].ccs-pos-page #posForm {
        grid-template-columns: clamp(235px, 17vw, 330px) minmax(0, 1fr) clamp(345px, 24vw, 470px);
    }
}

@media screen and (min-width: 1051px) and (max-height: 820px) {
    [data-ccs-workshop-display] .ccs-sidebar .ccs-sidebar-brand {
        padding-block: 12px;
    }

    [data-ccs-workshop-display] .ccs-sidebar a.ccs-section-link {
        padding-block: 7px;
    }

    [data-ccs-workshop-display].ccs-pos-page #posForm :is(.pos-cart-header, .pos-cart-footer) {
        padding-block: 8px;
    }

    [data-ccs-workshop-display].ccs-pos-page #posForm .pos-cart-footer {
        gap: 6px;
    }

    [data-ccs-workshop-display].ccs-pos-page #posForm .pos-product-card {
        min-height: 120px;
        padding: 10px;
    }
}

@media screen and (min-width: 761px) and (max-width: 1050px),
       screen and (min-width: 761px) and (max-height: 640px) {
    [data-ccs-workshop-display].ccs-pos-page > .wrap {
        height: auto;
        overflow: visible;
        min-height: 100dvh;
    }

    [data-ccs-workshop-display].ccs-pos-page > .wrap > main,
    [data-ccs-workshop-display].ccs-pos-page #ccsPageContent .ccs-pos {
        overflow: visible;
    }

    [data-ccs-workshop-display].ccs-pos-page #posForm {
        grid-template-columns: minmax(0, 1fr) minmax(265px, 0.9fr);
        min-height: 0;
        align-items: start;
    }

    [data-ccs-workshop-display].ccs-pos-page #posForm > .v70-job-queue {
        grid-column: 1 / -1;
        max-height: 310px;
    }

    [data-ccs-workshop-display].ccs-pos-page #posForm .pos-catalog-body,
    [data-ccs-workshop-display].ccs-pos-page #posForm .pos-items {
        max-height: 400px;
    }
}

@media screen and (max-width: 850px) {
    [data-ccs-workshop-display] #ccsPageContent .stock-grid,
    [data-ccs-workshop-display].ccs-pos-page #posForm {
        grid-template-columns: minmax(0, 1fr);
    }
}
</style>
