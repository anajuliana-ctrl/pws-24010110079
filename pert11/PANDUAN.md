# Pertemuan 11 – JWT Auth (Laravel): urutan pengerjaan

Salin file di folder ini ke project `webservice` dengan path yang sama (timpa file lama).
Terminal 1: `php artisan serve` (biarkan jalan). Terminal 2: perintah di bawah. MySQL XAMPP harus nyala.

## A. Cek awal
GET http://127.0.0.1:8000/api/provinces (Accept: application/json) -> 200 (masih terbuka)

## B. Pasang paket JWT
    composer require tymon/jwt-auth
    php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"
    php artisan jwt:secret
Cek: ada config/jwt.php dan JWT_SECRET=... di .env

## C. Guard & model
- config_patch/auth_guards.php -> ubah bagian 'guards' di config/auth.php
- app/Models/User.php -> ganti seluruh isi

## D. Role & akun uji
    php artisan make:migration add_role_to_users_table
    php artisan make:seeder UserSeeder
- Isi migrasi: pakai isi database/migrations/2026_12_11_000000_add_role_to_users_table.php
  (tempel ke file migrasi hasil make:migration, atau hapus file hasil generate lalu pakai file ini)
- database/seeders/UserSeeder.php -> ganti seluruh isi
    php artisan migrate
    php artisan db:seed --class=UserSeeder
Cek: tabel users berisi admin & user, password diawali $2y$12$

## E. AuthController
    php artisan make:request LoginRequest
    php artisan make:resource UserResource
    php artisan make:controller Api/AuthController
Ganti isi: LoginRequest.php, UserResource.php, AuthController.php

## F. Route, otorisasi, error
Ganti isi: app/Providers/AppServiceProvider.php, routes/api.php, bootstrap/app.php
    php artisan route:list --path=api

## G. Postman
1. Collection "Web Service" -> Authorization: Bearer Token, isi {{token}}
2. Request POST /api/auth/login: Authorization = No Auth, Body (email, password),
   Scripts -> Post-response: isi postman/post-response-script.js
3. Request lain: Inherit auth from parent + header Accept: application/json
4. Urutan uji (harus sesuai):

| Request | Kondisi | Status |
|---|---|---|
| GET /provinces | tanpa token | 401 |
| POST /auth/login | password salah | 401 Invalid credentials. |
| POST /auth/login | email tak terdaftar | 401 (pesan sama) |
| POST /auth/login | user@example.com / user123 | 200 |
| GET /auth/me | token user | 200 (role user) |
| GET /provinces | token user | 200 |
| POST /provinces | token user | 403 |
| POST /auth/login | admin@example.com / admin123 | 200 |
| POST /provinces | admin, code=BLI, name=Bali | 201 |
| POST /auth/refresh | token admin | 200 (salin token baru manual ke variable token) |
| GET /auth/me | token lama sebelum refresh | 401 |
| POST /auth/logout | token aktif | 204 |
| GET /auth/me | token sudah logout | 401 |
| POST /auth/login | salah 6x dalam 1 menit | 429 |

Jika tiba-tiba 429: tunggu 1 menit. Jika semua 401: cek Inherit auth from parent.

## Dikumpulkan
Screenshot Postman: 401 (tanpa token), 403 (user biasa POST province), 201 (admin POST province).
