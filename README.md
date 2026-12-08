#  Ikik Grill Solo — Sistem Kasir & Manajemen Operasional

Aplikasi berbasis web yang dibangun untuk membantu operasional restoran/kuliner **Ikik Grill Solo**, mencakup pencatatan transaksi kasir (*Point of Sale*), pengelolaan menu, serta manajemen akun pengguna.

---

##  Fitur Utama

* **Sistem Kasir (POS):** Pemrosesan pesanan pelanggan secara cepat dengan perhitungan total otomatis.
* **Manajemen Menu & Kategori:** Tambah, ubah, dan kelola daftar menu makanan/minuman beserta harga.
* **Manajemen Akun & Hak Akses:** Pengaturan pengguna untuk membedakan akses admin dan kasir.
* **Laporan Transaksi:** Rekapitulasi riwayat penjualan harian maupun bulanan untuk memantau pemasukan.

---

##  Teknologi yang Digunakan

* **Backend:** PHP 8.x, Laravel Framework
* **Frontend:** Blade Template, HTML5, CSS3, JavaScript
* **Database:** MySQL
* **Tools:** Composer, Git, VS Code

---

##  Cara Instalasi di Lokal (Localhost)

Jika ingin menjalankan project ini di komputer lokal, ikuti langkah berikut:

1. **Clone repository ini:**
   ```bash
   git clone https://github.com/qurottufida-web
   cd grill_solo
   ```

2. **Install dependensi PHP:**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi `.env`:**
   ```bash
   cp .env.example .env
   ```

4. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

5. **Atur koneksi database** di dalam file `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), lalu jalankan migrasi tabel:
   ```bash
   php artisan migrate
   ```

6. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```

Buka browser dan akses `http://127.0.0.1:8000`.
