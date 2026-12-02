# Checklist Hosting (baca sebelum upload)

1. **PHP 8.2 atau lebih baru**, ekstensi aktif: mbstring, gd, dom, fileinfo, pdo_mysql (cPanel -> Select PHP Version).
2. **Document Root = folder `public`**. Kalau tidak bisa, file `.htaccess` di root sudah meneruskan ke `public/` dan menutup akses ke `.env`.
3. **Ganti `.env`**: pakai isi `.env.production.example` (APP_ENV=production, APP_DEBUG=false, APP_URL=https://domainmu, data database hosting). Jangan upload `.env` lokal apa adanya.
4. Database: `php artisan migrate --seed --force` (atau import dari phpMyAdmin).
5. Izin tulis (775): `storage`, `bootstrap/cache`, `public/uploads`.
6. Login pertama: ganti password akun `owner@ikikgrill.test` dan `staff@ikikgrill.test` (bawaan: `ganti-password`), atau ubah emailnya lewat menu Akun.
7. Setelah semua jalan: `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
8. Tes di HP asli: login, tambah menu ke keranjang, bayar tunai, bayar QRIS, buka struk PDF, buka tiap menu samping.
