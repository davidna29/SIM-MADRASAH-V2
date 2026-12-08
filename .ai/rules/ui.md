---
paths:
  - 'resources/views/components/ui/**'
---

# Ui

## Gunakan theme-toggle variant board di latar gelap
x-ui.theme-toggle punya variant paper (latar terang, default admin) dan board (header hijau gelap publik: text-board-ink/80, hover board-soft/50). Selalu pakai variant="board" saat tombol ditempel di atas latar board-face agar kontras terjaga; aria-label/title Bahasa Indonesia + aria-pressed wajib dipertahankan.
