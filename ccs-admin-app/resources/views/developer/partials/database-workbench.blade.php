@php
    $pane = request('pane') === 'structure' ? 'structure' : 'data';
    $editable = $table === \App\Services\CcsDeveloperDatabaseChanges::TABLE;
    $businessDefinition = $table && !$editable ? \App\Services\CcsDeveloperBusinessEdits::definition($table) : null;
    $businessFields = array_keys($businessDefinition['fields'] ?? []);
    $canWriteHere = ($editable || ($businessFields && $permissions['edit'] && $driver === 'sqlite')) && $pane === 'data' && $controlsReady
        && ($permissions['add'] || $permissions['edit'] || $permissions['delete']);
    $editFields = ['kind', 'name', 'phone', 'vehicle', 'registration_number', 'reference', 'message'];
    if ($businessFields) $editFields = $businessFields;
    $visibleColumns = collect($columns)->pluck('name')->reject(fn ($name) => \App\Http\Controllers\CcsDatabaseViewerController::sensitive($name))->values()->all();
    $schema = \Illuminate\Support\Facades\Schema::getFacadeRoot();
    $primary = $table ? collect($schema->getIndexes($table))->firstWhere('primary', true) : null;
    $foreign = [];
    $relations = [];
    foreach ($table ? $schema->getForeignKeys($table) : [] as $key) {
        foreach ($key['columns'] as $name) {
            $foreign[$name] = true;
        }
        if (count($key['columns']) === 1 && count($key['foreign_columns']) === 1
            && $tables->contains($key['foreign_table'])
            && !\App\Http\Controllers\CcsDatabaseViewerController::sensitive($key['foreign_columns'][0])) {
            $relations[$key['columns'][0]] = $key;
        }
    }
@endphp
<div class="db-workbench" data-db-table="{{ $table }}" data-db-columns="{{ json_encode($visibleColumns, JSON_INVALID_UTF8_SUBSTITUTE) }}">
    <aside class="db-objects" data-r87-tables>
        <button type="button" class="r87-table-tab" aria-label="Show or pin table list" aria-pressed="false"><span aria-hidden="true">&#9776;</span><span>Tables</span></button>
        <h2>Tables ({{ $tables->count() }})</h2>
        <small>CCS · {{ $driver }}</small>
        <label for="db-table-search">Find table</label>
        <input id="db-table-search" type="search" autocomplete="off">
        <nav class="db-tree" aria-label="Database tables">
            @foreach($tables as $name)
                <a href="{{ route('developer.database',['table'=>$name,'pane'=>'data']) }}" @if($table===$name) aria-current="page" @endif>{{ $name }}</a>
            @endforeach
        </nav>
        <div class="db-panel-grip" tabindex="0" role="separator" aria-orientation="vertical" aria-label="Resize table list"></div>
    </aside>
    <section class="db-workspace" aria-label="Selected table">
        <header class="db-workbench-header">
            <div class="db-heading">
                <div><h1>{{ $table ?? 'Database Explorer' }}</h1><small>{{ number_format($count) }} matching rows</small></div>
                <div class="db-head-actions">
                    <button type="button" id="db-relation-back" aria-label="Back to previous cell" title="Back to previous cell">←</button>
                    <button type="button" id="db-relation-forward" aria-label="Forward to related row" title="Forward to related row">→</button>
                    <button id="db-edit-mode" class="db-mode-button" type="button" aria-pressed="false" @disabled(!$canWriteHere) @if(!$canWriteHere) title="Read-only view" @endif>Edit mode: OFF</button>
                    <button type="button" id="db-commit" class="db-mode-button" disabled hidden>Commit Update</button>
                    <small id="db-load-status" role="status" hidden></small>
                </div>
            </div>
        @include('developer.partials.explorer-menu')
        <nav class="db-tabs"  aria-label="Table views">
            <a href="{{ request()->fullUrlWithQuery(['pane'=>'data']) }}" @if($pane==='data') aria-current="page" @endif>Data</a>
            <a href="{{ request()->fullUrlWithQuery(['pane'=>'structure']) }}" @if($pane==='structure') aria-current="page" @endif>Structure</a>
            @if($controlsReady)
                <a href="{{ route('developer.database.history') }}">Change history</a>
                @if($developer->can_manage_accounts ?? false)
                    <a href="{{ route('developer.database.permissions') }}">Write permissions</a>
                @endif
                @if($editable && $canWriteHere && $permissions['add'])
                    <a class="dev-btn dev-secondary" data-db-write hidden href="{{ route('developer.database.change',['action'=>'add']) }}">Add request</a>
                @endif
            @endif
        </nav>
        @if($table)
        <div class="db-tools" aria-label="Database tools">
            <a class="dev-btn dev-secondary" href="{{ request()->fullUrl() }}">Refresh</a>
            <label><input type="checkbox" id="db-auto"> Auto-refresh (30s)</label>
            <button type="button" id="db-find-button" class="dev-secondary" aria-controls="db-find" aria-expanded="false">Find text</button>
            <div class="db-layout-controls" aria-label="Grid zoom">
                <button type="button" data-command="zoom-out" aria-label="Zoom out">−</button>
                <output data-db-zoom>100%</output>
                <button type="button" data-command="zoom-in" aria-label="Zoom in">+</button>
                <button type="button" data-command="reset">Reset layout</button>
            </div>
            <button type="button" id="db-query-button" class="dev-secondary" aria-controls="db-query" aria-expanded="false">Query</button>
        </div>
        @endif
        </header>
        @if($table)
        <div id="db-find" class="db-find" hidden>
            <label for="db-find-value">Find text on this page</label>
            <input id="db-find-value" type="search">
            <div class="dev-actions"><button id="db-find-next" type="button">Next match</button><span id="db-find-status" role="status"></span></div>
        </div>
        <form id="db-query" class="db-query" hidden data-url="{{ route('developer.database') }}">
            <label for="db-sql">Query</label>
            <textarea id="db-sql" spellcheck="false">SELECT * FROM {{ $table }};</textarea>
            <p class="dev-muted"><code>SELECT * FROM table</code> or <code>SELECT * FROM table ORDER BY column DESC</code>. Results use the existing paginated Data grid.</p>
            <div class="dev-actions"><button type="submit">Run query</button><span id="db-query-status" role="status"></span></div>
        </form>
        @endif
        @if($table && $pane === 'data')
