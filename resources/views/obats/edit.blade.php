<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Obat: {{ $obat->nama_obat }}</h2></x-slot>
    <div class="py-8"><div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        @if($errors->any())<div class="mb-4 bg-red-50 border border-red-300 text-red-700 p-4 rounded-lg"><ul class="list-disc ps-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form method="POST" action="{{ route('obats.update', $obat) }}">@csrf @method('PUT')
                @include('obats._form')
                <div class="mt-6 flex justify-end gap-2"><a href="{{ route('obats.show', $obat) }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg">Batal</a><button class="bg-emerald-600 text-white px-5 py-2 rounded-lg font-semibold">Simpan Perubahan</button></div>
            </form>
        </div>
    </div></div>
</x-app-layout>
