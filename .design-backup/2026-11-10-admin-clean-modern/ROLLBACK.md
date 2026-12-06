# Rollback — Admin Clean-Modern (2026-11-10)

Snapshot seluruh file yang disentuh saat menyamakan gaya tabel/tombol dashboard Admin
dengan standar clean-modern role Author, plus konversi kolom "Aksi" menjadi dropdown
aksi bawah judul di Statistik Berita Satuan Kerja.

## Kembalikan semua file sekaligus

Jalankan dari root project:

```bash
B=".design-backup/2026-11-10-admin-clean-modern"
cp "$B/resources/css/app.css"                                   resources/css/app.css
cp "$B/resources/js/app.js"                                     resources/js/app.js
cp "$B/resources/views/admin/dashboard.blade.php"               resources/views/admin/dashboard.blade.php
cp "$B/resources/views/admin/statistik/berita.blade.php"        resources/views/admin/statistik/berita.blade.php
cp "$B/resources/views/admin/statistik/lhkpn.blade.php"         resources/views/admin/statistik/lhkpn.blade.php
cp "$B/resources/views/admin/statistik/tanggapan.blade.php"     resources/views/admin/statistik/tanggapan.blade.php
cp "$B/resources/views/admin/layanan-kontak/layanan-kontak.blade.php" resources/views/admin/layanan-kontak/layanan-kontak.blade.php
php artisan view:clear
npm run build
```

## Kembalikan satu bagian saja

Salin hanya file yang ingin dikembalikan dari daftar di atas, lalu `php artisan view:clear`
(dan `npm run build` bila yang dikembalikan adalah CSS/JS).