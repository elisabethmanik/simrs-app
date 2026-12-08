<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Rawat Inap</h2>
                <p class="text-sm text-gray-500 mt-1">Status: <span class="font-semibold capitalize">{{ str_replace('_', ' ', $rawatInap->status) }}</span></p>
            </div>
            <a href="{{ route('rawat-inap.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold">Kembali</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-5">
            @if(session('success'))<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ $errors->first() }}</div>@endif

            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <p class="text-xs uppercase font-semibold text-gray-500">Pasien</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $rawatInap->pasien->nama ?? '-' }}</p>
                    <p class="text-xs text-gray-500">{{ $rawatInap->pasien->no_rm ?? '' }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase font-semibold text-gray-500">Dokter Penanggung Jawab</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $rawatInap->dokter->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase font-semibold text-gray-500">Kamar & Tempat Tidur</p>
                    <p class="text-gray-800 mt-1">{{ $rawatInap->tempatTidur ? $rawatInap->tempatTidur->kamar->nama . ' · ' . $rawatInap->tempatTidur->nomor : 'Belum ditempatkan' }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase font-semibold text-gray-500">Kelas Diminta</p>
                    <p class="text-gray-800 mt-1">Kelas {{ $rawatInap->kelas_diminta }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase font-semibold text-gray-500">Tanggal Masuk</p>
                    <p class="text-gray-800 mt-1">{{ $rawatInap->tanggal_masuk?->format('d M Y H:i') ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase font-semibold text-gray-500">Tanggal Keluar</p>
                    <p class="text-gray-800 mt-1">{{ $rawatInap->tanggal_keluar?->format('d M Y H:i') ?? '-' }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs uppercase font-semibold text-gray-500">Diagnosa Awal</p>
                    <p class="text-sm text-gray-700 mt-1">{{ $rawatInap->diagnosa_awal }}</p>
                    @if($rawatInap->catatan_instruksi)
                        <p class="text-xs uppercase font-semibold text-gray-500 mt-3">Instruksi Tambahan</p>
                        <p class="text-sm text-gray-700 mt-1">{{ $rawatInap->catatan_instruksi }}</p>
                    @endif
                </div>
            </div>

            @if($rawatInap->status === 'pulang')
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-800 mb-3">Rincian Biaya Kamar</h3>
                    <div class="flex justify-between text-sm text-gray-700">
                        <span>Lama perawatan</span>
                        <span>{{ $rawatInap->jumlah_hari }} hari</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-700 mt-2">
                        <span>Tarif per hari</span>
                        <span>Rp {{ number_format($rawatInap->tempatTidur->kamar->tarif_per_hari ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between font-semibold text-gray-900 mt-3 pt-3 border-t">
                        <span>Total biaya kamar</span>
                        <span>Rp {{ number_format($rawatInap->biaya_kamar, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endif

            @if(auth()->user()->role === 'dokter' && $rawatInap->status === 'dirawat')
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-800 mb-3">Tambah Catatan Perawatan</h3>
                    <form method="POST" action="{{ route('rawat-inap.catatan', $rawatInap) }}" class="space-y-3">
                        @csrf
                        <textarea name="catatan" rows="3" required class="w-full rounded-md border-gray-300" placeholder="Kondisi pasien, tindakan, perkembangan...">{{ old('catatan') }}</textarea>
                        @error('catatan')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                        <button class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">Simpan Catatan</button>
                    </form>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-800">Keputusan Dokter</h3>
                    <p class="text-sm text-gray-500 mt-1 mb-4">Tandai jika pasien sudah boleh pulang. Admin akan memproses administrasi kepulangan.</p>
                    <form method="POST" action="{{ route('rawat-inap.boleh-pulang', $rawatInap) }}" onsubmit="return confirm('Tandai pasien sudah boleh pulang?')">
                        @csrf
                        <button class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">Tandai Boleh Pulang</button>
                    </form>
                </div>
            @endif

            @if(auth()->user()->role === 'admin' && $rawatInap->status === 'siap_pulang')
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-800">Administrasi Kepulangan</h3>
                    <p class="text-sm text-gray-500 mt-1 mb-4">Dokter sudah menyatakan pasien boleh pulang. Proses kepulangan akan menghitung biaya kamar dan membuat tempat tidur menunggu dibersihkan.</p>
                    <form method="POST" action="{{ route('rawat-inap.proses-pulang', $rawatInap) }}" onsubmit="return confirm('Proses kepulangan pasien sekarang?')">
                        @csrf
                        <button class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">Proses Kepulangan</button>
                    </form>
                </div>
            @endif

            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                <h3 class="font-semibold text-gray-800 mb-4">Catatan Selama Dirawat</h3>
                @forelse($rawatInap->catatans as $catatan)
                    <div class="border-l-4 border-emerald-400 pl-4 py-2 mb-3">
                        <p class="text-sm text-gray-800 whitespace-pre-line">{{ $catatan->catatan }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $catatan->user->name ?? '-' }} · {{ $catatan->created_at->format('d M Y H:i') }}</p>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada catatan.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
