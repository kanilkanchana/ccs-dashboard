@extends('ccs.layout')
@section('title', __('Staff'))
@section('body-class', 'ccs-directory-page r3-listing')
@section('content')
<style>
.r19-staff{display:grid;gap:20px;min-width:0}.r19-staff .heading{margin:0}.r19-staff .r19-filter{display:flex;flex-wrap:wrap;gap:10px;align-items:end;padding:15px}.r19-staff .r19-filter label{display:grid;gap:5px;font-size:12px}.r19-staff .r19-filter input{min-width:230px}.r19-columns{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;align-items:start}.r19-column{border:1px solid var(--line,#323239);border-radius:14px;background:var(--panel,#18181c);min-width:0;overflow:hidden}.r19-column-head{padding:18px;border-bottom:1px solid var(--line,#323239)}.r19-column-head h2{font-size:19px;margin:0}.r19-column-head p{font-size:12px;line-height:1.5;margin:6px 0 12px;color:var(--muted,#a1a1aa)}.r19-counts{display:flex;gap:8px;flex-wrap:wrap;margin:12px 0}.r19-counts span{font-size:12px;padding:5px 8px;border-radius:6px;background:rgba(128,128,128,.1)}.r19-column-head .btn{width:100%;justify-content:center}.r19-members{display:grid;gap:10px;padding:12px}.r19-member{padding:13px;border:1px solid var(--line,#323239);border-radius:10px;min-width:0}.r19-member-top{display:flex;align-items:center;gap:10px}.r19-avatar{display:grid;place-items:center;flex:none;width:38px;height:38px;border-radius:10px;background:rgba(249,115,22,.14);color:#f97316;font-weight:800}.r19-person{min-width:0;flex:1}.r19-person b,.r19-person small{display:block;overflow-wrap:anywhere}.r19-person small{color:var(--muted,#a1a1aa);font-size:12px;margin-top:4px}.r19-member-meta{display:flex;justify-content:space-between;gap:6px;align-items:center;margin:12px 0}.r19-member-actions{display:flex;gap:7px;flex-wrap:wrap}.r19-member-actions .btn{font-size:12px}.r19-danger{color:#ef4444!important;border-color:rgba(239,68,68,.45)!important}.r19-empty{padding:16px;text-align:center;color:var(--muted,#a1a1aa);font-size:13px}.r19-staff dialog{width:min(540px,calc(100% - 28px));max-height:calc(100dvh - 30px);overflow:auto}.r19-staff .r19-fields{display:grid;gap:12px}.r19-staff .r19-fields label{display:grid;gap:5px}.r19-staff .r19-fields input,.r19-staff .r19-fields select{width:100%}.r19-staff .r19-fields input[type=checkbox]{width:auto}.r19-audit{padding:16px;min-width:0}.r19-audit .tablewrap{overflow:auto}.r19-audit table{width:100%;min-width:600px}.r19-audit-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px}.r19-audit-head h2{margin:0}.r19-staff [hidden]{display:none!important}html[data-ccs-theme=light] .r19-column{background:#fff;border-color:#dedee4}html[data-ccs-theme=light] .r19-member,html[data-ccs-theme=light] .r19-column-head{border-color:#dedee4}html[data-ccs-theme=light] .r19-person small,html[data-ccs-theme=light] .r19-column-head p{color:#52525b}@media(max-width:1100px){.r19-columns{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:700px){.r19-columns{grid-template-columns:1fr}.r19-staff .r19-filter label,.r19-staff .r19-filter input{width:100%;min-width:0}}

/* R25: compact, intrinsic-height staff windows (all roles and removal). */
body.ccs-v2-live #ccsPageContent .r19-staff dialog.r25-staff-dialog[open]{
 position:fixed!important;inset:0!important;margin:auto!important;box-sizing:border-box!important;
 width:min(560px,calc(100vw - 24px))!important;max-width:calc(100vw - 24px)!important;
 height:fit-content!important;min-height:0!important;max-height:calc(100dvh - 24px)!important;
 padding:0!important;display:flex!important;flex-direction:column!important;overflow:hidden!important;
 border-radius:14px!important;border:1px solid var(--line,#323239)!important;
 background:var(--v2-panel,var(--panel,#18181c))!important;color:var(--v2-ink,var(--ink,#f4f4f5))!important;
 box-shadow:0 24px 80px rgba(0,0,0,.48)!important;
}
body.ccs-v2-live #ccsPageContent .r19-staff dialog.r25-staff-dialog:not([open]){display:none!important}
#ccsPageContent .r25-staff-dialog::backdrop{background:rgba(0,0,0,.65)}
body.ccs-v2-live #ccsPageContent .r25-staff-dialog>.modalhead{
 display:flex!important;align-items:center!important;justify-content:space-between!important;flex:0 0 auto!important;
 padding:16px 20px!important;min-height:0!important;height:auto!important;margin:0!important;gap:12px!important;
 border-bottom:1px solid var(--line,#323239)!important;
}
#ccsPageContent .r25-staff-dialog>.modalhead h2{font-size:20px!important;line-height:1.25!important;margin:0!important}
body.ccs-v2-live #ccsPageContent .r19-staff dialog.r25-staff-dialog>form{
 display:flex!important;flex-direction:column!important;flex:0 1 auto!important;min-height:0!important;height:auto!important;
 max-height:none!important;min-width:0!important;padding:0!important;margin:0!important;gap:0!important;overflow:hidden!important;
}
body.ccs-v2-live #ccsPageContent .r19-staff dialog.r25-staff-dialog>form>.modalbody.r19-fields{
 display:grid!important;grid-template-columns:minmax(0,1fr)!important;grid-auto-rows:max-content!important;
 align-items:start!important;align-content:start!important;gap:14px!important;
 padding:20px!important;margin:0!important;min-height:0!important;height:auto!important;max-height:none!important;
 overflow:auto!important;flex:0 1 auto!important;overscroll-behavior:contain;
}
body.ccs-v2-live #ccsPageContent .r25-staff-dialog .r19-fields>label{
 display:grid!important;grid-template-rows:auto auto!important;gap:6px!important;align-content:start!important;
 align-items:center!important;margin:0!important;padding:0!important;height:auto!important;min-height:0!important;
 font-size:13px!important;line-height:1.4!important;font-weight:600!important;
}
body.ccs-v2-live #ccsPageContent .r25-staff-dialog .r19-fields :is(input:not([type=checkbox]):not([type=hidden]),select){
 display:block!important;box-sizing:border-box!important;width:100%!important;min-width:0!important;
 height:44px!important;min-height:44px!important;max-height:44px!important;line-height:1.35!important;
 font-size:14px!important;padding:10px 12px!important;margin:0!important;border-radius:8px!important;
}
body.ccs-v2-live #ccsPageContent .r25-staff-dialog .r19-fields p{margin:0!important;font-size:13px!important;line-height:1.5!important;overflow-wrap:anywhere}
body.ccs-v2-live #ccsPageContent .r25-staff-dialog .r19-fields .r25-confirm{display:flex!important;align-items:center!important;gap:9px!important;font-weight:400!important}
body.ccs-v2-live #ccsPageContent .r25-staff-dialog input[type=checkbox]{flex:none!important;width:18px!important;height:18px!important;min-height:18px!important;margin:0!important;accent-color:#f97316}
body.ccs-v2-live #ccsPageContent .r19-staff dialog.r25-staff-dialog .modalfoot{
 display:flex!important;justify-content:flex-end!important;align-items:center!important;flex-wrap:wrap!important;gap:9px!important;
 padding:13px 20px!important;margin:0!important;flex:0 0 auto!important;height:auto!important;min-height:0!important;
 border-top:1px solid var(--line,#323239)!important;background:var(--v2-panel,var(--panel,#18181c))!important;
}
#ccsPageContent .r25-staff-dialog .modalfoot .btn{min-height:42px!important;white-space:normal!important;justify-content:center}
@media(max-width:480px){
 body.ccs-v2-live #ccsPageContent .r25-staff-dialog>.modalhead{padding:13px 15px!important}
 body.ccs-v2-live #ccsPageContent .r19-staff dialog.r25-staff-dialog>form>.modalbody.r19-fields{padding:15px!important;gap:12px!important}
 body.ccs-v2-live #ccsPageContent .r19-staff dialog.r25-staff-dialog .modalfoot{padding:12px 15px!important}
 #ccsPageContent .r25-staff-dialog .modalfoot .btn{flex:1 1 0;min-width:0}
}
</style>
@php
$labels=['cashier'=>'Cashiers','technician'=>'Technicians','manager'=>'Managers & Owners'];
$descriptions=['cashier'=>'Job cards, POS, credit & sales, customers, vehicles, stock and warranty.','technician'=>'Workshop personnel only. No email, password or dashboard access is required.','manager'=>'Manager login accounts, plus existing protected owner accounts. Managers cannot manage credentials or API settings.'];
$admin=app(\App\Services\CcsAdministration::class);
@endphp
<div class="r19-staff"><div class="heading"><div><div class="eyebrow">WORKSHOP</div><h1>Staff management</h1><p>Manage personnel, sign-in accounts, status and staff activity.</p></div></div>
<form method="GET" action="{{ route('ccs.settings.users') }}" class="card r19-filter"><label>Search name or email<input name="q" type="search" maxlength="150" value="{{ request('q') }}" placeholder="Search staff..."></label><label>Status<select name="status"><option value="">All statuses</option><option value="active" @selected(request('status')==='active')>Active</option><option value="inactive" @selected(request('status')==='inactive')>Inactive</option></select></label><button type="submit" class="btn primary">Search</button><a class="btn" href="{{ route('ccs.settings.users') }}">Reset</a></form>
@if(session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="notice danger" role="alert">{{ $errors->first() }}</div>@endif
<div class="r19-columns">
@foreach($groups as $group=>$members)
<section class="r19-column"><header class="r19-column-head"><h2>{{ $labels[$group] }}</h2><p>{{ $descriptions[$group] }}</p><div class="r19-counts"><span>{{ $members->count() }} listed</span><span>{{ $members->where('ccs_active',1)->count() }} active</span><span>{{ $members->where('ccs_active',0)->count() }} inactive</span></div><button type="button" class="btn primary" data-r19-open="r19-new-{{ $group }}">+ Add {{ ucfirst($group) }}</button></header>
<div class="r19-members">
@forelse($members as $member)
@php
$role=$admin->role($member);
$self=(int)$member->id===(int)auth()->id();
@endphp
<article class="r19-member"><div class="r19-member-top"><span class="r19-avatar">{{ mb_strtoupper(mb_substr($member->name,0,2)) }}</span><div class="r19-person"><b>{{ $member->name }}</b><small>{{ $role==='technician'?'Personnel · no login':$member->email }}</small></div></div><div class="r19-member-meta"><span class="badge {{ $member->ccs_active?'green':'red' }}">{{ $member->ccs_active?'Active':'Inactive' }}</span><small>{{ ucfirst($role) }} · #{{ $member->id }}</small></div><div class="r19-member-actions"><button type="button" class="btn small" data-r19-open="r19-edit-{{ $member->id }}">Edit / status</button>@if(!$self)<button type="button" class="btn small r19-danger" data-r19-open="r19-delete-{{ $member->id }}">Delete</button>@else<span class="muted">Your account</span>@endif</div></article>
@empty<div class="r19-empty">No staff match the current filter.</div>@endforelse
</div></section>
@endforeach
</div>
<section class="card r19-audit"><div class="r19-audit-head"><div><h2>Staff audit log</h2><p class="muted">Latest 25 staff and sign-in changes. Historical references are retained after deletion.</p></div><a class="btn" href="{{ route('ccs.settings.audit') }}">Full audit log</a></div><div class="tablewrap"><table class="tbl"><thead><tr><th>Date / time</th><th>Action</th><th>Performed by</th><th>Record ID</th></tr></thead><tbody>@forelse($staffLogs as $log)<tr><td>{{ $log->created_at }}</td><td>{{ ucfirst(str_replace('_',' ',$log->action)) }}</td><td>{{ $log->actor ?? 'System / unknown' }}</td><td>{{ $log->entity_id ?? '—' }}</td></tr>@empty<tr><td colspan="4">No staff activity recorded.</td></tr>@endforelse</tbody></table></div></section>
@foreach($groups as $group=>$members)
@foreach(collect([null])->concat($members->values()) as $member)
@php
$editing=$member!==null;
$role=$editing?$admin->role($member):$group;
$dialog=$editing?'r19-edit-'.$member->id:'r19-new-'.$group;
$retry=old('staff_dialog')===$dialog;
$ownerRole=$role==='owner';
@endphp
<dialog class="r25-staff-dialog" id="{{ $dialog }}" @if($retry) data-r19-retry @endif><div class="modalhead"><h2>{{ $editing?'Edit':'Add' }} {{ ucfirst($role) }}</h2><button type="button" class="btn small" data-r19-close aria-label="Close">×</button></div>
<form method="POST" action="{{ route('ccs.settings.user-save') }}" data-ccs-native-submit>@csrf<input type="hidden" name="staff_dialog" value="{{ $dialog }}">@if($editing)<input type="hidden" name="id" value="{{ $member->id }}">@endif<input type="hidden" name="role" value="{{ $role }}"><div class="modalbody r19-fields">
<label>Full name<input name="name" maxlength="150" required value="{{ $retry?old('name'):($member->name??'') }}"></label>
@if($role!=='technician')<label>Login email<input name="email" type="email" maxlength="255" required @if($ownerRole) readonly @endif value="{{ $retry?old('email'):($member->email??'') }}"></label>@endif
<label>Status<select name="active"><option value="1" @selected($retry?(string)old('active')==='1':(!$editing||$member->ccs_active))>Active</option><option value="0" @selected($retry?(string)old('active')==='0':($editing&&!$member->ccs_active))>Inactive</option></select></label>
@if($role==='technician')<p class="muted">Active technicians appear in job-card assignment choices. No dashboard account is issued.</p>@elseif($ownerRole)<p class="muted">Owner role is protected. Change your own name, email or password in Settings → Security → Owner Account.</p>@else<label>{{ $editing?'New password (optional)':'Password' }}<input name="password" type="password" minlength="6" maxlength="128" autocomplete="new-password" @required(!$editing)></label><label>Confirm password<input name="password_confirmation" type="password" minlength="6" maxlength="128" autocomplete="new-password" @required(!$editing)></label>@endif
@if($retry&&$errors->any())<p class="notice danger">{{ $errors->first() }}</p>@endif
</div><div class="modalfoot"><button type="button" class="btn" data-r19-close>Cancel</button><button type="submit" class="btn primary">Save {{ $role==='technician'?'personnel':'account' }}</button></div></form></dialog>
@if($editing&&(int)$member->id!==(int)auth()->id())
@php
$deleteDialog='r19-delete-'.$member->id;
$retryDelete=old('staff_dialog')===$deleteDialog;
@endphp
<dialog class="r25-staff-dialog" id="{{ $deleteDialog }}" @if($retryDelete) data-r19-retry @endif><div class="modalhead"><h2>Delete {{ $role==='technician'?'personnel':'account' }}</h2><button type="button" class="btn small" data-r19-close aria-label="Close">×</button></div><form method="POST" action="{{ route('ccs.settings.user-save') }}" data-ccs-native-submit>@csrf<input type="hidden" name="staff_action" value="remove"><input type="hidden" name="id" value="{{ $member->id }}"><input type="hidden" name="staff_dialog" value="{{ $deleteDialog }}"><div class="modalbody r19-fields"><p>Remove <strong>{{ $member->name }}</strong> from active staff. Existing job and audit references remain intact.</p><label>Confirm your owner password<input type="password" name="current_password" required autocomplete="current-password"></label><label class="r25-confirm"><input type="checkbox" name="confirm_remove" value="1" required> I confirm removal.</label>@if($retryDelete&&$errors->any())<p class="notice danger">{{ $errors->first() }}</p>@endif</div><div class="modalfoot"><button type="button" class="btn" data-r19-close>Cancel</button><button type="submit" class="btn r19-danger">Delete record</button></div></form></dialog>
@endif
@endforeach
@endforeach
</div>
<script>(()=>{document.querySelectorAll('[data-r19-open]').forEach(b=>b.addEventListener('click',()=>{const d=document.getElementById(b.dataset.r19Open);if(d&&!d.open)d.showModal()}));document.querySelectorAll('[data-r19-close]').forEach(b=>b.addEventListener('click',()=>b.closest('dialog').close()));const retry=document.querySelector('[data-r19-retry]');if(retry&&!retry.open)retry.showModal()})();</script>
@endsection
