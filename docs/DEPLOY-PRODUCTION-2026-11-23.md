# Deploy Production & Integrasi Hermes — 23 November 2026

Target: `https://misnupalangkaraya.sch.id`
Path app: `/home/u549935065/domains/misnupalangkaraya.sch.id/public_html/laravel_app`
Stack: PHP 8.4.28 · Laravel 13.26.1 · MariaDB 11.8.9 · DB `u549935065_simmadv2`

Dokumen ini mencatat deploy production dan integrasi asisten Hermes STB. **Jangan simpan token/password di dokumen ini.**

---

## 1. Ringkasan

- Situs production sebelumnya 500 di beranda/profil/kontak/video/sitemap karena 7 migrasi baru belum dijalankan setelah Git auto-pull.
- `composer install --no-dev`, migrasi, seeder halaman publik, dan optimasi cache sudah dijalankan.
- Semua halaman publik yang sebelumnya 500 sudah 200.
- Galeri dirapikan: album demo MPLS di-Privat, album “Siswa Berprestasi” publik + cover.
- API v1 + user/token Hermes sudah aktif dan lolos smoke test authenticated.
- Cron hPanel sudah dibuat, tetapi **belum terbukti eksekusi** (lihat §7).

---

## 2. Backup

Dibuat sebelum perubahan:

- Export SQL via hPanel → phpMyAdmin (format SQL + gzip), ±399 KB.
- Arsip `.env` + `storage/`:
  - `~/backup-sim/env-storage-2026-11-23-0224.tar.gz` (96 KB).

---

## 3. Dependency & Migrasi

```bash
cd /home/u549935065/domains/misnupalangkaraya.sch.id/public_html/laravel_app

php artisan optimize:clear
composer2 install --no-dev --optimize-autoloader --no-interaction
php artisan migrate --force
php artisan db:seed --class=PublicPageSeeder --force
php artisan optimize
```

Catatan:

- `--no-dev` menghapus 37 paket dev, termasuk `laravel/boost` (middleware `InjectBoost` tidak lagi aktif di production).
- `migrate:fresh` **tidak** dipakai.
- Migrasi batch 11 yang dijalankan:
  - `2026_11_22_162436_create_public_pages_table`
  - `2026_11_22_162437_add_show_on_website_to_employees_table`
  - `2026_11_22_162438_add_privacy_consent_fields_to_registrations_tables`
  - `2026_11_22_163849_add_publication_approval_to_media_items_table`
  - `2026_11_23_003426_create_personal_access_tokens_table`
  - `2026_11_23_003451_create_api_idempotency_keys_table`
  - `2026_11_23_003452_add_external_reference_to_tuition_payments_table`

---

## 4. Konfigurasi Production

Nilai `.env` yang dipakai (tanpa secret):

```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=https://misnupalangkaraya.sch.id
LOG_CHANNEL=daily
LOG_LEVEL=warning
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database
DB_CONNECTION=mysql
```

`public/storage` sudah LINKED. `mysqldump` tersedia di `/usr/bin/mysqldump`.

Catatan: dengan `LOG_LEVEL=warning`, file `storage/logs/laravel-YYYY-MM-DD.log` baru dibuat saat ada warning/error. Tidak adanya file harian bukan berarti aplikasi error.

---

## 5. Verifikasi Halaman

Semua URL berikut diuji 200 setelah migrasi + cache:

- `/`
- `/profil/sejarah`
- `/profil/guru`
- `/kontak`
- `/video`
- `/sitemap.xml`
- `/login`
- `/ppdb`

---

## 6. Galeri

Akar masalah: album demo **“Dokumentasi MPLS 2026”** (id 1) berisi file `galeri/demo-mpls-*.png`. Kode `PublikGaleriController` menyembunyikan seluruh album yang punya item demo, sehingga foto baru di album itu muncul di beranda tetapi albumnya 404 di `/galeri`.

Perbaikan (data, tanpa ubah kode):

- Album id 1 “Dokumentasi MPLS 2026” → status **Privat**.
- Album id 3 “Siswa Berprestasi” (slug `siswa-berprestasi`) → status **Publik**, cover di-set.
- Item **“video testing”** dibiarkan sesuai permintaan.

Verifikasi:

