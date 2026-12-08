<x-app-layout>
    <x-slot name="header">
        <div><h2 class="font-semibold text-xl text-gray-800">Booking Poli</h2><p class="text-sm text-gray-500 mt-1">Booking menggunakan data pasien {{ $pasien->nama }} ({{ $pasien->no_rm }}).</p></div>
    </x-slot>

    <div class="py-8"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        @if(session('error'))<div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>@endif
        @if($errors->any())<div class="mb-4 bg-red-50 border border-red-300 text-red-700 p-4 rounded-lg"><ul class="list-disc ps-5 space-y-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form method="POST" action="{{ route('pasien.booking.store') }}" id="bookingForm" class="space-y-5">@csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Poliklinik *</label>
                    <select name="poli" id="poli" required class="mt-1 w-full rounded-lg border-gray-300">
                        <option value="">-- Pilih poliklinik --</option>
                        @foreach($polis as $poli)<option value="{{ $poli }}" @selected(old('poli') === $poli)>{{ $poli }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal Kunjungan *</label>
                    <input type="date" name="tanggal_daftar" id="tanggal" required min="{{ now()->toDateString() }}" value="{{ old('tanggal_daftar', now()->toDateString()) }}" class="mt-1 w-full rounded-lg border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Dokter *</label>
                    <select name="dokter_id" id="dokter" required class="mt-1 w-full rounded-lg border-gray-300"><option value="">Pilih poli dan tanggal terlebih dahulu</option></select>
                    <p id="doctorInfo" class="text-xs text-gray-500 mt-1"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Jam Kunjungan *</label>
                    <select name="jam_daftar" id="jam" required class="mt-1 w-full rounded-lg border-gray-300"><option value="">Pilih dokter terlebih dahulu</option></select>
                    <p class="text-xs text-gray-500 mt-1">Slot yang sudah dipilih pasien lain otomatis tidak ditampilkan.</p>
                </div>

                <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800">
                    Sistem memvalidasi jadwal dokter, kuota harian, slot waktu, dan pendaftaran aktif sebelum booking disimpan.
                </div>

                <div class="flex justify-end gap-2"><a href="{{ route('pasien.dashboard') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg">Batal</a><button class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg font-semibold">Buat Booking</button></div>
            </form>
        </div>
    </div></div>

    <script>
        const poliEl = document.getElementById('poli');
        const tanggalEl = document.getElementById('tanggal');
        const dokterEl = document.getElementById('dokter');
        const jamEl = document.getElementById('jam');
        const infoEl = document.getElementById('doctorInfo');
        const oldDokter = @json(old('dokter_id'));
        const oldJam = @json(old('jam_daftar'));
        let doctorData = [];

        async function loadDoctors() {
            const poli = poliEl.value;
            const tanggal = tanggalEl.value;
            dokterEl.innerHTML = '<option value="">Memuat dokter...</option>';
            jamEl.innerHTML = '<option value="">Pilih dokter terlebih dahulu</option>';
            infoEl.textContent = '';
            if (!poli || !tanggal) { dokterEl.innerHTML = '<option value="">Pilih poli dan tanggal terlebih dahulu</option>'; return; }

            try {
                const url = `{{ url('/pasien/dokter') }}/${encodeURIComponent(poli)}?tanggal=${encodeURIComponent(tanggal)}`;
                const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const payload = await response.json();
                doctorData = payload.dokters || [];
                dokterEl.innerHTML = '<option value="">-- Pilih dokter --</option>' + doctorData.map(d => `<option value="${d.id}" ${String(oldDokter) === String(d.id) ? 'selected' : ''}>${d.name} (${d.jam_mulai}-${d.jam_selesai})</option>`).join('');
                if (oldDokter) loadSlots();
            } catch (error) {
                dokterEl.innerHTML = '<option value="">Gagal memuat dokter</option>';
            }
        }

        function loadSlots() {
            const dokter = doctorData.find(d => String(d.id) === String(dokterEl.value));
            if (!dokter) { jamEl.innerHTML = '<option value="">Pilih dokter terlebih dahulu</option>'; infoEl.textContent=''; return; }
            infoEl.textContent = `Jadwal ${dokter.jam_mulai} - ${dokter.jam_selesai} WIB`;
            jamEl.innerHTML = '<option value="">-- Pilih jam --</option>' + (dokter.slots || []).map(slot => `<option value="${slot}" ${String(oldJam) === String(slot) ? 'selected' : ''}>${slot} WIB</option>`).join('');
            if (!(dokter.slots || []).length) jamEl.innerHTML = '<option value="">Tidak ada slot tersedia</option>';
        }

        poliEl.addEventListener('change', loadDoctors);
        tanggalEl.addEventListener('change', loadDoctors);
        dokterEl.addEventListener('change', loadSlots);
        if (poliEl.value && tanggalEl.value) loadDoctors();
    </script>
</x-app-layout>
