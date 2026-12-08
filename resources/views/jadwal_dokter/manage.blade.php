<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Jadwal Dokter</h2>
                <p class="text-sm text-gray-500 mt-1">Atur hari dan jam praktik. Jam selesai maksimal 20:00 WIB.</p>
            </div>
            <a href="{{ route('jadwal-dokter.index') }}" target="_blank" class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">Lihat Tampilan Publik ↗</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-2xl p-6 border border-gray-100">
                <div class="flex flex-col md:flex-row gap-3 md:items-end mb-6">
                    <form method="GET" class="flex-1 flex flex-col md:flex-row gap-3 md:items-end">
                        <div class="flex-1">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Filter Poli</label>
                            <select name="poli" class="w-full rounded-xl border-gray-300">
                                <option value="">Semua Poli</option>
                                @foreach($polis as $item)
                                    <option value="{{ $item }}" @selected($poli === $item)>{{ $item }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button class="rounded-xl bg-blue-600 text-white px-5 py-2.5 font-semibold">Filter</button>
                    </form>
                </div>

                <h3 class="font-bold text-gray-900 mb-4">Tambah Jadwal</h3>
                <form method="POST" action="{{ route('jadwal-dokter.store') }}" class="grid md:grid-cols-6 gap-4 items-end">
                    @csrf
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Dokter</label>
                        <select name="dokter_id" required class="w-full rounded-xl border-gray-300">
                            <option value="">Pilih Dokter</option>
                            @foreach($dokters as $dokter)
                                <option value="{{ $dokter->id }}">{{ $dokter->name }} — {{ $dokter->poli }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Hari</label>
                        <select name="hari" required class="w-full rounded-xl border-gray-300">
                            @foreach($hariList as $hari)<option value="{{ $hari }}">{{ $hari }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Mulai</label>
                        <input type="time" name="jam_mulai" value="08:00" required class="w-full rounded-xl border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Selesai</label>
                        <input type="time" name="jam_selesai" value="14:00" max="20:00" required class="w-full rounded-xl border-gray-300">
                    </div>
                    <div>
                        <input type="hidden" name="aktif" value="1">
                        <button class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 font-bold">Tambah</button>
                    </div>
                </form>
            </div>

            @foreach($dokters->groupBy('poli') as $namaPoli => $dokterPoli)
                <div class="bg-white shadow-sm sm:rounded-2xl p-6 border border-gray-100">
                    <div class="flex items-center justify-between gap-4 mb-5">
                        <h3 class="font-extrabold text-lg text-gray-900">{{ $namaPoli }}</h3>
                        <span class="text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700 px-3 py-1">{{ $dokterPoli->count() }} dokter</span>
                    </div>

                    <div class="space-y-5">
                        @foreach($dokterPoli as $dokter)
                            <div class="rounded-2xl border border-gray-200 p-4">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 mb-4">
                                    <div>
                                        <h4 class="font-bold text-gray-900">{{ $dokter->name }}</h4>
                                        <p class="text-xs text-gray-500">Kuota harian: {{ $dokter->kuota_harian ?? 10 }} pasien</p>
                                    </div>
                                </div>

                                @if($dokter->jadwalDokters->isEmpty())
                                    <p class="text-sm text-gray-500">Belum ada jadwal.</p>
                                @else
                                    <div class="space-y-3">
                                        @foreach($dokter->jadwalDokters as $jadwal)
                                            <div class="grid lg:grid-cols-[120px_1fr_auto] gap-3 items-center rounded-xl bg-gray-50 p-3">
                                                <div class="font-bold text-sm text-gray-700">{{ $jadwal->hari }}</div>
                                                <form method="POST" action="{{ route('jadwal-dokter.update', $jadwal) }}" class="grid sm:grid-cols-5 gap-2 items-center">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="dokter_id" value="{{ $dokter->id }}">
                                                    <input type="hidden" name="hari" value="{{ $jadwal->hari }}">
                                                    <input type="time" name="jam_mulai" value="{{ substr((string) $jadwal->jam_mulai, 0, 5) }}" required class="rounded-lg border-gray-300 text-sm">
                                                    <input type="time" name="jam_selesai" value="{{ substr((string) $jadwal->jam_selesai, 0, 5) }}" max="20:00" required class="rounded-lg border-gray-300 text-sm">
                                                    <label class="inline-flex items-center gap-2 text-sm text-gray-600 px-2">
                                                        <input type="hidden" name="aktif" value="0">
                                                        <input type="checkbox" name="aktif" value="1" @checked($jadwal->aktif) class="rounded border-gray-300 text-emerald-600">
                                                        Aktif
                                                    </label>
                                                    <button class="rounded-lg bg-emerald-600 text-white px-3 py-2 text-sm font-bold hover:bg-emerald-700">Simpan</button>
                                                </form>
                                                <form method="POST" action="{{ route('jadwal-dokter.destroy', $jadwal) }}" onsubmit="return confirm('Hapus jadwal {{ $jadwal->hari }} untuk dokter ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="rounded-lg border border-red-200 bg-red-50 text-red-700 px-3 py-2 text-sm font-bold hover:bg-red-100">Hapus</button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
