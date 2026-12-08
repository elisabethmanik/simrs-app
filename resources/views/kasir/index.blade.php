<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-700">Keuangan & transaksi</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Kasir & Pembayaran</h1>
                <p class="mt-1 text-sm text-slate-500">Kelola tagihan pasien, catat pelunasan, dan cetak kuitansi.</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-600 shadow-sm">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    @php
        $belumDitagihkan = $pendaftarans->filter(fn ($p) => !$p->transaksiPembayaran)->count();
        $belumBayar = $pendaftarans->filter(fn ($p) => $p->transaksiPembayaran && $p->transaksiPembayaran->status !== 'lunas')->count();
        $sudahLunas = $pendaftarans->filter(fn ($p) => $p->transaksiPembayaran && $p->transaksiPembayaran->status === 'lunas')->count();
    @endphp

    <div class="min-h-[calc(100vh-8rem)] bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="flex items-start gap-3 rounded-2xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800" role="status">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-600 font-bold text-white">✓</span>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-600 font-bold text-white">!</span>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                    <p class="font-semibold">Transaksi belum dapat diproses.</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="overflow-hidden rounded-2xl bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 p-6 text-white shadow-sm sm:p-8">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold text-blue-50">
                            <span class="h-2 w-2 rounded-full bg-blue-300"></span>
                            Sistem pembayaran aktif
                        </div>
                        <h2 class="mt-4 text-2xl font-bold tracking-tight sm:text-3xl">Ringkasan kasir</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-6 text-blue-50">
                            Tagihan tersedia setelah resep diverifikasi farmasi atau pelayanan selesai. Pastikan pembayaran benar-benar diterima sebelum mencatat transaksi sebagai lunas.
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-3 sm:min-w-[18rem]">
                        <div class="rounded-xl border border-white/15 bg-white/10 p-4">
                            <p class="text-xs font-medium text-blue-100">Belum ditagihkan</p>
                            <p class="mt-2 text-3xl font-bold">{{ number_format($belumDitagihkan, 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-xl border border-white/15 bg-white/10 p-4">
                            <p class="text-xs font-medium text-blue-100">Belum dibayar</p>
                            <p class="mt-2 text-3xl font-bold">{{ number_format($belumBayar, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Pendapatan hari ini</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-700">Rp</span>
                    </div>
                    <p class="mt-4 break-words text-2xl font-bold tracking-tight text-slate-900">Rp{{ number_format((float) $pendapatanHariIni, 0, ',', '.') }}</p>
                    <p class="mt-2 text-xs text-slate-500">Rawat jalan dan rawat inap yang sudah lunas</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Pendapatan bulan ini</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-700">↗</span>
                    </div>
                    <p class="mt-4 break-words text-2xl font-bold tracking-tight text-slate-900">Rp{{ number_format((float) $pendapatanBulanIni, 0, ',', '.') }}</p>
                    <p class="mt-2 text-xs text-slate-500">Akumulasi rawat jalan dan rawat inap</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Pelayanan selesai</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-lg font-bold text-blue-700">✓</span>
                    </div>
                    <p class="mt-4 text-2xl font-bold tracking-tight text-slate-900">{{ number_format($pendaftarans->count(), 0, ',', '.') }}</p>
                    <p class="mt-2 text-xs text-slate-500">Resep terverifikasi / pelayanan selesai</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Transaksi lunas</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-lg font-bold text-blue-700">✓</span>
                    </div>
                    <p class="mt-4 text-2xl font-bold tracking-tight text-slate-900">{{ number_format($sudahLunas, 0, ',', '.') }}</p>
                    <p class="mt-2 text-xs text-slate-500">Pada daftar pelayanan selesai</p>
                </article>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 p-5">
                    <h3 class="font-semibold text-slate-900">Tagihan Rawat Inap</h3>
                    <p class="text-sm text-slate-500">Pasien yang sudah pulang dan belum membayar.</p>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($tagihanRawatInap as $inap)
                        <div class="flex flex-col gap-2 p-5 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $inap->pasien->nama ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $inap->jumlah_hari }} hari · Rp{{ number_format((float) $inap->biaya_kamar, 0, ',', '.') }} · pulang {{ $inap->tanggal_keluar?->format('d M Y') }}</p>
                            </div>
                            <a href="{{ route('kasir.ranap.show', $inap) }}" class="inline-flex items-center justify-center rounded-lg bg-blue-700 px-3.5 py-2 text-xs font-bold text-white shadow-sm hover:bg-blue-800">Bayar</a>
                        </div>
                    @empty
                        <p class="p-5 text-sm text-slate-500">Tidak ada tagihan rawat inap yang menunggu pembayaran.</p>
                    @endforelse
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Daftar tagihan pasien</h3>
                        <p class="mt-1 text-sm text-slate-500">Menampilkan resep terverifikasi yang menunggu pembayaran serta pelayanan yang sudah selesai.</p>
                    </div>
                    <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                        {{ $pendaftarans->count() }} pelayanan
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Antrean</th>
                                <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Pasien</th>
                                <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Dokter / Poli</th>
                                <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Tanggal</th>
                                <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-500">Tagihan</th>
                                <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Status</th>
                                <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($pendaftarans as $pendaftaran)
                                @php
                                    $transaksi = $pendaftaran->transaksiPembayaran;
                                    $namaPasien = data_get($pendaftaran, 'pasien.nama_pasien')
                                        ?? data_get($pendaftaran, 'pasien.nama')
                                        ?? data_get($pendaftaran, 'pasien.name')
                                        ?? 'Pasien';
                                @endphp
                                <tr class="transition hover:bg-slate-50/80">
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="font-bold text-blue-700">{{ $pendaftaran->no_antrean ?? '-' }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-800">{{ $namaPasien }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">ID pendaftaran: {{ $pendaftaran->id }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-slate-700">{{ $pendaftaran->dokter?->name ?? '-' }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $pendaftaran->poli ?? '-' }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $pendaftaran->tanggal_daftar ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-slate-800">
                                        @if($transaksi)
                                            Rp{{ number_format((float) $transaksi->total_tagihan, 0, ',', '.') }}
                                        @else
                                            <span class="font-normal text-slate-400">Belum dibuat</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if(!$transaksi)
                                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Belum ditagihkan</span>
                                        @elseif($transaksi->status === 'lunas')
                                            <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/20">Lunas</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20">Belum bayar</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        @if(!$transaksi)
                                            <a href="{{ route('kasir.tagihan.create', $pendaftaran) }}" class="inline-flex items-center justify-center rounded-lg bg-blue-700 px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                                Buat slip tagihan
                                            </a>
                                        @else
                                            <a href="{{ route('kasir.transaksi.show', $transaksi) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-800">
                                                Detail
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-14 text-center">
                                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-xl font-bold text-blue-700">Rp</div>
                                        <p class="mt-4 font-semibold text-slate-800">Belum ada pelayanan untuk ditagihkan</p>
                                        <p class="mt-1 text-sm text-slate-500">Pasien dengan resep terverifikasi akan muncul di sini sebelum obat diserahkan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-100 bg-slate-50 px-5 py-3 text-xs text-slate-500">
                    Pastikan nominal tagihan sesuai sebelum menyimpan transaksi dan konfirmasi pembayaran.
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
