<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#102a5c">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-badge.png') }}">
    <title>RS Cipta Medika Duby | Care &amp; Medical Center</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        (function () {
            try { document.documentElement.classList.toggle('dark', localStorage.getItem('simrs-theme') === 'dark'); }
            catch (error) { document.documentElement.classList.remove('dark'); }
        })();
    </script>
</head>
<body class="public-shell">
    @include('partials.public-header', ['active' => 'home'])

    <main>
        <section class="public-home-hero">
            <div class="public-hero-photo" aria-hidden="true">
                <img src="{{ asset('images/hospital-hero.webp') }}" alt="">x
            </div>
            <div class="public-container public-hero-grid">
                <div>
                    <span class="public-eyebrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3v18M3 12h18"/></svg>
                        Layanan Kesehatan Terintegrasi
                    </span>
                    <h1 class="public-hero-title">Layanan kesehatan yang <span>lebih dekat</span> untuk Anda.</h1>
                    <p class="public-hero-description">RS Cipta Medika Duby menghadirkan layanan medis, informasi poliklinik, dan pendaftaran pasien melalui satu akses digital yang mudah digunakan.</p>
                    <div class="public-hero-actions">
                        <a href="{{ route('pendaftaran-online.index') }}" class="public-primary-button">Pendaftaran Online <span aria-hidden="true">→</span></a>
                        <a href="{{ route('jadwal-dokter.index') }}" class="public-secondary-button">Lihat Jadwal Dokter</a>
                    </div>
                    <div class="public-hero-highlights">
                        <span class="public-hero-highlight"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m5 12 4 4L19 6"/></svg>Informasi poliklinik</span>
                        <span class="public-hero-highlight"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 3h8M5 7h14v14H5zM9 11h6m-6 4h6"/></svg>Pendaftaran digital</span>
                        <span class="public-hero-highlight"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Informasi jadwal praktik</span>
                    </div>
                </div>

                <aside class="public-hero-panel">
                    <span class="public-panel-kicker">Bantuan dan informasi</span>
                    <h2>Layanan cepat tanggap</h2>
                    <p class="public-panel-description">Hubungi petugas rumah sakit untuk mendapatkan bantuan dan informasi layanan.</p>

                    <div class="public-contact-option emergency" style="cursor:pointer" onclick="if(!event.target.closest('a')){this.querySelector('a').click();}">
                        <div class="public-contact-option-copy">
                            <span class="public-contact-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v18M3 12h18"/></svg></span>
                            <span><strong>IGD &amp; Ambulans 24 Jam</strong><small>Untuk kebutuhan darurat medis. (021) 570-3000</small></span>
                        </div>
                        <a href="tel:0215703000" onclick="return salinNomorIgd(this)">Panggil</a>
                    </div>

                    <script>
                        function salinNomorIgd(el) {
                            var nomor = '(021) 570-3000';
                            if (navigator.clipboard) { navigator.clipboard.writeText(nomor).catch(function () {}); }
                            var teksAsli = el.textContent;
                            el.textContent = 'Nomor disalin';
                            setTimeout(function () { el.textContent = teksAsli; }, 2000);
                            return true; // di HP, tautan tel: tetap membuka aplikasi telepon
                        }
                    </script>

                    <div class="public-contact-option" style="cursor:pointer" onclick="if(!event.target.closest('a')){this.querySelector('a').click();}">
                        <div class="public-contact-option-copy">
                            <span class="public-contact-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 20l1.2-4.7A8.5 8.5 0 1 1 21 11.5Z"/><path d="M8 11h.01M12 11h.01M16 11h.01"/></svg></span>
                            <span><strong>Customer Service</strong><small>Informasi jadwal dan konsultasi. 0811-901-874</small></span>
                        </div>
                        <a href="https://wa.me/62811901874" target="_blank" rel="noopener">WhatsApp</a>
                    </div>
                </aside>
            </div>
        </section>

        <section id="fasilitas" class="public-section">
            <div class="public-container">
                <div class="public-section-heading">
                    <span class="public-section-kicker">Fasilitas dan layanan</span>
                    <h2>Layanan penunjang medis</h2>
                    <p>Pilih layanan untuk melihat informasi fasilitas dan cakupan pelayanan yang tersedia di RS Cipta Medika Duby.</p>
                </div>
                <div class="public-service-grid">
                    @foreach($layanan as $item)
                        <a href="{{ route('layanan-penunjang.detail', $item['slug']) }}" class="public-service-card">
                            <span class="public-service-icon">
                                @switch($item['slug'])
                                    @case('rawat-jalan')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 20V7l8-4 8 4v13M9 20v-6h6v6M8 9h.01M16 9h.01"/></svg>
                                        @break
                                    @case('rawat-inap')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 19V6m0 10h18v3M3 11h18v5M7 11V8h5a3 3 0 0 1 3 3"/></svg>
                                        @break
                                    @case('medical-check-up')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 7h6M8 12h2l1.5-2 2 4 1.5-2H17"/></svg>
                                        @break
                                    @case('hemodialisa')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3c3 4 6 7 6 11a6 6 0 0 1-12 0c0-4 3-7 6-11Z"/><path d="M9 14h6"/></svg>
                                        @break
                                    @case('laboratorium')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 2 3h10a2 2 0 0 0 2-3l-5-9V3M8 15h8"/></svg>
                                        @break
                                    @case('kamar-operasi')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 20 18 6m-4-2 6 6M3 17l4 4m4-13 6 6"/></svg>
                                        @break
                                    @case('fisioterapi')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="4" r="2"/><path d="m10 8-3 4 4 2 2 6m1-12 3 4-3 2-2 6M7 12l-3 5m13-5 3 5"/></svg>
                                        @break
                                    @default
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M8 9h8M8 13h5"/></svg>
                                @endswitch
                            </span>
                            <h3>{{ $item['nama'] }}</h3>
                            <p>Informasi fasilitas dan cakupan pelayanan.</p>
                            <span class="public-service-arrow">Lihat detail <span aria-hidden="true">→</span></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="dokter" class="public-section public-section-muted">
            <div class="public-container">
                <div class="public-section-heading">
                    <span class="public-section-kicker">Poliklinik spesialis</span>
                    <h2>Temukan layanan sesuai kebutuhan</h2>
                    <p>Jelajahi daftar poliklinik dan lihat informasi dokter serta jadwal praktik yang tersedia.</p>
                </div>
                <div class="public-specialty-grid">
                    @foreach($listPoli as $poli)
                        <a href="{{ route('spesialis.show', $poli['slug']) }}" class="public-specialty-card">
                            <span class="public-specialty-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v4m-4-2h8M6 9a6 6 0 0 0 12 0M12 15v2a4 4 0 0 0 8 0v-1"/><circle cx="20" cy="14" r="1"/></svg></span>
                            <strong>{{ $poli['nama'] }}</strong>
                            <span>Lihat poliklinik →</span>
                        </a>
                    @endforeach
                </div>
                <div class="mt-7 text-center">
                    <a href="{{ route('jadwal-dokter.index') }}" class="public-secondary-button">Lihat seluruh jadwal dokter</a>
                </div>
            </div>
        </section>

        <section id="tentang" class="public-section">
            <div class="public-container">
                <div class="public-about-band">
                    <div>
                        <span class="public-section-kicker">RS Cipta Medika Duby</span>
                        <h2>Informasi layanan dalam satu tempat.</h2>
                        <p>Gunakan website ini untuk mengenal fasilitas rumah sakit, mencari poliklinik, melihat jadwal dokter, dan memulai pendaftaran online sebelum datang ke rumah sakit.</p>
                        <div class="public-hero-actions">
                            <a href="{{ route('pendaftaran-online.index') }}" class="public-primary-button">Mulai Pendaftaran <span aria-hidden="true">→</span></a>
                        </div>
                    </div>
                    <div class="public-about-points">
                        <div class="public-about-point"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h14v16H5zM8 8h8M8 12h8M8 16h5"/></svg>Informasi fasilitas</div>
                        <div class="public-about-point"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Jadwal praktik dokter</div>
                        <div class="public-about-point"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5h16v14H4zM8 9h8M8 13h5"/></svg>Pendaftaran online</div>
                        <div class="public-about-point"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 20l1.2-4.7A8.5 8.5 0 1 1 21 11.5Z"/></svg>Informasi bantuan</div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('partials.public-footer')
</body>
</html>
