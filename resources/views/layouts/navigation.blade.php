@php
    $user = auth()->user();
    $role = $user->role;

    $homeRoute = match ($role) {
        'dokter' => 'dokter.dashboard',
        'apoteker', 'farmasi' => 'apotek.index',
        'pasien' => 'pasien.dashboard',
        'kepala_rs' => 'kepala-rs.dashboard',
        'kasir' => 'kasir.index',
        default => 'dashboard',
    };

    $roleLabel = match ($role) {
        'admin' => 'Administrator',
        'dokter' => 'Tenaga Medis',
        'apoteker', 'farmasi' => 'Farmasi',
        'pasien' => 'Pasien',
        'kasir' => 'Kasir',
        'kepala_rs' => 'Manajemen',
        default => 'Pengguna',
    };

    $menus = match ($role) {
        'admin' => [
            ['group' => 'Ringkasan', 'items' => [
                ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => 'dashboard', 'icon' => 'home'],
            ]],
            ['group' => 'Operasional', 'items' => [
                ['label' => 'Data Pasien', 'route' => 'pasiens.index', 'active' => 'pasiens.*', 'icon' => 'users'],
                ['label' => 'Pendaftaran', 'route' => 'pendaftarans.create', 'active' => 'pendaftarans.create', 'icon' => 'clipboard'],
                ['label' => 'Antrean Pasien', 'route' => 'pendaftarans.index', 'active' => 'pendaftarans.index', 'icon' => 'list'],
                ['label' => 'Rekam Medis', 'route' => 'rekam-medis.index', 'active' => 'rekam-medis.*', 'icon' => 'file'],
                ['label' => 'Rawat Inap', 'route' => 'rawat-inap.index', 'active' => 'rawat-inap.*', 'icon' => 'users'],
                ['label' => 'Kamar & Tempat Tidur', 'route' => 'kamars.index', 'active' => 'kamars.*', 'icon' => 'box'],
            ]],
            ['group' => 'Layanan & Keuangan', 'items' => [
                ['label' => 'Farmasi', 'route' => 'apotek.index', 'active' => 'apotek.*', 'icon' => 'plus'],
                ['label' => 'Obat & Stok', 'route' => 'obats.index', 'active' => 'obats.*', 'icon' => 'box'],
                ['label' => 'Kasir & Pembayaran', 'route' => 'kasir.index', 'active' => 'kasir.*', 'icon' => 'wallet'],
                ['label' => 'Jadwal Dokter', 'route' => 'jadwal-dokter.manage', 'active' => 'jadwal-dokter.manage', 'icon' => 'calendar'],
            ]],
        ],
        'dokter' => [
            ['group' => 'Ruang Praktik', 'items' => [
                ['label' => 'Dashboard Dokter', 'route' => 'dokter.dashboard', 'active' => 'dokter.dashboard', 'icon' => 'home'],
                ['label' => 'Antrean Pasien', 'route' => 'pendaftarans.index', 'active' => 'pendaftarans.index', 'icon' => 'list'],
                ['label' => 'Rekam Medis', 'route' => 'rekam-medis.index', 'active' => 'rekam-medis.*', 'icon' => 'file'],
                ['label' => 'Rawat Inap', 'route' => 'rawat-inap.index', 'active' => 'rawat-inap.*', 'icon' => 'users'],
                ['label' => 'Informasi Obat', 'route' => 'obats.index', 'active' => 'obats.*', 'icon' => 'box'],
            ]],
        ],
        'apoteker', 'farmasi' => [
            ['group' => 'Layanan Farmasi', 'items' => [
                ['label' => 'Resep Farmasi', 'route' => 'apotek.index', 'active' => 'apotek.*', 'icon' => 'clipboard'],
                ['label' => 'Obat & Stok', 'route' => 'obats.index', 'active' => 'obats.*', 'icon' => 'box'],
            ]],
        ],
        'pasien' => [
            ['group' => 'Layanan Pasien', 'items' => [
                ['label' => 'Dashboard Saya', 'route' => 'pasien.dashboard', 'active' => 'pasien.dashboard', 'icon' => 'home'],
                ['label' => 'Booking Poli', 'route' => 'pasien.booking', 'active' => 'pasien.booking*', 'icon' => 'calendar'],
                ['label' => 'Rekam Medis', 'route' => 'pasien.dashboard', 'active' => 'pasien.dashboard', 'icon' => 'file', 'anchor' => 'rekam-medis'],
                ['label' => 'Jadwal Dokter', 'route' => 'jadwal-dokter.index', 'active' => 'jadwal-dokter.index', 'icon' => 'clock'],
            ]],
        ],
        'kepala_rs' => [
            ['group' => 'Monitoring', 'items' => [
                ['label' => 'Ringkasan Rumah Sakit', 'route' => 'kepala-rs.dashboard', 'active' => 'kepala-rs.*', 'icon' => 'chart'],
                ['label' => 'Monitoring Stok', 'route' => 'obats.index', 'active' => 'obats.*', 'icon' => 'box'],
            ]],
        ],
        'kasir' => [
            ['group' => 'Keuangan', 'items' => [
                ['label' => 'Kasir & Pembayaran', 'route' => 'kasir.index', 'active' => 'kasir.*', 'icon' => 'wallet'],
            ]],
        ],
        default => [],
    };