- `/galeri` menampilkan “Siswa Berprestasi”.
- `/galeri/siswa-berprestasi` → 200.
- Foto di beranda “Potret Kegiatan” mengarah ke album baru yang valid.

---

## 7. Cron Hostinger

Job sudah dibuat di hPanel → Advanced → Cron Jobs:

```bash
cd /home/u549935065/domains/misnupalangkaraya.sch.id/public_html/laravel_app && /opt/alt/php84/usr/bin/php artisan schedule:run >> /dev/null 2>&1
```

Jadwal: `* * * * *` (setiap menit).

Tugas yang dijalankan:

- `berita:publish-terjadwal` — setiap menit.
- `api:prune-idempotency` — harian.

Status: **belum terbukti eksekusi**.

- `crontab -l | grep schedule:run` kosong. Di Hostinger, cron hPanel dapat dikelola terpisah dari crontab user, jadi ini belum tentu gagal.
- Cara verifikasi:
  1. Klik **Lihat Output** pada baris cron di hPanel.
  2. Uji artikel terjadwal 2 menit ke depan (UTC), tunggu 3 menit.
  3. Tunggu artikel id 4 “Tanamkan Nilai Kasih Sayang…” yang dijadwalkan **11:35 UTC = 18:35 WIB**.
  4. Sementara ubah redirect ke `storage/logs/schedule.log`, tunggu 2 menit, cek log, lalu kembalikan ke `/dev/null`.

Jika “Lihat Output” menampilkan `art: command not found`, command terpotong newline di tengah `artisan`; isi ulang satu baris.

---

## 8. Integrasi Hermes STB

STB: Armbian Linux, root, 24/7, gateway Telegram self-hosted. Secret store di `/root/.hermes/.env` (mode 600).

### 8.1 User & Token

- User: `hermes.asisten`
- Role: `super_admin`
- Status: `is_active=1`, `must_change_password=0`
- Token: `hermes-stb`
- Scope: `website:read`, `cms:write`, `akademik:write`, `keuangan:write`
- Masa berlaku: **tanpa kedaluwarsa** (`expires_at=null`)

Token **tidak disimpan di dokumen ini**. Token asli disimpan di catatan pribadi admin dan di `/root/.hermes/.env` STB.

### 8.2 Kenapa `php -r`, bukan tinker

Hostinger menonaktifkan `shell_exec()`, sehingga `php artisan tinker` gagal dengan `Call to undefined function shell_exec()`. Bootstrap Laravel dilakukan lewat `php -r`.

Cek token (read-only):

```bash
cd /home/u549935065/domains/misnupalangkaraya.sch.id/public_html/laravel_app
php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$u = App\Models\User::where("username", "hermes.asisten")->firstOrFail();
foreach ($u->tokens as $t) {
    echo "token #{$t->id} | {$t->name} | ".implode(",", $t->abilities)." | expires: ".($t->expires_at ?? "null").PHP_EOL;
}
'
```

Jadikan token permanen (tanpa mengubah string token):

```bash
php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$u = App\Models\User::where("username", "hermes.asisten")->firstOrFail();
$t = $u->tokens()->where("name", "hermes-stb")->firstOrFail();
$t->forceFill(["expires_at" => null])->save();
echo "token #{$t->id} | {$t->name} | ".implode(",", $t->abilities)." | expires: ".($t->expires_at ?? "PERMANEN").PHP_EOL;
'
```

Buat token baru permanen (jika token lama hilang):

```bash
php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$u = App\Models\User::where("username", "hermes.asisten")->firstOrFail();
$u->tokens()->where("name", "hermes-stb")->delete();
$t = $u->createToken("hermes-stb", ["website:read", "cms:write", "akademik:write", "keuangan:write"], null);
echo $t->plainTextToken, PHP_EOL;
'
```

Revoke token:

```bash
php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$u = App\Models\User::where("username", "hermes.asisten")->firstOrFail();
$u->tokens()->where("name", "hermes-stb")->delete();
echo "token hermes-stb dicabut".PHP_EOL;
'
```

### 8.3 Penyimpanan di STB

`/root/.hermes/.env`:

```ini
MADRASAH_API_BASE_URL=https://misnupalangkaraya.sch.id/api/v1
MADRASAH_API_TOKEN=<token>
```

