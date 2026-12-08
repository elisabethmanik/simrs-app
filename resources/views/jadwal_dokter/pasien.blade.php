@php
    // Gambar cadangan (SVG inline) bila foto dokter gagal dimuat.
    $fotoCadangan = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 48 48'><rect width='48' height='48' rx='24' fill='%23d1fae5'/><circle cx='24' cy='18' r='8' fill='%23065f46'/><path d='M9 42c2-9 8-13 15-13s13 4 15 13z' fill='%23065f46'/></svg>";
    $totalDokter = $kelompokDokter->flatten(1)->count();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Jadwal Dokter</h2>
                <p class="text-sm text-gray-500 mt-1">Hari dan jam praktik dokter. Jadwal ini dipakai saat Anda memilih waktu pendaftaran online.</p>
            </div>
            <button type="button"
                    onclick="if (history.length > 1) { history.back(); } else { window.location.href = '{{ route('pasien.dashboard') }}'; }"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                ← Kembali
            </button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
                <form method="GET" action="{{ route('jadwal-dokter.index') }}" class="flex flex-col sm:flex-row gap-3 sm:items-end">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="poli">Filter poli</label>
                        <select id="poli" name="poli" class="w-full sm:w-72 rounded-xl border-gray-300">
                            <option value="">Semua Poli</option>
                            @foreach($polis as $item)
                                <option value="{{ $item }}" @selected($poli === $item)>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">Tampilkan</button>
                    @if($poli !== '')
                        <a href="{{ route('jadwal-dokter.index') }}" class="text-sm font-semibold text-gray-600 hover:underline self-center">Reset</a>
                    @endif
                </form>
                <p class="text-sm text-gray-500">{{ $totalDokter }} dokter terdaftar</p>
            </div>

            @forelse($kelompokDokter as $namaPoli => $dokters)
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="font-bold text-gray-800">{{ $namaPoli }}</h3>
                        <span class="text-xs font-semibold text-gray-500">{{ $dokters->count() }} dokter</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 p-6">
                        @foreach($dokters as $dokter)
                            <div class="rounded-xl border border-gray-100 p-5">
                                <div class="flex items-center gap-4">
                                    <img src="{{ $dokter->foto_dokter_url }}"
                                         data-fallback="{{ $fotoCadangan }}"
                                         alt="Foto {{ $dokter->name }}"
                                         loading="lazy" decoding="async" referrerpolicy="no-referrer"
                                         onerror="this.onerror=null;this.src=this.dataset.fallback"
                                         class="h-14 w-14 rounded-full object-cover bg-emerald-50 ring-2 ring-emerald-100">
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $dokter->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $dokter->poli }}</p>
                                    </div>
                                </div>
                                <div class="mt-4 border-t border-gray-100 pt-3">
                                    <p class="text-xs font-semibold uppercase text-gray-500 mb-2">Jadwal praktik</p>
                                    @forelse(($dokter->jadwal_tampil ?? []) as $jadwal)
                                        <div class="flex justify-between text-sm py-1">
                                            <span class="font-medium text-gray-700">{{ $jadwal['hari'] }}</span>
                                            <span class="text-gray-600">{{ $jadwal['jam_mulai'] }} – {{ $jadwal['jam_selesai'] }} WIB</span>
                                        </div>
                                    @empty
                                        <p class="text-sm text-gray-500">Jadwal praktik belum tersedia.</p>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-10 text-center">
                    <h3 class="font-semibold text-gray-800">Jadwal belum tersedia</h3>
                    <p class="text-sm text-gray-500 mt-1">Belum ada dokter pada poli yang dipilih. Silakan pilih poli lainnya.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
