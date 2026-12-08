# Warkop Aisyah

Aplikasi pemesanan pelanggan dan operasional kedai berbasis Laravel 12.

## Fitur

- Katalog menu dengan pencarian dan kategori.
- Keranjang pelanggan, checkout, dan konfirmasi nomor pesanan.
- QR code meja yang membuka menu dan meneruskan nomor meja ke pesanan.
- Login staf dengan role `admin` dan `kasir`.
- POS kasir, antrean pesanan, serta pencatatan status pembayaran.
- CRUD menu dan laporan penjualan harian/menu terlaris untuk admin.

## Menjalankan

1. Siapkan PHP 8.2+, Composer, dan database MySQL atau SQLite.
2. Salin `.env.example` menjadi `.env`, atur koneksi database, lalu jalankan `php artisan key:generate`.
3. Sebelum membuat akun admin pertama, atur `WARKOP_ADMIN_PASSWORD` di `.env` ke kata sandi unik minimal 12 karakter yang memuat huruf besar, huruf kecil, angka, dan simbol. Seeder tidak lagi memakai password default.
4. Jalankan migrasi dan data awal:

   ```powershell
   php artisan migrate --seed
   ```

5. Buat link publik untuk foto menu:

   ```powershell
   php artisan storage:link
   ```

6. Untuk uji pindai lewat ponsel pada Wi-Fi yang sama, atur `QR_BASE_URL` ke alamat IPv4 komputer yang menjalankan Laravel, misalnya `http://192.168.1.4:8000`, lalu jalankan server dengan host `0.0.0.0`:

   ```powershell
   php artisan serve --host=0.0.0.0 --port=8000
   ```

   Komputer dan ponsel harus berada di jaringan yang sama. Untuk penggunaan internet, arahkan `QR_BASE_URL` ke domain HTTPS yang sudah dipublikasikan.

7. Jalankan aplikasi:

   ```powershell
   php artisan serve
   ```

Buka URL yang ditampilkan oleh Artisan. Halaman pelanggan ada di `/`, login staf di `/login`, halaman operasional di `/admin`, dan lembar cetak QR meja admin di `/admin/qr-meja`.

Email akun admin awal adalah `admin@warkop.test`; password-nya adalah nilai `WARKOP_ADMIN_PASSWORD` yang kamu pilih. Seeder tidak mengubah akun yang sudah ada.

## Keamanan

- Login dibatasi maksimal 5 percobaan per menit per alamat IP.
- Password disimpan dalam bentuk hash; ganti password dan email meminta password saat ini.
- Role admin/kasir membatasi akses menu administrasi.
- Saat dipublikasikan, gunakan HTTPS, `APP_ENV=production`, `APP_DEBUG=false`, dan `SESSION_SECURE_COOKIE=true`. Jangan memakai `APP_DEBUG=true` atau `QR_BASE_URL` HTTP pada server publik.

## Pengujian

```powershell
php artisan test
```

Tes menggunakan SQLite dalam memori dan tidak mengubah database aplikasi.