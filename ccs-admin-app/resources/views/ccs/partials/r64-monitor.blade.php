<section class="card r64-monitor" id="settings-smart-sync" data-settings-pane>
    <div class="r64-head"><div><p class="r64-eyebrow">SYSTEM / LIVE MONITOR</p><h2>Smart Syncing</h2><p class="muted">Background database checks and existing integration schedules. No automatic full-page reloads.</p></div><span class="r64-always"><i></i> ALWAYS ON</span></div>
    <div class="r64-overview">
        <div><span>Database connection</span><strong data-r64-field="connection">Checking…</strong><small>Read-only background request</small></div>
        <div><span>Last successful check</span><strong data-r64-field="last">Not checked</strong><small>Local Sri Lanka time</small></div>
        <div><span>Next check</span><strong data-r64-field="next">—</strong><small data-r64-field="interval">1 minute</small></div>
        <div><span>Last dashboard update</span><strong data-r64-field="page">—</strong><small>Last observed in this browser tab</small></div>
    </div>
    <div class="r66-interval-box"><div><h3>Sync interval</h3><p class="muted">Choose 1–5 minutes. Smart Syncing is always on.</p></div><div class="r66-interval-controls"><label>Background check interval<select data-r66-interval aria-label="Background check interval"><option value="1">1 minute</option><option value="2">2 minutes</option><option value="3">3 minutes</option><option value="4">4 minutes</option><option value="5">5 minutes</option></select></label><button type="button" class="btn primary" data-r66-save>Save interval</button></div><p class="r66-interval-feedback" data-r66-feedback role="status">Saved per staff account on this browser. Provider schedules are unchanged.</p></div>
    <div class="r64-progress"><span data-r64-field="activity">Waiting for first check</span><div class="r64-track"><i data-r64-progress></i></div></div>
    <div class="r64-subhead"><div><h3>Live database modules</h3><p class="muted">Latest record changes and current record counts. Protected edit forms are never overwritten.</p></div><button type="button" data-r64-check class="btn small">Check now</button></div>
    <div class="r64-scroll"><table class="r64-table"><thead><tr><th>Module</th><th>Records</th><th>Last record change</th><th>Check status</th></tr></thead><tbody data-r64-data><tr><td colspan="4">Waiting for data…</td></tr></tbody></table></div>
    @if(app(\App\Services\CcsAdministration::class)->owner(auth('web')->user()))
    <div class="r64-subhead"><div><h3>Integrations & scheduled jobs</h3><p class="muted">Existing automation settings and approval requirements remain in force. Monitoring never sends messages or retries uncertain deliveries.</p></div></div>
    <div class="r64-scroll"><table class="r64-table"><thead><tr><th>Service</th><th>Status</th><th>Last recorded run</th><th>Schedule / next expected</th><th>Queue / details</th></tr></thead><tbody data-r64-jobs><tr><td colspan="5">Waiting for scheduler data…</td></tr></tbody></table></div>
    <p class="r64-foot">Submitted ≠ delivered. A missing or overdue timestamp is reported as such. The scheduler must be running on the host; this browser does not send queued messages.</p>
    @else<p class="r64-foot">Provider and scheduler details are visible to the system owner.</p>@endif
</section>
