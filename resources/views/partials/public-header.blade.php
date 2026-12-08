@php
    $publicDashboardRoute = auth()->check() ? match (auth()->user()->role) {
        'dokter' => 'dokter.dashboard',
        'apoteker', 'farmasi' => 'apotek.index',
        'pasien' => 'pasien.dashboard',
        'kepala_rs' => 'kepala-rs.dashboard',
        'kasir' => 'kasir.index',
        default => 'dashboard',
    } : 'login';
@endphp

<div class="public-topline">
    <div class="public-container public-topline-inner">
        <div class="public-topline-group">
            <span class="public-topline-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                Jl. Jend. Sudirman No. 10, Jakarta Selatan
            </span>
            <span class="public-topline-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 4h3l2 5-2 1.5a14 14 0 0 0 5.5 5.5L15 14l5 2v3a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg>
                Hotline: (021) 570-3000
            </span>
            <span class="public-topline-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
                rsciptamedika@ciptamedika.id
            </span>
        </div>
        <span class="public-topline-note">Informasi layanan dan pendaftaran pasien</span>
    </div>
</div>

<header class="public-header">
    <div class="public-container public-header-inner">
        <a href="{{ route('home') }}" class="public-brand" aria-label="RS Cipta Medika Duby, beranda">
            <x-application-logo variant="header" class="h-12 w-auto max-w-full" />
        </a>

        <nav class="public-nav" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" @if(($active ?? '') === 'home') aria-current="page" @endif>Beranda</a>
            <a href="{{ route('home') }}#fasilitas">Fasilitas &amp; Layanan</a>
            <a href="{{ route('jadwal-dokter.index') }}" @if(($active ?? '') === 'schedule') aria-current="page" @endif>Jadwal Dokter</a>
            <a href="{{ route('home') }}#tentang">Tentang Kami</a>
        </nav>

        <div class="public-actions">
            @auth
                <a href="{{ route($publicDashboardRoute) }}" class="public-login-button">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="public-login-button">Login</a>
            @endauth

            <button type="button" class="public-theme-toggle" data-theme-toggle aria-label="Aktifkan mode gelap" title="Aktifkan mode gelap">
                <svg class="theme-icon-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.9 13A8.5 8.5 0 0 1 11 3.1 8.5 8.5 0 1 0 20.9 13Z"/></svg>
                <svg class="theme-icon-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
            </button>

            <details class="public-mobile-menu">
                <summary aria-label="Buka menu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </summary>
                <div class="public-mobile-panel">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('home') }}#fasilitas">Fasilitas &amp; Layanan</a>
                    <a href="{{ route('jadwal-dokter.index') }}">Jadwal Dokter</a>
                    <a href="{{ route('home') }}#tentang">Tentang Kami</a>
                </div>
            </details>
        </div>
    </div>
</header>
