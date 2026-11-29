@extends('developer.layout')
@section('title','Developer Team')
@section('content')
<div class="dev-head">
    <h1>Developer Team</h1>
    <button type="button" onclick="document.getElementById('new-member').showModal()">Add developer</button>
</div>
<section class="dev-card ccs-team-table">
    <div class="dev-table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Login</th><th>Data maintenance</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach($accounts as $member)
                <tr>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->email }}</td>
                    <td><span class="ccs-team-state" @if(!$member->active) data-disabled @endif>{{ $member->active ? 'Enabled' : 'Disabled' }}</span></td>
                    <td>{{ $member->can_clear_data ? 'Allowed' : 'Restricted' }}</td>
                    <td>
                    @if(!$member->can_manage_accounts && $member->id !== $developer->id)
                        <div class="ccs-team-actions">
                            <button type="button" class="dev-secondary" onclick="document.getElementById('member-{{ $member->id }}').showModal()">Edit</button>
                            <button type="button" class="ccs-remove" onclick="document.getElementById('remove-{{ $member->id }}').showModal()">Remove</button>
                        </div>
                    @else
                        <span class="dev-muted">Team administrator</span>
                    @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</section>
<dialog id="new-member" class="dev-dialog ccs-compact-dialog">@include('developer.partials.member-form',['member'=>null])</dialog>
@foreach($accounts as $member)
    @if(!$member->can_manage_accounts && $member->id !== $developer->id)
        <dialog id="member-{{ $member->id }}" class="dev-dialog ccs-compact-dialog">@include('developer.partials.member-form',['member'=>$member])</dialog>
        <dialog id="remove-{{ $member->id }}" class="dev-dialog ccs-compact-dialog" aria-labelledby="remove-title-{{ $member->id }}">
            <form method="POST" action="{{ route('developer.team.remove', ['id'=>$member->id]) }}">
                @csrf
                @method('DELETE')
                <header><h2 id="remove-title-{{ $member->id }}">Remove developer</h2></header>
                <div class="dev-body">
                    <p><strong>{{ $member->name }}</strong><br>{{ $member->email }}</p>
                    <p>Removal revokes this account’s access and keeps its activity history.</p>
                    <label>Your administrator password<input name="current_password" type="password" required maxlength="128" autocomplete="current-password"></label>
                </div>
                <footer>
                    <button type="button" class="dev-secondary" onclick="this.closest('dialog').close()">Cancel</button>
                    <button type="submit" class="ccs-remove">Remove developer</button>
                </footer>
            </form>
        </dialog>
    @endif
@endforeach
@endsection
