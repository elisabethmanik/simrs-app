<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800">Dashboard Pasien</h2>
                <p class="text-sm text-gray-500 mt-1">Selamat datang, {{ $pasien->nama }} • {{ $pasien->no_rm }}</p>
            </div>
            <a href="{{ route('pasien.booking') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Booking Poli</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>@endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm"><p class="text-xs uppercase font-semibold text-gray-500">Total Kunjungan</p><p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalKunjungan }}</p></div>
                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm"><p class="text-xs uppercase font-semibold text-gray-500">Pelayanan Selesai</p><p class="text-3xl font-bold text-emerald-600 mt-1">{{ $totalSelesai }}</p></div>
                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm"><p class="text-xs uppercase font-semibold text-gray-500">Resep Digital</p><p class="text-3xl font-bold text-blue-600 mt-1">{{ $totalResep }}</p></div>
            </div>

            @if($pendaftaranAktif)
                <div class="bg-gradient-to-r from-emerald-600 to-blue-600 text-white rounded-2xl p-6 shadow-sm">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase font-semibold text-emerald-100">Kunjungan Aktif</p>
                            <div class="text-4xl font-black mt-1">{{ $pendaftaranAktif->no_antrean }}</div>
                            <p class="mt-2 font-semibold">{{ $pendaftaranAktif->poli }} • {{ $pendaftaranAktif->dokter->name ?? '-' }}</p>
                            <p class="text-sm text-emerald-100">{{ \Carbon\Carbon::parse($pendaftaranAktif->tanggal_daftar)->translatedFormat('d F Y') }} • {{ $pendaftaranAktif->jam_daftar ? substr($pendaftaranAktif->jam_daftar, 0, 5) : '-' }} WIB</p>
                        </div>
                        <div class="bg-white/15 rounded-xl px-5 py-4"><p class="text-xs text-emerald-100 uppercase">Status</p><p class="text-xl font-bold">{{ strtoupper(str_replace('_', ' ', $pendaftaranAktif->status)) }}</p></div>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 mb-4">Profil Pasien</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                    <div><span class="block text-gray-500">NIK</span><strong>{{ $pasien->nik }}</strong></div>
                    <div><span class="block text-gray-500">No. Rekam Medis</span><strong>{{ $pasien->no_rm }}</strong></div>
                    <div><span class="block text-gray-500">Tanggal Lahir</span><strong>{{ $pasien->tanggal_lahir?->format('d/m/Y') }}</strong></div>
                    <div><span class="block text-gray-500">No. HP</span><strong>{{ $pasien->no_hp }}</strong></div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div id="rekam-medis" class="p-5 border-b border-gray-100"><h3 class="font-bold text-gray-800">Riwayat Kunjungan Saya</h3><p class="text-xs text-gray-500 mt-1">Hanya data milik akun pasien ini yang ditampilkan.</p></div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Tanggal</th><th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Poli / Dokter</th><th class="px-4 py-3 text-center text-xs text-gray-500 uppercase">Antrean</th><th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Hasil Pemeriksaan</th><th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Resep</th><th class="px-4 py-3 text-center text-xs text-gray-500 uppercase">Status</th></tr></thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($pendaftarans as $item)
                                <tr class="align-top hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_daftar)->format('d/m/Y') }}<div class="text-xs text-gray-400">{{ $item->jam_daftar ? substr($item->jam_daftar, 0, 5) : '-' }} WIB</div></td>
                                    <td class="px-4 py-3 text-sm"><strong>{{ $item->poli }}</strong><div class="text-xs text-gray-500">{{ $item->dokter->name ?? '-' }}</div></td>
                                    <td class="px-4 py-3 text-center text-sm font-bold text-emerald-700">{{ $item->no_antrean }}</td>
                                    <td class="px-4 py-3 text-sm min-w-[240px]">
                                        @if($item->rekamMedis)
                                            <div><span class="text-xs text-gray-500">Diagnosa</span><br><strong class="text-gray-800">{{ $item->rekamMedis->diagnosa }}</strong></div>
                                            @if($item->rekamMedis->tindakan)<div class="mt-2 text-xs text-gray-600">Tindakan: {{ $item->rekamMedis->tindakan }}</div>@endif
                                        @else<span class="text-gray-400">Belum ada hasil pemeriksaan.</span>@endif
                                    </td>
                                    <td class="px-4 py-3 text-sm min-w-[300px]">
                                        @if($item->resep)
                                            <div class="space-y-1">@foreach($item->resep->details as $detail)<div><strong>{{ $detail->obat->nama_obat ?? '-' }}</strong>@if(!empty($detail->obat->perusahaan))<span class="text-xs text-gray-500"> ({{ $detail->obat->perusahaan }})</span>@endif — {{ $detail->jumlah }} {{ $detail->obat->satuan ?? '' }}<div class="text-xs text-gray-500">{{ $detail->dosis }} • {{ $detail->aturan_pakai }}</div></div>@endforeach</div>
                                            <div class="mt-2 font-bold text-blue-700">Total: Rp{{ number_format($item->resep->total_harga, 0, ',', '.') }}</div>
                                        @elseif($item->rekamMedis?->resep_obat)
                                            <div class="whitespace-pre-line">{{ $item->rekamMedis->resep_obat }}</div>
                                        @else<span class="text-gray-400">Tidak ada resep.</span>@endif
                                    </td>
                                    <td class="px-4 py-3 text-center"><span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-gray-100 text-gray-700">{{ strtoupper(str_replace('_', ' ', $item->status)) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">Belum ada riwayat kunjungan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
