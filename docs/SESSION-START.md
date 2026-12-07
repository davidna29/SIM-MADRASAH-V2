# Mulai Sesi Baru — SIM Madrasah

Dokumen ini adalah titik masuk **ringkas**. Detail panjang ada di `docs/AI-HANDOFF.md`.

## Urutan baca (wajib)

1. `AGENTS.md` — aturan Laravel Boost & tooling.
2. `.ai/rules/index.md` — baca semua rule yang cocok dengan path yang akan disentuh.
3. `docs/AI-HANDOFF.md` — status, konvensi, jebakan, modul, deploy.
4. Dokumen task: `PRODUCT.md`, `DESIGN.md`, `PRD sim madrasah.md`, `docs/API-V1.md`, `docs/DEPLOY-PRODUCTION-2026-11-23.md` bila relevan.

## Snapshot proyek (7 Desember 2026)

- **Production:** `https://misnupalangkaraya.sch.id` — Laravel 13, PHP 8.4, MariaDB, repo server bersih.
- **Lokal:** `http://sim-madrasah.test` (Herd) — db `sim_madrasah`.
- **Test:** `php artisan test --compact` — 599 test lulus (2.073 assertion).
- **Data MIS NU:** 521 siswa, 941 wali, 31 pegawai, 18 rombel, 13 mapel, 16 ruang, 9 ekstrakurikuler, 149 arsip prestasi (1980–2024), 14 kepala madrasah (1973–sekarang).
- **Publik:** beranda + hero slider/video, profil, sambutan, sejarah + timeline 14 kepala madrasah, visi-misi, kehidupan madrasah, struktur, guru, sarpras, berita, agenda, kalender, galeri, video, prestasi, kontak, PPDB/pindahan.
- **SEO:** Google Search Console `sc-domain:misnupalangkaraya.sch.id` terverifikasi (akun `aizanvilla@gmail.com`), sitemap 84 URL sukses, homepage terindeks.
- **Dokumen legalitas:** privat, unduh wajib login; email verifikasi `misnu381@gmail.com`.

## Perintah penting

```bash
composer serve                         # lokal (limit upload lebih besar)
php artisan test --compact             # seluruh test
php artisan test --compact tests/Feature/...php
vendor/bin/pint --dirty --format agent
npm run build                          # setiap mengubah kelas Tailwind
```

Data & aset MIS NU:
```bash
php artisan misnu:import-siswa --rombel=all --dry-run
php -d memory_limit=512M artisan misnu:import-siswa --rombel=all
php artisan misnu:import-galeri --approve
php artisan misnu:import-prestasi-arsip --file=storage/app/reports/prestasi-misnu.csv
```

## Aturan kerja

- Frontend dulu → persetujuan pengguna → backend → test (PRD §16).
- Gunakan komponen `resources/views/components/ui/*`; jangan styling ad-hoc.
- Pertahankan Form Request, Policy, RBAC, migration, relasi, dan test yang ada.
- Jangan `migrate:fresh` di database development tanpa izin; **jangan pernah** di production.
- Sebelum deploy production: backup DB/storage, cek `git status`, lalu ikuti runbook.
- `git push` hanya dengan persetujuan eksplisit pengguna.
- Setelah task: Pint, test relevan, full test, `npm run build` bila Blade berubah, update `docs/AI-HANDOFF.md` hanya jika status/keputusan/konvensi berubah.

## Deploy production (ringkas)

1. Commit + push (setelah disetujui).
2. Server: `php artisan down` → `git fetch` → `git reset --hard origin/main` → `php artisan migrate --force` → `optimize:clear` → `optimize` → `php artisan up`.
3. Verifikasi halaman publik & login; cek `git status` server bersih.
4. Runbook lengkap: `docs/DEPLOY-PRODUCTION-2026-11-23.md`.

## Jangan lupa

- `.ai/rules` adalah memori bersama; catat keputusan durabel dengan `record-rule`.
- Skill proyek: `.agents/skills/sim-madrasah/SKILL.md`.
- Dokumen API & scope Hermes: `docs/API-V1.md`.
- Jangan menaruh token/password di dokumentasi; hanya lokasi prosedur.
