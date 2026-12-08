<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Antrean - RS Cipta Medika Duby</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Library untuk auto-download gambar struk -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</head>
<body class="min-h-screen flex items-center justify-center p-4" style="background:#f4f7fc;font-family:Figtree,sans-serif">

    <div class="max-w-sm w-full">
        
        <!-- AREA KARTU STRUK YANG AKAN DI-DOWNLOAD -->
        <div id="strukCard" class="bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden">
            
            <!-- HEADER STRUK -->
            <div class="bg-blue-600 text-white p-6 text-center">
                <div class="w-12 h-12 bg-white text-blue-600 rounded-full flex items-center justify-center mx-auto mb-2 text-2xl font-black shadow">
                    ✓
                </div>
                <h1 class="text-xl font-bold tracking-wide">RS CIPTA MEDIKA DUBY</h1>
                <p class="text-xs text-blue-100 mt-0.5">Pendaftaran Berhasil</p>
            </div>

            <!-- ISI STRUK -->
            <div class="p-6">
                <!-- NOMOR ANTREAN UTAMA -->
                <div class="bg-blue-50 border-2 border-dashed border-blue-300 rounded-xl p-4 text-center mb-6">
                    <p class="text-xs font-bold text-blue-700 uppercase tracking-wider">Nomor Antrean Anda</p>
                    <p class="text-5xl font-black text-blue-700 my-2">
                        {{ $pendaftaran->no_antrean }}
                    </p>
                    <div class="inline-block bg-blue-200 text-blue-800 text-xs font-bold px-3 py-1 rounded-full">
                        Jam Dipanggil: {{ $estimasiJam }} WIB
                    </div>
                </div>

                <!-- DETAIL PASIEN & DOKTER -->
                <div class="space-y-3 text-sm text-gray-700 border-b pb-5">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Poli Tujuan:</span>
                        <span class="font-bold text-gray-900">{{ $pendaftaran->poli }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Dokter Bertugas:</span>
                        <span class="font-bold text-blue-700 text-right">
                            {{ $pendaftaran->dokter ? $pendaftaran->dokter->name : 'Dokter Jaga Poli' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Tgl Berobat:</span>
                        <span class="font-semibold text-gray-800">
                            {{ \Carbon\Carbon::parse($pendaftaran->tanggal_daftar)->translatedFormat('d F Y') }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">No. Rekam Medis:</span>
                        <span class="font-mono font-bold text-gray-900">{{ $pendaftaran->pasien->no_rm }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Nama Pasien:</span>
                        <span class="font-bold text-gray-900">{{ $pendaftaran->pasien->nama }}</span>
                    </div>
                </div>

                @if(session('akun_pasien_baru'))
                    <div class="mt-5 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900">
                        <div class="font-bold">Akun pasien berhasil dibuat</div>
                        <p class="mt-1 text-xs leading-5">Gunakan email <strong>{{ session('email_pasien') }}</strong> dan password yang tadi dibuat untuk login pada kunjungan berikutnya.</p>
                        <a href="{{ route('login') }}" class="mt-3 inline-flex rounded-lg bg-blue-700 px-4 py-2 text-xs font-bold text-white hover:bg-blue-800 transition">Login Pasien</a>
                    </div>
                @endif

                <!-- PETUNJUK RINGKAS -->
                <div class="mt-4 text-center text-xs text-gray-500 italic">
                     Tunjukkan layar HP atau simpan struk ini saat Anda tiba di rumah sakit.
                </div>
            </div>

        </div>

        <!-- TOMBOL AKSI -->
        <div class="mt-4 space-y-2">
            <!-- TOMBOL UNDUH STRUK -->
            <button onclick="downloadStruk()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition shadow flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Simpan / Unduh Gambar Struk
            </button>

            <!-- TOMBOL KEMBALI -->
            <a href="{{ route('home') }}" class="block w-full text-center bg-slate-800 hover:bg-slate-900 text-white font-bold py-3 rounded-xl transition shadow">
                Selesai & Kembali ke Beranda
            </a>
        </div>

    </div>

    <script>
        function downloadStruk() {
            const card = document.getElementById('strukCard');
            html2canvas(card, { scale: 2 }).then(canvas => {
                const image = canvas.toDataURL("image/png");
                const link = document.createElement('a');
                link.href = image;
                link.download = "Struk-Antrean-{{ $pendaftaran->pasien->no_rm }}.png";
                link.click();
            });
        }
    </script>

</body>
</html>