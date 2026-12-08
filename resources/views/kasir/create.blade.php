<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-700">Keuangan & transaksi</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Buat Tagihan Pasien</h1>
            <p class="mt-1 text-sm text-slate-500">Periksa rincian biaya sebelum menyimpan tagihan.</p>
        </div>
    </x-slot>

    <div class="min-h-[calc(100vh-8rem)] bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            @if($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                    <p class="font-semibold">Tagihan belum dapat disimpan.</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $namaPasien = data_get($pendaftaran, 'pasien.nama_pasien')
                    ?? data_get($pendaftaran, 'pasien.nama')
                    ?? data_get($pendaftaran, 'pasien.name')
                    ?? 'Pasien';
            @endphp

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-[1.2fr_0.8fr]">
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 bg-slate-50 px-6 py-5">
                        <h2 class="font-bold text-slate-900">Rincian tagihan</h2>
                        <p class="mt-1 text-sm text-slate-500">Masukkan biaya sesuai pelayanan yang diberikan.</p>
                    </div>

                    <div class="p-6">
                        <div class="mb-6 rounded-xl border border-blue-100 bg-blue-50/70 p-4">
                            <div class="flex items-start gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-sm font-bold text-white">RM</div>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-blue-800">Data pasien</p>
                                    <h3 class="mt-1 text-lg font-bold text-slate-900">{{ $namaPasien }}</h3>
                                    <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-sm text-slate-600">
                                        <span>Antrean: <strong>{{ $pendaftaran->no_antrean ?? '-' }}</strong></span>
                                        <span>Poli: <strong>{{ $pendaftaran->poli ?? '-' }}</strong></span>
                                    </div>
                                    <p class="mt-1 text-sm text-slate-600">Dokter: {{ $pendaftaran->dokter?->name ?? '-' }}</p>
                                </div>
                            </div>
                        </div>

                        <form id="form-tagihan" method="POST" action="{{ route('kasir.tagihan.store', $pendaftaran) }}">
                            @csrf
                            <div class="space-y-5">
                                <div>
                                    <label for="biaya_konsultasi" class="mb-2 block text-sm font-semibold text-slate-700">Biaya konsultasi (Rp)</label>
                                    <input id="biaya_konsultasi" name="biaya_konsultasi" type="number" min="0" max="9999999999.99" step="0.01" value="{{ old('biaya_konsultasi', 0) }}" required class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                                    @error('biaya_konsultasi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="biaya_tindakan" class="mb-2 block text-sm font-semibold text-slate-700">Biaya tindakan (Rp)</label>
                                    <input id="biaya_tindakan" name="biaya_tindakan" type="number" min="0" max="9999999999.99" step="0.01" value="{{ old('biaya_tindakan', 0) }}" required class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                                    @error('biaya_tindakan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="biaya_obat_manual" class="mb-2 block text-sm font-semibold text-slate-700">Biaya obat (Rp)</label>
                                    @if($resepTerstruktur)
                                        <input id="biaya_obat_manual" type="number" value="{{ number_format($biayaObat, 2, '.', '') }}" readonly class="w-full rounded-xl border-slate-200 bg-slate-100 px-4 py-3 text-sm text-slate-600">
                                        <p class="mt-2 flex items-start gap-2 text-xs leading-5 text-blue-700"><span class="font-bold">✓</span><span>Harga diambil otomatis dari resep yang selesai diproses farmasi dan tidak dapat diubah dari formulir.</span></p>
                                    @elseif($resepLegacy)
                                        <input id="biaya_obat_manual" name="biaya_obat_manual" type="number" min="0" max="9999999999.99" step="0.01" value="{{ old('biaya_obat_manual', 0) }}" class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                                        <p class="mt-2 text-xs leading-5 text-amber-700">Resep lama belum memiliki rincian harga terstruktur. Masukkan nominal sesuai data yang telah diverifikasi.</p>
                                    @else
                                        <input id="biaya_obat_manual" type="number" value="0" readonly class="w-full rounded-xl border-slate-200 bg-slate-100 px-4 py-3 text-sm text-slate-600">
                                        <p class="mt-2 text-xs text-slate-500">Tidak ada resep obat yang perlu ditagihkan.</p>
                                    @endif
                                </div>

                                <div>
                                    <label for="catatan" class="mb-2 block text-sm font-semibold text-slate-700">Catatan (opsional)</label>
                                    <textarea id="catatan" name="catatan" rows="3" maxlength="1000" class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600" placeholder="Catatan tambahan untuk transaksi...">{{ old('catatan') }}</textarea>
                                </div>
                            </div>

                            <div class="mt-7 flex flex-col-reverse gap-3 sm:flex-row">
                                <a href="{{ route('kasir.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Batal</a>
                                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">Simpan tagihan</button>
                            </div>
                        </form>
                    </div>
                </section>

                <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:sticky lg:top-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-lg font-bold text-blue-700">Rp</div>
                    <h2 class="mt-4 text-lg font-bold text-slate-900">Ringkasan pembayaran</h2>
                    <p class="mt-1 text-sm text-slate-500">Total akan diperbarui saat nominal diubah.</p>

                    <div class="mt-6 space-y-4 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-slate-500">Konsultasi</span>
                            <span id="ringkasan-konsultasi" class="font-semibold text-slate-800">Rp0</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-slate-500">Tindakan</span>
                            <span id="ringkasan-tindakan" class="font-semibold text-slate-800">Rp0</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-slate-500">Obat</span>
                            <span id="ringkasan-obat" class="font-semibold text-slate-800">Rp0</span>
                        </div>
                        <div class="border-t border-dashed border-slate-200 pt-4">
                            <div class="flex items-end justify-between gap-3">
                                <span class="font-bold text-slate-800">Total tagihan</span>
                                <span id="ringkasan-total" class="text-xl font-black tracking-tight text-blue-700">Rp0</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 rounded-xl bg-slate-50 p-4 text-xs leading-5 text-slate-600">
                        Total di panel ini merupakan pratinjau. Sistem tetap menghitung ulang nominal di server sebelum menyimpan tagihan.
                    </div>
                </aside>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const konsultasi = document.getElementById('biaya_konsultasi');
            const tindakan = document.getElementById('biaya_tindakan');
            const obat = document.getElementById('biaya_obat_manual');

            const formatRupiah = (value) => 'Rp' + new Intl.NumberFormat('id-ID', {
                maximumFractionDigits: 0
            }).format(value);

            const getValue = (input) => {
                if (!input) return 0;
                const value = Number.parseFloat(input.value);
                return Number.isFinite(value) && value > 0 ? value : 0;
            };

            const updateTotal = () => {
                const a = getValue(konsultasi);
                const b = getValue(tindakan);
                const c = getValue(obat);

                document.getElementById('ringkasan-konsultasi').textContent = formatRupiah(a);
                document.getElementById('ringkasan-tindakan').textContent = formatRupiah(b);
                document.getElementById('ringkasan-obat').textContent = formatRupiah(c);
                document.getElementById('ringkasan-total').textContent = formatRupiah(a + b + c);
            };

            [konsultasi, tindakan, obat].forEach((input) => {
                if (input) input.addEventListener('input', updateTotal);
            });

            updateTotal();
        });
    </script>
</x-app-layout>
