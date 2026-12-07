---
paths:
  - 'app/Http/Controllers/Api/**'
---

# Api

## API v1 security and write contract
API v1 is stateless Sanctum token auth (no web session). Login rejects inactive accounts, must_change_password, and parent/student roles; scopes are role-derived, never client-escalated. Read endpoints require website:read and row-level policies; full student identity requires akademik:write. All POST writes require Idempotency-Key. API creates drafts/archives/private records by default; publishing is only through the documented news publish flow (`PUT /cms/berita/{article}` or scope `cms:publish`). SPP nominal is computed server-side and external_reference is unique. Log successful writes to activity('api') with request/token/idempotency properties.

## API v1 write, publish, dan video/prestasi
API v1 stateless Sanctum; POST write wajib `Idempotency-Key`, audit `activity('api')`. Publikasi berita boleh via `PUT /cms/berita/{article}` (status publish) atau scope `cms:publish` untuk rantai resmi. Endpoint CMS mencakup galeri item, video beranda, dan arsip prestasi (`/cms/prestasi`, `/cms/prestasi/bulk`). Jangan menambah operasi global/destruktif di luar kontrak `docs/API-V1.md`.
