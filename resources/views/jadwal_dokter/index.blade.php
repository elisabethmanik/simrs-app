<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#102a5c">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-badge.png') }}">
    <title>Jadwal Dokter | RS Cipta Medika Duby</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>(function(){try{document.documentElement.classList.toggle('dark',localStorage.getItem('simrs-theme')==='dark')}catch(e){}})();</script>
</head>
<body class="public-shell">
    @include('partials.public-header', ['active' => 'schedule'])

    <main>
        <section class="public-page-hero">
            <div class="public-container">
                <span class="public-eyebrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Informasi pelayanan</span>
                <h1>Jadwal dokter <span>dan poliklinik.</span></h1>
                <p>Periksa hari dan jam praktik dokter yang tersedia. Informasi pada halaman ini mengikuti jadwal yang digunakan sistem saat pasien memilih waktu pendaftaran online.</p>
                <div class="public-hero-actions">
                    <a href="{{ route('pendaftaran-online.index') }}" class="public-primary-button">Daftar Online <span aria-hidden="true">→</span></a>
                    <a href="{{ route('home') }}#dokter" class="public-secondary-button">Lihat Poliklinik</a>
                </div>
            </div>
        </section>

        <section class="public-container public-schedule-content">
            <div class="public-schedule-head">
                <div>
                    <span class="public-section-kicker">Jadwal praktik</span>
                    <h2>Dokter berdasarkan poliklinik</h2>
                    <p>Pilih poliklinik untuk menyaring daftar dokter. Jam praktik ditampilkan sesuai data aktif atau jadwal lama yang masih digunakan sistem.</p>
                </div>
                <div class="public-count-card"><strong>{{ $kelompokDokter->flatten(1)->count() }}</strong><span>Dokter terdaftar</span></div>
            </div>

            <form method="GET" action="{{ route('jadwal-dokter.index') }}" class="public-filter-card">
                <div class="public-filter-title">
                    <span class="public-filter-title-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg></span>
                    <span><strong>Filter jadwal dokter</strong><small>Temukan dokter berdasarkan poliklinik.</small></span>
                </div>
                <div class="public-filter-controls">
                    <label class="sr-only" for="poli">Pilih poliklinik</label>
                    <select id="poli" name="poli">
                        <option value="">Semua Poliklinik</option>
                        @foreach($polis as $item)
                            <option value="{{ $item }}" @selected($poli === $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                    <button type="submit">Tampilkan Jadwal</button>
                    @if($poli !== '')<a href="{{ route('jadwal-dokter.index') }}">Reset</a>@endif
                </div>
            </form>

            @forelse($kelompokDokter as $namaPoli => $dokters)
                <section class="public-poli-section">
                    <div class="public-poli-heading">
                        <h3>{{ $namaPoli }}</h3>
                        <span>{{ $dokters->count() }} dokter</span>
                    </div>
                    <div class="public-doctor-grid">
                        @foreach($dokters as $dokter)
                            @php
                                $jadwalTampil = $dokter->jadwal_tampil ?? [];
                                $fotoDokter = $dokter->foto_dokter_url;
                            @endphp
                            <article class="public-doctor-card">
                                <div class="public-doctor-top">
                                    <span class="public-doctor-avatar">
                                        <img src="{{ $fotoDokter }}" alt="Foto profil {{ $dokter->name }}" loading="lazy" decoding="async" referrerpolicy="no-referrer" onerror="this.onerror=null;this.src='{{ asset('images/doctor-placeholder.svg') }}'">
                                    </span>
                                    <span class="public-doctor-identity"><strong>{{ $dokter->name }}</strong><span>{{ $dokter->poli }}</span></span>
                                    <span class="public-doctor-status" title="Dokter terdaftar"></span>
                                </div>
                                <div class="public-doctor-schedule-title">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                    Jadwal praktik
                                </div>
                                <div class="public-doctor-schedule-list">
                                    @forelse($jadwalTampil as $jadwal)
                                        <div class="public-doctor-schedule-row">
                                            <strong>{{ $jadwal['hari'] }}</strong>
                                            <span>{{ $jadwal['jam_mulai'] }} – {{ $jadwal['jam_selesai'] }} WIB</span>
                                        </div>
                                    @empty
                                        <div class="public-doctor-schedule-row"><span>Jadwal praktik belum tersedia.</span></div>
                                    @endforelse
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @empty
                <div class="public-empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
                    <h3>Jadwal belum tersedia</h3>
                    <p>Belum ada dokter pada poliklinik yang dipilih. Silakan pilih poliklinik lainnya.</p>
                </div>
            @endforelse
        </section>
    </main>

    @include('partials.public-footer')
</body>
</html>