Langkah:

```bash
chmod 600 /root/.hermes/.env
systemctl --user restart hermes-gateway.service
systemctl --user status hermes-gateway.service --no-pager
```

Jika `systemctl --user` gagal di sesi SSH:

```bash
export XDG_RUNTIME_DIR=/run/user/$(id -u)
systemctl --user restart hermes-gateway.service
```

Verifikasi dari STB tanpa menampilkan token:

```bash
TOKEN=$(grep '^MADRASAH_API_TOKEN=' /root/.hermes/.env | cut -d= -f2-)
BASE=$(grep '^MADRASAH_API_BASE_URL=' /root/.hermes/.env | cut -d= -f2-)
curl -sS -H "Authorization: Bearer $TOKEN" -H "Accept: application/json" "$BASE/me"
```

### 8.4 Hasil Smoke Test Hermes

- `GET /me` → 200, user `hermes.asisten` (`super_admin`), 4 scope, token tanpa kedaluwarsa.
- `GET /dashboard/ringkasan` → 200.
- `GET /berita` → 200.
- `POST /cms/berita` + `Idempotency-Key` → 201 draft.
- Retry dengan key + payload sama → 200, data sama, tidak duplikat.

Kontrak API lengkap: `docs/API-V1.md`.

---

## 9. Keamanan Token Permanen

Token permanen + 4 scope setara kredensial admin API. Wajib:

- `/root/.hermes/.env` mode `600`, owner root.
- SSH STB memakai key; password login dimatikan.
- Revoke token jika STB hilang/rusak/dipensiunkan.
- Hermes wajib meminta konfirmasi eksplisit sebelum menulis **SPP/keuangan**.
- Pantau `activity_log` (`log_name=api`) untuk write yang tidak diharapkan.
- Rate limit API write 30/menit; Hermes harus backoff saat 429.
- `Idempotency-Key` disimpan per aksi dan dipakai ulang saat retry.
- `external_reference` SPP harus unik dan tidak berubah saat retry.

---

## 10. Open Items

- [ ] Verifikasi cron benar-benar berjalan.
- [ ] Hapus draft tes id 5 “Tes API Hermes - draft, abaikan/hapus”.
- [ ] Putuskan timezone: tetap UTC atau ubah ke `Asia/Jakarta` + `locale=id` (perlu rencana konversi data).
- [ ] Uji manual upload foto ±4 MB, cetak PDF rapor, submit PPDB.
- [x] Publish halaman publik hasil `PublicPageSeeder` — **selesai** (7 halaman terisi & publik).
- [x] Aktifkan `show_on_website` untuk guru/pegawai agar `/profil/guru` terisi — **selesai** (31 pegawai).
- [x] `APP_NAME` diperbaiki menjadi “SIM Madrasah” — **selesai**.
- [x] Setujui media baru MIS NU — **selesai** (61 item approved).
- [ ] 464 siswa sisanya belum diimpor (pilot VI-A/VI-B saja).
- [ ] Verifikasi/isi SK pendirian & operasional (masih placeholder demo) serta email resmi.
- [ ] Push perubahan kode ke `origin/main` (deploy kali ini memakai sinkronisasi berkas langsung; auto-deploy Git berikutnya berisiko menimpa).
- [ ] Bersihkan `storage/logs/laravel.log` lama; isi Sentry DSN bila dipakai.

---

## 11. Catatan Timezone

`config/app.php` masih:

```php
'timezone' => 'UTC',
'locale' => 'en',
```

Dampak:

- `scheduled_at`, `published_at`, presensi “hari ini”, dan jadwal berita memakai UTC.
- Artikel yang dijadwalkan “11:35” akan terbit pukul **18:35 WIB**.
- Mengubah timezone bukan sekadar ganti config: data lama dan jadwal yang sudah ada perlu diputuskan (konversi atau tidak). Kerjakan sebagai task terpisah dengan test regresi.


---

## 12. Onboarding Data MIS NU — 23 November 2026 (sore)

Deploy dilakukan **tanpa `git push`** (sesuai instruksi); kode dikirim lewat tar/ssh, database diubah lewat migrasi + seeder + perintah `misnu:*`.

### 12.1 Backup sebelum perubahan

