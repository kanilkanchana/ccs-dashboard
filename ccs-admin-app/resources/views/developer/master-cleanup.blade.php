@extends('developer.layout')
@section('title','Master Data Cleanup')
@section('content')
<div class="dev-head"><h1>Master Data Cleanup</h1></div>
<form class="dev-card" method="POST" action="{{ route('developer.master-cleanup.preview') }}">
    @csrf
    <fieldset style="border:0;padding:0;margin:0">
        <legend><strong>Choose categories to delete across all dates</strong></legend>
        <div class="dev-grid">
            @foreach($groups as $key => [$label, $tables])
                <label class="dev-check">
                    <input type="checkbox" name="categories[]" value="{{ $key }}" @checked(in_array($key, $plan['categories'] ?? [], true))>
                    <span>{{ $label }}</span>
                </label>
            @endforeach
        </div>
    </fieldset>
    <div class="dev-actions"><button type="submit">Preview cleanup</button></div>
</form>
@if($plan)
    <section class="dev-card">
        <h2>Cleanup preview · {{ number_format(array_sum($plan['snapshot']['counts'])) }} records</h2>
        <div class="dev-table-wrap"><table>
            <thead><tr><th>Table</th><th>Records to delete</th></tr></thead>
            <tbody>
            @foreach($plan['snapshot']['counts'] as $table => $count)
                <tr><td>{{ $table }}</td><td>{{ number_format($count) }}</td></tr>
            @endforeach
            </tbody>
        </table></div>
        @if($plan['snapshot']['blockers'])
            <div class="dev-notice" role="alert">
                <strong>Cleanup locked. Resolve these relationships and preview again.</strong>
                <ul>
                    @foreach($plan['snapshot']['blockers'] as $reason)
                        <li>{{ $reason }}</li>
                    @endforeach
                </ul>
            </div>
        @elseif(array_sum($plan['snapshot']['counts']) > 0)
            <form method="POST" action="{{ route('developer.master-cleanup.apply') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $plan['token'] }}">
                <p>The preview expires after 10 minutes. The system takes a full database backup before deletion.</p>
                <label>Type <strong>CLEAN-MASTER-DATA</strong>
                    <input name="confirmation" required autocomplete="off" pattern="CLEAN-MASTER-DATA" spellcheck="false">
                </label>
                <label>Current developer password
                    <input type="password" name="current_password" required maxlength="128" autocomplete="current-password">
                </label>
                <div class="dev-actions"><button type="submit" style="background:#fecaca;color:#451e25">Back up and delete selected records</button></div>
            </form>
        @else
            <p>There are no records to delete in these categories.</p>
        @endif
    </section>
@else
    <p class="dev-muted">Deletion is locked until you preview the selected categories.</p>
@endif
@endsection
