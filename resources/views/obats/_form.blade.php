<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Kode Obat *</label>
        <input name="kode_obat" required maxlength="50" pattern="[A-Za-z0-9-]+" value="{{ old('kode_obat', $obat->kode_obat ?? '') }}" class="mt-1 w-full rounded-md border-gray-300">
        @error('kode_obat')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Nama Obat *</label>
        <input name="nama_obat" required minlength="3" maxlength="255" value="{{ old('nama_obat', $obat->nama_obat ?? '') }}" class="mt-1 w-full rounded-md border-gray-300">
        @error('nama_obat')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Perusahaan Obat</label>
        <input name="perusahaan" maxlength="150" value="{{ old('perusahaan', $obat->perusahaan ?? '') }}" class="mt-1 w-full rounded-md border-gray-300" placeholder="Contoh: PT Kimia Farma">
        @error('perusahaan')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Kategori</label>
        <input name="kategori" maxlength="100" value="{{ old('kategori', $obat->kategori ?? '') }}" class="mt-1 w-full rounded-md border-gray-300" placeholder="Contoh: Analgesik">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Kandungan</label>
        <input name="kandungan" maxlength="255" value="{{ old('kandungan', $obat->kandungan ?? '') }}" class="mt-1 w-full rounded-md border-gray-300" placeholder="Contoh: Paracetamol 500 mg">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Satuan *</label>
        <input name="satuan" required maxlength="50" value="{{ old('satuan', $obat->satuan ?? '') }}" class="mt-1 w-full rounded-md border-gray-300" placeholder="tablet / kapsul / botol">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Stok Minimum *</label>
        <input type="number" min="0" max="1000000" name="stok_minimum" required value="{{ old('stok_minimum', $obat->stok_minimum ?? 10) }}" class="mt-1 w-full rounded-md border-gray-300">
    </div>

    @if(!isset($obat))
        <div>
            <label class="block text-sm font-medium text-gray-700">Stok Awal *</label>
            <input type="number" min="0" max="1000000" name="stok" required value="{{ old('stok', 0) }}" class="mt-1 w-full rounded-md border-gray-300">
        </div>
    @else
        <div>
            <label class="block text-sm font-medium text-gray-700">Stok Saat Ini</label>
            <div class="mt-1 rounded-md border border-gray-200 bg-gray-50 px-3 py-2 font-bold text-gray-700">{{ $obat->stok }} {{ $obat->satuan }}</div>
            <p class="text-xs text-gray-500 mt-1">Perubahan stok dilakukan dari halaman detail agar tercatat di riwayat.</p>
        </div>
    @endif

    <div>
        <label class="block text-sm font-medium text-gray-700">Tanggal Kedaluwarsa</label>
        <input type="date" name="tanggal_kedaluwarsa" value="{{ old('tanggal_kedaluwarsa', isset($obat) && $obat->tanggal_kedaluwarsa ? $obat->tanggal_kedaluwarsa->format('Y-m-d') : '') }}" class="mt-1 w-full rounded-md border-gray-300">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Harga Beli *</label>
        <input type="number" min="0" step="1" name="harga_beli" required value="{{ old('harga_beli', $obat->harga_beli ?? 0) }}" class="mt-1 w-full rounded-md border-gray-300">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Harga Jual *</label>
        <input type="number" min="0" step="1" name="harga_jual" required value="{{ old('harga_jual', $obat->harga_jual ?? 0) }}" class="mt-1 w-full rounded-md border-gray-300">
        <p class="mt-1 text-xs text-slate-500">Harga jual dalam rupiah, tanpa titik atau koma.</p>
    </div>
</div>

<div class="mt-5">
    <label class="block text-sm font-medium text-gray-700 mb-2">Mapping Alternatif Obat</label>
    <p class="text-xs text-gray-500 mb-3">Alternatif hanya muncul saat stok obat utama kurang/habis. Dokter tetap menentukan pilihan akhir.</p>
    <div class="max-h-52 overflow-y-auto border border-gray-200 rounded-lg p-3 grid grid-cols-1 md:grid-cols-2 gap-2">
        @php
            $selectedAlternatives = collect(old('alternatif_ids', isset($obat) ? $obat->alternatifObats->pluck('id')->all() : []))->map(fn($id) => (int) $id)->all();
        @endphp
        @forelse($alternatifs as $alt)
            <label class="flex items-start gap-2 text-sm p-2 rounded hover:bg-gray-50">
                <input type="checkbox" name="alternatif_ids[]" value="{{ $alt->id }}" @checked(in_array($alt->id, $selectedAlternatives, true)) class="mt-1 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                <span><strong>{{ $alt->nama_obat }}</strong><br><span class="text-xs text-gray-500">{{ $alt->kode_obat }} • stok {{ $alt->stok }} {{ $alt->satuan }}</span></span>
            </label>
        @empty
            <p class="text-sm text-gray-500">Belum ada obat lain untuk dijadikan alternatif.</p>
        @endforelse
    </div>
</div>
