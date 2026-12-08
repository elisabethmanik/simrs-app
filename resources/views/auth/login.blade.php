@php
    $pasien = ($jenis ?? 'staff') === 'pasien';
@endphp
<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-extrabold tracking-tight text-gray-800">{{ $pasien ? 'Login Pasien' : 'Login' }}</h1>
        <p class="mt-2 text-sm text-gray-500">
            @if($pasien)
                Masuk untuk melihat jadwal, pendaftaran, dan riwayat kunjungan Anda.
            @else
                Masuk dengan akun yang diberikan oleh administrator.
            @endif
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ $pasien ? route('login') : route('login.staff') }}" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" class="mt-2 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-center justify-between gap-3">
                <x-input-label for="password" value="Password" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold" href="{{ route('password.request') }}">Lupa password?</a>
                @endif
            </div>
            <x-text-input id="password" class="mt-2 block w-full" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-3 pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2 text-xs text-gray-500">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-emerald-700 shadow-sm focus:ring-emerald-600" name="remember">
                <span>Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800">
            Masuk ke Sistem
        </button>
    </form>

    @if($pasien)
        <div class="mt-6 rounded-xl border border-emerald-100 bg-emerald-50/70 p-4 text-center">
            <p class="text-xs font-semibold text-emerald-900">Belum memiliki akun pasien?</p>
            <p class="mt-1 text-[11px] text-emerald-800/75">Akun pasien dibuat saat pendaftaran online.</p>
            <a href="{{ route('pendaftaran-online.index') }}" class="mt-3 inline-flex items-center justify-center rounded-lg border border-emerald-200 bg-white px-4 py-2 text-xs font-bold text-emerald-800 transition hover:bg-emerald-100">Daftar Online</a>
        </div>
    @endif
</x-guest-layout>
