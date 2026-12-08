<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#102a5c">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-badge.png') }}">
    <title>{{ $layanan['judul'] }} | RS Cipta Medika Duby</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>(function(){try{document.documentElement.classList.toggle('dark',localStorage.getItem('simrs-theme')==='dark')}catch(e){}})();</script>
</head>
<body class="public-shell">
    @include('partials.public-header', ['active' => ''])

    <div class="public-breadcrumb"><div class="public-container"><a href="{{ route('home') }}">Beranda</a> <span aria-hidden="true">/</span> <a href="{{ route('home') }}#fasilitas">Fasilitas &amp; Layanan</a> <span aria-hidden="true">/</span> <strong>{{ $layanan['judul'] }}</strong></div></div>

    <main>
        <section class="public-page-hero">
            <div class="public-container">
                <span class="public-eyebrow">Layanan RS Cipta Medika Duby</span>
                <h1>{{ $layanan['judul'] }}</h1>
                <p>{{ $layanan['deskripsi'] }}</p>
                <div class="public-hero-actions">
                    <a href="{{ route('pendaftaran-online.index') }}" class="public-primary-button">Pendaftaran Online <span aria-hidden="true">→</span></a>
                    <a href="{{ route('jadwal-dokter.index') }}" class="public-secondary-button">Lihat Jadwal Dokter</a>
                </div>
            </div>
        </section>

        <section class="public-section">
            <div class="public-container">
                <div class="public-section-heading">
                    <span class="public-section-kicker">Cakupan pelayanan</span>
                    <h2>Fasilitas dan layanan</h2>
                    <p>Informasi fasilitas yang termasuk dalam layanan {{ strtolower($layanan['judul']) }}.</p>
                </div>
                <div class="public-service-grid">
                    @foreach($layanan['fasilitas'] as $index => $fasilitas)
                        <div class="public-service-card">
                            <span class="public-service-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m5 12 4 4L19 6"/></svg></span>
                            <h3>{{ $fasilitas }}</h3>
                            <p>Informasi cakupan layanan rumah sakit.</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="public-section public-section-muted">
            <div class="public-container">
                <div class="public-about-band">
                    <div>
                        <span class="public-section-kicker">Informasi dan reservasi</span>
                        <h2>Butuh informasi lebih lanjut?</h2>
                        <p>Hubungi petugas rumah sakit untuk menanyakan jadwal dokter, ketentuan layanan, dan informasi kunjungan.</p>
                    </div>
                    <div class="public-about-points">
                        <a href="https://wa.me/62811901874" class="public-about-point"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 20l1.2-4.7A8.5 8.5 0 1 1 21 11.5Z"/></svg>WhatsApp 0811-901-874</a>
                        <a href="tel:0215703000" class="public-about-point"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h3l2 5-2 1.5a14 14 0 0 0 5.5 5.5L15 14l5 2v3a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg>Telepon (021) 570-3000</a>
                        <a href="{{ route('pendaftaran-online.index') }}" class="public-about-point"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h4"/></svg>Daftar online</a>
                        <a href="{{ route('jadwal-dokter.index') }}" class="public-about-point"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Jadwal dokter</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('partials.public-footer')
</body>
</html>
