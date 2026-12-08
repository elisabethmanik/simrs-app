<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-badge.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIMRS Cipta Medika Duby</title>
    <script>
        (function () {
            try {
                document.documentElement.classList.toggle(
                    'dark',
                    localStorage.getItem('simrs-theme') === 'dark'
                );
            } catch (error) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased">
    <button type="button" class="simrs-icon-button" data-theme-toggle style="position:fixed;top:18px;right:18px;z-index:20" title="Ganti tema" aria-label="Ganti tema">
        <svg viewBox="0 0 24 24" data-theme-icon aria-hidden="true"><path d="M20.9 13A8.5 8.5 0 0 1 11 3.1 8.5 8.5 0 1 0 20.9 13Z"/></svg>
    </button>
    <div class="guest-page">
        <div class="guest-card">
            <a href="{{ route('home') }}" class="guest-brand" style="text-decoration:none">
                <x-application-logo variant="header" class="h-14 w-auto max-w-full" />
            </a>
            {{ $slot }}
            <div class="mt-7 border-t border-gray-100 pt-4 text-center text-[10px] text-gray-400">
                © {{ date('Y') }} RS Cipta Medika Duby · THREESULA Indonesia
            </div>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
