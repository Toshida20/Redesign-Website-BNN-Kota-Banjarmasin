# Rollback — Author theme + sort-arrow-btn (2026-11-10)

Snapshot sebelum: (1) sort author dikonversi ke sort-arrow-btn ganda ala admin,
(2) warna tabel/toolbar author dipindah ke var(--adm-*) agar tema admin berlaku.

Restore (dari root project):

    cp .design-backup/2026-11-10-author-theme-sort/resources/css/app.css resources/css/app.css
    cp .design-backup/2026-11-10-author-theme-sort/resources/views/author/dashboard.blade.php resources/views/author/dashboard.blade.php
    php artisan view:clear
    npm run build

File yang diubah pada iterasi ini hanya dua di atas. app.js tidak disentuh.