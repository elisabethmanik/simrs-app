<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RegisteredUserController extends Controller
{
    /**
     * Registrasi pasien baru dilakukan langsung dari Pendaftaran Online.
     * Route /register tetap dipertahankan agar link lama tidak 404.
     */
    public function create(): RedirectResponse
    {
        return redirect()
            ->route('pendaftaran-online.index')
            ->with('info', 'Pasien baru membuat akun sekaligus saat Pendaftaran Online.');
    }

    public function store(Request $request): RedirectResponse
    {
        return redirect()
            ->route('pendaftaran-online.index')
            ->with('info', 'Silakan lakukan Pendaftaran Online untuk membuat akun pasien baru.');
    }
}
