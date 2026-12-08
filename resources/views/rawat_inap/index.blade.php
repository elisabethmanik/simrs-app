<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Rawat Inap</h2>
                <p class="text-sm text-gray-500 mt-1">
                    @if(auth()->user()->role === 'admin')
                        Proses permintaan rawat inap dari dokter, dan kelola kepulangan pasien.
                    @else
                        Ajukan instruksi rawat inap untuk pasien Anda dan pantau perawatannya.
                    @endif
                </p>
            </div>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('kamars.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">Kelola Kamar</a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-5">
            @if(session('success'))<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>@endif

            @if(auth()->user()->role === 'dokter' && $pendaftaranUntukDiajukan->isNotEmpty())
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-800">Pasien Anda hari ini</h3>
                    <p class="text-sm text-gray-500 mb-4">Pilih pasien yang perlu dirawat inap.</p>
                    <div class="divide-y divide-gray-100">
                        @foreach($pendaftaranUntukDiajukan as $pendaftaran)
                            <div class="py-3 flex items-center justify-between gap-3">
                                <div>
                                    <p class="font-medium text-gray-800">{{ $pendaftaran->pasien->nama ?? '-' }}</p>
                                    <p class="text-xs text-gray-500">{{ $pendaftaran->no_antrean }} · {{ $pendaftaran->poli }}</p>
                                </div>
                                <a href="{{ route('rawat-inap.create', $pendaftaran) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-2 rounded-lg text-sm font-semibold">Ajukan Rawat Inap</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="flex flex-wrap gap-2">
                @foreach($tabs as $key => $info)
                    <a href="{{ route('rawat-inap.index', ['tab' => $key]) }}"
                       class="px-4 py-2 rounded-lg text-sm font-semibold border {{ $tab === $key ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50' }}">
                        {{ $info['label'] }}
                        <span class="ml-1 text-xs opacity-80">({{ $counts[$info['status']] ?? 0 }})</span>
                    </a>
                @endforeach
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Pasien</th>
                                <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Dokter</th>
                                <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Diagnosa Awal</th>
                                <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Kelas</th>
                                <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Kamar / Bed</th>
                                <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Tanggal Masuk</th>
                                <th class="px-4 py-3 text-center text-xs text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($items as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm">
                                        <p class="font-medium text-gray-800">{{ $item->pasien->nama ?? '-' }}</p>
                                        <p class="text-xs text-gray-500">{{ $item->pasien->no_rm ?? '' }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ $item->dokter->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ \Illuminate\Support\Str::limit($item->diagnosa_awal, 60) }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ $item->kelas_diminta }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $item->tempatTidur ? $item->tempatTidur->kamar->nama . ' · ' . $item->tempatTidur->nomor : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ $item->tanggal_masuk?->format('d M Y H:i') ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center">
                                        @if(auth()->user()->role === 'admin' && $item->status === 'permintaan')
                                            <a href="{{ route('rawat-inap.daftarkan', $item) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold">Cek Kamar & Daftarkan</a>
                                        @else
                                            <a href="{{ route('rawat-inap.show', $item) }}" class="text-emerald-700 hover:underline text-sm font-semibold">Detail</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">Belum ada data pada tab ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
