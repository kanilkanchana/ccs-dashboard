<style>
.ccs-hosting-metrics{display:flex;flex-wrap:wrap;gap:.5rem}
.ccs-hosting-metrics span{padding:.35rem .55rem;border-radius:.35rem;background:#172334;color:#e2e8f0;font-variant-numeric:tabular-nums}
.ccs-hosting-metrics [data-level=good]{background:#132d53;color:#bfdbfe}
.ccs-hosting-metrics [data-level=medium]{background:#443409;color:#fde68a}
.ccs-hosting-metrics [data-level=high]{background:#481e25;color:#fecaca}
</style>
<script>
(() => {
    const endpoint = @json(route('developer.performance.sample'));
    const metrics = {};
    let running = false;
    const level = (value, good, medium) => value <= good ? 'good' : value <= medium ? 'medium' : 'high';
    const put = (key, label, state = '') => { metrics[key] = {label, state}; };
    window.ccsRenderHostingPerformance = () => {
        document.querySelectorAll('[data-host-metric]').forEach((element) => {
            const metric = metrics[element.dataset.hostMetric];
            if (!metric) return;
            element.textContent = metric.label;
            element.dataset.level = metric.state;
        });
    };
    async function sample() {
        if (running || document.hidden) return;
        running = true;
        const request = new AbortController();
        const timeout = setTimeout(() => request.abort(), 8000);
        try {
            const started = performance.now();
            const response = await fetch(endpoint, {cache:'no-store', redirect:'error', signal:request.signal});
            const headers = performance.now();
            if (!response.ok) throw new Error('Sample unavailable');
            const server = Number(response.headers.get('X-CCS-Server-Ms'));
            const update = response.headers.get('X-CCS-DB-Update-Ms');
            const bytes = (await response.arrayBuffer()).byteLength;
            const download = bytes * 8 / Math.max(1, performance.now() - headers) / 1000;
            const ping = Math.round(headers - started);
            put('ping', 'Live site ping ' + ping + ' ms', level(ping, 150, 299));
            put('server', 'Server response ' + server + ' ms', level(server, 50, 199));
            put('update', update === null ? 'Last DB update —' : 'Last DB update ' + update + ' ms',
                update === null ? '' : level(Number(update), 50, 199));
            put('download', 'Download ~' + download.toFixed(1) + ' Mbps',
                download >= 10 ? 'good' : download >= 3 ? 'medium' : 'high');
        } catch (_) {
            put('ping', request.signal.aborted ? 'Live site ping timed out' : 'Live site ping unavailable', 'high');
            put('server', 'Server response —');
            put('download', 'Download —');
        } finally {
            running = false;
            clearTimeout(timeout);
            window.ccsRenderHostingPerformance();
        }
    }
    sample();
    setInterval(sample, 20000);
    document.addEventListener('visibilitychange', sample);
})();
</script>
