@extends('developer.layout')
@section('title','Database permissions')
@section('content')
<div class="dev-head"><h1>Database Permissions</h1></div>
<p class="dev-muted">Edit applies to supported SQLite table columns. Add and Delete apply to unlinked Website Requests.</p>
<section class="dev-card ccs-permissions">
    @foreach($accounts as $account)
        <details>
            <summary><strong>{{ $account->name }}</strong> <span class="dev-muted">{{ $account->email }}</span>
                @if(!$account->active) <span class="ccs-team-state" data-disabled>Disabled</span> @endif
            </summary>
            <form method="POST" action="{{ route('developer.database.permissions.save') }}">
                @csrf
                <input name="developer_id" type="hidden" value="{{ $account->id }}">
                <div class="dev-actions">
                    @foreach(['add','edit','delete'] as $action)
                        <label><input type="checkbox" name="can_{{ $action }}" value="1" @checked((bool)($grants->get($account->id)?->{'can_'.$action}??false)) @disabled(!$account->active)> {{ ucfirst($action) }}</label>
                    @endforeach
                </div>
                @if($account->active)
                    <label>Current administrator password<input name="current_password" type="password" required autocomplete="current-password"></label>
                    <button type="submit">Save permissions</button>
                @endif
            </form>
        </details>
    @endforeach
</section>
@endsection
