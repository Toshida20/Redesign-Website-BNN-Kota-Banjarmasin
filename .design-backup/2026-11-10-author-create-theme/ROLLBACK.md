# Rollback — Tema Halaman Edit/Tambah Postingan Berita (Author)

Tanggal: 2026-11-10
Perubahan: Halaman `author/articles/create.blade.php` (create + edit) disesuaikan agar
mengikuti tema warna `html[data-admin-theme]` (var `--adm-*`) seperti dashboard:
input judul, tombol addon, chrome TinyMCE + `content_style` iframe, kartu widget
(Gambar/Video Andalan, Jenis Postingan, Kategori, Terbitkan), checkbox/radio,
tombol terbitkan, dan tombol kembali.

## File yang diubah
- `resources/css/app.css`
- `resources/views/author/articles/create.blade.php` (hanya `content_style` TinyMCE)

## Cara rollback
Dari root project:

```bash
cp .design-backup/2026-11-10-author-create-theme/resources/css/app.css resources/css/app.css
cp .design-backup/2026-11-10-author-create-theme/resources/views/author/articles/create.blade.php resources/views/author/articles/create.blade.php
php artisan view:clear
npm run build
```