<nav class="db-menu" aria-label="Explorer commands">
    <details><summary>File</summary>
        <div>
            <button type="button" data-command="open-query">Open query file</button>
            <button type="button" data-command="save-query">Save query file</button>
            <button type="button" data-command="export">Export visible page as CSV</button>
        </div>
    </details>
    <details><summary>Edit</summary>
        <div>
            <button type="button" data-command="edit-mode">Toggle edit mode</button>
            <button type="button" data-command="commit">Review pending changes</button>
            <button type="button" data-command="copy-columns">Copy column names</button>
            <button type="button" data-command="copy-rows">Copy visible rows as TSV</button>
        </div>
    </details>
    <details><summary>Display</summary>
        <div>
            <button type="button" data-command="zoom-in">Zoom in</button>
            <button type="button" data-command="zoom-out">Zoom out</button>
            <button type="button" data-command="activity">Toggle activity log</button>
            <button type="button" data-command="reset">Reset layout</button>
        </div>
    </details>
    <details><summary>Search</summary>
        <div>
            <button type="button" data-command="find-table">Find table</button>
            <button type="button" data-command="find">Find text in rows</button>
        </div>
    </details>
    <details><summary>Query</summary>
        <div>
            <button type="button" data-command="query">Toggle query editor</button>
            <button type="button" data-command="run">Run supported SELECT</button>
            <button type="button" data-command="wrap">Toggle query word wrap</button>
        </div>
    </details>
    <details><summary>Tools</summary>
        <div>
            <button type="button" data-command="refresh">Refresh table</button>
            <a href="{{ route('developer.database.history') }}">Change history</a>
            <a href="{{ route('developer.performance') }}">Hostinger Performance</a>
            @if(\Illuminate\Support\Facades\Route::has('developer.calendar'))
                <a href="{{ route('developer.calendar') }}">Calendar &amp; Backups</a>
            @endif
        </div>
    </details>
    <details><summary>Go to</summary>
        <div>
            <button type="button" data-command="back">Previous related record</button>
            <button type="button" data-command="forward">Next related record</button>
            <button type="button" data-command="first-row">First visible row</button>
        </div>
    </details>
    <details><summary>Help</summary>
        <div class="db-menu-help">Drag a column edge or the table panel divider. Focus a divider and use ← / → to resize. F9 runs the supported SELECT when the query editor is open.</div>
    </details>
</nav>
