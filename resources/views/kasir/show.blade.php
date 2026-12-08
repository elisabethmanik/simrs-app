
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Detail Tagihan</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">

                @if(session('success'))
                    <div class="mb-5 rounded-lg bg-blue-50 p-4 text-sm text-blue-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-5 rounded-lg bg-red-50 p-4 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 rounded-lg bg-red-50 p-4 text-sm text-red-700">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @php
                    $namaPasien =
                        data_get($transaksiPembayaran, 'pendaftaran.pasien.nama_pasien')
                        ?? data_get($transaksiPembayaran, 'pendaftaran.pasien.nama')
                        ?? data_get($transaksiPembayaran, 'pendaftaran.pasien.name')
                        ?? 'Pasien';
                @endphp

                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-gray-100 pb-5">
                    <div>
                        <p class="text-xs font-semibold uppercase text-gray-500">Kode Transaksi</p>
                        <h3 class="mt-1 text-lg font-bold text-gray-800">
                            {{ $transaksiPembayaran->kode_transaksi }}
                        </h3>
                        <p class="mt-2 text-sm text-gray-600">{{ $namaPasien }}</p>
                        <p class="text-sm text-gray-600">
                            Dokter: {{ $transaksiPembayaran->pendaftaran->dokter?->name ?? '-' }}
                        </p>
                    </div>

                    @if($transaksiPembayaran->status === 'lunas')
                        <span class="rounded-full bg-blue-100 px-3 py-1 text-sm font-semibold text-blue-800">
                            LUNAS
                        </span>
                    @else
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-sm font-semibold text-amber-800">
                            BELUM BAYAR
                        </span>
                    @endif
                </div>

                <div class="mt-6 space-y-4">
                    <div class="flex justify-between gap-4 text-sm">
                        <span class="text-gray-600">Biaya konsultasi</span>
                        <span class="font-medium">
                            Rp{{ number_format((float) $transaksiPembayaran->biaya_konsultasi, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 text-sm">
                        <span class="text-gray-600">Biaya tindakan</span>
                        <span class="font-medium">
                            Rp{{ number_format((float) $transaksiPembayaran->biaya_tindakan, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 text-sm">
                        <span class="text-gray-600">Biaya obat</span>
                        <span class="font-medium">
                            Rp{{ number_format((float) $transaksiPembayaran->biaya_obat, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 border-t border-gray-200 pt-4">
                        <span class="font-bold text-gray-800">Total Tagihan</span>
                        <span class="text-xl font-black text-blue-700">
                            Rp{{ number_format((float) $transaksiPembayaran->total_tagihan, 0, ',', '.') }}
                        </span>
                    </div>

                    @if($transaksiPembayaran->status !== 'lunas')
                        <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                            Slip tagihan ini dapat diberikan kepada pasien untuk dibawa ke kasir. Obat belum dapat diserahkan sebelum status pembayaran berubah menjadi lunas.
                        </div>
                        <button type="button" onclick="window.print()" class="inline-flex rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 print:hidden">
                            Cetak Slip Tagihan
                        </button>
                    @endif

                    @if($transaksiPembayaran->status === 'lunas')
                        <div class="rounded-lg bg-blue-50 p-4 text-sm text-blue-800">
                            Pembayaran melalui
                            <strong>{{ strtoupper($transaksiPembayaran->metode_pembayaran) }}</strong>
                            pada
                            <strong>{{ $transaksiPembayaran->dibayar_at?->format('d/m/Y H:i') }}</strong>.
                        </div>

                        <a href="{{ route('kasir.transaksi.kuitansi', $transaksiPembayaran) }}"
                           class="inline-flex rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                            Lihat / Cetak Kuitansi
                        </a>
                    @else
                        <form method="POST"
                              action="{{ route('kasir.bayar', $transaksiPembayaran) }}"
                              class="border-t border-gray-100 pt-5">
                            @csrf

                            <label for="metode_pembayaran"
                                   class="mb-2 block text-sm font-semibold text-gray-700">
                                Metode Pembayaran
                            </label>

                            <select id="metode_pembayaran"
                                    name="metode_pembayaran"
                                    required
                                    class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Pilih metode pembayaran --</option>
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                            </select>

                            <button type="submit"
                                    onclick="return confirm('Catat transaksi ini sebagai LUNAS? Pastikan pembayaran sudah diterima.');"
                                    class="mt-4 rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                                Konfirmasi Pembayaran
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('kasir.index') }}"
                       class="ml-2 inline-flex rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Kembali ke Kasir
                    </a>
                </div>
            </div>
        </div>
    </div>
    <style>
        @media print {
            body * { visibility: hidden; }
            .mx-auto.max-w-3xl, .mx-auto.max-w-3xl * { visibility: visible; }
            .mx-auto.max-w-3xl { position: absolute; left: 0; top: 0; width: 100%; max-width: none; }
            .print\:hidden { display: none !important; }
        }
    </style>
</x-app-layout>