- DB: `~/backup-sim/db/2026-11-23_082730.sql` (570 KB) + salinan lokal `~/Downloads/backup-sim-prod/pre-misnu-2026-11-23.sql`.
- Files: `~/backup-sim/files/2026-11-23_082730.zip` (15 MB).
- `.env`: `~/backup-sim/.env-pre-misnu-20261123-082731` (0600).
- Kode: `~/backup-sim/code/pre-misnu-code-20261123.tgz`.
- `public/build`: `~/backup-sim/public-build-pre-misnu-20261123.tgz`.
- Snapshot siswa demo: `~/backup-sim/students-before-purge-20261123-082927.csv`.
- Data sumber PII: `~/misnu-data/` (0700, berkas 0600).

### 12.2 Langkah yang dijalankan

```bash
composer2 dump-autoload -o
php artisan migrate --force           # 4 migrasi (mapel, pegawai, kalender, is_efektif)
php artisan db:seed --class=MisnuEmployeeSeeder --force
php artisan db:seed --class=MisnuClassGroupSeeder --force
php artisan db:seed --class=MisnuSubjectSeeder --force
php artisan db:seed --class=MisnuRoomSeeder --force
php artisan db:seed --class=MisnuHomeroomSeeder --force
php artisan db:seed --class=MisnuExtracurricularSeeder --force
php artisan db:seed --class=MisnuPublicPageSeeder --force
php artisan db:seed --class=MisnuCalendarSeeder --force
php artisan misnu:purge-demo --students --employees --force --production
php -d memory_limit=512M artisan misnu:import-siswa \
  --file=/home/u549935065/misnu-data/database-siswa-emis-2026-2027.xlsx \
  --rombel=VI-A,VI-B
php artisan misnu:import-galeri --source=.../dokumentasi --source=.../kegiatan --approve
php artisan misnu:import-prestasi --file=/home/u549935065/misnu-data/prestasi-misnu.csv
php artisan optimize
```

Catatan: `MisnuSettingSeeder` **tidak** dijalankan di production (agar logo `settings/logo.jpeg`, email resmi, dan pengaturan PPDB/mutasi tidak tertimpa). Identitas diperbarui selektif: nama, tagline, telepon, website, naungan, desa/kecamatan, koordinat, jam layanan.

### 12.3 Hasil verifikasi

| Data | Hasil |
|---|---|
| Siswa / enrollment | 57 / 57 (VI-A 28, VI-B 29) |
| Wali | 109 |
| Pegawai aktif | 31 (9 demo di-soft-delete) |
| Rombel | 18 |
| Mapel | 13 |
| Ruangan | 16 |
| Ekstrakurikuler | 9 |
| Wali kelas | 18 |
| Kalender | 2 periode, 26 kegiatan |
| Halaman publik | 7 publik |
| Galeri | 5 album, 64 item (61 approved) |
| Prestasi | 2 (sisanya alumni, `storage/app/reports/prestasi-unmatched.csv`) |

Uji HTTP: `/`, `/profil*`, `/kontak`, `/galeri`, `/kalender`, `/sitemap.xml`, `/login`, `/ppdb` = 200. Uji internal (Auth CLI): dashboard, kalender, mapel, data siswa, data guru, import siswa, prestasi = 200. Tidak ada ERROR baru di `storage/logs/laravel-2026-11-23.log`.

### 12.4 Peringatan penting

- ~~Repo production dirty~~ — **diselesaikan** pada §13 (commit `3fa7d40` + reset keras; `git status` bersih).
- `public/build` diganti dengan hasil `npm run build` (hash baru) karena kelas Tailwind untuk view baru belum ada di build lama.
- Jangan jalankan `migrate:fresh` atau `misnu:purge-demo` lagi di production.


---

## 13. Rekonsiliasi Git, 521 Siswa, Legalitas, Bulk Approve, API Galeri — 23 November 2026

### 13.1 Rekonsiliasi Git (Opsi A)

1. Commit lokal `0cbb931` (fitur + build aset `public/build`) dan `3fa7d40` (bulk setujui draf), push ke `origin/main`.
2. Backup kode/build sebelum reset sudah tersedia (`~/backup-sim/code/…`, `public-build-…`).
3. Di server: `php artisan down`, `git fetch`, `git reset --hard origin/main`, `git clean -fd public/build`, `composer2 dump-autoload -o`, `php artisan migrate --force`, `php artisan optimize`, `php artisan up`.
4. `git status` production **bersih**; auto-deploy berikutnya aman (fast-forward).

