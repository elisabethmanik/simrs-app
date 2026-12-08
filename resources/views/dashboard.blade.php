<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-slate-900">Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Banner sapaan --}}
        <section class="relative overflow-hidden rounded-2xl border border-blue-100 bg-gradient-to-r from-sky-50 via-blue-50 to-blue-100">
            <div class="grid grid-cols-1 items-center gap-6 p-7 md:grid-cols-5">
                <div class="md:col-span-3">
                    <p class="text-sm font-medium text-blue-700">Selamat datang kembali</p>
                    <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">SIMRS RS Cipta Medika Duby</h2>
                    <p class="mt-3 max-w-md text-sm leading-6 text-slate-600">
                        Pantau pendaftaran, antrean, dan pelayanan pasien hari ini. Halo, {{ auth()->user()->name }}.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('pendaftarans.create') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">+ Pendaftaran baru</a>
                        <a href="{{ route('pendaftarans.index') }}" class="inline-flex items-center justify-center rounded-xl border border-blue-200 bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 hover:bg-blue-50">Lihat antrean</a>
                    </div>
                </div>
                <div class="flex justify-center md:col-span-2 md:justify-end">
                    <img src="{{ $fotoBanner }}" alt="Foto dokter" loading="lazy" referrerpolicy="no-referrer"
                         onerror="this.onerror=null;this.src='{{ asset('images/doctor-portrait.webp') }}'"
                         class="h-44 w-44 rounded-2xl object-cover shadow-md ring-4 ring-white sm:h-52 sm:w-52">
                </div>
            </div>
        </section>

        {{-- Kartu statistik --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($kartuStatistik as $kartu)
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">{{ $kartu['label'] }}</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $kartu['warna'] }}">
                            @switch($kartu['ikon'])
                                @case('users')
                                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg>
                                    @break
                                @case('stethoscope')
                                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6 6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><path d="M8 15v1a6 6 0 0 0 6 6 6 6 0 0 0 6-6v-4"/><circle cx="20" cy="10" r="2"/></svg>
                                    @break
                                @case('bed')
                                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16M2 8h18a2 2 0 0 1 2 2v10M2 17h20M6 8v9"/><circle cx="6" cy="5" r="2"/></svg>
                                    @break
                                @case('pill')
                                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 0 0-7-7l-10 10a4.95 4.95 0 0 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg>
                                    @break
                            @endswitch
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">{{ number_format((int) $kartu['nilai'], 0, ',', '.') }}</p>
                    <div class="mt-2 flex items-center gap-2 text-xs text-slate-500">
                        @if($kartu['delta'] !== null)
                            @if($kartu['delta'] >= 0)
                                <span class="inline-flex items-center rounded-md bg-emerald-50 px-1.5 py-0.5 font-semibold text-emerald-700">&uarr; {{ $kartu['delta'] }}%</span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-rose-50 px-1.5 py-0.5 font-semibold text-rose-700">&darr; {{ abs($kartu['delta']) }}%</span>
                            @endif
                            <span>dari kemarin</span>
                        @else
                            <span>{{ $kartu['keterangan'] }}</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>

        <section class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            {{-- Grafik 7 hari --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900">Grafik kunjungan pasien</h3>
                        <p class="mt-1 text-sm text-slate-500">7 hari terakhir · total {{ number_format($totalMingguIni, 0, ',', '.') }} kunjungan</p>
                    </div>
                    <div class="flex items-center gap-4 text-xs text-slate-600">
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-sm bg-blue-600"></span>Rawat jalan</span>
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-sm bg-blue-200"></span>Rawat inap</span>
                    </div>
                </div>

                <div class="mt-8 flex gap-3">
                    <div class="relative h-60 w-8 shrink-0 text-xs text-slate-400">
                        @foreach(array_reverse($labelSumbu) as $nilaiSumbu)
                            <span class="absolute right-0 translate-y-1/2" style="bottom: {{ $nilaiSumbu / $sumbuMaks * 100 }}%;">{{ $nilaiSumbu }}</span>
                        @endforeach
                    </div>
                    <div class="relative h-60 flex-1">
                        <div class="absolute inset-0 flex flex-col justify-between">
                            @foreach(array_reverse($labelSumbu) as $garis)
                                <div class="border-t border-dashed border-slate-200"></div>
                            @endforeach
                        </div>
                        <div class="absolute inset-0 flex items-end gap-3 pt-2">
                            @foreach($grafikKunjungan as $hari)
                                @php
                                    $tinggi = $hari['total'] > 0 ? max(2, $hari['total'] / $sumbuMaks * 100) : 0;
                                    $bagianInap = $hari['total'] > 0 ? $hari['inap'] / $hari['total'] * 100 : 0;
                                @endphp
                                <div class="flex h-full flex-1 flex-col items-center justify-end">
                                    <div class="flex h-full w-full items-end justify-center">
                                        <div class="flex w-full max-w-[44px] flex-col overflow-hidden rounded-t-md" style="height: {{ $tinggi }}%;" title="{{ $hari['tanggal'] }}: {{ $hari['jalan'] }} rawat jalan, {{ $hari['inap'] }} rawat inap">
                                            <div class="bg-blue-200" style="height: {{ $bagianInap }}%;"></div>
                                            <div class="flex-1 bg-blue-600"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="mt-3 flex gap-3 pl-11">
                    @foreach($grafikKunjungan as $hari)
                        <div class="flex-1 text-center text-xs text-slate-500">{{ $hari['label'] }}</div>
                    @endforeach
                </div>
            </div>

            {{-- Aktivitas --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-slate-900">Aktivitas terbaru</h3>
                    <span class="text-xs text-slate-400">Data asli</span>
                </div>

                <ul class="mt-5 space-y-4">
                    @forelse($aktivitasTerbaru as $item)
                        <li class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $item['warna'] }}">
                                @switch($item['ikon'])
                                    @case('users')
                                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="7" r="4"/><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/></svg>
                                        @break
                                    @case('stethoscope')
                                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6 6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><circle cx="20" cy="10" r="2"/></svg>
                                        @break
                                    @case('bed')
                                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4v16M2 8h18a2 2 0 0 1 2 2v10M2 17h20M6 8v9"/></svg>
                                        @break
                                    @case('pill')
                                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 0 0-7-7l-10 10a4.95 4.95 0 0 0 7 7Z"/></svg>
                                        @break
                                @endswitch
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-800">{{ $item['judul'] }}</p>
                                <p class="mt-0.5 truncate text-xs text-slate-500">{{ $item['detail'] }}</p>
                            </div>
                            <span class="shrink-0 text-xs text-slate-400">{{ $item['waktu']->format('H:i') }}</span>
                        </li>
                    @empty
                        <li class="py-10 text-center">
                            <p class="text-sm font-semibold text-slate-700">Belum ada aktivitas</p>
                            <p class="mt-1 text-xs text-slate-500">Aktivitas pendaftaran dan pelayanan akan muncul di sini.</p>
                        </li>
                    @endforelse
                </ul>
            </div>
        </section>

        {{-- Antrean hari ini --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 p-6">
                <div>
                    <h3 class="font-bold text-slate-900">Antrean hari ini</h3>
                    <p class="mt-1 text-sm text-slate-500">Status pelayanan pasien terbaru</p>
                </div>
                <a href="{{ route('pendaftarans.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-800">Lihat semua</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Antrean</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Pasien</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Poli</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($antreanTerbaru as $item)
                            @php
                                $statusStyle = match ($item->status) {
                                    'menunggu' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                    'diperiksa' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                                    'menunggu_apotek', 'menunggu_obat' => 'bg-orange-50 text-orange-700 ring-orange-600/20',
                                    'selesai' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                    default => 'bg-slate-100 text-slate-600 ring-slate-500/20',
                                };
                                $statusLabel = match ($item->status) {
                                    'menunggu' => 'Menunggu',
                                    'diperiksa' => 'Diperiksa',
                                    'menunggu_apotek', 'menunggu_obat' => 'Farmasi',
                                    'selesai' => 'Selesai',
                                    default => str_replace('_', ' ', ucfirst($item->status ?? 'Tidak diketahui')),
                                };
                            @endphp
                            <tr class="transition hover:bg-slate-50">
                                <td class="whitespace-nowrap px-6 py-4 font-semibold text-blue-700">{{ $item->no_antrean ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-800">{{ $item->pasien?->nama ?? 'Pasien' }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $item->dokter?->name ?? 'Dokter belum ditentukan' }}</p>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $item->poli ?? '-' }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusStyle }}">{{ $statusLabel }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <p class="font-semibold text-slate-700">Belum ada antrean hari ini</p>
                                    <p class="mt-1 text-sm text-slate-500">Pendaftaran pasien hari ini akan muncul di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
