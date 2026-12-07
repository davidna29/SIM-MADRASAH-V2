---
paths:
  - 'database/**'
---

# Database

## Data MIS NU dan migrasi produksi
Sumber data MIS NU ada di folder dokumen pengguna; impor lewat command `misnu:*` yang idempoten, jangan edit CSV/seed manual kecuali perlu. Jangan `migrate:fresh` di production; backup DB/storage sebelum migrasi/import. Jangan menimpa NIK pegawai dan jangan hapus data tanpa persetujuan.
