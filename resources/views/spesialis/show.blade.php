<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#102a5c">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-badge.png') }}">
    <title>{{ $namaPoli }} | RS Cipta Medika Duby</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>(function(){try{document.documentElement.classList.toggle('dark',localStorage.getItem('simrs-theme')==='dark')}catch(e){}})();</script>
</head>
<body class="public-shell">
    @include('partials.public-header', ['active' => ''])

    <div class="public-breadcrumb"><div class="public-container"><a href="{{ route('home') }}">Beranda</a> <span aria-hidden="true">/</span> <a href="{{ route('home') }}#dokter">Poliklinik</a> <span aria-hidden="true">/</span> <strong>{{ $namaPoli }}</strong></div></div>

    <main>
        <section class="public-page-hero">
            <div class="public-container">
                <span class="public-eyebrow">Tim dokter spesialis</span>
                <h1>{{ $namaPoli }}</h1>
                <p>Lihat dokter yang terdaftar pada poliklinik ini beserta jadwal praktik yang digunakan dalam proses pendaftaran online.</p>
                <div class="public-hero-actions">
                    <a href="{{ route('pendaftaran-online.index') }}" class="public-primary-button">Daftar Konsultasi <span aria-hidden="true">→</span></a>
                    <a href="{{ route('jadwal-dokter.index') }}" class="public-secondary-button">Semua Jadwal Dokter</a>
                </div>
            </div>
        </section>

        <section class="public-container public-schedule-content">
            <div class="public-schedule-head">
                <div>
                    <span class="public-section-kicker">Daftar tenaga medis</span>
                    <h2>Dokter {{ $namaPoli }}</h2>
                    <p>Jadwal ditampilkan berdasarkan data praktik aktif dan data jadwal lama yang masih digunakan sistem.</p>
                </div>
                <div class="public-count-card"><strong>{{ $dokters->count() }}</strong><span>Dokter terdaftar</span></div>
            </div>

            @if($dokters->isNotEmpty())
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
                                    <div class="public-doctor-schedule-row"><strong>{{ $jadwal['hari'] }}</strong><span>{{ $jadwal['jam_mulai'] }} – {{ $jadwal['jam_selesai'] }} WIB</span></div>
                                @empty
                                    <div class="public-doctor-schedule-row"><span>Jadwal praktik belum tersedia.</span></div>
                                @endforelse
                            </div>
                            <div class="mt-4"><a href="{{ route('pendaftaran-online.index') }}" class="public-secondary-button" style="width:100%">Pilih jadwal konsultasi</a></div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="public-empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM4 21a8 8 0 0 1 16 0"/></svg>
                    <h3>Dokter belum tersedia</h3>
                    <p>Data dokter untuk poliklinik ini belum tersedia. Silakan periksa kembali nanti atau hubungi petugas rumah sakit.</p>
                </div>
            @endif
        </section>
    </main>

    @include('partials.public-footer')
</body>
</html>
