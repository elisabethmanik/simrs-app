<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftarkan Rawat Inap</h2>
            <p class="text-sm text-gray-500 mt-1">Pilih tempat tidur yang tersedia untuk pasien ini.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-5">
            @if(session('error'))<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>@endif

            <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-xs uppercase font-semibold text-gray-500">Pasien</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $rawatInap->pasien->nama ?? '-' }}</p>
                    <p class="text-xs text-gray-500">{{ $rawatInap->pasien->no_rm ?? '' }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase font-semibold text-gray-500">Dokter Pengirim</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $rawatInap->dokter->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase font-semibold text-gray-500">Kelas Diminta</p>
                    <p class="font-semibold text-gray-800 mt-1">Kelas {{ $rawatInap->kelas_diminta }}</p>
                </div>
                <div class="md:col-span-3">
                    <p class="text-xs uppercase font-semibold text-gray-500">Diagnosa Awal</p>
                    <p class="text-sm text-gray-700 mt-1">{{ $rawatInap->diagnosa_awal }}</p>
                    @if($rawatInap->catatan_instruksi)
                        <p class="text-xs uppercase font-semibold text-gray-500 mt-3">Instruksi Tambahan</p>
                        <p class="text-sm text-gray-700 mt-1">{{ $rawatInap->catatan_instruksi }}</p>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('rawat-inap.simpan-pendaftaran', $rawatInap) }}" class="space-y-4">
                @csrf

                @error('tempat_tidur_id')<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ $message }}</div>@enderror

                @forelse($kamars as $kamar)
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 {{ $kamar->kelas === $rawatInap->kelas_diminta ? 'ring-2 ring-emerald-400' : '' }}">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 mb-3">
                            <div>
                                <h3 class="font-semibold text-gray-800">{{ $kamar->nama }} <span class="text-xs text-gray-500">({{ $kamar->kode }})</span></h3>
                                <p class="text-xs text-gray-500">Kelas {{ $kamar->kelas }} · Rp {{ number_format($kamar->tarif_per_hari, 0, ',', '.') }} / hari</p>
                                @if($kamar->fasilitas)<p class="text-xs text-gray-500 mt-1">Fasilitas: {{ $kamar->fasilitas }}</p>@endif
                            </div>
                            @if($kamar->kelas === $rawatInap->kelas_diminta)
                                <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2 py-1 rounded">Sesuai kelas diminta</span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            @foreach($kamar->tempatTidurs as $bed)
                                @php $tersedia = $bed->status === 'tersedia'; @endphp
                                <label class="flex items-center gap-2 border rounded-lg px-3 py-2 text-sm {{ $tersedia ? 'border-gray-200 cursor-pointer hover:bg-emerald-50' : 'border-gray-100 bg-gray-50 text-gray-400 cursor-not-allowed' }}">
                                    <input type="radio" name="tempat_tidur_id" value="{{ $bed->id }}" class="text-emerald-600" @disabled(! $tersedia) @checked(old('tempat_tidur_id') == $bed->id)>
                                    <span class="font-medium">{{ $bed->nomor }}</span>
                                    <span class="ml-auto text-xs capitalize">{{ $bed->status }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 text-sm text-gray-500">
                        Belum ada kamar. Tambahkan kamar terlebih dahulu di menu Kamar & Tempat Tidur.
                    </div>
                @endforelse

                <div class="flex gap-3">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold">Konfirmasi Pendaftaran Rawat Inap</button>
                    <a href="{{ route('rawat-inap.index') }}" class="bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg text-sm font-semibold">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