<form class="db-toolbar" action="{{ route('developer.database') }}" method="GET"><label>Table<select name="table" id="db-filter-table">@foreach($tables as $name)<option @selected($table===$name)>{{ $name }}</option>@endforeach</select></label><label>Filter column<select name="column"><option value="">Select column</option>@foreach($columns as $c)@unless(\App\Http\Controllers\CcsDatabaseViewerController::sensitive($c['name']))<option value="{{ $c['name'] }}" @selected(request('column')===$c['name'])>{{ $c['name'] }}</option>@endunless
@endforeach</select></label><label>Contains<input name="q" value="{{ request('q') }}" maxlength="150"></label><button>Filter</button><a class="dev-btn dev-secondary" href="{{ route('developer.database',['table'=>$table]) }}">Reset</a></form>

        <dialog class="dev-dialog" id="db-pending" aria-labelledby="db-commit-title">
            <form id="db-inline-form" method="POST" action="{{ route('developer.database.preview') }}">
                @csrf
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="commit_inline" value="1">
                <input type="hidden" name="id">
                <input type="hidden" name="expected_version">
                @if($businessFields)
                    <input type="hidden" name="business_table" value="{{ $table }}">
                    <input type="hidden" name="business_values">
                    <input type="hidden" name="business_key">
                @else
                    @foreach($editFields as $field)<input type="hidden" name="{{ $field }}">@endforeach
                @endif
                <header><h2 id="db-commit-title">Commit Update</h2></header>
                <div class="dev-body">
                <p id="db-pending-status"></p>
                <dl id="db-change-diff"></dl>
                <label>Reason for this change<input name="reason" autocomplete="off" required minlength="10" maxlength="500"></label>
                <label>Current developer password<input type="password" name="current_password" required autocomplete="current-password"></label>
                </div>
                <footer>
                    <button type="button" class="dev-secondary" id="db-keep-editing">Keep editing</button>
                    <button type="button" class="dev-secondary" id="db-discard">Discard draft</button>
                    <button type="submit">Back up &amp; save</button>
                </footer>
            </form>
        </dialog>
        <div class="db-grid"><table><thead><tr>@if($table==='ccs_website_requests')<th>Actions</th>@endif
