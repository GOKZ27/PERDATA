# PERDATA

Aplikasi pendataan dan manajemen operasional untuk perusahaan ISP (Internet Service Provider). Dibangun dengan Laravel 13, menggunakan SQLite, Tailwind CSS v4, Alpine.js, dan Vite.

## Fitur Utama

- **Dashboard** — Ringkasan visual: total pasang baru, troubleshooting, target operasional, kehadiran, aktivitas terbaru, akses cepat.
- **Data Karyawan** — CRUD karyawan (nama, NIK, jabatan, no. HP, status Aktif/Cuti).
- **Absensi** — Pencatatan harian (tanggal, jam masuk, status Hadir/Tugas Lapangan/Izin/Sakit).
- **Inventaris** — Pelacakan alat & barang (jumlah, kondisi Baik/Perlu Perbaikan/Rusak, penanggung jawab).
- **Operasional** — Penugasan teknisi (pasang baru, troubleshooting, maintenance) dengan status Selesai/Proses/Belum Dikerjakan.
- **Rekap** — Laporan per-tab dengan stat cards, breakdown per kategori, progress bar, dan detail data. Mendukung export ke **Excel** dan **Word**.
- **Bot WhatsApp** — Pendataan langsung dari chat: `absen hadir`, `tugas`, `selesai 1`, atau ketik `/` untuk menu interaktif. Data masuk ke database yang sama dengan aplikasi.

## Responsive Design

Satu layout responsif untuk semua perangkat — tidak ada view mobile terpisah:
- **Sidebar** off-canvas (drawer + hamburger) di layar < lg, sidebar tetap di desktop.
- **Modal** otomatis menjadi bottom-sheet di layar kecil.
- Route `/` melayani dashboard yang sama untuk semua device (tanpa deteksi User-Agent).

## Tech Stack

| Komponen       | Teknologi                          |
|----------------|------------------------------------|
| Backend        | Laravel 13, PHP 8.3+               |
| Database       | SQLite                             |
| CSS            | Tailwind CSS v4 (CDN + Vite)       |
| JS             | Alpine.js                          |
| Bundler        | Vite 8, laravel-vite-plugin        |
| Export         | Client-side Blob (HTML → .xls/.doc) |
| Code Style     | Laravel Pint (default config)      |
| Testing        | PHPUnit 12, in-memory SQLite       |

## Instalasi

```bash
# Full setup (install deps, key generate, migrate, build frontend)
composer setup

# Development server
composer dev

# Run tests
composer test

# Lint (Laravel Pint)
./vendor/bin/pint
```

Akun demo (dari seeder): **admin@perdata.id** / **admin123**

### Bot WhatsApp (opsional)

```bash
# Terminal 2 (setelah composer dev)
cd wa-bridge
npm install          # sekali saja
npm.cmd start        # scan QR dari WA yang nomornya terdaftar di data karyawan
```

Lalu chat nomor tersebut: `/` untuk menu, atau langsung `absen hadir`, `tugas`, `selesai 1`.

## Struktur

```
resources/views/
├── layouts/
│   ├── app.blade.php                  # Layout responsif tunggal (sidebar, header kaca, jam live)
│   ├── _fx.blade.php                  # Efek presentasi (count-up angka, tilt kartu, ripple)
│   └── _modals.blade.php              # Modal partial (overlay; bottom-sheet di layar kecil)
├── dashboard.blade.php                # Dashboard (5 tab + rekap)
└── auth/login.blade.php               # Halaman login (latar aurora + canvas network)

routes/web.php                         # /login, / → dashboard (auth), /stats, CRUD API
database/
├── database.sqlite                    # SQLite database (gitignored)
└── migrations/                        # users/cache/jobs + karyawan, absensi, operasional, inventaris
```

## Modul Aplikasi

| Modul       | Deskripsi                                           |
|-------------|-----------------------------------------------------|
| Dashboard   | Stat cards, chart mini, target operasional, kehadiran, aktivitas, quick actions |
| Karyawan    | Tambah/edit/hapus data karyawan, status Aktif/Cuti  |
| Absensi     | Input harian, status Hadir/Tugas Lapangan/Izin/Sakit |
| Inventaris  | CRUD alat, kondisi barang, penanggung jawab         |
| Operasional | Penugasan teknisi per lokasi/ODP, 3 jenis pekerjaan |
| Rekap       | Karyawan, Absensi, Operasional, Inventaris, Mingguan — stat + breakdown + export |

## License

MIT
