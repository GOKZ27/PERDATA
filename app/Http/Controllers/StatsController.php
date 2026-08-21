<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\Operasional;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class StatsController extends Controller
{
    public function index(): JsonResponse
    {
        $hariIni = now()->toDateString();
        $totalAktif = Karyawan::where('status', 'Aktif')->count();

        $absensiHariIni = Absensi::whereDate('tanggal', $hariIni)
            ->get(['status']);

        $hitung = fn (string $status) => $absensiHariIni->where('status', $status)->count();

        $hadir = $hitung('Hadir');
        $lapangan = $hitung('Tugas Lapangan');
        $izin = $hitung('Izin') + $hitung('Sakit');

        $penugasanHariIni = Operasional::whereDate('tanggal', $hariIni);

        $bulanIni = Operasional::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->get(['jenis'])
            ->countBy('jenis');

        $targetBulanan = (int) config('perdata.target_pasang_baru_bulanan', 50);
        $pasangBaruBulanIni = $bulanIni->get('Pasang Baru', 0);

        return response()->json([
            'hariIni' => [
                'totalAktif' => $totalAktif,
                'hadir' => $hadir,
                'tugasLapangan' => $lapangan,
                'izinSakit' => $izin,
                'belumAbsen' => max(0, $totalAktif - $hadir - $lapangan - $izin),
                'penugasan' => (clone $penugasanHariIni)->count(),
                'penugasanSelesai' => (clone $penugasanHariIni)->where('status', 'Selesai')->count(),
            ],
            'bulanIni' => [
                'pasangBaru' => $pasangBaruBulanIni,
                'troubleshooting' => $bulanIni->get('Troubleshooting', 0),
                'maintenance' => $bulanIni->get('Maintenance', 0),
            ],
            'target' => [
                'bulanan' => $targetBulanan,
                'tercapai' => $pasangBaruBulanIni,
                'persen' => min(100, (int) floor($pasangBaruBulanIni / max(1, $targetBulanan) * 100)),
            ],
            'kehadiranPct' => $this->kehadiranPct($totalAktif, $hadir, $lapangan, $izin),
            'trenMingguan' => $this->trenMingguan(),
        ]);
    }

    private function kehadiranPct(int $totalAktif, int $hadir, int $lapangan, int $izin): array
    {
        $dasar = max(1, $totalAktif);
        $pct = fn (int $n) => (int) round($n / $dasar * 100);

        return [
            'hadir' => $pct($hadir),
            'lapangan' => $pct($lapangan),
            'izin' => $pct($izin),
            'alpa' => max(0, 100 - $pct($hadir) - $pct($lapangan) - $pct($izin)),
        ];
    }

    /**
     * Rekap 7 hari terakhir (termasuk hari ini).
     */
    private function trenMingguan(): array
    {
        $mulai = now()->subDays(6)->startOfDay();

        $operasional = Operasional::whereDate('tanggal', '>=', $mulai->toDateString())
            ->get(['tanggal', 'jenis'])
            ->groupBy(fn ($o) => $o->tanggal->toDateString())
            ->map(fn ($rows) => $rows->countBy('jenis'));

        $hadirPerHari = Absensi::whereDate('tanggal', '>=', $mulai->toDateString())
            ->where('status', 'Hadir')
            ->get(['tanggal'])
            ->countBy(fn ($a) => $a->tanggal->toDateString());

        return collect(range(0, 6))->map(function (int $i) use ($mulai, $operasional, $hadirPerHari) {
            $tanggal = $mulai->copy()->addDays($i)->toDateString();
            $op = $operasional->get($tanggal);

            return [
                'tanggal' => $tanggal,
                'label' => Carbon::parse($tanggal)->translatedFormat('D'),
                'pasang_baru' => $op?->get('Pasang Baru', 0) ?? 0,
                'troubleshooting' => $op?->get('Troubleshooting', 0) ?? 0,
                'maintenance' => $op?->get('Maintenance', 0) ?? 0,
                'hadir' => $hadirPerHari->get($tanggal, 0),
            ];
        })->values()->all();
    }
}
