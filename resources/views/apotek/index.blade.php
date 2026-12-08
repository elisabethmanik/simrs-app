<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Layanan Farmasi & Resep</h2>
                <p class="text-sm text-gray-500 mt-1">
                    @if(in_array(auth()->user()->role, ['apoteker', 'farmasi']))
                        Verifikasi resep, tunggu konfirmasi pembayaran kasir, lalu serahkan obat. Stok berkurang saat obat diserahkan.
                    @else
                        Mode lihat saja. Pemrosesan resep hanya dapat dilakukan petugas farmasi.
                    @endif
                </p>
            </div>
            <a href="{{ route('obats.index') }}" class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">Data Obat & Stok →</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>@endif

            <div class="bg-white shadow-sm rounded-xl p-5 border border-gray-100">
                <form method="GET" action="{{ route('apotek.index') }}" class="flex flex-col lg:flex-row gap-3 lg:items-end">
                    <div class="flex-1">
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Cari resep hari ini</label>
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="No RM / nama pasien / dokter / obat..." class="border-gray-300 rounded-lg shadow-sm w-full">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2.5 rounded-lg text-sm font-semibold">Cari</button>
                        @if(!empty($search))<a href="{{ route('apotek.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2.5 rounded-lg text-sm font-semibold">Reset</a>@endif
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Resep Digital Hari Ini</h3>
                        <p class="text-xs text-gray-500 mt-1">Harga pada resep disimpan sebagai snapshot transaksi.</p>
                    </div>
                    <span class="text-sm font-bold text-blue-700">{{ $reseps->count() }} resep</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pasien</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dokter</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Detail Obat</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($reseps as $resep)
                                <tr class="align-top hover:bg-gray-50">
                                    <td class="px-4 py-4 text-sm"><div class="font-bold text-gray-900">{{ $resep->pasien->nama ?? '-' }}</div><div class="text-xs text-gray-500">{{ $resep->pasien->no_rm ?? '-' }} • {{ $resep->pendaftaran->no_antrean ?? '-' }}</div></td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $resep->dokter->name ?? '-' }}</td>
                                    <td class="px-4 py-4 text-sm min-w-[360px]">
                                        <div class="space-y-2">
                                            @foreach($resep->details as $detail)
                                                @php $obat = $detail->obat; @endphp
                                                <div class="rounded-lg border border-gray-200 p-2.5">
                                                    <div class="flex justify-between gap-3">
                                                        <strong class="text-gray-800">{{ $obat->nama_obat ?? 'Obat' }}</strong>@if(!empty($obat->perusahaan))<span class="text-xs text-gray-500"> ({{ $obat->perusahaan }})</span>@endif
                                                        <span class="text-xs font-semibold {{ ($obat?->stok ?? 0) >= $detail->jumlah ? 'text-emerald-700' : 'text-red-700' }}">Stok {{ $obat->stok ?? 0 }}</span>
                                                    </div>
                                                    <div class="text-xs text-gray-500 mt-1">{{ $detail->jumlah }} {{ $obat->satuan ?? '' }} • {{ $detail->dosis }} • {{ $detail->aturan_pakai }}</div>
                                                    <div class="text-xs text-gray-600 mt-1">Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }} × {{ $detail->jumlah }} = <strong>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</strong></div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-right font-bold text-gray-800 whitespace-nowrap">Rp{{ number_format($resep->total_harga, 0, ',', '.') }}</td>
                                    <td class="px-4 py-4 text-sm text-center">
                                        @if($resep->status === 'menunggu')
                                            <span class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-1 rounded-full">MENUNGGU VERIFIKASI</span>
                                        @elseif($resep->status === 'diverifikasi')
                                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-1 rounded-full">DIVERIFIKASI</span>
                                        @elseif($resep->status === 'selesai')
                                            <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-1 rounded-full">SELESAI</span>
                                        @else
                                            <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-1 rounded-full">{{ strtoupper($resep->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-center whitespace-nowrap space-y-2">
                                        <a href="{{ route('apotek.resep.cetak', $resep) }}" target="_blank" class="inline-block bg-gray-600 hover:bg-gray-700 text-white px-3 py-1.5 rounded text-xs font-semibold">Cetak</a>

                                        @if(in_array(auth()->user()->role, ['apoteker', 'farmasi']))
                                            @if($resep->status === 'menunggu')
                                                <form action="{{ route('apotek.resep.verifikasi', $resep) }}" method="POST" class="block">
                                                    @csrf
                                                    <button type="submit" onclick="return confirm('Verifikasi resep dan ketersediaan stok?')" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded text-xs font-semibold">Verifikasi Resep</button>
                                                </form>
                                            @elseif($resep->status === 'diverifikasi')
                                                @if($resep->pendaftaran?->transaksiPembayaran?->status === 'lunas')
                                                    <div class="mb-2 text-xs font-semibold text-emerald-700">Pembayaran terkonfirmasi</div>
                                                    <form action="{{ route('apotek.serahkan', $resep->pendaftaran_id) }}" method="POST" class="block">
                                                        @csrf
                                                        <button type="submit" onclick="return confirm('Pembayaran sudah lunas? Serahkan obat dan kurangi stok sekarang?')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded text-xs font-semibold">Serahkan Obat</button>
                                                    </form>
                                                @else
                                                    <span class="inline-block rounded bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">Menunggu pembayaran kasir</span>
                                                @endif
                                            @endif
                                        @else
                                            <div><span class="inline-block bg-gray-100 text-gray-600 px-3 py-1.5 rounded text-xs font-semibold">Lihat saja</span></div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">Belum ada resep digital hari ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($legacyReseps->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-amber-200">
                    <div class="p-5 border-b border-amber-100 bg-amber-50">
                        <h3 class="text-lg font-bold text-amber-900">Resep Lama / Legacy</h3>
                        <p class="text-xs text-amber-700 mt-1">Resep yang dibuat sebelum master obat terstruktur. Penyelesaian resep lama tidak mengurangi stok otomatis.</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Pasien</th><th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Dokter</th><th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Resep</th><th class="px-4 py-3 text-center text-xs text-gray-500 uppercase">Aksi</th></tr></thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($legacyReseps as $resep)
                                    <tr class="align-top">
                                        <td class="px-4 py-3 text-sm"><strong>{{ $resep->pasien->nama ?? '-' }}</strong><div class="text-xs text-gray-500">{{ $resep->pasien->no_rm ?? '-' }}</div></td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ $resep->dokter->name ?? '-' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700 whitespace-pre-line">{{ $resep->resep_obat }}</td>
                                        <td class="px-4 py-3 text-center whitespace-nowrap">
                                            <a href="{{ route('apotek.cetak', $resep->id) }}" target="_blank" class="bg-gray-600 text-white px-3 py-1.5 rounded text-xs font-semibold">Cetak</a>
                                            @if(in_array(auth()->user()->role, ['apoteker', 'farmasi']) && in_array(optional($resep->pendaftaran)->status, ['menunggu_apotek', 'menunggu_obat']))
                                                <form action="{{ route('apotek.serahkan', $resep->pendaftaran_id) }}" method="POST" class="inline">@csrf<button type="submit" onclick="return confirm('Selesaikan resep lama ini? Stok tidak akan berubah otomatis.')" class="bg-emerald-600 text-white px-3 py-1.5 rounded text-xs font-semibold">Selesaikan</button></form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
