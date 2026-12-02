# Panduan Ikik Grill POS

## Peran
- **Owner**: semua fitur. **Staff**: kasir, peminjaman, riwayat transaksinya sendiri hari ini.

## Kasir
1. Pilih menu (tap kartu, tombol "+ Tambah").
2. Barang bertanda **Pinjam** akan memunculkan form: nama, no. WhatsApp, tanggal pinjam, tanggal kembali (ada tombol +1/+2/+3/+7 hari).
3. **Tunai**: ketik uang yang diberikan pelanggan (mis. 300000, titik muncul otomatis) atau tap tombol cepat ("Uang pas", dst). Kembalian tampil otomatis.
4. **QRIS**: pelanggan scan, CEK mutasi di aplikasi merchant, baru centang "Dana sudah masuk".
5. Tekan **Bayar**, lalu cetak/unduh struk PDF.

## Peminjaman (ikon jam di menu samping)
- Daftar barang yang sedang dipinjam: siapa, tanggal pinjam sampai kembali, sisa hari / terlambat berapa hari.
- Angka merah di ikon jam = jumlah peminjaman terlambat.
- **Chat WhatsApp**: membuka WhatsApp dengan pesan pengingat yang sudah terisi (teks bisa diubah di Pengaturan Toko).
- **Tandai sudah kembali** saat barang dikembalikan.

## Owner
- **Dashboard**: pilih tanggal sendiri (atau tombol cepat), grafik tren omzet naik/turun, menu terlaris, ekspor CSV.
- **Kelola Menu**: ubah nama/harga/foto, sembunyikan menu yang habis, tandai "Barang pinjam".
- **Kelola Staff**: tambah staff, ubah nama/email/password, nonaktifkan, hapus.
- **Pengaturan Toko**: nama, alamat, telepon, teks struk, gambar QRIS, pesan WhatsApp pengingat.
- **Riwayat**: filter tanggal/status/metode, batalkan transaksi yang salah (wajib isi alasan).

## Catatan
- Pesan WhatsApp dikirim manual dengan menekan tombol kirim di WhatsApp (bukan otomatis).
- Lupa password owner: dev reset lewat terminal:
      php artisan tinker
      App\Models\User::where('email','owner@ikikgrill.test')->first()->update(['password'=>'PasswordBaru123']);
