# ambilidis

Toko grocery online berbasis Laravel 13, dengan panel admin Filament. Pembayaran saat ini hanya COD.

## Menjalankan

Butuh PHP 8.3+, Node 22, dan MySQL atau SQLite.

```bash
composer setup              # dependensi, .env, migrasi, storage link, build aset
php artisan db:seed         # katalog contoh dan admin lokal
composer dev                # server, queue, log, dan Vite
```

Seeder membuat admin `atmin@mail.com` / `atmin` hanya jika `APP_ENV=local`. Di environment lain, daftar lewat toko lalu jalankan `php artisan user:make-admin email@anda.com`.

Email verifikasi masuk ke `storage/logs` selama `MAIL_MAILER=log`. Login Google butuh `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET`.

## Aturan yang perlu diketahui

- Harga disimpan sebagai bilangan bulat rupiah, tanpa desimal.
- `App\Support\Cart` hanya menyimpan jumlah per produk di session. Harga dan stok selalu dibaca dari database.
- `App\Actions\PlaceOrder` satu-satunya tempat pesanan dibuat. Stok dikunci dan dicek di dalam transaksi.
- Pelanggan hanya bisa memesan ke kecamatan aktif di menu Wilayah pengiriman. Tanpa wilayah aktif, checkout tertutup.
- `App\Actions\ChangeOrderStatus` satu-satunya tempat status pesanan berubah. Pembatalan mengembalikan stok.
- Pesanan menyimpan salinan nama produk, harga, kecamatan, dan ongkir, sehingga riwayat tetap utuh saat datanya diubah atau dihapus.

## Pemeriksaan kode

```bash
composer test
vendor/bin/pint --test
vendor/bin/phpstan analyse
```
