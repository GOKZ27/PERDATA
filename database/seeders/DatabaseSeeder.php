<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Inventaris;
use App\Models\Karyawan;
use App\Models\Operasional;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Superadmin',
            'email' => 'admin@perdata.id',
            'password' => 'admin123',
        ]);

        $karyawan = collect([
            ['nama' => 'Ahmad Fauzi', 'nik' => '1001', 'jabatan' => 'Teknisi FO', 'hp' => '081234567890', 'status' => 'Aktif'],
            ['nama' => 'Budi Santoso', 'nik' => '1002', 'jabatan' => 'Teknisi Jaringan', 'hp' => '081234567891', 'status' => 'Aktif'],
            ['nama' => 'Citra Dewi', 'nik' => '1003', 'jabatan' => 'Admin', 'hp' => '081234567892', 'status' => 'Aktif'],
            ['nama' => 'Dedi Kurniawan', 'nik' => '1004', 'jabatan' => 'Field Officer', 'hp' => '081234567893', 'status' => 'Aktif'],
            ['nama' => 'Eko Prasetyo', 'nik' => '1005', 'jabatan' => 'Teknisi FO', 'hp' => '081234567894', 'status' => 'Aktif'],
            ['nama' => 'Fajar Nugroho', 'nik' => '1006', 'jabatan' => 'Teknisi Jaringan', 'hp' => '081234567895', 'status' => 'Aktif'],
            ['nama' => 'Gita Sari', 'nik' => '1007', 'jabatan' => 'Admin', 'hp' => '081234567896', 'status' => 'Aktif'],
            ['nama' => 'Hendra Wijaya', 'nik' => '1008', 'jabatan' => 'Field Officer', 'hp' => '081234567897', 'status' => 'Cuti'],
        ])->mapWithKeys(fn (array $row) => [$row['nama'] => Karyawan::create($row)]);

        $inventaris = [
            ['nama' => 'Splicer Fujikura 60S', 'jumlah' => 2, 'kondisi' => 'Baik', 'pj' => 'Ahmad Fauzi'],
            ['nama' => 'OTDR EXFO FLS-300', 'jumlah' => 1, 'kondisi' => 'Baik', 'pj' => 'Budi Santoso'],
            ['nama' => 'Power Meter TL1', 'jumlah' => 4, 'kondisi' => 'Baik', 'pj' => 'Eko Prasetyo'],
            ['nama' => 'Kabel Tester Fluke', 'jumlah' => 2, 'kondisi' => 'Perlu Perbaikan', 'pj' => 'Fajar Nugroho'],
            ['nama' => 'Drill Bosch GBH 2-26', 'jumlah' => 3, 'kondisi' => 'Baik', 'pj' => 'Dedi Kurniawan'],
            ['nama' => 'OTDR AQ7280', 'jumlah' => 1, 'kondisi' => 'Rusak', 'pj' => 'Budi Santoso'],
        ];

        foreach ($inventaris as $item) {
            Inventaris::create($item);
        }

        $hariIni = now()->toDateString();

        $operasional = [
            ['teknisi' => 'Ahmad Fauzi', 'jenis' => 'Pasang Baru', 'lokasi' => 'ODP-RT05, Jl. Mawar No.12', 'tanggal' => $hariIni, 'status' => 'Selesai'],
            ['teknisi' => 'Budi Santoso', 'jenis' => 'Troubleshooting', 'lokasi' => 'ODP-RT03, Jl. Melati No.7', 'tanggal' => $hariIni, 'status' => 'Proses'],
            ['teknisi' => 'Ahmad Fauzi', 'jenis' => 'Pasang Baru', 'lokasi' => 'ODP-RT01, Jl. Kenanga No.20', 'tanggal' => $hariIni, 'status' => 'Belum Dikerjakan'],
            ['teknisi' => 'Budi Santoso', 'jenis' => 'Maintenance', 'lokasi' => 'ODP-RT02, Jl. Anggrek No.5', 'tanggal' => $hariIni, 'status' => 'Selesai'],
            ['teknisi' => 'Eko Prasetyo', 'jenis' => 'Pasang Baru', 'lokasi' => 'ODP-RT07, Jl. Cempaka No.3', 'tanggal' => $hariIni, 'status' => 'Selesai'],
            ['teknisi' => 'Fajar Nugroho', 'jenis' => 'Troubleshooting', 'lokasi' => 'ODP-RT04, Jl. Dahlia No.15', 'tanggal' => $hariIni, 'status' => 'Selesai'],
            ['teknisi' => 'Eko Prasetyo', 'jenis' => 'Pasang Baru', 'lokasi' => 'ODP-RT06, Jl. Kamboja No.9', 'tanggal' => $hariIni, 'status' => 'Proses'],
            ['teknisi' => 'Ahmad Fauzi', 'jenis' => 'Maintenance', 'lokasi' => 'ODP-RT08, Jl. Teratai No.21', 'tanggal' => $hariIni, 'status' => 'Selesai'],
            ['teknisi' => 'Fajar Nugroho', 'jenis' => 'Pasang Baru', 'lokasi' => 'ODP-RT09, Jl. Sakura No.4', 'tanggal' => $hariIni, 'status' => 'Selesai'],
            ['teknisi' => 'Dedi Kurniawan', 'jenis' => 'Troubleshooting', 'lokasi' => 'ODP-RT10, Jl. Bougenville No.11', 'tanggal' => $hariIni, 'status' => 'Belum Dikerjakan'],
        ];

        foreach ($operasional as $item) {
            Operasional::create([
                'karyawan_id' => $karyawan[$item['teknisi']]->id,
                'jenis' => $item['jenis'],
                'lokasi' => $item['lokasi'],
                'tanggal' => $item['tanggal'],
                'status' => $item['status'],
            ]);
        }

        $absensi = [
            ['nama' => 'Ahmad Fauzi', 'jam' => '07:58', 'status' => 'Hadir'],
            ['nama' => 'Budi Santoso', 'jam' => '08:05', 'status' => 'Hadir'],
            ['nama' => 'Citra Dewi', 'jam' => '07:55', 'status' => 'Hadir'],
            ['nama' => 'Dedi Kurniawan', 'jam' => '07:45', 'status' => 'Tugas Lapangan'],
            ['nama' => 'Eko Prasetyo', 'jam' => '08:10', 'status' => 'Hadir'],
            ['nama' => 'Fajar Nugroho', 'jam' => '08:02', 'status' => 'Hadir'],
            ['nama' => 'Gita Sari', 'jam' => '07:50', 'status' => 'Hadir'],
            ['nama' => 'Hendra Wijaya', 'jam' => null, 'status' => 'Izin'],
        ];

        foreach ($absensi as $item) {
            Absensi::create([
                'karyawan_id' => $karyawan[$item['nama']]->id,
                'tanggal' => $hariIni,
                'jam' => $item['jam'],
                'status' => $item['status'],
            ]);
        }

        /*
         * Riwayat 6 hari sebelumnya agar tren mingguan, mini chart,
         * dan rekap tidak kosong saat aplikasi baru di-install.
         */
        $teknisiAktif = $karyawan->where('status', 'Aktif')->values();
        $jenisList = ['Pasang Baru', 'Troubleshooting', 'Maintenance'];
        $statusHarian = ['Selesai', 'Selesai', 'Proses', 'Belum Dikerjakan'];
        $lokasiList = [
            'ODP-RT01, Jl. Kenanga No.20',
            'ODP-RT02, Jl. Anggrek No.5',
            'ODP-RT03, Jl. Melati No.7',
            'ODP-RT04, Jl. Dahlia No.15',
            'ODP-RT05, Jl. Mawar No.12',
            'ODP-RT06, Jl. Kamboja No.9',
        ];

        foreach (range(6, 1) as $mundur) {
            $tanggal = now()->subDays($mundur)->toDateString();
            $statusHari = $statusHarian[$mundur % count($statusHarian)];

            foreach ($teknisiAktif as $i => $teknisi) {
                if (($i + $mundur) % 3 === 0) {
                    continue; // tidak semua teknisi bertugas setiap hari
                }

                Operasional::create([
                    'karyawan_id' => $teknisi->id,
                    'jenis' => $jenisList[($i + $mundur) % count($jenisList)],
                    'lokasi' => $lokasiList[($i * 2 + $mundur) % count($lokasiList)],
                    'tanggal' => $tanggal,
                    'status' => $statusHari,
                ]);

                Absensi::create([
                    'karyawan_id' => $teknisi->id,
                    'tanggal' => $tanggal,
                    'jam' => sprintf('07:%02d', 40 + ($i % 15)),
                    'status' => ($i + $mundur) % 4 === 0 ? 'Tugas Lapangan' : 'Hadir',
                ]);
            }
        }
    }
}
