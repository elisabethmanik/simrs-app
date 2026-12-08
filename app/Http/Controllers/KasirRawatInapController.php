<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\RawatInap;
use App\Models\TransaksiPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KasirRawatInapController extends Controller
{
    private function ensureCanAccess(): void
    {
        abort_unless(in_array(auth()->user()?->role, ['kasir', 'admin'], true), 403);
    }

    public function show(RawatInap $rawatInap)
    {
        $this->ensureCanAccess();

        if ($rawatInap->status !== 'pulang' || $rawatInap->status_bayar === 'lunas') {
            return redirect()->route('kasir.index')
                ->with('error', 'Tagihan rawat inap ini belum siap dibayar atau sudah lunas.');
        }

        $rawatInap->load(['pasien', 'tempatTidur.kamar']);

        // Tagihan rawat jalan pasien yang sama yang belum lunas, ikut dibayar di sini.
        $transaksiRawatJalan = TransaksiPembayaran::with('pendaftaran')
            ->where('pasien_id', $rawatInap->pasien_id)
            ->where('status', 'belum_bayar')
            ->orderBy('created_at')
            ->get();

        // Pendaftaran rawat jalan yang sudah selesai tapi tagihannya belum dibuat kasir.
        $belumDitagihkan = Pendaftaran::where('pasien_id', $rawatInap->pasien_id)
            ->where('status', 'selesai')
            ->whereDoesntHave('transaksiPembayaran')
            ->count();

        return view('kasir.ranap.show', compact('rawatInap', 'transaksiRawatJalan', 'belumDitagihkan'));
    }

    public function bayar(Request $request, RawatInap $rawatInap)
    {
        $this->ensureCanAccess();

        $data = $request->validate([
            'metode_pembayaran' => 'required|in:tunai,transfer,qris',
            'transaksi_ids' => 'nullable|array',
            'transaksi_ids.*' => 'integer',
        ]);

        $transaksiIds = $data['transaksi_ids'] ?? [];
        $totalDibayar = 0;

        try {
            DB::transaction(function () use ($rawatInap, $data, $transaksiIds, &$totalDibayar) {
                $inap = RawatInap::whereKey($rawatInap->id)->lockForUpdate()->firstOrFail();

                if ($inap->status !== 'pulang' || $inap->status_bayar === 'lunas') {
                    throw ValidationException::withMessages([
                        'metode_pembayaran' => 'Tagihan rawat inap ini sudah lunas atau belum siap dibayar.',
                    ]);
                }

                $inap->update([
                    'status_bayar' => 'lunas',
                    'metode_pembayaran' => $data['metode_pembayaran'],
                    'dibayar_at' => now(),
                    'dibayar_oleh' => auth()->id(),
                ]);

                $totalDibayar += (float) $inap->biaya_kamar;

                if (!empty($transaksiIds)) {
                    $transaksis = TransaksiPembayaran::whereIn('id', $transaksiIds)
                        ->where('pasien_id', $inap->pasien_id)
                        ->where('status', 'belum_bayar')
                        ->lockForUpdate()
                        ->get();

                    foreach ($transaksis as $transaksi) {
                        $transaksi->update([
                            'metode_pembayaran' => $data['metode_pembayaran'],
                            'status' => 'lunas',
                            'dibayar_at' => now(),
                            'diproses_oleh' => auth()->id(),
                        ]);

                        $totalDibayar += (float) $transaksi->total_tagihan;
                    }
                }
            });
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        return redirect()->route('kasir.index')
            ->with('success', 'Pembayaran berhasil dicatat. Total: Rp ' . number_format($totalDibayar, 0, ',', '.'));
    }
}
