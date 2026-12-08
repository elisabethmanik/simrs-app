<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kamar & Tempat Tidur</h2>
                <p class="text-sm text-gray-500 mt-1">Lihat ketersediaan kamar. Tempat tidur yang sudah dibersihkan bisa dibuka kembali di sini.</p>
            </div>
            <a href="{{ route('kamars.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Tambah Kamar</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-5">
            @if(session('success'))<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>@endif

            @forelse($kamars as $kamar)
                @php
                    $total = $kamar->tempatTidurs->count();
                    $tersedia = $kamar->tempatTidurs->where('status', 'tersedia')->count();
                    $terisi = $kamar->tempatTidurs->where('status', 'terisi')->count();
                    $dibersihkan = $kamar->tempatTidurs->where('status', 'dibersihkan')->count();
                @endphp
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h3 class="font-semibold text-gray-800">{{ $kamar->nama }} <span class="text-xs text-gray-500">({{ $kamar->kode }})</span></h3>
                            <p class="text-xs text-gray-500">Kelas {{ $kamar->kelas }} · Rp {{ number_format($kamar->tarif_per_hari, 0, ',', '.') }} / hari</p>
                        </div>
                        <div class="flex gap-2 text-xs font-semibold">
                            <span class="bg-emerald-50 text-emerald-700 px-2 py-1 rounded">Tersedia: {{ $tersedia }}</span>
                            <span class="bg-red-50 text-red-700 px-2 py-1 rounded">Terisi: {{ $terisi }}</span>
                            <span class="bg-amber-50 text-amber-700 px-2 py-1 rounded">Dibersihkan: {{ $dibersihkan }}</span>
                            <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded">Total: {{ $total }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3 mt-4">
                        @foreach($kamar->tempatTidurs as $bed)
                            <div class="border rounded-lg p-3 text-sm {{ $bed->status === 'tersedia' ? 'border-emerald-200 bg-emerald-50' : ($bed->status === 'terisi' ? 'border-red-200 bg-red-50' : 'border-amber-200 bg-amber-50') }}">
                                <p class="font-semibold text-gray-800">{{ $bed->nomor }}</p>
                                <p class="text-xs capitalize text-gray-600">{{ $bed->status }}</p>
                                @if($bed->status === 'dibersihkan')
                                    <form method="POST" action="{{ route('tempat-tidurs.tersedia', $bed) }}" class="mt-2">
                                        @csrf
                                        <button class="text-xs font-semibold text-emerald-700 hover:underline">Tandai tersedia</button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 text-sm text-gray-500">Belum ada kamar. Tambahkan kamar pertama.</div>
            @endforelse
        </div>
    </div>
</x-app-layout>
