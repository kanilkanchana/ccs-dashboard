@extends('developer.layout')
@section('title','Customer Authentication')
@section('content')
<div class="dev-head"><div><h1>Customer Authentication &amp; Messaging</h1><p class="dev-muted">R75 · Vehicle registration + registered WhatsApp number</p></div></div>
@if(session('r57_notice'))<section class="dev-card"><p role="status">{{ session('r57_notice') }}</p></section>@endif
@if($errors->any())<section class="dev-card dev-danger">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</section>@endif
<div class="dev-grid"><section class="dev-card"><h2>Current login method</h2><p><strong>{{ $cfg['mode']==='whatsapp_otp'?'WhatsApp Authentication OTP':'Email secure link' }}</strong></p><p class="dev-muted">First-time activation and password recovery use the selected method. Returning customers enter their existing password. Email links expire after 10 minutes and are single use.</p><p>Gmail configuration: <strong>{{ $gmail?'Ready':'Missing' }}</strong><br>Database migration: <strong>{{ $migrated?'Ready':'Required' }}</strong></p><p>WhatsApp OTP requires an approved and readable Authentication Copy Code template. Email-only remains available while approval is pending.</p></section><section class="dev-card"><h2>Notification readiness</h2><p>New website/account WhatsApp: <strong>{{ $cfg['wa_updates']?'On':'Off' }}</strong><br>New website/account Email: <strong>{{ $cfg['email_updates']?'On':'Off' }}</strong></p><p>Existing invoice/job/warranty WhatsApp: {{ !empty($legacy['whatsapp']['enabled'])?'On':'Off' }}<br>Existing invoice/job/warranty Email: {{ !empty($legacy['email']['enabled'])?'On':'Off' }}</p><p class="dev-muted">Legacy notifications keep their existing owner settings and approved template mapping. New events respect saved contact consent, current contacts and the 50/day shared WhatsApp safety cap.</p><p>Last R57 scheduler run: {{ $last['at']??'Not recorded' }}</p></section></div>
@if($developer->can_manage_accounts)
<section class="dev-card" style="margin-top:18px" id="ccs-r74-mode-switch">
<h2>Authentication &amp; new transactional notifications</h2>
@php($requestedMode=$cfg['requested_mode']??$cfg['mode'])
@if($requestedMode==='whatsapp_otp' && $cfg['mode']!=='whatsapp_otp')
<p role="status" style="border-left:3px solid #ffcd32;padding:10px 14px"><strong>WhatsApp + Email requested — pending provider readiness.</strong><br>Customer login shows both choices: WhatsApp is greyed out and secure email remains available. Click Switch to WhatsApp + Email again after template approval to enable OTP sending.</p>
@endif
<div class="dev-grid" style="margin-bottom:16px">
<div class="dev-card"><strong>Email only @if($requestedMode==='email_link') · SELECTED @endif @if($cfg['mode']==='email_link') · ACTIVE @endif</strong><p class="dev-muted">Secure email link for activation and recovery. New transactional Email on, WhatsApp off when switched.</p></div>
<div class="dev-card"><strong>WhatsApp + Email @if($requestedMode==='whatsapp_otp') · SELECTED @endif @if($cfg['mode']==='whatsapp_otp') · ACTIVE @elseif($requestedMode==='whatsapp_otp') · OTP INACTIVE @endif</strong><p class="dev-muted">WhatsApp Authentication OTP when approved, with the existing secure-email alternative. Both new transactional channels on when switched.</p></div>
</div>
<form method="POST" action="{{ route('developer.r57-auth.save') }}">@csrf
<label>Authentication template name<input name="name" value="{{ $cfg['name'] }}" required maxlength="100" pattern="[a-z0-9_]{1,100}"></label>
<label>Authentication template language<select name="language">@foreach(['en','en_US','en_GB'] as $lang)<option value="{{ $lang }}" @selected($cfg['language']===$lang)>{{ $lang }}</option>@endforeach</select></label>
<label>Confirm developer password<input type="password" name="password" required maxlength="200" autocomplete="current-password"></label>
<p class="dev-muted">Email only hides the WhatsApp verification choice. WhatsApp + Email shows both choices even while approval is pending. The WhatsApp button becomes usable only when provider readiness has been verified. Enter your developer password, then click the required mode. Switching checks template approval without sending messages. Existing passwords remain valid; a changed authentication configuration invalidates outstanding access challenges.</p>
<div style="display:flex;flex-wrap:wrap;gap:10px;margin:14px 0">
<button type="submit" name="action" value="email_only" class="{{ $cfg['mode']==='email_link'?'dev-secondary':'' }}">Switch to Email only</button>
<button type="submit" name="action" value="whatsapp_email" class="{{ $cfg['mode']==='whatsapp_otp'?'dev-secondary':'' }}">Switch to WhatsApp + Email</button>
</div>
<hr style="border:0;border-top:1px solid #42504c;margin:20px 0">
<h3>New transactional notification options</h3>
<label class="dev-check"><input type="checkbox" name="wa_updates" value="1" @checked($cfg['wa_updates']) @disabled($cfg['mode']!=='whatsapp_otp')> Enable new transactional WhatsApp notifications</label>
<label class="dev-check"><input type="checkbox" name="email_updates" value="1" @checked($cfg['email_updates'])> Enable new transactional Email notifications</label>
<p class="dev-muted">Mode buttons apply the default channel pair. To change notification options independently for the active mode, enter the password and use Save notification options. WhatsApp is available here only in WhatsApp + Email mode. These options do not turn off secure access emails or change existing invoice/job/warranty notification settings.</p>
<button type="submit" name="action" value="notifications" class="dev-secondary">Save notification options</button>
</form></section>
<section class="dev-card" style="margin-top:18px"><h2>API readiness check</h2><p>Checks Gmail OAuth and template status; does not send any messages or spend wallet funds.</p><form method="POST" action="{{ route('developer.r57-auth.check') }}">@csrf<button class="dev-secondary" name="provider" value="gmail">Check Gmail OAuth</button> <button class="dev-secondary" name="provider" value="ycloud">Check YCloud template approval</button></form>@if(session('r57_check'))<div class="dev-table-wrap"><table><thead><tr><th>Integration</th><th>Result</th></tr></thead><tbody>@foreach(session('r57_check') as $name=>$result)<tr><td>{{ $name }}</td><td>{{ $result }}</td></tr>@endforeach</tbody></table></div>@endif</section>@else<section class="dev-card"><p>Only a developer with account-management permission can change authentication settings.</p></section>@endif
<section class="dev-card" style="margin-top:18px"><h2>New notification events</h2><p class="dev-muted">Submitted means accepted by the provider, not confirmed delivered. Waiting means a template or provider needs attention. Review means check the provider before any retry. No access tokens or passwords are shown.</p><div class="dev-table-wrap"><table><thead><tr><th>Event</th><th>Template</th><th>WhatsApp</th><th>Email</th><th>Created</th></tr></thead><tbody>@forelse($events as $event)<tr><td>{{ $event->id }}</td><td>{{ $event->kind }}</td><td>{{ $event->wa_state }}</td><td>{{ $event->email_state }}</td><td>{{ $event->created_at }}</td></tr>@empty<tr><td colspan="5">No new notification events.</td></tr>@endforelse</tbody></table></div></section>
@endsection
