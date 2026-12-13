# Modul 12 PWI2

Dasar project: D:\UNI Arc 3\PWI 2\Codes\Assessment 2.
Project Assessment 2 asli tidak diubah. Project Modul12 ini menyalin kode dan database SQLite dari Assessment 2.

Jalankan dari folder Modul12:

```powershell
php artisan serve
```

Di terminal terpisah, jalankan `php artisan route:list --path=api` untuk bukti route.
Import `Modul12.postman_collection.json` ke Postman, lalu jalankan request secara berurutan.
Request daftar produk dan kategori otomatis memilih ID untuk request detail.
Ambil screenshot URL, method GET, status HTTP, dan JSON pada daftar produk, detail produk,
produk 404, daftar kategori, dan detail kategori. Kategori 404 juga disediakan.

Perubahan modul hanya pada bootstrap/app.php, routes/api.php, dan dua controller di
app/Http/Controllers/Api. Web CRUD tetap menggunakan kode Assessment 2.
Tes API tambahan ada di tests/Feature/Modul12ApiTest.php.

Belum ada push GitHub, deployment VPS, screenshot Postman, atau PDF laporan dari project baru ini.
