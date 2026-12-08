<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center gap-3"><div><h2 class="font-semibold text-xl text-gray-800">Detail Obat</h2><p class="text-sm text-gray-500">{{ $obat->nama_obat }}@if(!empty($obat->perusahaan))<span class="text-xs text-gray-500"> ({{ $obat->perusahaan }})</span>@endif</p></div><a href="{{ route('obats.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">← Kembali</a></div>
    </x-slot>
    <div class="py-8"><div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-5">
        @if(session('success'))<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="bg-red-50 border border-red-300 text-red-700 p-4 rounded-lg"><ul class="list-disc ps-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                <div><p class="text-xs text-gray-500 uppercase">Kode</p><p class="font-bold text-gray-800">{{ $obat->kode_obat }}</p></div>
                <div><p class="text-xs text-gray-500 uppercase">Stok</p><p class="font-bold {{ $obat->stok <= 0 ? 'text-red-600' : ($obat->stok <= $obat->stok_minimum ? 'text-amber-600' : 'text-emerald-600') }}">{{ $obat->stok }} {{ $obat->satuan }} • {{ $obat->status_stok }}</p></div>
                <div><p class="text-xs text-gray-500 uppercase">Harga Beli</p><p class="font-bold text-gray-800">Rp{{ number_format($obat->harga_beli, 0, ',', '.') }}</p></div>
                <div><p class="text-xs text-gray-500 uppercase">Harga Jual</p><p class="font-bold text-gray-800">Rp{{ number_format($obat->harga_jual, 0, ',', '.') }}</p></div>
                <div><p class="text-xs text-gray-500 uppercase">Kategori</p><p class="font-semibold text-gray-700">{{ $obat->kategori ?: '-' }}</p></div>
                <div><p class="text-xs text-gray-500 uppercase">Kandungan</p><p class="font-semibold text-gray-700">{{ $obat->kandungan ?: '-' }}</p></div>
                <div><p class="text-xs text-gray-500 uppercase">Stok Minimum</p><p class="font-semibold text-gray-700">{{ $obat->stok_minimum }} {{ $obat->satuan }}</p></div>
                <div><p class="text-xs text-gray-500 uppercase">Kedaluwarsa</p><p class="font-semibold {{ $obat->kedaluwarsa ? 'text-red-600' : 'text-gray-700' }}">{{ $obat->tanggal_kedaluwarsa?->format('d/m/Y') ?? '-' }}</p></div>
            </div>
            <div class="mt-5 pt-5 border-t border-gray-100"><p class="text-xs text-gray-500 uppercase mb-2">Alternatif Terpetakan</p><div class="flex flex-wrap gap-2">@forelse($obat->alternatifObats as $alt)<span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold">{{ $alt->nama_obat }} • stok {{ $alt->stok }}</span>@empty<span class="text-sm text-gray-400">Belum ada alternatif.</span>@endforelse</div></div>
            @if(in_array(auth()->user()->role, ['apoteker', 'farmasi']))<div class="mt-4"><a href="{{ route('obats.edit', $obat) }}" class="text-sm font-semibold text-emerald-700 hover:underline">Edit master obat →</a></div>@endif
        </div>

        @if(in_array(auth()->user()->role, ['apoteker', 'farmasi']))
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="bg-white rounded-xl shadow-sm border border-emerald-100 p-5"><h3 class="font-bold text-emerald-800 mb-3">Stok Masuk</h3><form action="{{ route('obats.stok-masuk', $obat) }}" method="POST" class="space-y-3">@csrf<input type="number" min="1" max="1000000" name="jumlah" required placeholder="Jumlah" class="w-full rounded-lg border-gray-300"><input name="keterangan" maxlength="500" placeholder="Keterangan (opsional)" class="w-full rounded-lg border-gray-300"><button class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">Tambah Stok</button></form></div>
                <div class="bg-white rounded-xl shadow-sm border border-red-100 p-5"><h3 class="font-bold text-red-800 mb-3">Stok Keluar Manual</h3><form action="{{ route('obats.stok-keluar', $obat) }}" method="POST" class="space-y-3">@csrf<input type="number" min="1" max="{{ max(1, $obat->stok) }}" name="jumlah_keluar" required placeholder="Jumlah" class="w-full rounded-lg border-gray-300"><input name="keterangan_keluar" minlength="3" maxlength="500" required placeholder="Alasan: rusak / kedaluwarsa / koreksi" class="w-full rounded-lg border-gray-300"><button class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold" onclick="return confirm('Catat stok keluar manual?')">Catat Stok Keluar</button></form></div>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100"><h3 class="font-bold text-gray-800">Riwayat Mutasi Stok</h3></div>
            <div class="overflow-x-auto"><table class="min-w-full divide-y divide-gray-200"><thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Waktu</th><th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Tipe</th><th class="px-4 py-3 text-right text-xs text-gray-500 uppercase">Jumlah</th><th class="px-4 py-3 text-center text-xs text-gray-500 uppercase">Stok</th><th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Petugas</th><th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Keterangan</th></tr></thead><tbody class="divide-y divide-gray-200">
                @forelse($movements as $movement)<tr><td class="px-4 py-3 text-sm text-gray-500">{{ $movement->created_at->format('d/m/Y H:i') }}</td><td class="px-4 py-3 text-sm font-semibold">{{ strtoupper(str_replace('_', ' ', $movement->tipe)) }}</td><td class="px-4 py-3 text-sm text-right">{{ $movement->jumlah }}</td><td class="px-4 py-3 text-sm text-center">{{ $movement->stok_sebelum }} → {{ $movement->stok_sesudah }}</td><td class="px-4 py-3 text-sm">{{ $movement->user->name ?? 'Sistem' }}</td><td class="px-4 py-3 text-sm text-gray-600">{{ $movement->keterangan ?: '-' }}</td></tr>@empty<tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">Belum ada riwayat mutasi.</td></tr>@endforelse
            </tbody></table></div><div class="p-4">{{ $movements->links() }}</div>
        </div>
    </div></div>
</x-app-layout>
