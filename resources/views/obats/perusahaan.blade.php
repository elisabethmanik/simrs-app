<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Stok per Perusahaan</h2>
            <p class="text-sm text-gray-500 mt-1">Ringkasan stok berdasarkan perusahaan obat.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs uppercase font-semibold text-gray-500">Perusahaan</p>
                    <p class="text-2xl font-black text-gray-800 mt-2">{{ number_format($stats['perusahaan'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs uppercase font-semibold text-gray-500">Jenis Obat</p>
                    <p class="text-2xl font-black text-gray-800 mt-2">{{ number_format($stats['jenis_obat'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs uppercase font-semibold text-gray-500">Total Stok</p>
                    <p class="text-2xl font-black text-emerald-700 mt-2">{{ number_format($stats['total_stok'], 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs uppercase text-gray-500">Perusahaan</th>
                            <th class="px-5 py-3 text-right text-xs uppercase text-gray-500">Jenis Obat</th>
                            <th class="px-5 py-3 text-right text-xs uppercase text-gray-500">Total Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($ringkasan as $baris)
                            <tr>
                                <td class="px-5 py-3 font-medium text-gray-800">{{ $baris->perusahaan }}</td>
                                <td class="px-5 py-3 text-right text-gray-700">{{ number_format($baris->jenis_obat, 0, ',', '.') }}</td>
                                <td class="px-5 py-3 text-right font-semibold text-gray-800">{{ number_format($baris->total_stok, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-5 py-6 text-center text-gray-500">Belum ada data obat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
