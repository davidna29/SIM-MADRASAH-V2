---
paths:
  - 'app/Http/Controllers/Publik/**'
---

# Publik

## Filter public content and protect personal data
Every public query must enforce the publication state and any media approval; select only fields needed for the page. Never expose NIK, NIP, private contact details, student records, or operational inventory data. Staff appear only with `show_on_website=true`; gallery/video media requires recorded editor approval. Keep demo media out of public pages.

## Publik: legalitas privat, SEO, dan media
Dokumen legalitas disimpan di disk local/private dan hanya diunduh lewat route auth `legalitas.unduh`; jangan mengembalikan file langsung dari public disk. SEO wajib: canonical, meta robots, JSON-LD sekolah, dan sitemap. Media publik hanya yang approved; video memakai `youtube-nocookie` click-to-play.
