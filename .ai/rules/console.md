---
paths:
  - 'app/Console/**'
---

# Console

## Perintah onboarding MIS NU harus idempoten
Perintah `misnu:import-*` dipakai di lokal dan production; gunakan kunci natural (NIS/NIK/tahun+kegiatan) dan `updateOrCreate`/`firstOrNew`, sediakan `--dry-run`/laporan, dan jangan membuat akun login siswa.