@endphp

<div class="simrs-sidebar-backdrop" x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" x-cloak></div>
<aside class="simrs-sidebar" :class="{ 'is-open': sidebarOpen }">
    <div class="simrs-sidebar-brand">
        <a href="{{ route($homeRoute) }}" class="simrs-brand-link">
            <x-application-logo variant="sidebar" class="h-12 w-auto max-w-full" />
        </a>
        <span class="simrs-brand-caption">Sistem Informasi Manajemen Rumah Sakit</span>
    </div>

    <div class="simrs-sidebar-user">
        <div class="simrs-sidebar-user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <div class="simrs-sidebar-user-info">
            <strong>{{ $user->name }}</strong>
            <span>{{ $roleLabel }}</span>
        </div>
        <span class="simrs-user-indicator"></span>
    </div>

    <nav class="simrs-side-nav" aria-label="Navigasi utama">
        @foreach($menus as $group)
            <div class="simrs-nav-group">
                <div class="simrs-nav-label">{{ $group['group'] }}</div>
                @foreach($group['items'] as $item)
                    <a href="{{ route($item['route']) }}{{ isset($item['anchor']) ? '#' . $item['anchor'] : '' }}"
                       class="simrs-nav-link {{ request()->routeIs($item['active']) ? 'is-active' : '' }}"
                       @click="sidebarOpen = false">
                        <span class="simrs-nav-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                @switch($item['icon'])
                                    @case('home') <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/> @break
                                    @case('users') <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 8v6m3-3h-6"/> @break
                                    @case('clipboard') <rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4.5h6a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1ZM8 10h8M8 14h8M8 18h5"/> @break
                                    @case('list') <path d="M9 6h12M9 12h12M9 18h12M4 6h.01M4 12h.01M4 18h.01"/> @break
                                    @case('file') <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/> @break
                                    @case('plus') <path d="M12 3v18M3 12h18"/><circle cx="12" cy="12" r="9"/> @break
                                    @case('box') <path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="M3 8v9l9 5 9-5V8M12 13v9"/> @break
                                    @case('wallet') <rect x="2.5" y="5" width="19" height="15" rx="2"/><path d="M2.5 9h19M16 14h2"/><path d="M6 5V3h13"/> @break
                                    @case('calendar') <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h2M8 17h2"/> @break
                                    @case('clock') <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/> @break
                                    @case('chart') <path d="M3 3v18h18M8 16v-5M13 16V7M18 16v-9"/> @break
                                @endswitch
                            </svg>
                        </span>
                        <span>{{ $item['label'] }}</span>
                        @if(request()->routeIs($item['active']))<span class="simrs-nav-active-dot"></span>@endif
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    <div class="simrs-sidebar-bottom">
        <div class="simrs-support-card">
            <span class="simrs-support-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 13v-2a8 8 0 0 1 16 0v2M4 13H3a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h3v-6H4Zm16 0h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-3v-6h2ZM16 20c-.7 1-2 1-4 1"/></svg></span>
            <div><strong>Butuh bantuan?</strong><span>Hubungi administrator sistem.</span></div>
        </div>
        <div class="simrs-sidebar-footer">
            <span class="simrs-threesula-mark">T</span>
            <div><strong>THREESULA Indonesia</strong><span>Three Minds, One System</span></div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="simrs-logout-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17l5-5-5-5M15 12H3M21 3v18"/></svg>
                Keluar dari sistem
            </button>
        </form>
    </div>
</aside>
