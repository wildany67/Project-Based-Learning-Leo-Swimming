# Panduan menjalankan perbaikan Backend Leo Swimming

## File backend yang diperbaiki

- `app/Http/Controllers/RegistrationController.php`: dibuat ulang untuk membuat transaksi Midtrans Snap dan menerima notifikasi pembayaran.
- `app/Http/Controllers/PageController.php`: validasi dan penyimpanan form pendaftaran; setelah tersimpan diarahkan ke halaman pembayaran.
- `app/Http/Controllers/Admin/AuthController.php`: menghapus deklarasi `login()` ganda dan mempertahankan verifikasi captcha.
- `routes/web.php`: menghapus route pendaftaran publik yang duplikat; menambahkan halaman pembayaran dan endpoint notifikasi Midtrans.
- `app/Models/Registration.php`: menambahkan atribut pembayaran.
- `resources/views/daftar.blade.php`: memperbaiki penutup Blade/HTML yang berulang dan menghapus script Snap yang belum dipakai.
- `resources/views/payment.blade.php`: halaman pembayaran dengan tombol Snap.
- `config/midtrans.php`: konfigurasi Midtrans.
- `database/migrations/2026_11_22_000001_add_midtrans_payment_columns_to_registrations.php`: kolom untuk status dan data transaksi.
- `bootstrap/app.php`: mengecualikan endpoint notifikasi Midtrans dari CSRF, karena notifikasi berasal dari server Midtrans.

## Langkah pemasangan

1. Buat salinan/backup folder project asli terlebih dahulu.
2. Ekstrak ZIP perbaikan ke folder baru, jangan menimpa folder asli sebelum backup.
3. Buka folder hasil ekstrak di VS Code.
4. Salin file `.env` lokal dari project asli ke folder hasil perbaikan agar pengaturan database dan `APP_KEY` tetap sama. Jangan kirim atau bagikan file ini. Jika belum memiliki `.env`, salin `.env.example` lalu atur koneksi database dan jalankan `php artisan key:generate`.
5. Ambil **Server Key** dan **Client Key Sandbox** dari dashboard Midtrans, lalu isi di `.env`:

   ```env
   MIDTRANS_SERVER_KEY=ISI_SERVER_KEY_SANDBOX
   MIDTRANS_CLIENT_KEY=ISI_CLIENT_KEY_SANDBOX
   MIDTRANS_IS_PRODUCTION=false
   ```

6. Pastikan alamat website lokal dapat diakses dari komputer. Untuk notifikasi otomatis Midtrans, endpoint `POST /midtrans/notification` harus bisa dijangkau oleh server Midtrans. Saat pengembangan lokal, gunakan URL publik HTTPS dari tunnel yang aman dan daftarkan URL notifikasi itu di pengaturan Midtrans.
7. Jalankan perintah berikut dari terminal VS Code pada folder project:

   ```bash
   composer install
   php artisan optimize:clear
   php artisan migrate
   php artisan serve
   ```

   Jangan menjalankan `migrate:fresh` pada database project yang berisi data, karena perintah itu menghapus tabel dan data.

8. Buka halaman `/daftar`, isi formulir dengan data uji, lalu tekan **Daftar Sekarang**. Seharusnya data tersimpan dan halaman pembayaran terbuka.
9. Uji pembayaran menggunakan metode dan kartu/akun uji Sandbox Midtrans, bukan uang sungguhan.
10. Periksa dashboard admin. Notifikasi Midtrans akan memperbarui `payment_status`; pembayaran berhasil juga menandai `payment_checked`.

## Catatan penting

- Jangan membagikan file `.env`, Server Key, Client Key, password database, atau kredensial admin.
- Jika file `.env` asli pernah ikut terkirim ke orang lain, ganti kredensial yang terpapar.
- `MIDTRANS_IS_PRODUCTION=false` untuk Sandbox. Jangan mengubahnya menjadi `true` sebelum akun produksi dan domain HTTPS siap.
- WhatsApp Pak Leo tetap tersedia sebagai tombol pada halaman pembayaran. Pembayaran dan konfirmasi WhatsApp adalah dua proses berbeda.
- Integrasi belum dapat dinyatakan lulus transaksi sungguhan sebelum database lokal, kunci Sandbox, dan URL notifikasi Midtrans dikonfigurasi serta diuji.
