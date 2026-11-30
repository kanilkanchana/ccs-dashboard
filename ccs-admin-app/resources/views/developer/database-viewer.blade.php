@extends('developer.layout')
@section('title','Database Explorer')
@section('content')
<style>
.db-workbench{display:grid;grid-template-columns:minmax(170px,220px) minmax(0,1fr);border:1px solid #31514d;border-radius:12px;overflow:hidden;background:#10292b}
.db-objects{padding:14px;background:#14262e;border-right:1px solid #31514d}.db-objects h2{margin:0}.db-tree{max-height:62vh;overflow:auto;display:grid;gap:2px;margin-top:12px}.db-tree a{padding:7px 9px;color:#ceecda;text-decoration:none;overflow-wrap:anywhere;border-radius:5px}.db-tree a[aria-current=page]{background:#315d50;color:white;font-weight:700}.db-tree a[hidden],.db-pane[hidden]{display:none}
.db-workspace{min-width:0}.db-tools,.db-query,.db-find{padding:12px;border-bottom:1px solid #31514d}.db-tools{display:flex;flex-wrap:wrap;align-items:center;gap:8px}.db-tools label{margin:0}.db-query textarea{min-height:115px;width:100%}.db-grid td.db-found{outline:2px solid #ffce39;outline-offset:-2px}.db-grid td.db-found-current{background:#685320;color:white}.db-tabs,.db-toolbar,.db-status{padding:12px;display:flex;gap:10px;align-items:center;flex-wrap:wrap;border-bottom:1px solid #31514d}.db-tabs a{padding:6px 10px;color:#ceecda;text-decoration:none;border-radius:5px}.db-tabs a[aria-current]{background:#315d50;color:#fff}.db-toolbar label{flex:1;min-width:120px;margin:0}.db-toolbar{align-items:end}.db-grid{overflow:auto;max-height:62vh}.db-grid td{min-width:110px;max-width:330px;white-space:pre-wrap;word-break:break-word}.db-grid th{white-space:nowrap}.db-grid td,.db-grid th{padding:8px 10px}.db-grid .dev-btn{padding:4px 8px}.db-pages{display:flex;gap:14px;padding:12px}.db-pages a{color:#a1ecb7}.db-status{border-top:1px solid #31514d;border-bottom:0}
@media(max-width:760px){.db-workbench{grid-template-columns:1fr}.db-objects{border-right:0;border-bottom:1px solid #31514d}.db-tree{max-height:180px}}
.db-workbench{background:#111827;border-color:#263449}
.db-objects,.db-tabs,.db-tools,.db-status{background:#131e2d;border-color:#263449}
.db-tree a[aria-current=page],.db-tabs a[aria-current]{background:#143b35;color:#a7f3d0}
.db-grid th{background:#172334}.db-grid td,.db-grid th{border-color:#263449}
.db-grid tr:nth-child(even){background:#151f30}
.db-cell-edit{display:block;width:100%;padding:0;background:transparent;color:inherit;text-align:left;font-weight:400;white-space:pre-wrap;overflow-wrap:anywhere;user-select:text}
.db-cell-editor{min-width:110px;max-width:100%;padding:4px;min-height:2.3em}
.db-row-fields[hidden],.db-cell-edit[hidden]{display:none}
/* CCS supplied Explorer layout */
.dev-main:has(.db-workbench){padding:0;background:#081211}
.db-workbench{--db-base:#081211;--db-panel:#0b1817;--db-raised:#0e1f1d;--db-line:#193330;--db-accent:#20c997;grid-template-columns:minmax(220px,280px) minmax(0,1fr);background:var(--db-base);border:0;border-radius:0;min-height:100dvh;color:#e2e8f0;font:14px/1.5 Inter,system-ui,sans-serif}
.db-objects{background:var(--db-panel);border-color:var(--db-line);padding:16px}
.db-tree{max-height:calc(100dvh - 120px)}.db-tree a{font:13px/1.5 "JetBrains Mono",monospace}
.db-tree a[aria-current=page],.db-tabs a[aria-current=page]{background:#132725;color:#a7f3d0}
.db-heading{padding:14px 16px;display:flex;gap:12px;align-items:center;justify-content:space-between;flex-wrap:wrap}
.db-heading h1{font:600 17px/1.4 "JetBrains Mono",monospace;overflow-wrap:anywhere}
.db-heading small,.db-objects small{color:#94a3b8}.db-workbench-header{position:sticky;top:0;z-index:3;background:var(--db-panel);border-bottom:1px solid var(--db-line)}
.db-tabs,.db-tools,.db-status{background:var(--db-panel);border-color:var(--db-line)}
.db-tabs{padding-block:7px}.db-tabs a[aria-current=page]{box-shadow:inset 0 -2px var(--db-accent)}
.db-tools .dev-btn,.db-tools button,.db-mode-button{border:1px solid var(--db-line);background:var(--db-raised);color:#e2e8f0;padding:7px 10px;font-size:13px}
.db-mode-button{white-space:nowrap;margin-left:auto}
.db-grid th{background:var(--db-raised)}.db-grid td,.db-grid th{border-color:var(--db-line)}
.db-grid tr:nth-child(even){background:#0b1817}.db-grid tbody tr:hover{background:#132725}
.db-workbench [data-db-write][hidden],.db-workbench #db-commit[hidden]{display:none}
.db-workbench:not(.db-editing) .db-cell-edit{pointer-events:none}
.db-workbench.db-editing .db-cell-edit{cursor:text}
@media(max-width:760px){.db-workbench{grid-template-columns:1fr}.db-tree{max-height:160px}.db-workbench-header{position:static}}
.db-head-actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.db-head-actions small{white-space:normal}.db-note{padding:10px 12px;color:#b8c9cd}
#db-commit:not(:disabled){background:var(--db-accent);color:#071b15}
#db-commit:disabled{opacity:.55;cursor:default}
#db-pending{inset:0;margin:auto;width:min(520px,calc(100% - 32px));height:auto;max-height:calc(100dvh - 32px)}
#db-pending form{height:auto;max-height:calc(100dvh - 38px)}
.db-key{margin-left:.35em;color:#a7f3d0;font-size:.75em}.db-grid td:focus{outline:2px solid #60a5fa;outline-offset:-2px}

.db-workbench [hidden]{display:none}
.db-heading,.db-tabs,.db-tools,.db-toolbar{padding:6px 10px}
.db-heading h1{margin:0}
.db-head-actions button,.db-tools button,.db-tools a,.db-toolbar button,.db-toolbar a{padding:5px 9px}
.db-toolbar input,.db-toolbar select{padding:6px 8px}
.db-status{padding:5px 10px;justify-content:space-between;gap:6px;font-size:11px}
.db-status .ccs-hosting-metrics{gap:4px}
.db-status .ccs-hosting-metrics span{padding:2px 5px}
.db-pages,.db-grid td,.db-grid th{padding:5px 9px}
@media(min-width:761px){
    .db-workbench{height:100dvh;min-height:0}
    .db-objects,.db-workspace{display:flex;flex-direction:column;min-height:0}
    .db-tree{max-height:none;min-height:0}
    .db-workspace{overflow:auto}
    .db-workspace>.db-grid{flex:1 1 auto;min-height:0;max-height:none}
    .db-workspace>:not(.db-grid){flex-shrink:0}
}
</style>
@include('developer.partials.explorer-layout-style')
@include('developer.partials.database-workbench')
<script>
(() => {
const explorerUrl = @json(route('developer.database'));
const explorerPath = new URL(explorerUrl, location.href).pathname;
const initialReferrer = document.referrer ? new URL(document.referrer).pathname : '';
const modeKey = 'ccs-explorer-edit-mode';
if ((initialReferrer === '/developer' || initialReferrer.startsWith('/developer/')) && initialReferrer !== explorerPath) {
    sessionStorage.removeItem(modeKey);
}
let teardown = () => {};
let activeRequest;
@include('developer.partials.explorer-layout-script')
function focusExplorerCell() {
    const hash = location.hash.slice(1);
    const params = new URLSearchParams(location.search);
    const column = params.get('column');
    const target = hash.startsWith('db-cell-') ? document.getElementById(hash) :
        params.has('exact_relation') ? [...document.querySelectorAll('[data-db-column]')].find(cell => cell.dataset.dbColumn === column) : null;
    target?.focus();
}

function mount() {
const listeners = new AbortController();
const back = document.getElementById('db-relation-back');
const forward = document.getElementById('db-relation-forward');
back.disabled = !history.state?.relationBack;
forward.disabled = !history.state?.relationForward;
back.addEventListener('click', event => { if (!guardDraft(event)) history.back(); });
forward.addEventListener('click', event => { if (!guardDraft(event)) history.forward(); });
const mountedUrl = location.href;
let timer;
teardown = () => { listeners.abort(); clearInterval(timer); };
let pendingRow = null;
let pendingValues = null;
let submittingChange = false;
let editorOpen = false;
const modeButton = document.getElementById('db-edit-mode');
const workspace = document.querySelector('.db-workbench');
const loadStatus = document.getElementById('db-load-status');
window.ccsRenderHostingPerformance?.();
async function navigate(url, replace = false, relation = false) {
    activeRequest?.abort();
    const request = new AbortController();
    activeRequest = request;
    workspace.setAttribute('aria-busy', 'true');
    loadStatus.hidden = false;
    const tableLabel = url.searchParams.get('table') || 'tables';
    loadStatus.textContent = 'Loading ' + tableLabel + '…';
    setExplorerOperation(loadStatus.textContent);
    const timeout = setTimeout(() => request.abort(), 15000);
    try {
        const response = await fetch(url, {
            signal: request.signal,
            cache: 'no-store',
            headers: {'X-CCS-Explorer-Fragment': '1'},
        });
        if (response.redirected) { location.assign(response.url); return; }
        if (!response.ok) throw new Error('HTTP ' + response.status);
        const html = await response.text();
        if (request.signal.aborted || activeRequest !== request) return;
        if (pendingRow || editorOpen || rowDialog.open) {
            loadStatus.hidden = true;
            setExplorerOperation('Editing row');
            return;
        }
        const doc = new DOMParser().parseFromString(html, 'text/html');
        const next = doc.querySelector('.db-workbench');
        const nextDialog = doc.getElementById('db-row-editor');
        if (!next || !nextDialog) throw new Error('Explorer response was incomplete');
        const search = document.getElementById('db-table-search').value;
        const scroll = workspace.querySelector('.db-tree').scrollTop;
        teardown();
        workspace.replaceWith(next);
        rowDialog.replaceWith(nextDialog);
        if (!replace && location.href !== url.href) {
            if (relation) history.replaceState({...history.state, relationForward: true}, '', location.href);
            else if (history.state?.relationForward) history.replaceState({...history.state, relationForward: false}, '', location.href);
            history.pushState(relation ? {relationBack: true} : null, '', url);
        }
        mount();
        setExplorerOperation('Loaded ' + tableLabel, true);
        const nextSearch = document.getElementById('db-table-search');
        nextSearch.value = search;
        nextSearch.dispatchEvent(new Event('input'));
        next.querySelector('.db-tree').scrollTop = scroll;
        if (location.hash || url.searchParams.has('exact_relation')) focusExplorerCell();
    } catch (error) {
        if (activeRequest === request) {
            loadStatus.textContent = request.signal.aborted ? 'Request timed out. Try Refresh.' : 'Could not load table: ' + error.message;
            setExplorerOperation(loadStatus.textContent, true);
        }
    } finally {
        clearTimeout(timeout);
        if (activeRequest === request) {
            workspace.removeAttribute('aria-busy');
            activeRequest = undefined;
        }
    }
}
function syncMode() {
    const enabled = !modeButton.disabled && sessionStorage.getItem(modeKey) === 'on';
    modeButton.setAttribute('aria-pressed', String(enabled));
    modeButton.textContent = enabled ? 'Edit mode: ON' : 'Edit mode: OFF';
    workspace.querySelectorAll('[data-db-write]').forEach(link => { link.hidden = !enabled; });
    workspace.classList.toggle('db-editing', enabled);
    workspace.querySelectorAll('[data-db-field]').forEach((cell) => { cell.tabIndex = enabled ? 0 : -1; });
}
syncMode();
window.addEventListener('pageshow', syncMode, {signal: listeners.signal});
const pendingPanel = document.getElementById('db-pending');
const inlineForm = document.getElementById('db-inline-form');
const commitButton = document.getElementById('db-commit');
function syncCommitButton(hasChanges = Boolean(pendingRow)) {
    commitButton.hidden = !hasChanges;
    commitButton.disabled = !hasChanges;
}
function hasChanges(values, original) {
    return Object.keys(values).some(key => (values[key] ?? '') !== (original[key] ?? ''));
}
commitButton.addEventListener('click', openCommitDialog);
document.getElementById('db-keep-editing')?.addEventListener('click', () => pendingPanel.close());
pendingPanel?.addEventListener('close', () => {
    inlineForm.elements.namedItem('current_password').value = '';
});
const rowDialog = document.getElementById('db-row-editor');
const rowForm = rowDialog.querySelector('form');

function valuesFor(row) {
    return JSON.parse(row.dataset.dbValues);
}

function fillForm(form, row, values) {
    form.elements.namedItem('id').value = row.dataset.dbRow;
    form.elements.namedItem('expected_version').value = row.dataset.dbVersion;
    for (const [key, value] of Object.entries(values)) {
        const field = form.elements.namedItem(key);
        if (field) field.value = value ?? '';
    }
}

function openCommitDialog() {
    if (editorOpen) document.activeElement?.blur();
    if (!pendingRow || pendingPanel.open) return;
    fillForm(inlineForm, pendingRow, pendingValues);
    const original = valuesFor(pendingRow);
    const changed = Object.keys(pendingValues).filter((key) =>
        (pendingValues[key] ?? '') !== (original[key] ?? ''));
    const businessValues = inlineForm.elements.namedItem('business_values');
    if (businessValues) {
        inlineForm.elements.namedItem('business_key').value = pendingRow.dataset.dbKey;
        if (pendingRow.dataset.dbRow === '0') inlineForm.elements.namedItem('id').value = '';
        businessValues.value = JSON.stringify(Object.fromEntries(changed.map(key => [key, pendingValues[key]])));
    }
    document.getElementById('db-pending-status').textContent =
        'Row ' + pendingRow.dataset.dbRow + ' · Changed: ' + changed.join(', ');
    const diff = document.getElementById('db-change-diff');
    diff.replaceChildren();
    for (const key of changed) {
        const label = document.createElement('dt');
        const values = document.createElement('dd');
        label.textContent = key;
        values.textContent = (original[key] ?? 'NULL') + ' → ' + (pendingValues[key] ?? 'NULL');
        diff.append(label, values);
    }
    pendingPanel.showModal();
    inlineForm.elements.namedItem('current_password').focus();
}

function guardDraft(event) {
    if (editorOpen) document.activeElement?.blur();
    if (!pendingRow) return false;
    event.preventDefault();
    openCommitDialog();
    return true;
}

modeButton.addEventListener('click', (event) => {
    if (guardDraft(event)) return;
    if (sessionStorage.getItem(modeKey) === 'on') sessionStorage.removeItem(modeKey);
    else sessionStorage.setItem(modeKey, 'on');
    syncMode();
});

function editCell(button) {
    if (!workspace.classList.contains('db-editing')) return;
    const row = button.closest('[data-db-row]');
    if (pendingRow && pendingRow !== row) {
        openCommitDialog();
        return;
    }
    if (editorOpen) return;
    const field = button.dataset.dbField;
    const original = valuesFor(row);
    const start = (pendingValues ?? original)[field] ?? '';
    const input = document.createElement(field === 'message' ? 'textarea' : 'input');
    input.className = 'db-cell-editor';
    input.value = start;
    input.setAttribute('aria-label', 'Edit ' + field);
    button.hidden = true;
    button.after(input);
    editorOpen = true;
    input.addEventListener('input', () => {
        syncCommitButton(hasChanges({...(pendingValues ?? original), [field]: input.value}, original));
    });
    input.focus();
    input.select();

    let cancelled = false;
    input.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            cancelled = true;
            input.blur();
        }
        if (event.key === 'Enter' && (field !== 'message' || event.ctrlKey)) {
            event.preventDefault();
            input.blur();
        }
    });
    input.addEventListener('blur', () => {
        if (!cancelled && input.value !== start) {
            pendingRow = row;
            pendingValues ??= {...original};
            pendingValues[field] = input.value;
            button.textContent = input.value;
            if (!hasChanges(pendingValues, original)) {
                pendingRow = null;
                pendingValues = null;
                inlineForm.reset();
            }
        }
        editorOpen = false;
        syncCommitButton();
        input.remove();
        button.hidden = false;
    }, {once: true});
}

document.querySelectorAll('[data-db-field]').forEach((button) => {
    button.addEventListener('dblclick', () => editCell(button));
    button.addEventListener('keydown', (event) => {
        if (event.key === 'F2' || event.key === 'Enter') {
            event.preventDefault();
            editCell(button);
        }
    });
});
document.querySelectorAll('[data-db-edit-row]').forEach((link) => link.addEventListener('click', (event) => {
    if (!workspace.classList.contains('db-editing')) {
        event.preventDefault();
        return;
    }
    if (guardDraft(event) || !rowDialog.showModal) return;
    event.preventDefault();
    const row = link.closest('[data-db-row]');
    rowForm.reset();
    fillForm(rowForm, row, valuesFor(row));
    rowDialog.showModal();
}));
document.getElementById('db-close-editor').addEventListener('click', () => rowDialog.close());
document.getElementById('db-discard')?.addEventListener('click', () => {
    const original = valuesFor(pendingRow);
    pendingRow.querySelectorAll('[data-db-field]').forEach((button) => {
        button.textContent = original[button.dataset.dbField] ?? '';
    });
    pendingRow = null;
    pendingValues = null;
    inlineForm.reset();
    pendingPanel.close();
    syncCommitButton();
});
inlineForm?.addEventListener('submit', () => { submittingChange = true; });
function openRelation(link) {
    const source = new URL(location.href);
    source.hash = link.closest('td').id;
    history.replaceState(history.state, '', source);
    navigate(new URL(link.href), false, true);
}

workspace.querySelectorAll('[data-db-relation]').forEach(link => {
    link.addEventListener('dblclick', event => {
        if (!guardDraft(event)) openRelation(link);
    });
});
document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');
    if (!link || event.defaultPrevented) return;
    if (link.hasAttribute('data-db-write') && !workspace.classList.contains('db-editing')) {
        event.preventDefault();
        return;
    }
    if (guardDraft(event)) return;
    if (link.hasAttribute('data-db-relation')) {
        event.preventDefault();
        if (event.detail > 0) return;
        openRelation(link);
        return;
    }
    const target = new URL(link.href, location.href);
    if (target.origin === location.origin && target.pathname === explorerPath && !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey) {
        event.preventDefault();
        navigate(target);
        return;
    }
    if (target.origin === location.origin && target.pathname !== explorerPath && !event.ctrlKey && !event.metaKey && !event.shiftKey) {
        sessionStorage.removeItem(modeKey);
        syncMode();
    }
}, {signal: listeners.signal});
document.querySelector('.db-toolbar')?.addEventListener('submit', (event) => {
    if (guardDraft(event)) return;
    event.preventDefault();
    const url = new URL(explorerUrl, location.href);
    const filters = new URLSearchParams(new FormData(event.currentTarget));
    if (filters.get('table') !== workspace.dataset.dbTable) {
        filters.delete('column');
        filters.delete('q');
    }
    url.search = filters.toString();
    navigate(url);
});
window.addEventListener('popstate', () => {
    if (pendingRow || editorOpen || rowDialog.open) {
        history.pushState(null, '', mountedUrl);
        if (pendingRow) openCommitDialog();
        return;
    }
    navigate(new URL(location.href), true);
}, {signal: listeners.signal});
window.addEventListener('beforeunload', (event) => {
    if ((!pendingRow && !editorOpen) || submittingChange) return;
    event.preventDefault();
    event.returnValue = '';
}, {signal: listeners.signal});
const queryForm = document.getElementById('db-query');
if (queryForm) {
    const table = workspace.dataset.dbTable;
    const visibleColumns = JSON.parse(workspace.dataset.dbColumns);
    const auto = document.getElementById('db-auto');
    const autoKey = 'ccs-db-auto-refresh';
    const find = document.getElementById('db-find');
    const findValue = document.getElementById('db-find-value');
    const findStatus = document.getElementById('db-find-status');
    let matches = [];
    let currentMatch = -1;

    auto.checked = sessionStorage.getItem(autoKey) === 'on';
    auto.addEventListener('change', () => sessionStorage.setItem(autoKey, auto.checked ? 'on' : 'off'));
    timer = window.setInterval(() => {
        if (auto.checked && !activeRequest && !pendingRow && !editorOpen && !rowDialog.open && !document.hidden && queryForm.hidden && find.hidden &&
            !document.activeElement?.matches('input, select, textarea')) navigate(new URL(location.href), true);
    }, 30000);

    function togglePanel(buttonId, panel, field) {
        const button = document.getElementById(buttonId);
        button.addEventListener('click', () => {
            panel.hidden = !panel.hidden;
            button.setAttribute('aria-expanded', String(!panel.hidden));
            if (!panel.hidden) field.focus();
        });
    }
    togglePanel('db-find-button', find, findValue);
    togglePanel('db-query-button', queryForm, document.getElementById('db-sql'));

    findValue.addEventListener('input', () => {
        document.querySelectorAll('.db-found, .db-found-current').forEach((cell) => {
            cell.classList.remove('db-found', 'db-found-current');
        });
        const text = findValue.value.trim().toLowerCase();
        matches = text ? Array.from(document.querySelectorAll('.db-grid tbody td')).filter(
            (cell) => cell.textContent.toLowerCase().includes(text)
        ) : [];
        currentMatch = -1;
        matches.forEach((cell) => cell.classList.add('db-found'));
        findStatus.textContent = text ? matches.length + ' matches' : '';
    });
    document.getElementById('db-find-next').addEventListener('click', () => {
        if (!matches.length) return;
        matches[currentMatch]?.classList.remove('db-found-current');
        currentMatch = (currentMatch + 1) % matches.length;
        matches[currentMatch].classList.add('db-found-current');
        matches[currentMatch].scrollIntoView({block: 'nearest', inline: 'nearest'});
        findStatus.textContent = (currentMatch + 1) + ' of ' + matches.length;
    });
    queryForm.addEventListener('submit', (event) => {
        event.preventDefault();
        if (guardDraft(event)) return;
        const sql = document.getElementById('db-sql').value.trim();
        const status = document.getElementById('db-query-status');
        const match = /^SELECT\s+\*\s+FROM\s+([a-z_][a-z0-9_]*)(?:\s+ORDER\s+BY\s+([a-z_][a-z0-9_]*)(?:\s+(ASC|DESC))?)?\s*;?$/i.exec(sql);
        if (!match || match[1].toLowerCase() !== table.toLowerCase()) {
            status.textContent = 'Use a supported SELECT statement for the selected table.';
            return;
        }
        const url = new URL(queryForm.dataset.url, location.href);
        url.searchParams.set('table', table);
        url.searchParams.set('pane', 'data');
        if (match[2]) {
            const column = visibleColumns.find((name) => name.toLowerCase() === match[2].toLowerCase());
            if (!column) {
                status.textContent = 'Choose a visible column.';
                return;
            }
            url.searchParams.set('sort', column);
            url.searchParams.set('direction', (match[3] || 'ASC').toLowerCase());
        }
        navigate(url);
    });
}
mountExplorerLayout(workspace, listeners.signal);
document.getElementById('db-table-search').addEventListener('input', (event) => {
    const query = event.target.value.trim().toLowerCase();
    document.querySelectorAll('.db-tree a').forEach((link) => {
        link.hidden = !link.textContent.toLowerCase().includes(query);
    });
});
}
mount();
setExplorerOperation('Opened ' + (document.querySelector('.db-workbench').dataset.dbTable || 'Database Explorer'), true);
focusExplorerCell();
})();
</script>
@include('developer.partials.hosting-performance-script')
@endsection
