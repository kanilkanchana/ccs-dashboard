const layoutKey = 'ccs-explorer-layout-v1';
const recentOperations = [];
let currentOperation = 'Ready';
let activityOpen = true;
let layout = {sidebar:280, zoom:100, columns:{}};
try {
    const saved = JSON.parse(localStorage.getItem(layoutKey));
    if (saved && typeof saved === 'object') layout = {...layout, ...saved};
} catch (_) {}

function setExplorerOperation(message, record = false) {
    currentOperation = message;
    if (record) {
        recentOperations.unshift(new Date().toLocaleTimeString() + '  ' + message);
        recentOperations.length = Math.min(recentOperations.length, 12);
    }
    const state = document.querySelector('[data-db-operation]');
    if (state) state.textContent = message;
    const log = document.querySelector('[data-db-activity] ol');
    log?.replaceChildren(...recentOperations.map(message => {
        const entry = document.createElement('li');
        entry.textContent = message;
        return entry;
    }));
}

function mountExplorerLayout(root, signal) {
    const grid = root.querySelector('.db-grid table');
    const headers = Array.from(grid?.tHead?.rows[0]?.cells ?? []);
    const key = root.dataset.dbTable + ':' + (new URLSearchParams(location.search).get('pane') || 'data');
    const zoomLabel = root.querySelector('[data-db-zoom]');
    const sidebar = root.querySelector('.db-panel-grip');
    const activity = root.querySelector('[data-db-activity]');
    const sql = root.querySelector('#db-sql');
    const cap = (value, min, max, fallback) => Number.isFinite(value) ? Math.min(max, Math.max(min, value)) : fallback;
    const save = () => {
        try { localStorage.setItem(layoutKey, JSON.stringify(layout)); } catch (_) {}
    };
    const cols = document.createElement('colgroup');
    headers.forEach(() => cols.append(document.createElement('col')));
    if (headers.length) grid.prepend(cols);

    function render() {
        layout.zoom = cap(layout.zoom, 70, 160, 100);
        layout.sidebar = cap(layout.sidebar, 165, 550, 280);
        root.style.setProperty('--db-sidebar', layout.sidebar + 'px');
        root.style.setProperty('--db-zoom', layout.zoom / 100);
        sidebar.setAttribute('aria-valuemin', '165');
        sidebar.setAttribute('aria-valuemax', '550');
        sidebar.setAttribute('aria-valuenow', layout.sidebar);
        if (zoomLabel) zoomLabel.textContent = layout.zoom + '%';
        if (!headers.length) return;
        const widths = layout.columns?.[key];
        const sized = Array.isArray(widths) && widths.length === headers.length && widths.every(Number.isFinite);
        grid.toggleAttribute('data-sized', sized);
        grid.style.tableLayout = sized ? 'fixed' : '';
        grid.style.width = sized ? widths.reduce((total, width) => total + width, 0) + 'px' : '';
        [...cols.children].forEach((col, index) => { col.style.width = sized ? widths[index] + 'px' : ''; });
    }
    function resizeWith(handle, measure, update) {
        let drag = null;
        handle.addEventListener('pointerdown', event => {
            if (event.button !== 0) return;
            event.preventDefault();
            drag = {id:event.pointerId, x:event.clientX, size:measure()};
            handle.setPointerCapture(event.pointerId);
        }, {signal});
        handle.addEventListener('pointermove', event => {
            if (drag?.id === event.pointerId) update(Math.round(drag.size + event.clientX - drag.x));
        }, {signal});
        handle.addEventListener('lostpointercapture', () => { drag = null; save(); }, {signal});
        handle.addEventListener('keydown', event => {
            if (!['ArrowLeft','ArrowRight'].includes(event.key)) return;
            event.preventDefault();
            update(Math.round(measure()) + (event.key === 'ArrowLeft' ? -12 : 12));
            save();
        }, {signal});
    }
    resizeWith(sidebar, () => root.querySelector('.db-objects').offsetWidth, width => {
        layout.sidebar = width;
        render();
    });
    headers.forEach((header, index) => {
        const handle = document.createElement('span');
        const label = header.textContent.trim();
        handle.className = 'db-column-grip';
        handle.tabIndex = 0;
        handle.setAttribute('role', 'separator');
        handle.setAttribute('aria-orientation', 'vertical');
        handle.setAttribute('aria-label', 'Resize ' + label);
        header.append(handle);
        resizeWith(handle, () => header.getBoundingClientRect().width, width => {
            const widths = headers.map(cell => cell.getBoundingClientRect().width);
            widths[index] = cap(width, 48, 1200, 110);
            layout.columns = {...layout.columns, [key]: widths};
            render();
        });
    });
    activity.open = activityOpen;
    activity.addEventListener('toggle', () => { activityOpen = activity.open; }, {signal});
    render();
    setExplorerOperation(currentOperation);

    function download(filename, contents, type) {
        const url = URL.createObjectURL(new Blob([contents], {type}));
        const link = document.createElement('a');
        link.href = url;
        link.download = filename;
        link.click();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }
    function displayedRows() {
        if (!grid || !headers.length) throw new Error('Open a table first.');
        if (grid.querySelector('.db-cell-editor') || !root.querySelector('#db-commit').hidden)
            throw new Error('Save or discard the pending edit first.');
        return [...grid.rows].filter(row => row.cells.length === headers.length)
            .map(row => [...row.cells].map(cell => cell.innerText.trim()));
    }
    function openQuery() {
        if (!sql) throw new Error('Select a table first.');
        if (sql.closest('form').hidden) root.querySelector('#db-query-button').click();
        return sql;
    }
    const actions = {
        'zoom-in': () => { layout.zoom += 10; render(); save(); },
        'zoom-out': () => { layout.zoom -= 10; render(); save(); },
        reset: () => { layout = {sidebar:280, zoom:100, columns:{}}; render(); save(); },
        activity: () => { activity.open = !activity.open; },
        'find-table': () => root.querySelector('#db-table-search').focus(),
        find: () => root.querySelector('#db-find-button')?.click(),
        query: () => root.querySelector('#db-query-button')?.click(),
        run: () => openQuery().form.requestSubmit(),
        wrap: () => { const input = openQuery(); input.wrap = input.wrap === 'off' ? 'soft' : 'off'; },
        refresh: () => root.querySelector('.db-tools a')?.click(),
        back: () => root.querySelector('#db-relation-back').click(),
        forward: () => root.querySelector('#db-relation-forward').click(),
        'first-row': () => grid?.tBodies[0]?.rows[0]?.cells[0]?.scrollIntoView({block:'nearest',inline:'nearest'}),
        'edit-mode': () => root.querySelector('#db-edit-mode').click(),
        commit: () => root.querySelector('#db-commit').click(),
        'copy-columns': async () => {
            if (!headers.length) throw new Error('Open a table first.');
            await navigator.clipboard.writeText(headers.map(header => header.innerText.trim()).join('\t'));
            setExplorerOperation('Copied column names', true);
        },
        'copy-rows': async () => {
            await navigator.clipboard.writeText(displayedRows().map(row => row.map(value => value.replace(/[\r\n\t]+/g, ' ')).join('\t')).join('\n'));
            setExplorerOperation('Copied visible rows', true);
        },
        export: () => {
            const csv = displayedRows().map(row => row.map(value => {
                const safe = /^[\s]*[=+@-]/.test(value) ? "'" + value : value;
                return '"' + safe.replaceAll('"', '""') + '"';
            }).join(',')).join('\r\n');
            download((root.dataset.dbTable || 'explorer') + '.csv', csv, 'text/csv;charset=utf-8');
            setExplorerOperation('Exported visible page', true);
        },
        'save-query': () => download('query.sql', openQuery().value, 'text/plain;charset=utf-8'),
        'open-query': () => {
            const input = openQuery();
            const picker = document.createElement('input');
            picker.type = 'file';
            picker.accept = '.sql,.txt';
            picker.addEventListener('change', async () => {
                const file = picker.files[0];
                if (!file) return;
                if (file.size > 65536) { setExplorerOperation('Query file exceeds 64 KB', true); return; }
                if (input.value && !confirm('Replace the text in the query editor?')) return;
                try {
                    input.value = await file.text();
                    setExplorerOperation('Opened query file', true);
                } catch (_) { setExplorerOperation('Could not open query file', true); }
            }, {once:true});
            picker.click();
        },
    };
    const menus = [...root.querySelectorAll('.db-menu details')];
    menus.forEach(menu => menu.addEventListener('toggle', () => {
        if (menu.open) menus.forEach(other => { if (other !== menu) other.open = false; });
    }, {signal}));
    document.addEventListener('click', event => {
        if (!event.target.closest('.db-menu')) menus.forEach(menu => { menu.open = false; });
    }, {signal});
    root.addEventListener('click', async event => {
        const button = event.target.closest('button[data-command]');
        if (!button) return;
        const menu = button.closest('details');
        if (menu) menu.open = false;
        try { await actions[button.dataset.command](); }
        catch (error) { setExplorerOperation(error.message || 'Command failed', true); }
    }, {signal});
    root.addEventListener('keydown', event => {
        if (event.key === 'Escape') menus.forEach(menu => { menu.open = false; });
        if (event.key === 'F9' && sql && !sql.form.hidden) {
            event.preventDefault();
            sql.form.requestSubmit();
        }
    }, {signal});
}