### 13.2 Semua siswa (521)

- Dry-run: 521 diproses, 464 dibuat, 57 diperbarui, 0 dilewati, 832 wali baru, 1.034 penautan.
- Impor nyata dijalankan; hasil production: **521 siswa, 521 enrollment, 941 wali**, 0 person dipakai dua siswa.
- Sebaran: I 77 · II 100 · III 115 · IV 83 · V 89 · VI 57.
- Dua siswa berbagi NIK di workbook; siswa kedua otomatis memakai NIK sintetis.

### 13.3 Dokumen legalitas

- `storage/app/public/settings/legalitas/sertifikat-akreditasi.pdf` (2024–2029) dan `sk-pendirian.pdf` diunggah; setting `madrasah_file_akreditasi` & `madrasah_file_sk_pendirian` diisi.
- IJOP belum ada; kartu di `/profil` menampilkan **Menyusul**.
- Nilai akreditasi tetap `A` (93) sesuai keputusan.
- Kedua PDF dapat diunduh publik: `/storage/settings/legalitas/…` (HTTP 200).

### 13.4 Bulk setujui berita

- Di `/publikasi/berita`: checkbox per baris + “Pilih semua di halaman ini” + tombol “Setujui terpilih”.
- `draft` → `diajukan` → `disetujui`; `diajukan`/`review` → `disetujui`; status lain dilewati.
- Route `cms.berita.bulk-setujui`, hanya editor/humas/kepala/super admin; audit `berita_bulk_setujui`.
- 58 berita production masih `draft` — belum disetujui otomatis (menunggu tindakan operator).

### 13.5 API item galeri

- `POST /api/v1/cms/galeri/{album}/item` (scope `cms:write`, `Idempotency-Key` wajib).
- Foto: multipart `file` (jpg/jpeg/png/webp, maks 4 MB); video: JSON `video_url` **khusus YouTube** (`youtube.com/watch?v=`, `youtu.be/`).
- Album publik → 409; `file`/`video_url` kosong → 422; item baru `publication_approved_at=null`; audit `api_galeri_item_ditambah`.
- Sosial media lain (Facebook/Instagram/TikTok) **ditolak 422** — lihat `docs/API-V1.md`.


---

## 14. Foto Kepala Madrasah di Halaman Sambutan — 23 November 2026

- Berkas: `storage/app/public/halaman/kepala-madrasah-erna.png` (367×526, latar transparan/putih, dipotong dari foto asli).
- `public_pages.sambutan`: `featured_image` diisi, `image_alt = "Erna, S.Ag."`; tanda tangan teks di body dihapus.
- Tampilan: grid foto + teks pada `/profil/sambutan` (foto tidak lagi memakai figure lebar penuh).
- Commit `0c973e1`; production bersih dan halaman/berkas diuji 200.


---

## 15. Koreksi Logo & Kolom Tanggal Terbit Berita — 23 November 2026

- Logo production sebelumnya memakai `settings/settings/logo.jpeg` (logo **Al-Barizah**, bukan MISNU) dan setting menunjuk `settings/logo.jpeg` yang 404.
- Perbaikan: unggah `settings/logo.png` (wordmark MISNU), set `madrasah_logo=settings/logo.png`, pindahkan logo lama ke `~/backup-sim/wrong-logo/albarizah-logo.jpeg`, hapus folder `settings/settings`.
- Header/footer publik kini memakai lambang MISNU (`settings/favicon.png`); admin/sidebar & login juga memakai lambang yang sama.
- Tabel **Kelola Berita** menambah kolom **Terbit** (`published_at`, format `d M Y H:i`; `—` bila belum terbit).
- Commit `8083c39`; test 541 lulus; production bersih.


---

## 16. Hero Slider, Foto Guru & Struktur — 23 November 2026

