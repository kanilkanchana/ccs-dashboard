@extends('developer.layout')
@section('title', 'Selective Data Purge')
@section('content')
<div class="dev-head"><h1>Selective Data Purge</h1></div>
<section class="dev-card">
    <form method="POST" action="{{ route('developer.purge.preview') }}" id="purge-filters">
        @csrf
        <label>Period
            <select name="mode" id="purge-mode">
                <option value="day">Specific date</option>
                <option value="range">Date range / Month / Year-end</option>
            </select>
        </label>
        <div class="dev-grid">
            <label>Start date <input type="date" name="start" required></label>
            <label id="purge-end">End date <input type="date" name="end"></label>
        </div>
        <fieldset>
            <legend>Records to delete</legend>
            @foreach(\App\Services\CcsDeveloperPurge::LABELS as $key => $label)
                <label class="dev-check">
                    <input type="checkbox" name="categories[]" value="{{ $key }}" @disabled(!isset($categories[$key]))>
                    {{ $label }} @unless(isset($categories[$key])) (unavailable) @endunless
                </label>
            @endforeach
        </fieldset>
        <p class="dev-muted">Inventory uses creation dates. Selecting inventory can remove current stock items. Dates follow the dates stored in CCS records.</p>
        <button>Preview deletion</button>
    </form>
</section>
@php($plan = session('ccs_selective_purge'))
@if($plan && $plan['expires'] >= time())
<dialog id="purge-preview" class="dev-dialog" aria-labelledby="purge-preview-title">
    <form method="POST" action="{{ route('developer.purge.apply') }}" autocomplete="off">
        @csrf
        <input type="hidden" name="token" value="{{ $plan['token'] }}">
        <header><h2 id="purge-preview-title">Review permanent deletion</h2></header>
        <div class="dev-body">
            <p>{{ $plan['filters']['start'] }} to {{ $plan['filters']['end'] }}</p>
            <table><thead><tr><th>Table</th><th>Rows</th></tr></thead><tbody>
            @foreach($plan['snapshot']['counts'] as $table => $count)
                <tr><td>{{ $table }}</td><td>{{ number_format($count) }}</td></tr>
            @endforeach
            </tbody></table>
            @unless(in_array('stock', $plan['filters']['categories'], true))
                <p>Stock quantities and stock items are preserved.</p>
            @endunless
            @if(array_sum($plan['snapshot']['counts']))
                <label>Type CONFIRM-DELETE <input name="confirmation" required pattern="CONFIRM-DELETE"></label>
                <label>Developer password <input name="current_password" type="password" required autocomplete="current-password"></label>
            @else
                <p>No matching records.</p>
            @endif
        </div>
        <footer>
            <button type="button" id="purge-cancel" class="dev-secondary">Close preview</button>
            @if(array_sum($plan['snapshot']['counts']))
                <button type="submit" id="purge-apply" disabled>Back up and delete</button>
            @endif
        </footer>
    </form>
</dialog>
@endif
<script>
    const mode = document.getElementById('purge-mode');
    const end = document.getElementById('purge-end');
    function syncRange() {
        end.hidden = mode.value === 'day';
        end.querySelector('input').disabled = end.hidden;
        end.querySelector('input').required = !end.hidden;
    }
    mode.addEventListener('change', syncRange);
    syncRange();

    const preview = document.getElementById('purge-preview');
    if (preview) {
        preview.showModal();
        document.getElementById('purge-cancel').addEventListener('click', () => preview.close());
        const apply = document.getElementById('purge-apply');
        if (apply) {
            const form = apply.form;
            form.addEventListener('input', () => { apply.disabled = !form.checkValidity(); });
            form.addEventListener('submit', () => { apply.disabled = true; });
        }
    }
</script>
@endsection
