<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Pembayaran Rawat Inap</h2>
            <p class="text-sm text-gray-500 mt-1">Biaya kamar dan tagihan rawat jalan pasien dibayar dalam satu kali transaksi.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if($errors->any())<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ $errors->first() }}</div>@endif

            @if($belumDitagihkan > 0)
                <div class="bg-amber-50 border border-amber-300 text-amber-800 px-4 py-3 rounded-lg text-sm">
                    Ada {{ $belumDitagihkan }} pendaftaran rawat jalan pasien ini yang belum dibuatkan tagihan. Buat tagihannya dulu di menu Kasir, lalu bayar di sini.
                </div>
            @endif

            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                <p class="text-xs uppercase font-semibold text-gray-500">Pasien</p>
                <p class="font-semibold text-gray-800 mt-1">{{ $rawatInap->pasien->nama ?? '-' }}</p>
                <p class="text-xs text-gray-500">{{ $rawatInap->pasien->no_rm ?? '' }}</p>

                <div class="mt-5 border-t pt-4 space-y-2 text-sm text-gray-700">
                    <div class="flex justify-between">
                        <span>Kamar {{ $rawatInap->tempatTidur->kamar->nama ?? '-' }} ({{ $rawatInap->tempatTidur->nomor ?? '-' }})</span>
                        <span>{{ $rawatInap->jumlah_hari }} hari</span>
                    </div>
                    <div class="flex justify-between font-semibold">
                        <span>Biaya kamar rawat inap</span>
                        <span>Rp {{ number_format($rawatInap->biaya_kamar, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('kasir.ranap.bayar', $rawatInap) }}" class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 space-y-5">
                @csrf

                <div>
                    <p class="text-sm font-semibold text-gray-800 mb-2">Tagihan rawat jalan yang belum lunas</p>
                    @forelse($transaksiRawatJalan as $transaksi)
                        <label class="flex items-center justify-between gap-3 border rounded-lg px-4 py-3 mb-2 cursor-pointer hover:bg-blue-50">
                            <span class="flex items-center gap-3">
                                <input type="checkbox" name="transaksi_ids[]" value="{{ $transaksi->id }}" checked class="rounded text-blue-700">
                                <span>
                                    <span class="block text-sm font-medium text-gray-800">{{ $transaksi->kode_transaksi }}</span>
                                    <span class="block text-xs text-gray-500">{{ $transaksi->pendaftaran->poli ?? '-' }} · {{ $transaksi->created_at->format('d M Y') }}</span>
                                </span>
                            </span>
                            <span class="text-sm font-semibold text-gray-800">Rp {{ number_format($transaksi->total_tagihan, 0, ',', '.') }}</span>
                        </label>
                    @empty
                        <p class="text-sm text-gray-500">Tidak ada tagihan rawat jalan yang belum lunas.</p>
                    @endforelse
                    <p class="text-xs text-gray-500 mt-1">Centang tagihan rawat jalan yang ingin dibayar sekarang. Hilangkan centang jika pasien belum mau membayarnya.</p>
                </div>

                <div>
                    <p class="text-sm font-semibold text-gray-800 mb-2">Metode pembayaran</p>
                    <div class="flex flex-wrap gap-3">
                        @foreach(['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS'] as $value => $label)
                            <label class="flex items-center gap-2 border rounded-lg px-4 py-2 text-sm cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="{{ $value }}" required class="text-blue-700">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full rounded-lg bg-blue-700 px-4 py-3 text-sm font-bold text-white hover:bg-blue-800">Bayar Sekarang</button>
            </form>
        </div>
    </div>
</x-app-layout>