### 16.1 Hero beranda
- Hero kanan menjadi **slider di dalam hero** (Alpine, autoplay 6 detik, pause saat hover/fokus, dot + counter + panah, hormati `prefers-reduced-motion`).
- Slide pertama: **foto Kepala Madrasah** (berseragam Pramuka, caption “Kepala Madrasah”); slide kedua: **foto guru bersama** (caption “Guru & Tenaga Kependidikan”); sisanya 20 item album **Sorotan Madrasah** dengan `object-contain` (termasuk poster).
- Foto hero disimpan di `settings/beranda/kepala-madrasah.jpg` (277×471) dan `guru-bersama.jpg` (748×235); dapat diganti via **Pengaturan → Foto Hero Beranda**.
- Fallback: gambar Beranda → kartu agenda → placeholder.

### 16.2 Foto guru
- Migrasi `employees.photo_path`; 31 pegawai memiliki foto (termasuk 4 tambahan: YULIA AMELIA, H. MUHAMMAD MAHLAN, ALWAFA AMRULLAH, ZAHRATUNNISA).
- Foto disimpan `storage/app/public/pegawai/{id}.jpg` (700×700, q82, total ±2,7 MB).
- Halaman `/profil/guru` menjadi grid kartu foto; `/profil/struktur-organisasi` memakai avatar bulat; fallback inisial bila kosong.
- Form Tambah/Ubah Pegawai dapat unggah/ganti/hapus foto (maks 2 MB); daftar & detail pegawai menampilkan thumbnail.
- Hanya tampil bila `show_on_website = true`.

### 16.3 Album Sorotan Madrasah
- Album publik `sorotan-madrasah` berisi **20 gambar** (13 foto + 7 poster), semua approved dan terurut; total ±5,8 MB (resize maks 1920 px, q82).
- Sky slider memakai album ini; admin dapat mengelola lewat **Kelola Galeri**.

### 16.4 Perintah & verifikasi
```bash
php artisan misnu:import-hero
php artisan misnu:import-foto-guru
php artisan misnu:import-slider
php artisan misnu:import-slider --processed=/path/ke/folder-teroptimasi
```
- Production: 31 foto pegawai, 20 item sorotan, 2 setting hero; halaman `/`, `/profil/guru`, `/profil/struktur-organisasi` dan seluruh gambar diuji **200**.
- Commit `c6b8e52`; test 552 lulus; repo server bersih.


---

## 17. Motion Publik — 30 November 2026

- Menambahkan lapisan gerak publik **“Mading hidup”**: `data-page-enter` (page fade), `data-hero-enter` (teks hero settle bertahap), `data-reveal`/`data-reveal-group` (IntersectionObserver, stagger, tilt, photo clip, pin pop), hover lift, dan hero spotlight crossfade 700 ms + drift 8 s.
- `initPublicMotion()` di `resources/js/app.js`; kelas/keyframes di `resources/css/app.css`; otomatis dimatikan untuk `prefers-reduced-motion`; konten above-the-fold tidak disembunyikan; tanpa JS konten tetap tampil.
- Slider hero kembali memakai transisi masuk/keluar + drift; `pointer-events-none` pada lapisan slide menjaga tombol/dot tetap bisa diklik.
- Deploy: commit `303e0c3` (motion) bersama `5fabe4f` (scope API `cms:publish`) dan `a279dc7` (viewer foto berita) yang sebelumnya belum masuk production.
- Verifikasi production: HTML memuat hook motion; CSS `app-Dkjzc3WH.css` & JS `app-BOw5QZoZ.js` = 200; `page-fade`, `hero-copy-in`, `hero-drift` aktif; reveal berubah `is-inview` saat scroll; tidak ada error console. 559 test lulus.


---

## 18. Legalitas Madrasah Untuk Verifikasi — 30 November 2026

