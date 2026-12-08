<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Instruksi Rawat Inap</h2>
            <p class="text-sm text-gray-500 mt-1">Kirim instruksi rawat inap ke admin setelah pemeriksaan selesai.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-5">
            <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                <p class="text-xs uppercase font-semibold text-gray-500">Pasien</p>
                <p class="font-semibold text-gray-800 mt-1">{{ $pendaftaran->pasien->nama ?? '-' }}</p>
                <p class="text-sm text-gray-500">{{ $pendaftaran->pasien->no_rm ?? '' }} · {{ $pendaftaran->poli }} · {{ $pendaftaran->no_antrean }}</p>
            </div>

            <form method="POST" action="{{ route('rawat-inap.store', $pendaftaran) }}" class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Kelas Perawatan *</label>
                    <select name="kelas_diminta" required class="mt-1 w-full rounded-md border-gray-300">
                        <option value="">-- Pilih kelas --</option>
                        @foreach($kelasOptions as $kelas)
                            <option value="{{ $kelas }}" @selected(old('kelas_diminta') === $kelas)>Kelas {{ $kelas }}</option>
                        @endforeach
                    </select>
                    @error('kelas_diminta')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Diagnosa Awal *</label>
                    <textarea name="diagnosa_awal" rows="3" required class="mt-1 w-full rounded-md border-gray-300">{{ old('diagnosa_awal') }}</textarea>
                    @error('diagnosa_awal')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Instruksi Tambahan</label>
                    <textarea name="catatan_instruksi" rows="3" class="mt-1 w-full rounded-md border-gray-300" placeholder="Contoh: butuh pengawasan 24 jam, puasa, dsb.">{{ old('catatan_instruksi') }}</textarea>
                    @error('catatan_instruksi')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold">Kirim ke Admin</button>
                    <a href="{{ route('rawat-inap.index') }}" class="bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg text-sm font-semibold">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
