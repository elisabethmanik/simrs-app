<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Kamar</h2>
            <p class="text-sm text-gray-500 mt-1">Tempat tidur akan dibuat otomatis sesuai jumlah yang diisi.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('kamars.store') }}" class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kode Kamar *</label>
                        <input name="kode" required maxlength="30" value="{{ old('kode') }}" class="mt-1 w-full rounded-md border-gray-300" placeholder="Contoh: VIP-02">
                        @error('kode')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Kamar *</label>
                        <input name="nama" required maxlength="150" value="{{ old('nama') }}" class="mt-1 w-full rounded-md border-gray-300">
                        @error('nama')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kelas Perawatan *</label>
                        <input name="kelas" list="kelas-list" required maxlength="50" value="{{ old('kelas') }}" class="mt-1 w-full rounded-md border-gray-300" placeholder="VIP, 1, 2, 3, ICU...">
                        <datalist id="kelas-list">
                            @foreach($kelasOptions as $kelas)<option value="{{ $kelas }}">@endforeach
                        </datalist>
                        @error('kelas')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tarif per Hari (Rp) *</label>
                        <input type="number" name="tarif_per_hari" required min="0" step="1000" value="{{ old('tarif_per_hari') }}" class="mt-1 w-full rounded-md border-gray-300">
                        @error('tarif_per_hari')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jumlah Tempat Tidur *</label>
                        <input type="number" name="jumlah_tempat_tidur" required min="1" max="50" value="{{ old('jumlah_tempat_tidur', 1) }}" class="mt-1 w-full rounded-md border-gray-300">
                        @error('jumlah_tempat_tidur')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Fasilitas</label>
                        <textarea name="fasilitas" rows="2" maxlength="1000" class="mt-1 w-full rounded-md border-gray-300" placeholder="AC, TV, kamar mandi dalam...">{{ old('fasilitas') }}</textarea>
                        @error('fasilitas')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold">Simpan Kamar</button>
                    <a href="{{ route('kamars.index') }}" class="bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg text-sm font-semibold">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
