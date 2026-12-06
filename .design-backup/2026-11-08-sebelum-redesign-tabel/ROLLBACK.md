Snapshot desain tabel "Semua Postingan" role author sebelum redesign clean-modern (2026-11-08).

Rollback:
  cp ".design-backup/2026-11-08-sebelum-redesign-tabel/dashboard.blade.php" resources/views/author/dashboard.blade.php
  cp ".design-backup/2026-11-08-sebelum-redesign-tabel/app.css" resources/css/app.css
  php artisan view:clear && npm run build

Catatan: kedua file adalah salinan utuh, bukan hanya bagian tabel. Mengembalikan app.css juga
mengembalikan perubahan CSS lain yang dibuat pada hari yang sama.
