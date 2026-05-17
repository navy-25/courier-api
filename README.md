Courier API

Dokumentasi singkat untuk Courier API — layanan CRUD sederhana untuk resource "couriers".

## Overview

Courier API adalah aplikasi Laravel kecil yang menyediakan endpoint RESTful untuk mengelola data kurir (couriers). Fitur utama:

- CRUD untuk resource `couriers` (list, create, read, update, delete).
- Pencarian, filter berdasarkan level, pagination, dan sorting pada endpoint list.

API ini menggunakan konvensi Laravel API Resource (Route::apiResource) sehingga endpoint mengikuti pola standar JSON REST.

## Teknologi, versi, dan library

- PHP: ^8.2 (lihat `composer.json` require)
- Laravel Framework: ^11.0
- Composer dependency highlights (lihat `composer.json`):
	- dedoc/scramble-
	- laravel/framework
	- laravel/tinker

- Dev dependencies (testing & tooling):
	- phpunit/phpunit (^10.5)
	- nunomaduro/collision
	- fakerphp/faker
	- spatie/laravel-ignition

## Struktur proyek (ringkasan)

Folder dan file penting:

|-- app/                           # Kode aplikasi utama
|   |-- Models/                    # Definisi model Eloquent
|   |   |-- Courier.php            # Model untuk tabel couriers
|   |-- Http/                      # Komponen terkait HTTP request
|   |   |-- Controllers/           # Controller untuk meng-handle request
|   |   |   |-- Api/
|   |   |       |-- CourierController.php  # Controller API Couriers
|   |   |-- Requests/              # Form request validation
|   |       |-- StoreCourierRequest.php    # Validasi untuk create courier
|   |       |-- UpdateCourierRequest.php   # Validasi untuk update courier
|-- routes/                        # Definisi routing aplikasi
|   |-- api.php                    # Rute API (termasuk couriers)
|-- database/                      # Terkait database
|   |-- migrations/                # Migrasi tabel database
|   |-- seeders/                   # Seeder untuk data awal
|   |   |-- CourierSeeder.php      # Seeder untuk tabel couriers
|-- tests/                         # Unit & feature tests
|-- composer.json                  # Dependency PHP (composer)
|-- package.json                   # Dependency JS (npm/yarn)

## Model: Courier (fields)

Kolom penting pada tabel `couriers` (didefinisikan di migration):

- `id` (integer, primary)
- `name` (string)
- `phone` (string, nullable)
- `email` (string, nullable)
- `address` (text, nullable)
- `level` (unsigned tiny integer) — nilai 1..5
- `is_active` (boolean)
- `created_at`, `updated_at`

Model mengisi massal atribut berikut (`$fillable`): `name, phone, email, address, level, is_active`.

## Notes / catatan

- Controller `App\\Http\\Controllers\\Api\\CourierController` menangani pencarian, filter level, sort dan pagination pada endpoint list.
- Validasi request didefinisikan pada `app/Http/Requests/StoreCourierRequest` dan `UpdateCourierRequest`.
- Untuk pengembangan lokal gunakan `php artisan serve` atau konfigurasi vhost pada XAMPP (project ini berada di folder XAMPP Anda).
