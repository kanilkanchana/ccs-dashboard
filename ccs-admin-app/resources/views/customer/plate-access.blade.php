@php($mode = request('method'))
<nav class="login-mode" aria-label="Customer account">
    <a href="{{ route('customer.login') }}" class="{{ !in_array($mode,['signup','reset'],true) ? 'is-selected' : '' }}">Log in</a>
    <a href="{{ route('customer.login',['method'=>'signup']) }}" class="{{ $mode==='signup' ? 'is-selected' : '' }}">Sign up</a>
</nav>
<h2 id="form-title">{{ $mode==='signup' ? 'Create your account' : ($mode==='reset' ? 'Reset your password' : 'Welcome back.') }}</h2>
@if(session('otp_status'))<p role="status">{{ session('otp_status') }}</p>@endif
@if($errors->any())<ul role="alert">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
@if(in_array($mode,['signup','reset'],true))
    @if(request('step')==='password' && session('ccs_plate_password'))
        <form method="post" action="{{ route('customer.plate.password') }}">@csrf
        @if($mode === 'signup' && session('ccs_plate_password.offer_whatsapp'))
            <label class="login-field">WhatsApp number (optional)<input name="whatsapp" type="tel" maxlength="30" autocomplete="tel" value="{{ old('whatsapp') }}"></label>
        @endif
        <label class="login-field">New password<input name="password" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label>
        <label class="login-field">Confirm password<input name="password_confirmation" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label>
        <button class="login-submit">Save password</button>
        </form>
    @elseif($mode === 'signup' && request('step') === 'email' && session('ccs_signup_email_choice.expires', 0) >= time())
        @if(session('ccs_signup_email_choice.whatsapp_hint'))
            <p role="status"><strong>WhatsApp {{ session('ccs_signup_email_choice.whatsapp_hint') }}</strong></p>
            <div id="ccs-whatsapp-beta">
                <p>WhatsApp OTP demo. Use test details only.</p>
                <button class="login-submit" type="button" data-send>Send OTP (Beta)</button>
                <p role="status" data-status></p>
                <div data-verify hidden>
                    <label class="login-field">WhatsApp verification code<input inputmode="numeric" maxlength="6" autocomplete="off" data-code></label>
                    <button class="login-submit" type="button" data-check>Verify beta code</button>
                </div>
                <div data-account hidden>
                    <label class="login-field">Email (optional)<input type="email" autocomplete="off" data-email></label>
                    <label class="login-field">Demo password<input type="password" autocomplete="new-password" data-password></label>
                    <label class="login-field">Confirm demo password<input type="password" autocomplete="new-password" data-confirm></label>
                    <button class="login-submit" type="button" data-finish>Finish demo</button>
                </div>
            </div>
            <script>
                (() => {
                    const demo = document.getElementById('ccs-whatsapp-beta');
                    const field = name => demo.querySelector('[data-' + name + ']');
                    const status = field('status');
                    let code = '';
                    field('send').addEventListener('click', () => {
                        code = String(100000 + crypto.getRandomValues(new Uint32Array(1))[0] % 900000);
                        status.textContent = 'Beta OTP: ' + code + ' · Displayed here for testing.';
                        field('code').value = '';
                        field('verify').hidden = false;
                        field('code').focus();
                    });
                    field('check').addEventListener('click', () => {
                        if (!code || field('code').value.trim() !== code) {
                            status.textContent = 'Enter the beta code shown after Send OTP.';
                            return;
                        }
                        code = '';
                        field('code').value = '';
                        field('verify').hidden = true;
                        field('send').hidden = true;
                        field('account').hidden = false;
                        status.textContent = 'Beta code verified.';
                        field('email').focus();
                    });
                    field('finish').addEventListener('click', () => {
                        if (!field('email').reportValidity()) return;
                        if (field('password').value.length < 12 || field('password').value !== field('confirm').value) {
                            status.textContent = 'Use at least 12 characters and enter the same demo password twice.';
                            return;
                        }
                        for (const name of ['email', 'password', 'confirm']) field(name).value = '';
                        field('account').hidden = true;
                        status.textContent = 'Demo complete. No account or contact details were saved.';
                    });
                })();
            </script>
        @else
        @if(session('ccs_signup_email_choice.missing_whatsapp'))
            <p role="status">No WhatsApp number on file. Continue with email.</p>
        @else
            <p role="status">Email verification is available for eligible records.</p>
        @endif
        <form method="post" action="{{ route('customer.plate.request') }}">@csrf
            <input type="hidden" name="purpose" value="signup">
            <input type="hidden" name="confirm_email" value="1">
            <button class="login-submit" type="submit">Continue with email</button>
        </form>
        @endif
        <a href="{{ route('customer.login',['method'=>'signup']) }}">Use a different plate</a>
    @elseif(request('step')==='code')
        <form method="post" action="{{ route('customer.plate.verify') }}">@csrf
        <label class="login-field">Verification code<input name="code" required inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code"></label>
        <button class="login-submit">Verify code</button>
        </form>
        <a href="{{ route('customer.login',['method'=>$mode]) }}">Request a fresh code</a>
    @elseif($otpReady)
        <form method="post" action="{{ route('customer.plate.request') }}">@csrf
        <input type="hidden" name="purpose" value="{{ $mode }}">
        <label class="login-field">Vehicle plate number
            <input name="plate" required maxlength="80" value="{{ old('plate') }}" @if($mode === 'signup') placeholder="ABC-1234" aria-describedby="signup-plate-example" @endif>
        </label>
        @if($mode === 'signup')
            <p id="signup-plate-example">Enter your Sri Lankan vehicle number, e.g. ABC-1234 or WP ABC-1234 if the province prefix is on your CCS record.</p>
        @endif
        @if($mode === 'signup')
            <button class="login-submit" id="ccs-plate-only-continue" type="submit">Continue</button>
        @else
        <div id="ccs-email-fallback" aria-live="polite">
            <p>Can't receive a WhatsApp code? Continue with email. We'll send a code to the verified email on your CCS record.</p>
            <button class="login-submit" type="submit">Continue with email</button>
            <p>If you haven't verified an email with CCS, contact the workshop for help.</p>
        </div>
        @endif
        </form>
    @else
        <p>Email verification is currently unavailable. Contact CCS for help.</p>
    @endif
@else
    <form method="post" action="{{ route('customer.plate.login') }}">@csrf
    <label class="login-field">Vehicle plate number<input name="plate" required maxlength="80" value="{{ old('plate') }}"></label>
    <label class="login-field">Password<input name="password" type="password" required maxlength="200" autocomplete="current-password"></label>
    <button class="login-submit">Log in</button>
    </form>
    <p><a href="{{ route('customer.login',['method'=>'reset']) }}">Forgot password?</a> · <a href="{{ route('customer.login',['method'=>'password']) }}">Workshop username login</a></p>
@endif
