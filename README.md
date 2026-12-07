# SIM Madrasah

Sistem Informasi Manajemen Madrasah Terintegrasi — Laravel 13 · PHP 8.4 · Blade · Tailwind CSS v4 · MySQL/MariaDB.

Aplikasi untuk mengelola operasional MI kelas I–VI: akademik, kesiswaan, keuangan, kepegawaian, sarana-prasarana, penjaminan mutu, website publik, dan API asisten (Hermes). Dua prinsip utama: **histori data tidak hilang** dan **hak akses granular berbasis role & permission**.

**Production:** https://misnupalangkaraya.sch.id

## Menjalankan

Prasyarat: PHP 8.4, Composer, Node.js, MySQL 8.4/MariaDB.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
composer serve                # http://localhost:8000, limit upload lebih besar
```

Di Laravel Herd, situs lokal tersedia di `http://sim-madrasah.test`.

### Akun demo

| Role | Username | Password |
|---|---|---|
| Super Admin | `admin` | `password` |
| Guru | `guru.umar` | `password` |
| Orang Tua | `ibu.aisy` | `password` |

### Test & format

```bash
php artisan test --compact
vendor/bin/pint --dirty --format agent
```

Test memakai database terpisah `sim_madrasah_test` (lihat `phpunit.xml`).

## Dokumentasi & kelanjutan sesi

- **`docs/SESSION-START.md`** — titik masuk sesi baru: urutan baca, snapshot, perintah, aturan kerja.
- **`.ai/rules/index.md`** — memori/aturan durabel per area; baca rule yang cocok sebelum mengedit.
- **`docs/AI-HANDOFF.md`** — status, konvensi, jebakan, modul, deploy.
- **`docs/API-V1.md`** — kontrak API Hermes (scope, idempotency, endpoint).
- **`docs/DEPLOY-PRODUCTION-2026-11-23.md`** — runbook production & backup.
- **`docs/MISNU-ONBOARDING.md`** — data MIS NU (siswa, guru, prestasi, aset).
- **`.agents/skills/sim-madrasah/SKILL.md`** — workflow skill khusus proyek.
- **`PRODUCT.md`**, **`DESIGN.md`**, **`PRD sim madrasah.md`** — produk, desain “Mading”, PRD.

## Cakupan modul

- **Akademik:** guru/pegawai, mapel, kelas & penempatan, jadwal, jurnal mengajar, rapor, kalender pendidikan.
- **Kesiswaan:** data siswa, kehadiran, prestasi & pelanggaran, ekstrakurikuler, konseling, portofolio, arsip prestasi.
- **Keuangan:** SPP bulanan, keringanan, pembayaran, rekap.
- **Kepegawaian:** kehadiran pegawai, penugasan, TMT, foto, unit/jabatan.
- **Sarpras & perpustakaan:** ruangan/lab, inventaris, katalog & peminjaman.
- **PPI/Tahfidz & Ujian PPI:** materi, matriks nilai, munaqasah kelas VI.
- **Website publik:** beranda (hero slider & video), profil, sambutan, sejarah + timeline kepala madrasah, visi-misi, kehidupan madrasah, struktur, guru, sarpras, berita, agenda, kalender, galeri, prestasi, kontak, PPDB/pindahan, legalitas privat.
- **CMS & API:** berita/agenda, galeri, video beranda, arsip prestasi, scope `website:read`, `cms:write`, `cms:publish`.
- **Pemeliharaan:** activity log, pusat laporan, backup/restore, pengaturan, pengguna & role.

## Stack

Laravel 13 · Blade + Tailwind CSS v4 · Alpine.js · MySQL/MariaDB · Laravel Breeze · spatie/laravel-permission & laravel-activitylog · DomPDF · Laravel Excel · Simple QRCode · Sanctum.
