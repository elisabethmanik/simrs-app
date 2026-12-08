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
<body class="font-sans antialiased simrs-app-body">
    @php
        $currentRoute = request()->route()?->getName() ?? '';
        $pageLabel = match (true) {
            $currentRoute === 'dashboard' => 'Dashboard',
            $currentRoute === 'dokter.dashboard' => 'Dashboard Dokter',
            $currentRoute === 'pasien.dashboard' => 'Dashboard Pasien',
            $currentRoute === 'kepala-rs.dashboard' => 'Monitoring Rumah Sakit',
            str_starts_with($currentRoute, 'kasir.') => 'Kasir & Pembayaran',
            str_starts_with($currentRoute, 'apotek.') => 'Farmasi',
            str_starts_with($currentRoute, 'obats.') => 'Obat & Stok',
            str_starts_with($currentRoute, 'pasiens.') => 'Data Pasien',
            str_starts_with($currentRoute, 'pendaftarans.') => $currentRoute === 'pendaftarans.create' ? 'Pendaftaran' : 'Antrean Pasien',
            str_starts_with($currentRoute, 'rekam-medis.') => 'Rekam Medis',
            str_starts_with($currentRoute, 'jadwal-dokter.') => 'Jadwal Dokter',
            str_starts_with($currentRoute, 'rawat-inap.') => 'Rawat Inap',
            str_starts_with($currentRoute, 'kamars.') || str_starts_with($currentRoute, 'tempat-tidurs.') => 'Kamar & Tempat Tidur',
            $currentRoute === 'profile.edit' => 'Profil Akun',
            default => 'Ruang Kerja',
        };
    @endphp
    <div class="simrs-app-shell" x-data="{ sidebarOpen: false }">
        @include('layouts.navigation')

        <div class="simrs-main-shell">
            <header class="simrs-topbar">
                <div class="simrs-topbar-left">
                    <button type="button" class="simrs-mobile-toggle" @click="sidebarOpen = !sidebarOpen" aria-label="Buka navigasi">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div class="simrs-breadcrumb">
                        <span>SIMRS</span>
                        <span class="simrs-breadcrumb-separator">/</span>
                        <strong>{{ $pageLabel }}</strong>
                    </div>
                </div>

                <div class="simrs-topbar-right">
                    <label class="simrs-topbar-search">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        <input type="search" data-menu-search placeholder="Cari menu..." aria-label="Cari menu">
                    </label>
                    <div class="simrs-live-status"><span aria-hidden="true"></span>Portal internal</div>
                    <button type="button" class="simrs-icon-button" data-theme-toggle title="Ganti tema" aria-label="Ganti tema">
                        <svg viewBox="0 0 24 24" data-theme-icon aria-hidden="true"><path d="M20.9 13A8.5 8.5 0 0 1 11 3.1 8.5 8.5 0 1 0 20.9 13Z"/></svg>
                    </button>
                    <div class="simrs-account">
                        <div class="simrs-account-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
                        <div class="simrs-account-copy">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}</span>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="simrs-account-link" aria-label="Profil akun" title="Profil akun">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m7 10 5 5 5-5"/></svg>
                        </a>
                    </div>
                </div>
            </header>

            @isset($header)
                <div class="simrs-page-heading-wrap">
                    <div class="simrs-page-heading">{{ $header }}</div>
                </div>
            @endisset

            <main class="simrs-main-content">
                {{ $slot }}
            </main>

            <footer class="simrs-footer">
                <span>© {{ date('Y') }} RS Cipta Medika Duby</span>
                <span>Powered by <strong>THREESULA Indonesia</strong></span>
            </footer>
        </div>
    </div>
    <script>
        (function () {
            var input = document.querySelector('[data-menu-search]');
            if (!input) return;
            input.addEventListener('input', function () {
                var cari = input.value.trim().toLowerCase();
                document.querySelectorAll('.simrs-nav-group').forEach(function (grup) {
                    var adaYangCocok = false;
                    grup.querySelectorAll('.simrs-nav-link').forEach(function (link) {
                        var cocok = link.textContent.toLowerCase().indexOf(cari) !== -1;
                        link.style.display = cocok ? '' : 'none';
                        if (cocok) adaYangCocok = true;
                    });
                    grup.style.display = adaYangCocok ? '' : 'none';
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
