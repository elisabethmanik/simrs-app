
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Kuitansi Pembayaran</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div id="kuitansi" class="rounded-xl border border-gray-200 bg-white p-8 shadow-sm">

                @php
                    $namaPasien =
                        data_get($transaksiPembayaran, 'pendaftaran.pasien.nama_pasien')
                        ?? data_get($transaksiPembayaran, 'pendaftaran.pasien.nama')
                        ?? data_get($transaksiPembayaran, 'pendaftaran.pasien.name')
                        ?? 'Pasien';
                @endphp

                <div class="border-b-2 border-gray-800 pb-5 text-center">
                    <h1 class="text-2xl font-black text-gray-900">RS Cipta Medika Duby</h1>
                    <p class="mt-1 text-sm text-gray-500">Kuitansi Pembayaran Pasien</p>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <p class="text-gray-500">Kode Transaksi</p>
                        <p class="mt-1 font-bold">{{ $transaksiPembayaran->kode_transaksi }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tanggal Pembayaran</p>
                        <p class="mt-1 font-bold">
                            {{ $transaksiPembayaran->dibayar_at?->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Nama Pasien</p>
                        <p class="mt-1 font-bold">{{ $namaPasien }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Dokter</p>
                        <p class="mt-1 font-bold">
                            {{ $transaksiPembayaran->pendaftaran->dokter?->name ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="mt-7 overflow-x-auto">
                    <table class="w-full text-sm">
                        <tbody>
                            <tr class="border-b border-gray-100">
                                <td class="py-3">Biaya konsultasi</td>
                                <td class="py-3 text-right">
                                    Rp{{ number_format((float) $transaksiPembayaran->biaya_konsultasi, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr class="border-b border-gray-100">
                                <td class="py-3">Biaya tindakan</td>
                                <td class="py-3 text-right">
                                    Rp{{ number_format((float) $transaksiPembayaran->biaya_tindakan, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr class="border-b border-gray-100">
                                <td class="py-3">Biaya obat</td>
                                <td class="py-3 text-right">
                                    Rp{{ number_format((float) $transaksiPembayaran->biaya_obat, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="py-5 text-base font-black">TOTAL DIBAYAR</td>
                                <td class="py-5 text-right text-lg font-black">
                                    Rp{{ number_format((float) $transaksiPembayaran->total_tagihan, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 rounded-lg bg-blue-50 p-4 text-sm text-blue-800">
                    Status: <strong>LUNAS</strong><br>
                    Metode: <strong>{{ strtoupper($transaksiPembayaran->metode_pembayaran) }}</strong>
                </div>

                @if($transaksiPembayaran->catatan)
                    <div class="mt-4 text-sm">
                        <p class="font-semibold">Catatan</p>
                        <p class="mt-1 text-gray-600">{{ $transaksiPembayaran->catatan }}</p>
                    </div>
                @endif

                <div class="mt-10 border-t border-gray-200 pt-5 text-center text-xs text-gray-500">
                    Terima kasih telah menggunakan layanan RS Cipta Medika Duby.
                    <br>Harap simpan kuitansi ini sebagai bukti pembayaran.
                </div>
            </div>

            <div class="mt-5 flex flex-wrap gap-3 print:hidden">
                <button type="button"
                        onclick="window.print()"
                        class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                    Cetak Kuitansi
                </button>

                <a href="{{ route('kasir.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Kembali ke Kasir
                </a>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #kuitansi, #kuitansi * {
                visibility: visible;
            }

            #kuitansi {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                border: none;
                box-shadow: none;
            }
        }
    </style>
</x-app-layout>
