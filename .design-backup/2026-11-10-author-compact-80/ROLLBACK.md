# Rollback — Dashboard Author Tampilan "80%" (skala 0.8x)

Tanggal: 2026-11-10
Perubahan: Membuat tampilan backoffice author pada zoom 100% terlihat seperti
desain lama pada zoom 80%. Semua ukuran px shell (topbar/sidebar/main) dan
dashboard author dikali 0.8 (dikurangi 20%) lewat blok override ter-scope
`.author-shell` di akhir app.css + class body `author-shell` di layouts/author.blade.php.
Tinggi berbasis vh disesuaikan: topbar 60→48px, layout calc(100vh-60px)→calc(100vh-48px).
Persentase kolom, modal, TinyMCE, dan role admin/editor TIDAK diubah.

## File yang diubah
- `resources/css/app.css` (blok override `.author-shell` di akhir file)
- `resources/views/layouts/author.blade.php` (class body)

## Cara rollback
Dari root project:

```bash
cp .design-backup/2026-11-10-author-compact-80/resources/css/app.css resources/css/app.css
cp .design-backup/2026-11-10-author-compact-80/resources/views/layouts/author.blade.php resources/views/layouts/author.blade.php
php artisan view:clear
npm run build
```