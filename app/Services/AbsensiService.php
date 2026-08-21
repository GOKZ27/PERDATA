<?php

namespace App\Services;

use App\Models\Absensi;

class AbsensiService
{
    /**
     * Satu karyawan hanya punya satu catatan per tanggal:
     * absen lagi di hari yang sama memperbarui catatan lama.
     *
     * Dipakai bersama oleh form web dan bot WhatsApp.
     */
    public function recordHarian(int $karyawanId, string $status, ?string $tanggal = null, ?string $jam = null): Absensi
    {
        $tanggal ??= now()->toDateString();

        if ($jam === null && in_array($status, Absensi::STATUS_BERJAM, true)) {
            $jam = now()->format('H:i');
        }

        $absensi = Absensi::where('karyawan_id', $karyawanId)
            ->whereDate('tanggal', $tanggal)
            ->first();

        if ($absensi === null) {
            return Absensi::create([
                'karyawan_id' => $karyawanId,
                'tanggal' => $tanggal,
                'jam' => $jam,
                'status' => $status,
            ]);
        }

        $absensi->update(['jam' => $jam, 'status' => $status]);

        return $absensi;
    }
}
