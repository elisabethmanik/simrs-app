<?php

namespace App\Support;

use App\Models\Pendaftaran;
use App\Models\User;
use Carbon\Carbon;

class JadwalDokterService
{
    public const BATAS_TUTUP = '20:00';

    public static function hariIndonesia(Carbon $date): string
    {
        return match ($date->dayOfWeekIso) {
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        };
    }

    public static function jadwalPada(User $dokter, Carbon $tanggal): ?array
    {
        $hari = self::hariIndonesia($tanggal);

        $jadwal = $dokter->relationLoaded('jadwalDokters')
            ? $dokter->jadwalDokters->first(fn ($item) => $item->hari === $hari && $item->aktif)
            : $dokter->jadwalDokters()->where('hari', $hari)->where('aktif', true)->first();

        if ($jadwal) {
            return [
                'hari' => $hari,
                'jam_mulai' => substr((string) $jadwal->jam_mulai, 0, 5),
                'jam_selesai' => substr((string) $jadwal->jam_selesai, 0, 5),
            ];
        }

        // Fallback untuk data lama sebelum tabel jadwal dokter dibuat.
        $hariLama = self::parseHariPraktik($dokter->hari_praktik);
        if (!in_array($hari, $hariLama, true)) {
            return null;
        }

        return [
            'hari' => $hari,
            'jam_mulai' => $dokter->jam_mulai ? substr((string) $dokter->jam_mulai, 0, 5) : '08:00',
            'jam_selesai' => min(
                $dokter->jam_selesai ? substr((string) $dokter->jam_selesai, 0, 5) : '16:00',
                self::BATAS_TUTUP
            ),
        ];
    }

    public static function ringkasan(User $dokter): array
    {
        $jadwals = $dokter->relationLoaded('jadwalDokters')
            ? $dokter->jadwalDokters->where('aktif', true)
            : $dokter->jadwalDokters()->where('aktif', true)->get();

        if ($jadwals->isNotEmpty()) {
            $order = array_flip(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']);

            return $jadwals
                ->sortBy(fn ($item) => $order[$item->hari] ?? 99)
                ->map(fn ($item) => [
                    'hari' => $item->hari,
                    'jam_mulai' => substr((string) $item->jam_mulai, 0, 5),
                    'jam_selesai' => substr((string) $item->jam_selesai, 0, 5),
                ])
                ->values()
                ->all();
        }

        return collect(self::parseHariPraktik($dokter->hari_praktik))
            ->map(fn ($hari) => [
                'hari' => $hari,
                'jam_mulai' => $dokter->jam_mulai ? substr((string) $dokter->jam_mulai, 0, 5) : '08:00',
                'jam_selesai' => min(
                    $dokter->jam_selesai ? substr((string) $dokter->jam_selesai, 0, 5) : '16:00',
                    self::BATAS_TUTUP
                ),
            ])
            ->all();
    }

    public static function buildSlots(User $dokter, Carbon $tanggal, array $jadwal): array
    {
        $cursor = Carbon::createFromFormat(
            'Y-m-d H:i',
            $tanggal->format('Y-m-d') . ' ' . $jadwal['jam_mulai'],
            'Asia/Jakarta'
        );
        $end = Carbon::createFromFormat(
            'Y-m-d H:i',
            $tanggal->format('Y-m-d') . ' ' . $jadwal['jam_selesai'],
            'Asia/Jakarta'
        );
        $maxEnd = Carbon::createFromFormat(
            'Y-m-d H:i',
            $tanggal->format('Y-m-d') . ' ' . self::BATAS_TUTUP,
            'Asia/Jakarta'
        );

        if ($end->gt($maxEnd)) {
            $end = $maxEnd;
        }

        $now = Carbon::now('Asia/Jakarta');
        $taken = Pendaftaran::where('dokter_id', $dokter->id)
            ->whereDate('tanggal_daftar', $tanggal->toDateString())
            ->where('status', '!=', 'batal')
            ->whereNotNull('jam_daftar')
            ->pluck('jam_daftar')
            ->map(fn ($jam) => substr((string) $jam, 0, 5))
            ->all();

        $slots = [];
        while ($cursor->lt($end)) {
            $slot = $cursor->format('H:i');
            if ((!$tanggal->isToday() || $cursor->gt($now)) && !in_array($slot, $taken, true)) {
                $slots[] = $slot;
            }
            $cursor->addMinutes(30);
        }

        return $slots;
    }

    private static function parseHariPraktik(?string $value): array
    {
        $value = trim((string) $value);

        return $value === ''
            ? ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat']
            : array_values(array_filter(array_map('trim', explode(',', $value))));
    }
}
