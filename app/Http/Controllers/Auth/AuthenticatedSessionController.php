<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    private const ROLE_STAFF = ['admin', 'dokter', 'apoteker', 'farmasi', 'kasir', 'kepala_rs'];

    public function create(): View
    {
        return view('auth.login', ['jenis' => 'staff']);
    }

    public function createPasien(): View
    {
        return view('auth.login', ['jenis' => 'pasien']);
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        return $this->prosesLogin($request, 'staff');
    }

    public function storePasien(LoginRequest $request): RedirectResponse
    {
        return $this->prosesLogin($request, 'pasien');
    }

    private function prosesLogin(LoginRequest $request, string $jenis): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();
        $akunPasien = $user->role === 'pasien';

        // Akun pasien hanya boleh lewat halaman login pasien, dan sebaliknya.
        if (($jenis === 'pasien') !== $akunPasien) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $pesan = $jenis === 'pasien'
                ? 'Akun ini adalah akun staf. Silakan masuk melalui halaman login staf.'
                : 'Akun ini adalah akun pasien. Silakan masuk melalui halaman login pasien.';

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $pesan]);
        }

        $request->session()->regenerate();

        return match ($user->role) {
            'dokter' => redirect()->intended(route('dokter.dashboard')),
            'apoteker', 'farmasi' => redirect()->intended(route('apotek.index')),
            'pasien' => redirect()->intended(route('pasien.dashboard')),
            'kepala_rs' => redirect()->intended(route('kepala-rs.dashboard')),
            'kasir' => redirect()->intended(route('kasir.index')),
            default => redirect()->intended(route('dashboard')),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        // Ambil role dulu, sebelum sesi dihapus, supaya tahu harus kembali ke login yang mana.
        $role = Auth::user()?->role;

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if (in_array($role, self::ROLE_STAFF, true)) {
            return redirect()->route('login.staff');
        }

        return redirect()->route('login');
    }
}
