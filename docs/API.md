# Daftar endpoint

Resource: couriers (didaftarkan melalui `Route::apiResource('couriers', CourierController::class)`)

Base URL: /api/couriers
Pengujian API (Scramble): /docs/api

- GET /api/couriers
	- Deskripsi: Ambil daftar kurir (paginated)
	- Query params:
		- `search` — kata kunci pencarian pada field `name` (bisa beberapa kata, dipisah spasi)
		- `level` — filter level, bisa berisi beberapa nilai dipisah koma (contoh: `level=1,2`)
		- `sort` — jika `registered_at` maka daftar akan diurutkan berdasarkan `created_at` desc, selain itu diurutkan `name` asc
		- `per_page` — jumlah item per halaman (default 10)
	- Response: JSON pagination object (data: array of couriers)

- POST /api/couriers
	- Deskripsi: Buat kurir baru
	- Body (JSON):
		- `name` (string, required)
		- `phone` (string, optional)
		- `email` (string, optional)
		- `address` (string, optional)
		- `level` (integer, required) — contoh 1..5
		- `is_active` (boolean, optional)
	- Response: 201 Created, JSON { message, data }

- GET /api/couriers/{id}
	- Deskripsi: Ambil detail kurir
	- Response: JSON { data: courier }

- PUT/PATCH /api/couriers/{id}
	- Deskripsi: Update data kurir
	- Body (JSON): sama seperti POST (hanya kirim field yang ingin diubah)
	- Response: JSON { message, data }

- DELETE /api/couriers/{id}
	- Deskripsi: Hapus kurir
	- Response: 204 No Content (kosong) atau pesan sukses

Contoh curl (POST) untuk membuat courier:

```powershell
curl -X POST http://127.0.0.1:8000/api/couriers -H "Content-Type: application/json" -d '{"name":"Nama Kurir","phone":"081234","email":"kurir@mail.com","address":"Alamat","level":2,"is_active":true}'
```
