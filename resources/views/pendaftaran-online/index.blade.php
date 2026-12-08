<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pendaftaran Online - RS Cipta Medika Duby</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>(function(){try{document.documentElement.classList.toggle('dark',localStorage.getItem('simrs-theme')==='dark')}catch(e){}})();</script>

    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Figtree', sans-serif; }

        .form-label {
            display: block;
            font-size: 11px;
            line-height: 1.2;
            font-weight: 800;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: .035em;
            margin-bottom: 8px;
        }

        .form-control {
            display: block;
            width: 100%;
            min-height: 48px;
            border: 1px solid #d9e2ef;
            background: #ffffff;
            color: #172746;
            border-radius: 14px;
            padding: 12px 14px;
            font-size: 14px;
            line-height: 1.4;
            transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
        }

        .form-control::placeholder { color: #a4b0ac; }

        .form-control:hover { border-color: #a9bee4; }

        .form-control:focus {
            outline: none;
            border-color: #2457c5;
            box-shadow: 0 0 0 4px rgba(36, 87, 197, .10);
        }

        .form-control:disabled {
            background: #f1f5fb;
            color: #94a3b8;
            cursor: not-allowed;
        }

        textarea.form-control {
            min-height: 104px;
            resize: vertical;
        }

        .section-card {
            border: 1px solid #e1e8f2;
            border-radius: 22px;
            background: linear-gradient(180deg, #ffffff 0%, #fbfcff 100%);
            padding: 22px;
        }

        .section-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .section-number {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: #edf4ff;
            color: #2457c5;
            font-size: 12px;
            font-weight: 800;
            flex: 0 0 auto;
        }

        .mode-btn {
            min-height: 44px;
            border-radius: 13px;
            padding: 0 18px;
            font-size: 13px;
            font-weight: 800;
            transition: .18s ease;
        }

        .mode-btn-active {
            background: #2457c5;
            color: white;
            border: 1px solid #2457c5;
            box-shadow: 0 8px 22px rgba(36,87,197,.16);
        }

        .mode-btn-idle {
            background: #ffffff;
            color: #475569;
            border: 1px solid #d8e2ee;
        }

        .mode-btn-idle:hover {
            border-color: #9db9ec;
            color: #2457c5;
            background: #f5f8ff;
        }

        .helper {
            margin-top: 7px;
            font-size: 11px;
            line-height: 1.5;
            color: #71819a;
        }

        .page-shell {
            background:
                radial-gradient(circle at 12% 8%, rgba(59,130,246,.10), transparent 26rem),
                radial-gradient(circle at 92% 12%, rgba(147,197,253,.16), transparent 24rem),
                #f4f7fc;
        }
        .booking-aside-card { border: 1px solid #e1e8f2; background: rgba(255,255,255,.88); color: #334155; }
        .booking-aside-card p { color: #71819a; }
        html.dark .page-shell { background: #0d1729; }
        html.dark .booking-aside-card { border-color: #2b3b56; background: #15243b; color: #e5edf9; }
        html.dark .booking-aside-card p { color: #a7b8d2; }
        html.dark .section-card { border-color: #2b3b56; background: #15243b; }
        html.dark .section-card h2 { color: #e5edf9; }
        html.dark .section-card p, html.dark .form-label { color: #b6c5dc; }
        html.dark .form-control { border-color: #34445f; color: #e5edf9; background: #101d31; }
        html.dark .form-control:disabled { background: #1b2b44; }
        html.dark .helper { color: #9eb0ca; }
        html.dark #bookingForm { border-color: #2b3b56; background: #111f34; }
        html.dark #bookingForm label { color: #c5d3e8; }
        html.dark #bookingForm .bg-white { background: #15243b !important; }
        html.dark #bookingForm .text-slate-800, html.dark #bookingForm .text-slate-600 { color: #dce8f8 !important; }
        html.dark #bookingForm .text-slate-500 { color: #9eb0ca !important; }
        /*  */
        html.dark .pd-header { background: rgba(13, 23, 41, .94) !important; border-color: #2b3b56 !important; }
        html.dark .pd-bg { opacity: .10 !important; }
        html.dark .pd-badge { color: #8fb8ff !important; border-color: #2b4a7a !important; background: rgba(59, 130, 246, .14) !important; }
        html.dark .pd-hero-text { color: #a7b8d2 !important; }
        html.dark .pd-info { background: #15243b !important; border-color: #2b4a7a !important; color: #c5d6ef !important; }
        html.dark .pd-info .font-extrabold { color: #e5edf9 !important; }
        html.dark .logo-terang { display: none; }
        html.dark .pd-aside, html.dark .pd-hero-h1 { color: #e5edf9 !important; }
        html:not(.dark) .logo-gelap { display: none; }

        html.dark #bookingForm .border-\[\#e3ece8\] { border-color: #34445f !important; }
    </style>
</head>
<body class="min-h-screen text-slate-800 page-shell public-shell">
    <div aria-hidden="true" class="pd-bg pointer-events-none fixed inset-0 -z-10 bg-cover bg-center grayscale opacity-[0.08]" style="background-image: url('{{ asset('images/hospital-hero.webp') }}');"></div>
    <div class="relative z-10 min-h-screen">
        <header class="pd-header sticky top-0 z-50 border-b border-slate-200 bg-white/95 backdrop-blur-xl">
            <div class="max-w-6xl mx-auto px-5 h-[74px] flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center text-slate-900">
                    <img src="{{ asset('images/logo-header.png') }}" alt="RS Cipta Medika Duby" class="logo-terang h-10 w-auto max-w-full"><img src="{{ asset('images/logo-header-putih.png') }}" alt="RS Cipta Medika Duby" class="logo-gelap h-10 w-auto max-w-full">
                </a>

                <div class="flex items-center gap-2">
                    <button type="button" class="public-theme-toggle" data-theme-toggle aria-label="Ganti tema" title="Ganti tema">
                        <svg class="theme-icon-moon" viewBox="0 0 24 24"><path d="M20.9 13A8.5 8.5 0 0 1 11 3.1 8.5 8.5 0 1 0 20.9 13Z"/></svg>
                        <svg class="theme-icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                    </button>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-blue-50 transition">Kembali</a>
                </div>
            </div>
        </header>

        <main class="max-w-5xl mx-auto px-4 py-10 md:py-12">
            <div class="grid lg:grid-cols-[.82fr_1.18fr] gap-6 lg:gap-8 items-start">
                <aside class="pd-aside text-slate-900 lg:sticky lg:top-28">
                    <div class="pd-badge inline-flex items-center gap-2 rounded-full border border-blue-300/20 bg-blue-500/10 px-3 py-2 text-[10px] font-bold uppercase tracking-[.12em] text-blue-700">
                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                        Pendaftaran Mandiri
                    </div>

                    <h1 class="pd-hero-h1 mt-5 text-3xl md:text-4xl font-extrabold tracking-[-1.7px] leading-tight">
                        Daftar berobat lebih cepat, tanpa antre lama.
                    </h1>

                    <p class="pd-hero-text mt-4 text-sm leading-7 text-slate-600 max-w-md">
                        Isi data pasien, pilih poliklinik, dokter, tanggal, dan jam yang tersedia sesuai jadwal praktik.
                    </p>

                    <div class="mt-7 space-y-3">
                        <div class="booking-aside-card flex gap-3 rounded-2xl p-4">
                            <div class="w-9 h-9 rounded-xl bg-blue-500/10 text-blue-600 grid place-items-center font-bold">1</div>
                            <div>
                                <p class="text-xs font-bold">Data Pasien</p>
                                <p class="text-[10px] text-slate-500 mt-1">Pasien baru atau pasien lama.</p>
                            </div>
                        </div>
                        <div class="booking-aside-card flex gap-3 rounded-2xl p-4">
                            <div class="w-9 h-9 rounded-xl bg-blue-500/10 text-blue-600 grid place-items-center font-bold">2</div>
                            <div>
                                <p class="text-xs font-bold">Pilih Jadwal</p>
                                <p class="text-[10px] text-slate-500 mt-1">Dokter otomatis mengikuti poli dan hari praktik.</p>
                            </div>
                        </div>
                        <div class="booking-aside-card flex gap-3 rounded-2xl p-4">
                            <div class="w-9 h-9 rounded-xl bg-blue-500/10 text-blue-600 grid place-items-center font-bold">3</div>
                            <div>
                                <p class="text-xs font-bold">Konfirmasi</p>
                                <p class="text-[10px] text-slate-500 mt-1">Sistem memvalidasi jadwal sebelum pendaftaran tersimpan.</p>
                            </div>
                        </div>
                    </div>
                </aside>

                <div>
                    @if($errors->any())
                        <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 shadow-sm">
                            <div class="font-extrabold mb-2">Periksa kembali data berikut:</div>
                            <ul class="list-disc pl-5 space-y-1 text-xs leading-5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 shadow-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="mb-5 rounded-2xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800 shadow-sm">
                            {{ session('info') }}
                        </div>
                    @endif

                    <form id="bookingForm" action="{{ route('pendaftaran-online.store') }}" method="POST"
                          class="bg-white rounded-[28px] border border-slate-200 shadow-[0_18px_55px_rgba(20,45,90,.10)] p-5 md:p-7 space-y-5">
                        @csrf
                        <section class="section-card">
                            <div class="section-head mb-4">
                                <div class="section-number">1</div>
                                <div>
                                    <h2 class="text-[15px] font-extrabold text-slate-800">Pasien Baru</h2>
                                    <p class="text-[10px] text-slate-500 mt-1">Isi data diri, email, dan password. Akun pasien akan dibuat otomatis saat pendaftaran berhasil.</p>
                                </div>
                            </div>

                            <div class="pd-info rounded-2xl border border-blue-200 bg-blue-50 p-4 text-xs leading-5 text-blue-900 mb-5">
                                <div class="font-extrabold">Sudah pernah terdaftar?</div>
                                <p class="mt-1">Pasien lama tidak perlu mengisi form ini lagi. Silakan login lalu buat booking dari Dashboard Pasien.</p>
                                <a href="{{ route('login') }}" class="mt-3 inline-flex rounded-xl bg-blue-700 px-4 py-2.5 font-bold text-white hover:bg-blue-800 transition">Login Pasien Lama</a>
                            </div>

                            <div class="grid md:grid-cols-2 gap-x-5 gap-y-5">
                                <div>
                                    <label class="form-label" for="nik">NIK *</label>
                                    <input id="nik" name="nik" value="{{ old('nik') }}" maxlength="16" inputmode="numeric" class="form-control" placeholder="16 digit NIK" required>
                                    <p id="nikWarning" class="mt-2 text-[11px] font-semibold text-red-600 hidden"></p>
                                </div>

                                <div>
                                    <label class="form-label">Nama Lengkap *</label>
                                    <input name="nama" value="{{ old('nama') }}" class="form-control" placeholder="Sesuai identitas" required>
                                </div>

                                <div>
                                    <label class="form-label">Jenis Kelamin *</label>
                                    <select name="jenis_kelamin" class="form-control" required>
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-Laki</option>
                                        <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="form-label">Tanggal Lahir *</label>
                                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" max="{{ now()->toDateString() }}" class="form-control" required>
                                </div>

                                <div>
                                    <label class="form-label" for="noHp">No HP / WhatsApp *</label>
                                    <input id="noHp" name="no_hp" value="{{ old('no_hp') }}" maxlength="13" inputmode="numeric" class="form-control" placeholder="10-13 digit angka" required>
                                    <p id="hpWarning" class="mt-2 text-[11px] font-semibold text-red-600 hidden"></p>
                                </div>

                                <div>
                                    <label class="form-label" for="email">Email untuk Login *</label>
                                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" autocomplete="email" required>
                                    <p class="helper">Email ini akan digunakan untuk login sebagai pasien setelah pendaftaran berhasil.</p>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="form-label">Alamat *</label>
                                    <textarea name="alamat" rows="3" class="form-control" placeholder="Alamat lengkap" required>{{ old('alamat') }}</textarea>
                                </div>

                                <div>
                                    <label class="form-label" for="password">Password *</label>
                                    <input id="password" type="password" name="password" class="form-control" minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" required>
                                </div>

                                <div>
                                    <label class="form-label" for="password_confirmation">Konfirmasi Password *</label>
                                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" minlength="8" autocomplete="new-password" placeholder="Ulangi password" required>
                                </div>
                            </div>
                        </section>

                        <section class="section-card">
                            <div class="section-head">
                                <div class="section-number">2</div>
                                <div>
                                    <h2 class="text-[15px] font-extrabold text-slate-800">Jadwal Kunjungan</h2>
                                    <p class="text-[10px] text-slate-500 mt-1">Pilih poli, tanggal, dokter, lalu jam praktik yang tersedia.</p>
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-x-5 gap-y-5">
                                <div>
                                    <label class="form-label">Poliklinik *</label>
                                    <select id="poli" name="poli" class="form-control" required>
                                        <option value="">-- Pilih Poliklinik --</option>
                                        @foreach($polis as $poli)
                                            <option value="{{ $poli }}" @selected(old('poli') === $poli)>{{ $poli }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="form-label">Tanggal Kunjungan *</label>
                                    <input id="tanggal" type="date" name="tanggal_daftar" value="{{ old('tanggal_daftar') }}" min="{{ now()->toDateString() }}" class="form-control" required>
                                </div>

                                <div>
                                    <label class="form-label">Dokter *</label>
                                    <select id="dokter" name="dokter_id" class="form-control" required disabled>
                                        <option value="">Pilih poli dan tanggal dahulu</option>
                                    </select>
                                    <p id="dokterInfo" class="helper"></p>
                                </div>

                                <div>
                                    <label class="form-label">Jam Praktik Tersedia *</label>
                                    <select id="jam" name="jam_daftar" class="form-control" required disabled>
                                        <option value="">Pilih dokter dahulu</option>
                                    </select>
                                    <p id="jamInfo" class="helper">Jam di luar jadwal praktik otomatis tidak dapat dipilih.</p>
                                </div>
                            </div>
                        </section>

                        <label class="flex items-start gap-3 rounded-2xl border border-[#e3ece8] bg-white px-4 py-4 text-xs leading-5 text-slate-600">
                            <input type="checkbox" required class="mt-0.5 h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span>Saya memastikan data yang diisi benar dan bersedia mengikuti jadwal praktik dokter yang dipilih.</span>
                        </label>

                        <button type="submit"
                                class="w-full rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold py-4 text-sm shadow-[0_12px_30px_rgba(36,87,197,.16)] transition hover:-translate-y-0.5">
                            Buat Janji Sekarang →
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>

<script>
const baseDokterUrl = @json(url('/pendaftaran-online/dokter'));
const oldDokter = @json((string) old('dokter_id', ''));
const oldJam = @json((string) old('jam_daftar', ''));
let doctorsData = [];

const nik = document.getElementById('nik');
const nikWarning = document.getElementById('nikWarning');

nik.addEventListener('input', () => {
    const raw = nik.value;
    const cleaned = raw.replace(/\D/g, '').slice(0, 16);
    nik.value = cleaned;

    if (raw !== cleaned && /\D/.test(raw)) {
        nikWarning.textContent = 'NIK hanya boleh berisi angka.';
        nikWarning.classList.remove('hidden');
        return;
    }

    if (!cleaned.length || cleaned.length === 16) {
        nikWarning.classList.add('hidden');
    } else {
        nikWarning.textContent = `NIK harus 16 digit. Saat ini ${cleaned.length} digit.`;
        nikWarning.classList.remove('hidden');
    }
});

const hp = document.getElementById('noHp');
const hpWarning = document.getElementById('hpWarning');

hp.addEventListener('input', () => {
    const raw = hp.value;
    const cleaned = raw.replace(/\D/g, '').slice(0, 13);
    hp.value = cleaned;

    if (raw !== cleaned && /\D/.test(raw)) {
        hpWarning.textContent = 'Nomor HP hanya boleh berisi angka.';
        hpWarning.classList.remove('hidden');
        return;
    }

    if (!cleaned.length || (cleaned.length >= 10 && cleaned.length <= 13)) {
        hpWarning.classList.add('hidden');
    } else {
        hpWarning.textContent = `Nomor HP harus 10-13 digit. Saat ini ${cleaned.length} digit.`;
        hpWarning.classList.remove('hidden');
    }
});

const poli = document.getElementById('poli');
const tanggal = document.getElementById('tanggal');
const dokter = document.getElementById('dokter');
const jam = document.getElementById('jam');
const dokterInfo = document.getElementById('dokterInfo');

async function loadDoctors() {
    doctorsData = [];
    dokter.innerHTML = '<option value="">Memuat dokter...</option>';
    dokter.disabled = true;
    jam.innerHTML = '<option value="">Pilih dokter dahulu</option>';
    jam.disabled = true;
    dokterInfo.textContent = '';

    if (!poli.value || !tanggal.value) {
        dokter.innerHTML = '<option value="">Pilih poli dan tanggal dahulu</option>';
        return;
    }

    try {
        const res = await fetch(`${baseDokterUrl}/${encodeURIComponent(poli.value)}?tanggal=${encodeURIComponent(tanggal.value)}`, {
            headers: { 'Accept': 'application/json' }
        });

        const data = await res.json();
        if (!res.ok) throw new Error(data.message || 'Gagal memuat dokter.');

        doctorsData = data.dokters || [];
        dokter.innerHTML = '<option value="">-- Pilih Dokter --</option>';

        doctorsData.forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.textContent = `${d.name} (${d.jam_mulai}-${d.jam_selesai})`;
            if (String(d.id) === oldDokter) opt.selected = true;
            dokter.appendChild(opt);
        });

        dokter.disabled = false;

        if (doctorsData.length === 0) {
            dokterInfo.textContent = `Tidak ada dokter yang praktik pada ${data.hari}.`;
        }

        if (dokter.value) loadSlots();
    } catch (e) {
        dokter.innerHTML = '<option value="">Gagal memuat dokter</option>';
        dokterInfo.textContent = e.message;
    }
}

function loadSlots() {
    const d = doctorsData.find(x => String(x.id) === dokter.value);
    jam.innerHTML = '<option value="">-- Pilih Jam --</option>';

    if (!d) {
        jam.disabled = true;
        return;
    }

    dokterInfo.textContent = `Jadwal: ${d.hari_praktik.join(', ')} | ${d.jam_mulai}-${d.jam_selesai} WIB`;

    d.slots.forEach(slot => {
        const opt = document.createElement('option');
        opt.value = slot;
        opt.textContent = `${slot} WIB`;
        if (slot === oldJam) opt.selected = true;
        jam.appendChild(opt);
    });

    jam.disabled = d.slots.length === 0;
}

poli.addEventListener('change', loadDoctors);
tanggal.addEventListener('change', loadDoctors);
dokter.addEventListener('change', loadSlots);

if (poli.value && tanggal.value) loadDoctors();
</script>
</body>
</html>
