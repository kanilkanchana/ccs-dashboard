<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
<script id="ccs-system-no-leave-prompt" data-version="2">
window.addEventListener('beforeunload', event => {
    event.stopImmediatePropagation();
}, {capture: true});

if (/^\/(?:ccs|t)\/jobs(?:\/|$)/.test(window.location.pathname)) {
    const confirm = window.confirm;
    window.confirm = function (message) {
        // The Save button confirms the ordinary repair-job edit.
        if (typeof message === 'string' && message.trim() === 'Save the changes to this repair job?') {
            return true;
        }
        return confirm.apply(window, arguments);
    };
}
</script>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- CCS_R101_ICON BEGIN -->
<link rel="icon" href="/favicon.ico" type="image/x-icon" sizes="any">
<link rel="icon" href="/ccs-favicon.png" type="image/png" sizes="192x192">
<link rel="apple-touch-icon" href="/apple-touch-icon.png" sizes="180x180">
<!-- CCS_R101_ICON END -->
</head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