@foreach($columns as $c)<th>@if(!\App\Http\Controllers\CcsDatabaseViewerController::sensitive($c['name']))<a style="color:inherit" href="{{ request()->fullUrlWithQuery(['sort'=>$c['name'],'direction'=>request('direction')==='asc'?'desc':'asc','page'=>1]) }}">{{ $c['name'] }} ↕</a>@else{{ $c['name'] }} 🔒@endif
@if(in_array($c['name'], $primary['columns'] ?? [], true))<span class="db-key" title="Primary key">PK</span>@endif @if(isset($foreign[$c['name']]))<span class="db-key" title="Foreign key">FK</span>@endif</th>@endforeach</tr></thead><tbody>@if($rows)@forelse($rows as $row)
@php
    $canEditRow = $canWriteHere && $permissions['edit'] && ($businessFields
        ? \App\Services\CcsDeveloperBusinessEdits::eligible($row, $businessDefinition)
        : (empty($row->repair_job_id) && empty($row->customer_id) && empty($row->vehicle_id) && $row->status !== 'converted'));
    $rowVersion = $canEditRow && $businessFields
        ? \App\Services\CcsDeveloperBusinessEdits::revision($row, $businessDefinition)
        : ($row->version ?? '');
@endphp
<tr @if(request()->boolean('exact_relation') && request()->filled('r92_focus') && request()->filled('q')) class="r92-linked-row" @endif @if($canEditRow) data-db-row="{{ $row->id ?? 0 }}" @if($businessFields) data-db-key="{{ json_encode(\App\Services\CcsDeveloperBusinessEdits::identity($row, $businessDefinition), JSON_INVALID_UTF8_SUBSTITUTE) }}" @endif data-db-version="{{ $rowVersion }}" data-db-values="{{ json_encode(array_intersect_key((array) $row, array_flip($editFields)), JSON_INVALID_UTF8_SUBSTITUTE) }}" @endif>
@if($table==='ccs_website_requests')<td>
@if(empty($row->repair_job_id)&&empty($row->customer_id)&&empty($row->vehicle_id)&&$row->status!=='converted')
@if($canWriteHere && $permissions['edit'])<a class="dev-btn dev-secondary" data-db-edit-row data-db-write hidden href="{{ route('developer.database.change',['action'=>'edit','id'=>$row->id]) }}">Edit</a>@endif
@if(!$permissions['edit'] && !$permissions['delete'])<span class="dev-muted">Read only</span>@endif
@if($canWriteHere && $permissions['delete'])<a class="dev-btn dev-secondary" data-db-write hidden href="{{ route('developer.database.change',['action'=>'delete','id'=>$row->id]) }}">Delete</a>@endif
@else<span>Linked — protected</span>@endif
</td>@endif
@foreach($columns as $c)<td id="db-cell-{{ $loop->parent->index }}-{{ $loop->index }}" tabindex="-1" data-db-column="{{ $c['name'] }}" @if(request()->boolean('exact_relation') && request()->filled('q') && request()->query('r92_focus')===$c['name']) class="r92-linked-cell" @endif>@if(\App\Http\Controllers\CcsDatabaseViewerController::sensitive($c['name']))[MASKED]@else<?php $value=$row->{$c['name']} ?? null; ?>@if(isset($relations[$c['name']]) && $value !== null && (string) $value !== '')
@php
    $relation = $relations[$c['name']];
