# PERDATA

Aplikasi pendataan dan manajemen operasional untuk perusahaan ISP (Internet Service Provider). Dibangun dengan Laravel 13, menggunakan SQLite, Tailwind CSS v4, Alpine.js, dan Vite.

## Fitur Utama

- **Dashboard** — Ringkasan visual: total pasang baru, troubleshooting, target operasional, kehadiran, aktivitas terbaru, akses cepat.
- **Data Karyawan** — CRUD karyawan (nama, NIK, jabatan, no. HP, status Aktif/Cuti).
- **Absensi** — Pencatatan harian (tanggal, jam masuk, status Hadir/Tugas Lapangan/Izin/Sakit).
- **Inventaris** — Pelacakan alat & barang (jumlah, kondisi Baik/Perlu Perbaikan/Rusak, penanggung jawab).
- **Operasional** — Penugasan teknisi (pasang baru, troubleshooting, maintenance) dengan status Selesai/Proses/Belum Dikerjakan.
- **Rekap** — Laporan per-tab dengan stat cards, breakdown per kategori, progress bar, dan detail data. Mendukung export ke **Excel** dan **Word**.

## Responsive Design

Desktop dan mobile memiliki layout terpisah dengan UI/UX berbeda tetapi data identik:
- **Desktop** — Sidebar pill-button, top bar, animasi fade-in/stagger pada dashboard home.
- **Mobile** — Header gradient biru, bottom navigation floating pill, kartu-kartu.
- Route `/` auto-detect device via User-Agent. Route `/desktop` dan `/mobile` untuk akses langsung.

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

## Struktur

```
resources/views/
├── layouts/
│   ├── app.blade.php                  # Layout desktop (sidebar + top bar)
│   ├── _modals.blade.php              # Modal partial desktop
│   ├── mobile_app.blade.php           # Layout mobile (header + bottom nav)
│   └── _mobile_modals.blade.php       # Modal partial mobile
├── dashboard.blade.php                # Dashboard desktop (sidebar menu, 5 tab + rekap)
└── mobile_dashboard.blade.php         # Dashboard mobile (bottom nav, hero, grid menu, rekap)

routes/web.php                         # GET / (auto-detect), /desktop, /mobile
database/
├── database.sqlite                    # SQLite database
└── migrations/                        # 3 default migrations (users, cache, jobs)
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
