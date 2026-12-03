@php
    $agent = (string) request()->userAgent();
    $tablet = preg_match('/iPad|Tablet|PlayBook|Kindle|Silk|SM-T/i', $agent)
        || (stripos($agent, 'Android') !== false && stripos($agent, 'Mobile') === false);
    $phone = !$tablet && preg_match('/iPhone|iPod|Android|Windows Phone|Mobile/i', $agent);
    $device = $tablet ? 'Tablet' : ($phone ? 'Mobile phone' : 'Desktop');
    $name = match (true) {
        stripos($agent, 'iPad') !== false => 'Apple iPad',
        stripos($agent, 'iPhone') !== false => 'Apple iPhone',
        stripos($agent, 'SamsungBrowser/') !== false || (bool) preg_match('/\b(?:SM-|GT-)/i', $agent) => $tablet ? 'Samsung tablet' : 'Samsung phone',
        stripos($agent, 'Pixel') !== false => 'Google Pixel',
        stripos($agent, 'Android') !== false => $tablet ? 'Android tablet' : 'Android phone',
        stripos($agent, 'Windows') !== false => 'Windows desktop',
        stripos($agent, 'Macintosh') !== false => 'Apple Mac',
        stripos($agent, 'CrOS') !== false => 'Chromebook',
        stripos($agent, 'Linux') !== false => 'Linux desktop',
        default => $device,
    };
    $mode = ($tablet || $phone) ? 'Touch UI' : 'Desktop UI';
    $browser = match (true) {
        (bool) preg_match('/Edg(e|A|iOS)?\//i', $agent) => 'Microsoft Edge',
        (bool) preg_match('/OPR\/|OPiOS\/|Opera/i', $agent) => 'Opera',
        stripos($agent, 'SamsungBrowser/') !== false => 'Samsung Internet',
        (bool) preg_match('/Firefox\/|FxiOS\//i', $agent) => 'Firefox',
        (bool) preg_match('/Chrome\/|CriOS\//i', $agent) => 'Chrome',
        stripos($agent, 'Safari/') !== false => 'Safari',
        default => 'Unknown browser',
    };
    $savedMode = request()->cookie('ccs_ui_mode_'.auth()->id());
    $hasSavedMode = in_array($savedMode, ['desktop', 'touch'], true);
    if ($hasSavedMode) {
        $mode = $savedMode === 'touch' ? 'Touch UI' : 'Desktop UI';
    }
    $desktopUrl = url('/ccs');
    $touchUrl = url('/t/dashboard');
    $destination = $mode === 'Touch UI' ? $touchUrl : $desktopUrl;
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <noscript><meta http-equiv="refresh" content="2;url={{ $destination }}"></noscript>
    <title>Preparing your CCS workspace</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;min-height:100dvh;display:grid;place-items:center;padding:20px;background:#0b131e;color:#f8fafc;font:15px system-ui,sans-serif}
        main{width:min(100%,440px);border:1px solid #304258;border-radius:18px;background:#131e2c;padding:clamp(20px,5vw,30px)}
        header{color:#e2b03a;font-size:12px;font-weight:750;letter-spacing:.12em}
        h1{font-size:clamp(23px,5vw,30px);margin:10px 0 8px}
        p,dt{color:#a8b9cc}p{margin:0 0 18px}
        dl{margin:0 0 20px;border:1px solid #304258;border-radius:10px;padding:0 12px}
        dl div{display:flex;justify-content:space-between;gap:12px;padding:9px 0}
        dl div+div{border-top:1px solid #304258}dd{margin:0;text-align:right;font-weight:650}
    </style>
<!-- CCS_R101_ICON BEGIN -->
<link rel="icon" href="/favicon.ico" type="image/x-icon" sizes="any">
<link rel="icon" href="/ccs-favicon.png" type="image/png" sizes="192x192">
<link rel="apple-touch-icon" href="/apple-touch-icon.png" sizes="180x180">
<!-- CCS_R101_ICON END -->
</head>
<body>
    <main>
        <header>CCS SOLUTIONS</header>
        <h1 id="ccs-device-name">{{ $name }}</h1>
        <p>Optimizing the layout for your device and browser.</p>
        <dl>
            <div><dt>Device</dt><dd id="ccs-device">{{ $device }}</dd></div>
            <div><dt>Browser</dt><dd>{{ $browser }}</dd></div>
            <div><dt>Layout</dt><dd id="ccs-mode">{{ $mode }}</dd></div>
        </dl>
        <p role="status" style="margin:0">Logging in<span id="ccs-login-dots" aria-hidden="true">...</span></p>
    </main>
    <script>
        (() => {
            const name = document.getElementById('ccs-device-name');
            const dots = document.getElementById('ccs-login-dots');
            let count = 1;
            dots.textContent = '.';
            const animation = window.setInterval(() => {
                count = count % 3 + 1;
                dots.textContent = '.'.repeat(count);
            }, 300);

            if (/Android/i.test(navigator.userAgent)) {
                navigator.userAgentData?.getHighEntropyValues?.(['model']).then(({model}) => {
                    if (!model) return;
                    name.textContent = /^SM-|^GT-/i.test(model) ? 'Samsung ' + model
                        : /^Pixel\b/i.test(model) ? 'Google ' + model : model;
                }).catch(() => {});
            }

            let destination = {{ \Illuminate\Support\Js::from($destination) }};
            // iPad Safari may identify itself as macOS in desktop browsing mode.
            if (/Macintosh/i.test(navigator.userAgent) && navigator.maxTouchPoints > 1) {
                name.textContent = 'Apple iPad';
                document.getElementById('ccs-device').textContent = 'Tablet';
                if (!@json($hasSavedMode)) {
                    document.getElementById('ccs-mode').textContent = 'Touch UI';
                    destination = {{ \Illuminate\Support\Js::from($touchUrl) }};
                }
            }
            window.setTimeout(() => {
                window.clearInterval(animation);
                window.location.replace(destination);
            }, 1500);
        })();
    </script>
</body>
</html>