<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Form Pemeriksaan Pasien</h2>
                <p class="text-sm text-gray-500 mt-1">Rekam medis + resep digital terstruktur.</p>
            </div>
            <a href="{{ route('obats.index') }}" target="_blank" class="text-sm font-semibold text-emerald-700 hover:underline">Lihat stok obat →</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <strong>Pemeriksaan belum bisa disimpan.</strong>
                    <ul class="mt-2 list-disc ps-5 space-y-1">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6 space-y-6 border border-gray-100">
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div><span class="block text-gray-500">No RM</span><strong class="text-emerald-700">{{ $pendaftaran->pasien->no_rm }}</strong></div>
                    <div><span class="block text-gray-500">Nama Pasien</span><strong>{{ $pendaftaran->pasien->nama }}</strong></div>
                    <div><span class="block text-gray-500">Poli / Dokter</span><strong>{{ $pendaftaran->poli }}<br>{{ $pendaftaran->dokter->name }}</strong></div>
                    <div><span class="block text-gray-500">Jenis Kelamin</span><strong>{{ $pendaftaran->pasien->jenis_kelamin == 'L' ? 'Laki laki' : 'Perempuan' }}</strong></div>
                </div>

                <form action="{{ route('rekam-medis.store') }}" method="POST" class="space-y-5" id="rmeForm">
                    @csrf
                    <input type="hidden" name="pendaftaran_id" value="{{ $pendaftaran->id }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tekanan Darah (mmHg)</label>
                            <input type="text" name="tensi_darah" value="{{ old('tensi_darah') }}" placeholder="Contoh: 120/80" pattern="[0-9]{2,3}/[0-9]{2,3}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('tensi_darah') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Suhu Tubuh (°C)</label>
                            <input type="number" step="0.1" min="30" max="45" name="suhu_tubuh" value="{{ old('suhu_tubuh') }}" placeholder="Contoh: 36.5" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('suhu_tubuh') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Keluhan Utama (Anamnesa) *</label>
                        <textarea name="keluhan_utama" rows="3" required minlength="3" maxlength="2000" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Isi keluhan pasien...">{{ old('keluhan_utama') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Diagnosa Dokter *</label>
                        <textarea name="diagnosa" rows="3" required minlength="2" maxlength="2000" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Isi hasil diagnosa...">{{ old('diagnosa') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tindakan Medis (Opsional)</label>
                        <textarea name="tindakan" rows="2" maxlength="2000" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Contoh: Observasi, pembersihan luka, edukasi pasien...">{{ old('tindakan') }}</textarea>
                    </div>

                    <div class="rounded-xl border border-blue-200 bg-blue-50 p-5 space-y-4">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                            <div>
                                <h3 class="font-bold text-blue-900">Resep Digital (Opsional)</h3>
                                <p class="text-xs text-blue-700 mt-1">Stok dan harga tampil otomatis. Jika stok kurang/habis, sistem menampilkan alternatif yang sudah dipetakan. Keputusan obat tetap di dokter.</p>
                            </div>
                            <button type="button" id="addMedicine" class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Tambah Obat</button>
                        </div>

                        <div id="prescriptionRows" class="space-y-4"></div>

                        <div class="flex justify-between items-center border-t border-blue-200 pt-4">
                            <span class="text-sm font-semibold text-blue-900">Estimasi total harga obat</span>
                            <strong id="estimatedTotal" class="text-lg text-blue-900">Rp0</strong>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <a href="{{ route('rekam-medis.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">Batal</a>
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-md font-semibold">Simpan Rekam Medis</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @php
        $obatPayload = $obats->mapWithKeys(function ($obat) {
            return [(string) $obat->id => [
                'id' => $obat->id,
                'nama' => $obat->nama_obat,
                'perusahaan' => $obat->perusahaan,
                'kode' => $obat->kode_obat,
                'stok' => (int) $obat->stok,
                'satuan' => $obat->satuan,
                'harga' => (float) $obat->harga_jual,
                'kedaluwarsa' => $obat->kedaluwarsa,
                'alternatif' => $obat->alternatifObats->pluck('id')->values(),
            ]];
        });
    @endphp

    <script>
        const OBATS = @json($obatPayload);
        const oldRows = @json(old('resep', []));
        const container = document.getElementById('prescriptionRows');
        const totalEl = document.getElementById('estimatedTotal');
        let rowCounter = 0;

        const rupiah = value => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value || 0);

        function optionsHtml(selected = '') {
            let html = '<option value="">-- Pilih obat --</option>';
            Object.values(OBATS).forEach(obat => {
                const labelStatus = obat.kedaluwarsa ? 'KEDALUWARSA' : (obat.stok <= 0 ? 'HABIS' : `stok ${obat.stok}`);
                html += `<option value="${obat.id}" ${String(selected) === String(obat.id) ? 'selected' : ''}>${obat.nama}${obat.perusahaan ? ' (' + obat.perusahaan + ')' : ''} — ${labelStatus} — ${rupiah(obat.harga)}</option>`;
            });
            return html;
        }

        function addRow(data = {}) {
            if (container.children.length >= 10) {
                alert('Maksimal 10 jenis obat dalam satu resep.');
                return;
            }

            const index = rowCounter++;
            const wrap = document.createElement('div');
            wrap.className = 'prescription-row rounded-lg border border-blue-200 bg-white p-4';
            wrap.dataset.index = index;
            wrap.innerHTML = `
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-start">
                    <div class="lg:col-span-4">
                        <label class="text-xs font-semibold text-gray-600">Obat</label>
                        <select name="resep[${index}][obat_id]" class="medicine-select mt-1 w-full rounded-md border-gray-300 text-sm">
                            ${optionsHtml(data.obat_id || '')}
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <label class="text-xs font-semibold text-gray-600">Jumlah</label>
                        <input type="number" min="1" max="1000" name="resep[${index}][jumlah]" value="${data.jumlah || ''}" class="medicine-qty mt-1 w-full rounded-md border-gray-300 text-sm" placeholder="10">
                    </div>
                    <div class="lg:col-span-2">
                        <label class="text-xs font-semibold text-gray-600">Dosis</label>
                        <input type="text" maxlength="100" name="resep[${index}][dosis]" value="${escapeHtml(data.dosis || '')}" class="mt-1 w-full rounded-md border-gray-300 text-sm" placeholder="500 mg">
                    </div>
                    <div class="lg:col-span-3">
                        <label class="text-xs font-semibold text-gray-600">Aturan Pakai</label>
                        <input type="text" maxlength="255" name="resep[${index}][aturan_pakai]" value="${escapeHtml(data.aturan_pakai || '')}" class="mt-1 w-full rounded-md border-gray-300 text-sm" placeholder="3x1 sesudah makan">
                    </div>
                    <div class="lg:col-span-1 flex lg:justify-end pt-6">
                        <button type="button" class="remove-row text-red-600 hover:text-red-800 text-sm font-bold">Hapus</button>
                    </div>
                </div>
                <div class="stock-info mt-3 text-xs"></div>
                <div class="alternative-info mt-2"></div>
            `;

            container.appendChild(wrap);
            wrap.querySelector('.medicine-select').addEventListener('change', () => refreshRow(wrap));
            wrap.querySelector('.medicine-qty').addEventListener('input', () => refreshRow(wrap));
            wrap.querySelector('.remove-row').addEventListener('click', () => {
                wrap.remove();
                updateTotal();
            });
            refreshRow(wrap);
        }

        function refreshRow(row) {
            const select = row.querySelector('.medicine-select');
            const qty = parseInt(row.querySelector('.medicine-qty').value || '0', 10);
            const info = row.querySelector('.stock-info');
            const alternativesBox = row.querySelector('.alternative-info');
            const obat = OBATS[select.value];

            alternativesBox.innerHTML = '';
            if (!obat) {
                info.innerHTML = '<span class="text-gray-500">Pilih obat untuk melihat stok dan harga.</span>';
                updateTotal();
                return;
            }

            const kurang = obat.stok <= 0 || (qty > 0 && qty > obat.stok);
            const expired = obat.kedaluwarsa;
            const statusClass = (kurang || expired) ? 'text-red-700 font-semibold' : (obat.stok <= 10 ? 'text-amber-700 font-semibold' : 'text-emerald-700 font-semibold');
            info.innerHTML = `<span class="${statusClass}">Stok: ${obat.stok} ${obat.satuan}${expired ? ' • KEDALUWARSA' : ''}</span> <span class="mx-2 text-gray-300">|</span> <span class="text-gray-700">Harga: ${rupiah(obat.harga)} / ${obat.satuan}</span>`;

            if (kurang || expired) {
                const alternatives = (obat.alternatif || [])
                    .map(id => OBATS[String(id)])
                    .filter(item => item && !item.kedaluwarsa && item.stok > 0 && (qty <= 0 || item.stok >= qty));

                if (alternatives.length) {
                    alternativesBox.innerHTML = `<div class="rounded-md bg-amber-50 border border-amber-200 p-3 text-xs text-amber-900">
                        <strong>${expired ? 'Obat tidak dapat digunakan.' : 'Stok tidak mencukupi.'}</strong> Alternatif yang tersedia:
                        <div class="mt-2 flex flex-wrap gap-2">${alternatives.map(a => `<button type="button" data-alt="${a.id}" class="alt-button rounded-full border border-amber-300 bg-white px-3 py-1 font-semibold hover:bg-amber-100">${a.nama}${a.perusahaan ? ' (' + a.perusahaan + ')' : ''} • stok ${a.stok}</button>`).join('')}</div>
                        <p class="mt-2 text-amber-700">Alternatif hanya bantuan dari master data. Dokter tetap menentukan obat yang dipilih.</p>
                    </div>`;
                    alternativesBox.querySelectorAll('.alt-button').forEach(btn => btn.addEventListener('click', () => {
                        select.value = btn.dataset.alt;
                        refreshRow(row);
                    }));
                } else {
                    alternativesBox.innerHTML = '<div class="rounded-md bg-red-50 border border-red-200 p-3 text-xs text-red-700">Stok tidak mencukupi dan belum ada alternatif yang tersedia. Pilih obat lain atau hapus baris resep.</div>';
                }
            }

            updateTotal();
        }

        function updateTotal() {
            let total = 0;
            document.querySelectorAll('.prescription-row').forEach(row => {
                const obat = OBATS[row.querySelector('.medicine-select').value];
                const qty = parseInt(row.querySelector('.medicine-qty').value || '0', 10);
                if (obat && qty > 0) total += obat.harga * qty;
            });
            totalEl.textContent = rupiah(total);
        }

        function escapeHtml(value) {
            return String(value)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        document.getElementById('addMedicine').addEventListener('click', () => addRow());

        if (Array.isArray(oldRows) && oldRows.length) {
            oldRows.forEach(addRow);
        } else {
            addRow();
        }
    </script>
</x-app-layout>
