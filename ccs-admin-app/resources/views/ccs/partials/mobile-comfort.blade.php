<style id="ccs-mobile-comfort">
@media screen and (max-width: 760px), screen and (pointer: coarse) and (max-width: 1024px) {
    html { -webkit-text-size-adjust: 100%; }
    :is(#ccsPageContent, .portal-wrap, .dev-main, .login-form-panel) {
        min-inline-size: 0;
    }
    :is(#ccsPageContent, .portal-wrap, .dev-main, .login-form-panel, .v70-toolbar)
        :is(input:not([type="checkbox"],[type="radio"],[type="hidden"],[type="range"],[type="color"]), select, textarea) {
        font-size: 16px !important;
        min-block-size: 44px;
        max-inline-size: 100%;
    }
    :is(#ccsPageContent, .portal-wrap, .dev-shell, .login-form-panel, .v70-toolbar)
        :is(button, a.btn, a.portal-btn, a.dev-btn):not([hidden]) {
        min-block-size: 44px;
        box-sizing: border-box;
        vertical-align: middle;
    }
    :is(#ccsPageContent, .portal-wrap, .dev-main) :is(a.btn, a.portal-btn, a.dev-btn) {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    :is(#ccsPageContent, .portal-wrap, .dev-main, .v70-toolbar)
        :is(.actions, .tech-search, .tech-tabs, .v70-language-controls, .job-dialog-actions) {
        flex-wrap: wrap;
        gap: 8px;
    }
    :is(#ccsPageContent, .portal-wrap, .dev-main)
        :is(.table-wrap, .directory-scroll, .jobs-table-scroll, .finance-records-scroll, .portal-scroll, .dev-table-wrap) {
        max-inline-size: 100%;
        overflow: auto;
    }
    dialog[open] {
        box-sizing: border-box;
        max-inline-size: calc(100% - 16px);
        max-block-size: calc(100vh - 16px);
        max-block-size: calc(100dvh - 16px - env(safe-area-inset-top, 0px) - env(safe-area-inset-bottom, 0px));
        overflow: auto;
        overscroll-behavior: contain;
    }
    body > .wrap > main, .portal-wrap, .dev-main, .login-shell {
        padding-bottom: max(16px, env(safe-area-inset-bottom, 0px));
    }
    #ccsPageContent .tech-workspace > *, #ccsPageContent .job-field-grid > * { min-width: 0; }
}
@media screen and (max-width: 600px) {
    #ccsPageContent :is(.tech-workspace, .job-field-grid) { grid-template-columns: minmax(0, 1fr); }
    #ccsPageContent .tech-search input { flex: 1 1 170px; min-width: 0; }
    #ccsPageContent .tech-job { min-height: 44px; }
    .dev-shell { grid-template-columns: minmax(0, 1fr); }
    .dev-side nav { display: flex; flex-wrap: wrap; gap: 6px 12px; }
    .dev-side nav a { display: inline-flex; align-items: center; min-height: 44px; }
}
</style>