- Menambahkan lima dokumen ke `/profil`: Sertifikat Akreditasi 2024–2029, Piagam NSM, Surat Izin Operasional, SK Pendirian, Akta Notaris & SK Kemenkumham Yayasan.
- PDF disimpan **privat** di `storage/app/private/legalitas/` (maks 10 MB); unduhan lewat route auth `legalitas.unduh` (guest diarahkan ke login). Salinan publik lama di `storage/app/public/settings/legalitas/` dihapus (404).
- Metadata ditampilkan di `/profil`: NPSN 60722774, NSM 111262710006, Yayasan Al-Ma'arif NU Kalteng, Akta No. 45/30-08-2016, SK Kemenkumham AHU-0035440.AH.01.04.Tahun 2016 (05-09-2016), Piagam NSM 179/Kw.15.2/2-e/PP.00.4/04/2018 (09-04-2018), IJOP 398/Kw.15.2/2-e/PP.00.4/04/2018 (09-04-2018), Akreditasi A PA.00183/62/2024 (s.d. 31-12-2029), alamat Kel. Langkai.
- Email verifikasi diganti `misnu381@gmail.com`; ringkasan Inggris “Institutional verification” ditambahkan untuk verifikator.
- Production: 5 PDF terunggah, halaman `/profil` 200, guest download 302→login, user login download 200 `application/pdf`, URL publik lama 404. Repo bersih commit `54382b1`; **563 test lulus**.


---

## 19. SEO & Google Search Console — 30 November 2026

- Deploy commit `34bf60b`, `721abec`, `6484388`: robots dengan Sitemap & disallow privat; JSON-LD `School/EducationalOrganization` + `WebSite`; meta robots/OG default; canonical paginasi; `lastmod` sitemap stabil; homepage title/description: **MIS NU Palangka Raya**.
- HTTP → HTTPS **301** aktif (Hostinger).
- GSC: properti Domain `misnupalangkaraya.sch.id` diverifikasi dengan DNS TXT untuk akun `aizanvilla@gmail.com` (TXT ditambahkan di Hostinger: `google-site-verification=SH754…`).
- Submit `https://misnupalangkaraya.sch.id/sitemap.xml`. Pemeriksaan pertama gagal karena sitemap sempat 500 (bug tipe `lastmod`), lalu diperbaiki; **status akhir: Sukses, 84 URL ditemukan**.
- URL Inspection: homepage **“URL is on Google”**, uji langsung **“URL tersedia untuk Google / Halaman dapat diindeks”**, dan indexing diminta ulang. `/profil` **“URL tidak ada di Google”** dan sudah **request indexing**. Hasil pencarian `site:` masih menampilkan cache lama (judul login “Laravel”) sehingga reindex homepage diminta.
- Halaman `/login` dan area internal kini `noindex, nofollow`; robots juga memblokir `/login`, `/dashboard`, `/api/`, `/legalitas/`.
- Domain lama `misnu.sch.id`: masih parked; percobaan Domain Forwarding 301 di Hostinger gagal (`reset DNS zone manually`). Perlu reset DNS zone domain lama (izin pengguna) lalu forwarding ke domain baru; setelah itu GSC Change of Address.
- `www` pada domain baru masih diarahkan server ke `/laravel_app/public/`; CNAME `www` sudah dihapus, menunggu propagasi. Canonical tetap non-www; jangan tautkan versi `www` sampai alias server diperbaiki.
- Test: **573 lulus**; production bersih pada commit `fb19280`.


---

## 20. Video Sorotan di Landing Page — 7 Desember 2026

- Section **“Video Madrasah”** muncul setelah hero: thumbnail YouTube + tombol putar (click-to-play), iframe `youtube-nocookie.com` baru dimuat setelah diklik, plus tautan “Buka di YouTube” dan “Semua video”.
- Sumber video: `beranda_video_mode=latest` (video publik terbaru, default) atau `manual` dengan `beranda_video_url` YouTube; judul/caption dapat dioverride via setting.
- **JSON-LD `VideoObject`** ditambahkan; thumbnail memakai `maxresdefault` dengan fallback `hqdefault`.
- Admin: **Pengaturan → Video Beranda** (mode, URL, judul, caption, pratinjau).
- API untuk Hermes: `GET /api/v1/cms/beranda/video` dan `PUT /api/v1/cms/beranda/video` (scope `cms:write`; `Idempotency-Key` opsional untuk PUT); audit `api_beranda_video_diubah`. Dokumentasi di `docs/API-V1.md`.
- Production menampilkan video terbaru **OSN-P 2026 Bidang IPA Lanjutan**; thumbnail 200; repo bersih commit `3a13734`; **583 test lulus**.


---

## 21. Halaman & Arsip Prestasi — 7 Desember 2026

