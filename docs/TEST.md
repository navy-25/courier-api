# Test

Dokumentasi singkat untuk menjalankan pengujian project.

## Feature test

Jalankan feature test untuk `CourierTest`:

```bash
php artisan test --filter=CourierTest
```

Perintah di atas menjalankan semua test yang memiliki nama `CourierTest`.

## API test (Scramble: https://scramble.dedoc.co/)

Gunakan endpoint Scramble untuk menjalankan atau melihat dokumentasi API:

```
<base_url>/docs/api
```

Ganti `<base_url>` dengan URL base aplikasi Anda (mis. `http://localhost:8000/`).

