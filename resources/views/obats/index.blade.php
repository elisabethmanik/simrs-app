<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Master Obat & Stok Farmasi</h2>
                <p class="text-sm text-gray-500 mt-1">Dokter dapat melihat stok dan harga. Perubahan data/stok hanya untuk petugas farmasi.</p>
            </div>
            @if(in_array(auth()->user()->role, ['apoteker', 'farmasi']))
                <a href="{{ route('obats.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Tambah Obat</a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-5">
            @if(session('success'))<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>@endif

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100"><p class="text-xs uppercase font-semibold text-gray-500">Total Obat</p><p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['total'] }}</p></div>
                <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100"><p class="text-xs uppercase font-semibold text-gray-500">Tersedia</p><p class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['tersedia'] }}</p></div>
                <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100"><p class="text-xs uppercase font-semibold text-gray-500">Menipis</p><p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['menipis'] }}</p></div>
                <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100"><p class="text-xs uppercase font-semibold text-gray-500">Habis</p><p class="text-2xl font-bold text-red-600 mt-1">{{ $stats['habis'] }}</p></div>
            </div>

            <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                <form method="GET" action="{{ route('obats.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                    <div class="md:col-span-7">
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Cari obat</label>
                        <input name="search" value="{{ $search }}" class="w-full rounded-lg border-gray-300" placeholder="Kode, nama, kategori, kandungan...">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Filter stok</label>
                        <select name="filter" class="w-full rounded-lg border-gray-300">
                            <option value="semua" @selected($filter === 'semua')>Semua</option>
                            <option value="menipis" @selected($filter === 'menipis')>Stok Menipis</option>
                            <option value="habis" @selected($filter === 'habis')>Habis</option>
                            <option value="kedaluwarsa" @selected($filter === 'kedaluwarsa')>Kedaluwarsa</option>
                        </select>
                    </div>
                    <div class="md:col-span-2 flex gap-2">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">Terapkan</button>
                        <a href="{{ route('obats.index') }}" class="bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-semibold">Reset</a>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Obat</th>
                                <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Kategori</th>
                                <th class="px-4 py-3 text-center text-xs text-gray-500 uppercase">Stok</th>
                                <th class="px-4 py-3 text-right text-xs text-gray-500 uppercase">Harga Jual</th>
                                <th class="px-4 py-3 text-center text-xs text-gray-500 uppercase">Kedaluwarsa</th>
                                <th class="px-4 py-3 text-center text-xs text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($obats as $obat)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm"><div class="font-bold text-gray-900">{{ $obat->nama_obat }}</div><div class="text-xs text-gray-500">{{ $obat->kode_obat }} @if($obat->kandungan) • {{ $obat->kandungan }} @endif @if($obat->perusahaan) • {{ $obat->perusahaan }} @endif</div></td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $obat->kategori ?: '-' }}</td>
                                    <td class="px-4 py-3 text-center text-sm">
                                        <div class="font-bold {{ $obat->stok <= 0 ? 'text-red-600' : ($obat->stok <= $obat->stok_minimum ? 'text-amber-600' : 'text-emerald-600') }}">{{ $obat->stok }} {{ $obat->satuan }}</div>
                                        <div class="text-xs text-gray-500">Min. {{ $obat->stok_minimum }} • {{ $obat->status_stok }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-right text-sm font-semibold text-gray-800">Rp{{ number_format($obat->harga_jual, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-center text-sm">
                                        @if($obat->tanggal_kedaluwarsa)
                                            <span class="{{ $obat->kedaluwarsa ? 'text-red-600 font-bold' : 'text-gray-600' }}">{{ $obat->tanggal_kedaluwarsa->format('d/m/Y') }}</span>
                                        @else - @endif
                                    </td>
                                    <td class="px-4 py-3 text-center whitespace-nowrap">
                                        <a href="{{ route('obats.show', $obat) }}" class="text-blue-700 font-semibold text-sm hover:underline">Detail</a>
                                        @if(in_array(auth()->user()->role, ['apoteker', 'farmasi']))
                                            <span class="text-gray-300 mx-1">|</span><a href="{{ route('obats.edit', $obat) }}" class="text-emerald-700 font-semibold text-sm hover:underline">Edit</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">Data obat belum tersedia.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">{{ $obats->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