@endphp
<a data-db-relation title="Double-click to open related row" href="{{ route('developer.database', ['table'=>$relation['foreign_table'],'pane'=>'data','column'=>$relation['foreign_columns'][0],'q'=>(string)$value,'exact_relation'=>1]) }}">{{ $value }}</a>
@elseif($canEditRow && in_array($c['name'], $editFields, true))
<button type="button" class="db-cell-edit" data-db-field="{{ $c['name'] }}" title="Double-click or press F2 to edit">{{ $value }}</button>
@else
{{ $value===null?'NULL':\Illuminate\Support\Str::limit((string)$value,1000) }}
@endif @endif
@if($table==='customers' && $c['name']==='id' && !empty($row->id) && empty($row->is_system_walkin) && $permissions['delete'] && $developer->can_clear_data && $developer->can_manage_accounts)<a class="r87-delete-link" href="{{ route('developer.r87-customer.preview',$row->id) }}" title="Review and archive this customer without deleting linked records">Archive...</a>@endif
</td>@endforeach</tr>@empty<tr><td colspan="{{ max(1,count($columns)) }}">@if(request()->filled('q')) No rows match this filter. <a href="{{ route('developer.database', ['table'=>$table]) }}">Clear filter</a>
@else This table has no rows.
@endif</td></tr>@endforelse @else<tr><td>No readable columns.</td></tr>@endif</tbody></table></div>
@if($rows && $rows->lastPage() > 1)<div class="db-pages">@if($rows->previousPageUrl())<a href="{{ $rows->previousPageUrl() }}">← Previous</a>@endif<span>Page {{ $rows->currentPage() }} / {{ $rows->lastPage() }}</span>@if($rows->nextPageUrl())<a href="{{ $rows->nextPageUrl() }}">Next →</a>@endif</div>@endif

        @elseif($table)
        <div class="db-grid"><table><thead><tr><th>Column</th><th>Type</th><th>Nullable</th><th>Default</th><th>Actions</th></tr></thead><tbody>@foreach($columns as $c)<tr><td>{{ $c['name'] }}@if(in_array($c['name'], $primary['columns'] ?? [], true))<span class="db-key" title="Primary key">PK</span>@endif @if(isset($foreign[$c['name']]))<span class="db-key" title="Foreign key">FK</span>@endif</td><td>{{ $c['type'] }}</td><td>{{ $c['nullable']?'Yes':'No' }}</td><td>{{ \App\Http\Controllers\CcsDatabaseViewerController::sensitive($c['name'])?'[MASKED]':($c['default']===null?'NULL':$c['default']) }}</td><td><button type="button" class="dev-secondary r87-hide-column" data-r87-hide-column="{{ $c['name'] }}">Hide / Show</button> @if(str_starts_with($c['name'],'custom_') && in_array($table,['customers','vehicles','repair_jobs','inventory_items'],true) && $permissions['delete'] && $developer->can_clear_data && $developer->can_manage_accounts && $driver==='sqlite')<a class="r87-delete-link" href="{{ route('developer.r87-column.preview',['table'=>$table,'column'=>$c['name']]) }}">Delete column...</a>@else<span class="dev-muted">Protected</span>@endif</td></tr>@endforeach</tbody></table></div>
        @endif
        <details class="db-activity" data-db-activity>
            <summary>Activity</summary>
            <ol aria-label="Recent explorer activity"></ol>
        </details>
        <div class="db-status dev-muted">
            <div class="db-status-context">
                <span>{{ $driver }}</span> · <span data-db-operation role="status">Ready</span>
            </div>
            @include('developer.partials.hosting-performance')
            <span class="db-access-status">{{ $canWriteHere ? 'Write access' : 'Read only' }}</span>
        </div>
    </section>
</div>
<dialog id="db-row-editor" class="dev-dialog" aria-labelledby="db-row-title">
    <form method="POST" action="{{ route('developer.database.preview') }}">
        @csrf
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id">
        <input type="hidden" name="expected_version">
        <header><h2 id="db-row-title">Edit website request</h2></header>
        <div class="dev-body db-row-fields">
            <div class="dev-grid">
                <label>Type<select name="kind">@foreach(['inspection','quote','contact','warranty','complaint'] as $kind)<option>{{ $kind }}</option>@endforeach</select></label>
                @foreach(['name'=>'Name','phone'=>'Phone','vehicle'=>'Vehicle','registration_number'=>'Plate','reference'=>'Serial / reference'] as $field => $label)
                    <label>{{ $label }}<input name="{{ $field }}" @required(in_array($field, ['name','phone'], true))></label>
                @endforeach
            </div>
            <label>Message<textarea name="message" required maxlength="4000" style="min-height:100px"></textarea></label>
            <label>Reason for this change<input name="reason" required minlength="10" maxlength="500"></label>
            <label>Current developer password<input name="current_password" type="password" required autocomplete="current-password"></label>
        </div>
        <footer><button type="button" class="dev-secondary" id="db-close-editor">Cancel</button><button>Review changes</button></footer>
    </form>
</dialog>
