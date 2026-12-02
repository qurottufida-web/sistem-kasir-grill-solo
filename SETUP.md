# Update dari versi sebelumnya (database tetap, data aman)
1. Ctrl+C untuk menghentikan server. Ganti nama folder lama jadi `grill-solo-lama`.
2. Ekstrak zip ke `C:\\xampp\\htdocs` (hasilnya `C:\\xampp\\htdocs\\grill-solo`).
3. MySQL XAMPP harus menyala, lalu di PowerShell:
       cd C:\\xampp\\htdocs\\grill-solo
       php artisan migrate
       php artisan db:seed
       php artisan view:clear
       php artisan serve

# Setup baru (XAMPP, Windows)

1. Nyalakan **MySQL** di XAMPP Control Panel.
2. Buat database: phpMyAdmin -> New -> nama `grill_solo` -> collation `utf8mb4_unicode_ci` -> klik **Create**.
3. Ekstrak project ini ke `C:\xampp\htdocs\grill-solo` (folder `vendor` sudah ada, tidak perlu composer install).
4. Buka PowerShell di folder itu, lalu:
       php artisan migrate --seed
       php artisan serve
5. Buka http://127.0.0.1:8000 -> login.

Akun awal (password: ganti-password) -> WAJIB diganti di menu Akun:
- owner@ikikgrill.test  (Owner)
- staff@ikikgrill.test  (Staff)

# Deploy ke hosting (cPanel)
1. Buat database MySQL + user di cPanel (MySQL Databases), catat nama DB, user, password.
2. Upload isi project (zip lalu Extract). Arahkan Document Root domain ke folder `public`
   (cPanel: Domains -> Document Root). Kalau tidak bisa, hubungi support hosting.
3. Edit `.env`: APP_ENV=production, APP_DEBUG=false, APP_URL=https://domainmu.com,
   DB_DATABASE/DB_USERNAME/DB_PASSWORD sesuai hosting (DB_HOST biasanya localhost).
4. Jalankan migrasi: lewat Terminal cPanel `php artisan migrate --seed --force`.
   Tanpa terminal: export database lokal dari phpMyAdmin lalu Import di phpMyAdmin hosting.
5. Pastikan folder `storage`, `bootstrap/cache`, dan `public/uploads` bisa ditulis (permission 775).
6. Pakai HTTPS (SSL gratis dari cPanel) dan ganti semua password awal.