- Tabel baru `school_achievements` + model/CRUD admin **Kesiswaan → Arsip Prestasi**.
- Import 152 baris CSV profil → **149 unik** (3 duplikat persis digabung): 1980–2024, mencakup siswa 80, kelompok 53, guru 12, lembaga 2.
- Normalisasi: tahun teks, nama guru/gabungan, kelas di nama, typo, peringkat (Romawi), tingkat, kategori; `is_featured` otomatis untuk prestasi nasional/medali 2023–2024.
- Halaman publik `/prestasi`: statistik, prestasi sorotan, filter tahun/peserta/kategori/tingkat, pencarian, timeline tahun terbaru di atas, JSON-LD `CollectionPage`/`ItemList`/`Award`.
- Navigasi **Profil → Prestasi**, footer, sitemap.
- Production: import 149 entri; `/prestasi` dan filter 200; commit `fd5219d`; **590 test lulus**; repo bersih.


---

## 22. API Arsip Prestasi untuk Hermes — 7 Desember 2026

- Endpoint baru (scope `cms:write`):
  - `GET /api/v1/cms/prestasi` — filter `tahun`, `kategori`, `tingkat`, `peserta`, `featured`, `q`, `per_page`.
  - `POST /api/v1/cms/prestasi` — tambah; `Idempotency-Key` wajib.
  - `POST /api/v1/cms/prestasi/bulk` — hingga 200 item per request.
  - `PUT /api/v1/cms/prestasi/{achievement}` — ubah.
  - `DELETE /api/v1/cms/prestasi/{achievement}` — hapus.
- `rank_group` otomatis diisi dari `rank` bila kosong.
- Audit: `api_prestasi_arsip_ditambah`, `api_prestasi_arsip_diubah`, `api_prestasi_arsip_dihapus`, `api_prestasi_arsip_bulk`.
- Dokumentasi: `docs/API-V1.md`.
- Production route terdaftar; repo bersih commit `e2f8aa7`; **594 test lulus**.


---

## 23. Dokumentasi, Memory & Skill Proyek — 7 Desember 2026

- Titik masuk sesi baru: **`docs/SESSION-START.md`** — urutan baca, snapshot (594 test, 521 siswa, 149 prestasi), perintah, aturan kerja, deploy ringkas.
- Memory bersama: **`.ai/rules/index.md`** + `general.md`, `docs.md`, `database.md`, `console.md`, `tests.md`, `publik.md`, `api.md`, `views.md`, `perpustakaan.md`. Rule dibuat/diperbarui via Boost `record-rule`.
- Skill proyek: **`.agents/skills/sim-madrasah/SKILL.md`** (workflow, command, production, API, jebakan, definition of done).
- `opencode.jsonc`: `instructions` memuat `docs/SESSION-START.md` + `.ai/rules/index.md`; prompt plan/build mewajibkan baca handoff/rules. `git push` hanya dengan persetujuan eksplisit.
- `README.md` diperbarui: production URL, test, modul, tautan dokumentasi.
- `AI-HANDOFF.md`: snapshot bertanggal, angka test diperbarui (594), bagian “Langkah Berikutnya” dan artefak dirapikan.
- Database & kode tidak berubah pada pekerjaan dokumentasi ini.


---

## 24. Timeline Kepala Madrasah & Kehidupan Madrasah — 7 Desember 2026

- Tabel `headmasters` (14 entri 1973–sekarang) + foto diekstrak dari `PROFIL MIS NU 2026-2027.docx` memakai `misnu:import-kepala-madrasah`.
- `/profil/sejarah`: timeline tiga era (Yayasan Ma’arif, Kemenag, Yayasan Al-Ma’arif), filter era, modal detail, badge kepala saat ini, JSON-LD `ItemList`.
- Admin **Publikasi → Kepala Madrasah** (super_admin/wakamad_humas): CRUD, foto, periode, era, deskripsi, publikasi.
- Halaman baru **`/profil/kehidupan`**: Kurikulum Berbasis Cinta, program unggulan, pembiasaan 6T/9K, ekstrakurikuler, tata tertib ringkas, sarpras (5.000 m²/1.025 m²/22 ruang/41 item), beasiswa, komite, alumni 2022–2024.
- Navigasi Profil & footer; sitemap.
- Production: migrasi + impor 14 kepala madrasah dari docx, foto tersimpan di `storage/public/kepala-madrasah/`; commit terbaru; **599 test lulus**.
