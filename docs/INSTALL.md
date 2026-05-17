# Langkah instal (Windows PowerShell)

1) Clone / pindah ke direktori project 

```powershell
git clone https://github.com/navy-25/courier-api.git
```

2) Install dependency PHP (Composer):

```powershell
composer install
```

3) Siapkan file lingkungan dan key aplikasi

```powershell
copy .env.example .env
php artisan key:generate
```

4) Konfigurasi database

- Edit file `.env` untuk mengatur koneksi database (DB_CONNECTION, DB_DATABASE, DB_USERNAME, DB_PASSWORD).

5) Jalankan migrasi dan seeder (opsional):

```powershell
php artisan migrate:refresh --seed
php artisan optimize
```

6) Jalankan server pengembangan lokal:

```powershell
php artisan serve
```

Server biasanya tersedia di `http://127.0.0.1:8000` dan endpoint API berada di `http://127.0.0.1:8000/api/`.
