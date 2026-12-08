<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800">Dashboard Kepala RS</h2>
            <p class="text-sm text-gray-500 mt-1">Monitoring kinerja dan operasional rumah sakit.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Filter periode laporan --}}
            <form method="GET" action="{{ route('kepala-rs.dashboard') }}" class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <div class="flex flex-col lg:flex-row lg:items-end gap-4">
                    <div class="flex-1">
                        <label for="periode" class="block text-sm font-semibold text-gray-700 mb-2">Periode Laporan</label>
                        <select id="periode" name="periode"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="hari_ini" @selected($periode === 'hari_ini')>Hari Ini</option>
                            <option value="mingguan" @selected($periode === 'mingguan')>Minggu Ini</option>
                            <option value="bulanan" @selected($periode === 'bulanan')>Bulan Ini</option>
                            <option value="tahunan" @selected($periode === 'tahunan')>Tahun Ini</option>
                            <option value="custom" @selected($periode === 'custom')>Rentang Tanggal</option>
                        </select>
                    </div>

                    <div id="rentangTanggal" class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-3 {{ $periode === 'custom' ? '' : 'hidden' }}">
                        <div>
                            <label for="tanggal_mulai" class="block text-sm font-semibold text-gray-700 mb-2">Dari Tanggal</label>
                            <input id="tanggal_mulai" type="date" name="tanggal_mulai"
                                value="{{ $periode === 'custom' ? $start->format('Y-m-d') : '' }}"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="tanggal_akhir" class="block text-sm font-semibold text-gray-700 mb-2">Sampai Tanggal</label>
                            <input id="tanggal_akhir" type="date" name="tanggal_akhir"
                                value="{{ $periode === 'custom' ? $end->format('Y-m-d') : '' }}"
                                min="{{ $periode === 'custom' ? $start->format('Y-m-d') : '' }}"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                    <button type="submit" class="inline-flex justify-center items-center px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                        Terapkan Filter
                    </button>
                </div>

                @if ($errors->any())
                    <div class="mt-3 text-sm text-red-600">{{ $errors->first() }}</div>
                @endif

                <p class="mt-3 text-xs text-gray-500">
                    Menampilkan laporan: <span class="font-semibold text-gray-700">{{ $labelPeriode }}</span>
                </p>
            </form>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs uppercase font-semibold text-gray-500">Pendapatan Rumah Sakit</p>
                    <p class="text-2xl font-black text-emerald-700 mt-2">Rp{{ number_format($pendapatanPeriode, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $labelPeriode }}</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs uppercase font-semibold text-gray-500">Kunjungan Pasien</p>
                    <p class="text-2xl font-black text-blue-700 mt-2">{{ number_format($kunjunganPeriode, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $labelPeriode }}</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs uppercase font-semibold text-gray-500">Pelayanan Selesai</p>
                    <p class="text-2xl font-black text-blue-700 mt-2">{{ number_format($pelayananSelesaiPeriode, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $labelPeriode }}</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs uppercase font-semibold text-gray-500">Total Pasien Terdaftar</p>
                    <p class="text-2xl font-black text-gray-800 mt-2">{{ number_format($totalPasien, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1">Sepanjang waktu</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs uppercase font-semibold text-gray-500">Pendapatan Rawat Jalan</p>
                    <p class="text-xl font-black text-gray-800 mt-2">Rp{{ number_format($pendapatanRawatJalan, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1">Konsultasi dan tindakan</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs uppercase font-semibold text-gray-500">Pendapatan Obat</p>
                    <p class="text-xl font-black text-amber-700 mt-2">Rp{{ number_format($pendapatanObat, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1">Obat dari resep rawat jalan yang sudah lunas</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs uppercase font-semibold text-gray-500">Pendapatan Rawat Inap</p>
                    <p class="text-xl font-black text-blue-700 mt-2">Rp{{ number_format($pendapatanRawatInap, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1">Biaya kamar yang sudah lunas</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h3 class="font-bold text-gray-800">Pendapatan Rumah Sakit</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $labelPeriode }} · rawat jalan, obat, dan rawat inap yang sudah lunas</p>
                    <div class="mt-5 space-y-3">
                        @foreach($grafikPendapatan as $item)
                            <div class="grid grid-cols-[58px_1fr_110px] items-center gap-3 text-xs">
                                <span class="text-gray-500">{{ $item['label'] }}</span>
                                <div class="h-3 rounded-full bg-gray-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-emerald-500" style="width: {{ $item['nilai'] > 0 ? max(2, ($item['nilai'] / $maxPendapatan) * 100) : 0 }}%"></div>
                                </div>
                                <span class="text-right font-semibold text-gray-700">Rp{{ number_format($item['nilai'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h3 class="font-bold text-gray-800">Kunjungan Pasien</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $labelPeriode }}</p>
                    <div class="mt-5 space-y-3">
                        @foreach($grafikKunjungan as $item)
                            <div class="grid grid-cols-[58px_1fr_65px] items-center gap-3 text-xs">
                                <span class="text-gray-500">{{ $item['label'] }}</span>
                                <div class="h-3 rounded-full bg-gray-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-blue-500" style="width: {{ $item['nilai'] > 0 ? max(2, ($item['nilai'] / $maxKunjungan) * 100) : 0 }}%"></div>
                                </div>
                                <span class="text-right font-semibold text-gray-700">{{ $item['nilai'] }} pasien</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-gray-100">
                        <h3 class="font-bold text-gray-800">Kunjungan per Poli</h3>
                        <p class="text-xs text-gray-500 mt-1">{{ $labelPeriode }}</p>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($kunjunganPerPoli as $row)
                            <div class="px-5 py-3 flex justify-between text-sm">
                                <span class="text-gray-700">{{ $row->poli }}</span>
                                <strong>{{ $row->total }} kunjungan</strong>
                            </div>
                        @empty
                            <div class="p-5 text-sm text-gray-500">Belum ada data pada periode ini.</div>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-gray-100">
                        <h3 class="font-bold text-gray-800">Dokter dengan Pasien Terbanyak</h3>
                        <p class="text-xs text-gray-500 mt-1">{{ $labelPeriode }}</p>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($dokterTeratas as $row)
                            <div class="px-5 py-3 flex justify-between gap-3 text-sm">
                                <span><strong class="text-gray-800">{{ $row->name }}</strong><br><span class="text-xs text-gray-500">{{ $row->poli }}</span></span>
                                <strong>{{ $row->total }} pasien</strong>
                            </div>
                        @empty
                            <div class="p-5 text-sm text-gray-500">Belum ada data pada periode ini.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-gray-800">Pendapatan per Poli</h3>
                        <p class="text-xs text-gray-500 mt-1">{{ $labelPeriodePoli }} · rawat jalan dan rawat inap yang sudah lunas</p>
                    </div>
                    <form method="GET" class="flex flex-col sm:flex-row flex-wrap items-end gap-2">
                        @foreach(request()->except(['periode_poli', 'tanggal_mulai_poli', 'tanggal_akhir_poli', 'poli']) as $kunci => $nilai)
                            @if(!is_array($nilai))<input type="hidden" name="{{ $kunci }}" value="{{ $nilai }}">@endif
                        @endforeach
                        <div>
                            <label for="periode_poli" class="block text-xs font-semibold text-gray-600 mb-1">Periode</label>
                            <select id="periode_poli" name="periode_poli" class="rounded-lg border-gray-300 text-sm">
                                <option value="hari_ini" @selected($periodePoli === 'hari_ini')>Hari Ini</option>
                                <option value="mingguan" @selected($periodePoli === 'mingguan')>Minggu Ini</option>
                                <option value="bulanan" @selected($periodePoli === 'bulanan')>Bulan Ini</option>
                                <option value="tahunan" @selected($periodePoli === 'tahunan')>Tahun Ini</option>
                                <option value="custom" @selected($periodePoli === 'custom')>Rentang Tanggal</option>
                            </select>
                        </div>
                        <div>
                            <label for="poli_pilih" class="block text-xs font-semibold text-gray-600 mb-1">Poli</label>
                            <select id="poli_pilih" name="poli" class="rounded-lg border-gray-300 text-sm min-w-[12rem]">
                                <option value="">Semua Poli (perbandingan)</option>
                                @foreach($polis as $namaPoliOpsi)
                                    <option value="{{ $namaPoliOpsi }}" @selected($poliDipilih === $namaPoliOpsi)>{{ $namaPoliOpsi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div id="rentangPoli" class="{{ $periodePoli === 'custom' ? 'flex' : 'hidden' }} gap-2">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1">Dari</label>
                                <input type="date" name="tanggal_mulai_poli" value="{{ $periodePoli === 'custom' ? $tanggalMulaiPoli : '' }}" class="rounded-lg border-gray-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1">Sampai</label>
                                <input type="date" name="tanggal_akhir_poli" value="{{ $periodePoli === 'custom' ? $tanggalAkhirPoli : '' }}" class="rounded-lg border-gray-300 text-sm">
                            </div>
                        </div>
                        <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Tampilkan</button>
                    </form>
                    <script>
                        (function () {
                            var pilihan = document.getElementById('periode_poli');
                            var rentang = document.getElementById('rentangPoli');
                            pilihan.addEventListener('change', function () {
                                var custom = pilihan.value === 'custom';
                                rentang.classList.toggle('hidden', !custom);
                                rentang.classList.toggle('flex', custom);
                            });
                        })();
                    </script>
                </div>
                @if($poliDipilih !== '' && $rincianPoliTampil->isNotEmpty())
                    @php $ringkas = $rincianPoliTampil->first(); @endphp
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 p-6 border-b border-gray-100 bg-emerald-50/40">
                        <div>
                            <p class="text-xs uppercase font-semibold text-gray-500">Poli</p>
                            <p class="font-bold text-gray-800 mt-1">{{ $ringkas['poli'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase font-semibold text-gray-500">Jumlah Transaksi</p>
                            <p class="font-bold text-gray-800 mt-1">{{ number_format($ringkas['jumlah_transaksi'], 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase font-semibold text-gray-500">Total Pendapatan</p>
                            <p class="font-bold text-emerald-700 mt-1">Rp{{ number_format($ringkas['total'], 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase font-semibold text-gray-500">Kontribusi</p>
                            <p class="font-bold text-gray-800 mt-1">{{ number_format($ringkas['persen'], 1, ',', '.') }}% dari semua poli</p>
                        </div>
                    </div>
                @endif
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs uppercase text-gray-500">Poli</th>
                                <th class="px-5 py-3 text-right text-xs uppercase text-gray-500">Transaksi</th>
                                <th class="px-5 py-3 text-right text-xs uppercase text-gray-500">Rawat Jalan</th>
                                <th class="px-5 py-3 text-right text-xs uppercase text-gray-500">Rawat Inap</th>
                                <th class="px-5 py-3 text-right text-xs uppercase text-gray-500">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($rincianPoliTampil as $baris)
                                <tr>
                                    <td class="px-5 py-3 font-medium text-gray-800">{{ $baris['poli'] }}</td>
                                    <td class="px-5 py-3 text-right text-gray-700">{{ number_format($baris['jumlah_transaksi'], 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-right text-gray-700">Rp{{ number_format($baris['rawat_jalan'], 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-right text-gray-700">Rp{{ number_format($baris['rawat_inap'], 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-right font-bold text-emerald-700">Rp{{ number_format($baris['total'], 0, ',', '.') }} <span class="block text-xs font-normal text-gray-500">{{ number_format($baris['persen'], 1, ',', '.') }}% dari total</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-6 text-center text-gray-500">Belum ada data poli.</td></tr>
                            @endforelse
                        </tbody>
                        @if($rincianPoliTampil->isNotEmpty())
                            <tfoot class="bg-gray-50 font-bold">
                                <tr>
                                    <td class="px-5 py-3 text-gray-800">Total</td>
                                    <td class="px-5 py-3 text-right">{{ number_format($rincianPoliTampil->sum('jumlah_transaksi'), 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-right">Rp{{ number_format($rincianPoliTampil->sum('rawat_jalan'), 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-right">Rp{{ number_format($rincianPoliTampil->sum('rawat_inap'), 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-right text-emerald-700">Rp{{ number_format($rincianPoliTampil->sum('total'), 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800">Perusahaan Obat Terbanyak</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $labelPeriode }} · jumlah unit obat yang diserahkan per perusahaan</p>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($perusahaanTerbanyak as $urutan => $row)
                        <div class="px-5 py-3 flex items-center justify-between gap-3 text-sm">
                            <div class="flex items-center gap-3">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-50 text-xs font-bold text-emerald-700">{{ $urutan + 1 }}</span>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $row->perusahaan }}</p>
                                    <p class="text-xs text-gray-500">{{ $row->jenis_obat }} jenis obat</p>
                                </div>
                            </div>
                            <strong class="text-gray-800">{{ number_format($row->total, 0, ',', '.') }} unit</strong>
                        </div>
                    @empty
                        <div class="p-5 text-sm text-gray-500">Belum ada obat dengan nama perusahaan yang diserahkan pada periode ini.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const periode = document.getElementById('periode');
            const rentangTanggal = document.getElementById('rentangTanggal');
            const tanggalMulai = document.getElementById('tanggal_mulai');
            const tanggalAkhir = document.getElementById('tanggal_akhir');

            function aturRentangTanggal() {
                const custom = periode.value === 'custom';
                rentangTanggal.classList.toggle('hidden', !custom);
                tanggalMulai.required = custom;
                tanggalAkhir.required = custom;
            }

            periode.addEventListener('change', aturRentangTanggal);
            tanggalMulai.addEventListener('change', function () {
                tanggalAkhir.min = tanggalMulai.value;
            });

            aturRentangTanggal();
        });
    </script>
</x-app-layout>
