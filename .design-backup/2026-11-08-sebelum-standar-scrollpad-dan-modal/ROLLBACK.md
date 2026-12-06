# Rollback — sebelum standarisasi scrollpad & redesign modal Edit Cepat

Snapshot: 2026-11-08 (kondisi setelah tabel "Semua Postingan" clean-modern disetujui,
sebelum scrollpad distandarkan dan sebelum modal Edit Cepat Berita di-restyle).

## Cara rollback

```bash
cp ".design-backup/2026-11-08-sebelum-standar-scrollpad-dan-modal/dashboard.blade.php" resources/views/author/dashboard.blade.php
cp ".design-backup/2026-11-08-sebelum-standar-scrollpad-dan-modal/app.css" resources/css/app.css
php artisan view:clear && npm run build
```

## Rollback lebih awal

Desain tabel sebelum redesi total ada di `.design-backup/2026-11-08-sebelum-redesign-tabel/`.
