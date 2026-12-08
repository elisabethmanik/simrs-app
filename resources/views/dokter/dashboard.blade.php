<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.16em] text-emerald-700">Ruang praktik</p>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Dashboard Dokter</h1>
                <p class="mt-1 text-sm text-slate-500">Pantau antrean dan kelola pemeriksaan pasien.</p>
            </div>
            <div class="text-xs font-medium text-slate-500">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="simrs-doctor-hero relative overflow-hidden rounded-2xl p-6 text-white shadow-sm sm:p-8">
                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-emerald-50">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                        Sistem pelayanan aktif
                    </span>
                    <h2 class="mt-4 text-2xl font-extrabold tracking-tight sm:text-3xl">Selamat bertugas, {{ Auth::user()->name }}</h2>
                    <p class="mt-2 text-sm text-emerald-50">Poli tugas: <strong class="font-bold uppercase">{{ Auth::user()->poli ?? 'Poli Umum' }}</strong></p>
                    <a href="{{ route('pendaftarans.index') }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-extrabold text-emerald-800 shadow-sm transition hover:bg-emerald-50">
                        Buka antrean pasien
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </a>
                </div>
                <img src="{{ Auth::user()->foto_dokter_url }}" alt="Foto profil {{ Auth::user()->name }}" class="simrs-doctor-hero-art" loading="eager" decoding="async" referrerpolicy="no-referrer" onerror="this.onerror=null;this.src='{{ asset('images/doctor-placeholder.svg') }}'" />
            </section>

            <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <article class="simrs-stat-card border-l-4 border-blue-500 bg-white p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Total antrean hari ini</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-gray-800">{{ number_format((int) $totalAntrean, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-gray-500">Seluruh pasien terdaftar pada poli Anda.</p>
                </article>
                <article class="simrs-stat-card border-l-4 border-amber-500 bg-white p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Pasien menunggu</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-amber-600">{{ number_format((int) $pasienMenunggu, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-gray-500">Menunggu giliran pemeriksaan.</p>
                </article>
                <article class="simrs-stat-card border-l-4 border-emerald-500 bg-white p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Selesai diperiksa</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-emerald-700">{{ number_format((int) $pasienSelesai, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-gray-500">Pemeriksaan yang telah diselesaikan.</p>
                </article>
            </section>

            <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-extrabold text-gray-800">Antrean pasien menunggu hari ini</h3>
                        <p class="mt-1 text-xs text-gray-500">Daftar pasien yang perlu mendapatkan pemeriksaan.</p>
                    </div>
                    <a href="{{ route('pendaftarans.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-900">Lihat seluruh antrean →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead><tr>
                            <th class="px-5 py-3">No. Antrean</th>
                            <th class="px-5 py-3">Nama Pasien</th>
                            <th class="px-5 py-3">No. RM</th>
                            <th class="px-5 py-3">Keluhan</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($antreans as $item)
                                <tr>
                                    <td class="whitespace-nowrap px-5 py-4 font-extrabold text-emerald-700">{{ $item->no_antrean }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-gray-800">{{ $item->pasien->nama ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-500">{{ $item->pasien->no_rm ?? '-' }}</td>
                                    <td class="min-w-[180px] px-5 py-4 text-gray-500">{{ $item->keluhan ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-5 py-4"><span class="rounded-full bg-amber-50 px-3 py-1 text-[10px] font-bold uppercase text-amber-700">{{ str_replace('_', ' ', $item->status) }}</span></td>
                                    <td class="whitespace-nowrap px-5 py-4 text-center">
                                        <form action="{{ route('rekam-medis.panggil', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-emerald-700 px-3 py-2 text-[10px] font-bold text-white transition hover:bg-emerald-800">Panggil & Periksa</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-12 text-center">
                                    <img src="{{ asset('images/empty-records.svg') }}" alt="Belum ada antrean" class="mx-auto mb-3 h-24 w-36 object-contain">
                                    <p class="text-sm font-semibold text-gray-600">Belum ada antrean pasien</p>
                                    <p class="mt-1 text-xs text-gray-400">Daftar pasien yang perlu diperiksa akan tampil di sini.</p>
                                </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
